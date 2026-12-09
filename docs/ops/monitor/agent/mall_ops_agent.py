#!/usr/bin/env python
# -*- coding: utf-8 -*-
"""
商城运维探测 Agent — Python 2.7 / 3.x 兼容
- 只读、短超时；写 status.json；状态变化发邮件（含诊断处方）
- 支持 instance 分组、playbook 诊断、历史环形、Redis PING、inode、恢复演练登记
用法:
  python mall_ops_agent.py /path/to/config.json
"""
from __future__ import print_function

import glob
import json
import os
import re
import smtplib
import socket
import ssl
import subprocess
import sys
import time
from datetime import datetime
from email.header import Header
from email.mime.text import MIMEText

if sys.version_info[0] < 3:
    text_type = unicode  # noqa: F821
else:
    text_type = str

try:
    from urllib2 import Request, urlopen, URLError, HTTPError
except ImportError:
    from urllib.request import Request, urlopen  # noqa
    from urllib.error import URLError, HTTPError  # noqa

ROOT = os.path.abspath(os.path.join(os.path.dirname(__file__), '..'))
AGENT_VER = 'mall_ops_agent/1.1'


def _now_iso():
    return datetime.now().strftime('%Y-%m-%dT%H:%M:%S')


def _load_json(path):
    with open(path, 'r') as f:
        return json.load(f)


def _json_ready(obj):
    if sys.version_info[0] >= 3:
        return obj
    if isinstance(obj, str):
        return obj.decode('utf-8', 'replace')
    if isinstance(obj, unicode):  # noqa: F821
        return obj
    if isinstance(obj, dict):
        return dict((_json_ready(k), _json_ready(v)) for k, v in obj.items())
    if isinstance(obj, (list, tuple)):
        return [_json_ready(x) for x in obj]
    return obj


def _dump_json(path, obj):
    d = os.path.dirname(path)
    if d and not os.path.isdir(d):
        os.makedirs(d)
    tmp = path + '.tmp'
    ready = _json_ready(obj)
    text = json.dumps(ready, ensure_ascii=True, indent=2, sort_keys=True)
    if sys.version_info[0] < 3:
        if isinstance(text, unicode):  # noqa: F821
            text = text.encode('utf-8')
        with open(tmp, 'wb') as f:
            f.write(text)
            f.write('\n')
    else:
        with open(tmp, 'w') as f:
            f.write(text)
            f.write('\n')
    # 原子替换：Windows 上目标存在时 os.rename 会失败
    try:
        if hasattr(os, 'replace'):
            os.replace(tmp, path)
        elif os.name == 'nt' and os.path.exists(path):
            os.remove(path)
            os.rename(tmp, path)
        else:
            os.rename(tmp, path)
    except OSError:
        # 回退：直接覆盖写（冒烟/本机可接受）
        if sys.version_info[0] < 3:
            with open(path, 'wb') as f:
                f.write(text if isinstance(text, str) else text)
                f.write('\n')
        else:
            with open(path, 'w') as f:
                f.write(text)
                f.write('\n')
        try:
            os.remove(tmp)
        except OSError:
            pass


def _level_rank(level):
    return {'ok': 0, 'warn': 1, 'crit': 2, 'unknown': 1}.get(level, 1)


def _worst(levels):
    worst = 'ok'
    for lv in levels:
        if _level_rank(lv) > _level_rank(worst):
            worst = lv
    return worst


def _base_result(item, typ):
    return {
        'id': item['id'],
        'name': item.get('name', item['id']),
        'type': typ,
        'instance': item.get('instance') or 'infra',
        'level': 'unknown',
        'message': '',
    }


def check_http(item):
    url = item['url']
    timeout = float(item.get('timeout_sec', 8))
    ok_codes = item.get('ok_codes') or [200, 301, 302]
    expect_substr = item.get('expect_substr')  # optional body snippet
    t0 = time.time()
    result = _base_result(item, 'http')
    result['url'] = url
    result['http_code'] = None
    result['latency_ms'] = None
    try:
        req = Request(url)
        req.add_header('User-Agent', 'MallOpsAgent/1.1')
        resp = None
        if hasattr(ssl, '_create_unverified_context'):
            try:
                resp = urlopen(req, timeout=timeout, context=ssl._create_unverified_context())
            except TypeError:
                resp = urlopen(req, timeout=timeout)
        else:
            resp = urlopen(req, timeout=timeout)
        code = getattr(resp, 'getcode', lambda: None)()
        body = b''
        try:
            body = resp.read(4096)
        except Exception:
            pass
        result['http_code'] = code
        result['latency_ms'] = int((time.time() - t0) * 1000)
        if code not in ok_codes:
            result['level'] = 'crit' if code is None or int(code) >= 500 else 'warn'
            result['message'] = 'HTTP %s' % code
            return result
        if expect_substr:
            try:
                text = body.decode('utf-8', 'replace') if isinstance(body, bytes) else str(body)
            except Exception:
                text = ''
            if expect_substr not in text:
                result['level'] = 'warn'
                result['message'] = 'HTTP %s 但响应未含期望片段' % code
                return result
        result['level'] = 'ok'
        result['message'] = 'HTTP %s (%sms)' % (code, result['latency_ms'])
    except HTTPError as e:
        result['http_code'] = e.code
        result['latency_ms'] = int((time.time() - t0) * 1000)
        if e.code in ok_codes:
            result['level'] = 'ok'
            result['message'] = 'HTTP %s' % e.code
        else:
            result['level'] = 'crit'
            result['message'] = 'HTTPError %s' % e.code
    except Exception as e:
        result['latency_ms'] = int((time.time() - t0) * 1000)
        result['level'] = 'crit'
        result['message'] = '%s: %s' % (type(e).__name__, e)
    return result


def check_tls(item):
    host = item['host']
    port = int(item.get('port', 443))
    warn_days = int(item.get('warn_days', 30))
    crit_days = int(item.get('crit_days', 7))
    result = _base_result(item, 'tls')
    result['host'] = host
    result['days_left'] = None
    result['not_after'] = None
    out = None
    p = None
    try:
        def _alarm_handler(signum, frame):
            raise Exception('openssl timeout')

        old_handler = None
        try:
            import signal
            if hasattr(signal, 'SIGALRM'):
                old_handler = signal.signal(signal.SIGALRM, _alarm_handler)
                signal.alarm(12)
            p = subprocess.Popen(
                ['openssl', 's_client', '-servername', host, '-connect', '%s:%s' % (host, port)],
                stdin=subprocess.PIPE, stdout=subprocess.PIPE, stderr=subprocess.PIPE
            )
            out, _err = p.communicate(input=b'' if sys.version_info[0] >= 3 else '')
        finally:
            try:
                import signal
                if hasattr(signal, 'SIGALRM'):
                    signal.alarm(0)
                    if old_handler is not None:
                        signal.signal(signal.SIGALRM, old_handler)
            except Exception:
                pass
            try:
                if p is not None and p.poll() is None:
                    p.kill()
            except Exception:
                pass
    except Exception as e:
        result['message'] = 'openssl 失败: %s' % e
        result['level'] = 'warn'
        return result

    try:
        p2 = subprocess.Popen(
            ['openssl', 'x509', '-noout', '-enddate'],
            stdin=subprocess.PIPE, stdout=subprocess.PIPE, stderr=subprocess.PIPE
        )
        end_out, _ = p2.communicate(input=out)
        if isinstance(end_out, bytes):
            end_out = end_out.decode('utf-8', 'replace')
        m = re.search(r'notAfter=(.+)', end_out or '')
        if not m:
            result['level'] = 'warn'
            result['message'] = '无法解析证书到期日'
            return result
        end_s = m.group(1).strip()
        end_clean = re.sub(r'\s+(GMT|UTC)$', '', end_s)
        end_dt = datetime.strptime(end_clean, '%b %d %H:%M:%S %Y')
        days = (end_dt - datetime.utcnow()).days
        result['not_after'] = end_s
        result['days_left'] = days
        if days <= crit_days:
            result['level'] = 'crit'
            result['message'] = '证书将在 %s 天后过期' % days
        elif days <= warn_days:
            result['level'] = 'warn'
            result['message'] = '证书将在 %s 天后过期' % days
        else:
            result['level'] = 'ok'
            result['message'] = '剩余 %s 天' % days
    except Exception as e:
        result['level'] = 'warn'
        result['message'] = '解析证书失败: %s' % e
    return result


def check_disk(item):
    path = item['path']
    warn_pct = float(item.get('warn_pct', 85))
    crit_pct = float(item.get('crit_pct', 92))
    result = _base_result(item, 'disk')
    result['path'] = path
    result['used_pct'] = None
    try:
        st = os.statvfs(path)
        total = float(st.f_blocks * st.f_frsize)
        free = float(st.f_bavail * st.f_frsize)
        used_pct = (1.0 - free / total) * 100.0 if total > 0 else 0.0
        result['used_pct'] = round(used_pct, 1)
        if used_pct >= crit_pct:
            result['level'] = 'crit'
            result['message'] = '使用率 %.1f%%' % used_pct
        elif used_pct >= warn_pct:
            result['level'] = 'warn'
            result['message'] = '使用率 %.1f%%' % used_pct
        else:
            result['level'] = 'ok'
            result['message'] = '使用率 %.1f%%' % used_pct
    except AttributeError:
        result['level'] = 'unknown'
        result['message'] = '系统不支持 statvfs'
    except Exception as e:
        result['level'] = 'warn'
        result['message'] = str(e)
    return result


def check_inode(item):
    path = item.get('path', '/')
    warn_pct = float(item.get('warn_pct', 85))
    crit_pct = float(item.get('crit_pct', 92))
    result = _base_result(item, 'inode')
    result['path'] = path
    result['used_pct'] = None
    try:
        st = os.statvfs(path)
        total = float(st.f_files)
        free = float(st.f_favail)
        if total <= 0:
            result['level'] = 'unknown'
            result['message'] = 'inode 总数为 0'
            return result
        used_pct = (1.0 - free / total) * 100.0
        result['used_pct'] = round(used_pct, 1)
        if used_pct >= crit_pct:
            result['level'] = 'crit'
            result['message'] = 'inode 使用率 %.1f%%' % used_pct
        elif used_pct >= warn_pct:
            result['level'] = 'warn'
            result['message'] = 'inode 使用率 %.1f%%' % used_pct
        else:
            result['level'] = 'ok'
            result['message'] = 'inode 使用率 %.1f%%' % used_pct
    except Exception as e:
        result['level'] = 'warn'
        result['message'] = str(e)
    return result


def check_port(item):
    host = item.get('host', '127.0.0.1')
    port = int(item['port'])
    result = _base_result(item, 'port')
    result['host'] = host
    result['port'] = port
    s = socket.socket(socket.AF_INET, socket.SOCK_STREAM)
    s.settimeout(2)
    try:
        s.connect((host, port))
        result['level'] = 'ok'
        result['message'] = '可连接'
    except Exception as e:
        result['level'] = 'crit'
        result['message'] = str(e)
    finally:
        try:
            s.close()
        except Exception:
            pass
    return result


def check_redis_ping(item):
    """RESP PING；可选 AUTH（config 中 password，勿提交仓库）"""
    host = item.get('host', '127.0.0.1')
    port = int(item.get('port', 6379))
    password = item.get('password') or ''
    result = _base_result(item, 'redis_ping')
    result['host'] = host
    result['port'] = port
    if not item.get('enabled', True):
        result['level'] = 'ok'
        result['message'] = '已禁用'
        return result
    s = socket.socket(socket.AF_INET, socket.SOCK_STREAM)
    s.settimeout(2)
    try:
        s.connect((host, port))
        if password:
            cmd = '*2\r\n$4\r\nAUTH\r\n$%d\r\n%s\r\n' % (len(password), password)
            if sys.version_info[0] >= 3:
                s.sendall(cmd.encode('utf-8'))
            else:
                s.sendall(cmd)
            s.recv(64)
        ping = '*1\r\n$4\r\nPING\r\n'
        if sys.version_info[0] >= 3:
            s.sendall(ping.encode('utf-8'))
        else:
            s.sendall(ping)
        buf = s.recv(64)
        if isinstance(buf, bytes):
            buf = buf.decode('utf-8', 'replace')
        if 'PONG' in buf:
            result['level'] = 'ok'
            result['message'] = 'PONG'
        else:
            result['level'] = 'warn'
            result['message'] = '非预期响应: %s' % buf.strip()[:40]
    except Exception as e:
        result['level'] = 'crit'
        result['message'] = str(e)
    finally:
        try:
            s.close()
        except Exception:
            pass
    return result


def check_backup(item):
    result = _base_result(item, 'backup')
    result['latest_file'] = None
    result['age_hours'] = None
    result['size_bytes'] = None
    if not item.get('enabled', True):
        result['level'] = 'ok'
        result['message'] = '已禁用'
        return result
    max_age = float(item.get('max_age_hours', 26))
    min_size = int(item.get('min_size_bytes', 1024))
    latest = None
    latest_mtime = 0
    for pattern in item.get('globs') or []:
        for path in glob.glob(pattern):
            try:
                m = os.path.getmtime(path)
                if m > latest_mtime:
                    latest_mtime = m
                    latest = path
            except Exception:
                continue
    if not latest:
        result['level'] = 'crit'
        result['message'] = '未找到备份文件（请配置真实备份路径）'
        return result
    age_h = (time.time() - latest_mtime) / 3600.0
    try:
        size = os.path.getsize(latest)
    except Exception:
        size = 0
    result['latest_file'] = latest
    result['age_hours'] = round(age_h, 1)
    result['size_bytes'] = size
    if age_h > max_age:
        result['level'] = 'crit'
        result['message'] = '最新备份 %.1f 小时前: %s' % (age_h, os.path.basename(latest))
    elif size < min_size:
        result['level'] = 'warn'
        result['message'] = '备份过小 (%s bytes): %s' % (size, os.path.basename(latest))
    else:
        result['level'] = 'ok'
        result['message'] = '最新备份 %.1f 小时前 (%s)' % (age_h, os.path.basename(latest))

    # 可选：同目录 sha256 旁路文件
    if item.get('require_sha256'):
        sha = latest + '.sha256'
        if not os.path.isfile(sha):
            # 也试 去掉 .gz 再加
            alt = re.sub(r'\.sql\.gz$', '.sql.gz.sha256', latest)
            if not os.path.isfile(alt):
                if result['level'] == 'ok':
                    result['level'] = 'warn'
                result['message'] += '；缺 .sha256 校验文件'
    return result


def check_log_heartbeat(item):
    result = _base_result(item, 'log_heartbeat')
    result['path'] = item.get('path')
    result['age_hours'] = None
    if not item.get('enabled', True):
        result['level'] = 'ok'
        result['message'] = '已禁用'
        return result
    path = item.get('path')
    max_age = float(item.get('max_age_hours', 24))
    if not path or not os.path.isfile(path):
        result['level'] = 'warn'
        result['message'] = '文件不存在'
        return result
    age_h = (time.time() - os.path.getmtime(path)) / 3600.0
    result['age_hours'] = round(age_h, 1)
    if age_h > max_age:
        result['level'] = 'warn'
        result['message'] = '%.1f 小时未更新' % age_h
    else:
        result['level'] = 'ok'
        result['message'] = '%.1f 小时前有写入' % age_h
    return result


def check_restore_drill(item):
    """读取 data/restore_drill.json：{pass_at, result, note}"""
    result = _base_result(item, 'restore_drill')
    path = item.get('path') or 'data/restore_drill.json'
    if not os.path.isabs(path):
        path = os.path.join(ROOT, path)
    max_days = float(item.get('max_age_days', 40))
    if not item.get('enabled', True):
        result['level'] = 'ok'
        result['message'] = '已禁用'
        return result
    if not os.path.isfile(path):
        result['level'] = 'warn'
        result['message'] = '无演练记录（请每月异地恢复后更新 restore_drill.json）'
        return result
    try:
        data = _load_json(path)
    except Exception as e:
        result['level'] = 'warn'
        result['message'] = '演练记录无法解析: %s' % e
        return result
    pass_at = data.get('pass_at') or data.get('passed_at') or ''
    res = (data.get('result') or '').lower()
    if res not in ('pass', 'ok', 'success'):
        result['level'] = 'warn'
        result['message'] = '最近演练未标记 pass: %s' % (data.get('result') or '空')
        return result
    # pass_at: YYYY-MM-DD or ISO
    try:
        day = pass_at[:10]
        dt = datetime.strptime(day, '%Y-%m-%d')
        age_d = (datetime.now() - dt).days
        result['age_days'] = age_d
        if age_d > max_days:
            result['level'] = 'warn'
            result['message'] = '距上次成功演练 %s 天（>%s）' % (age_d, int(max_days))
        else:
            result['level'] = 'ok'
            result['message'] = '上次成功演练 %s（%s 天前）' % (day, age_d)
    except Exception:
        result['level'] = 'warn'
        result['message'] = 'pass_at 格式应为 YYYY-MM-DD'
    return result


def load_playbooks(cfg):
    rel = (cfg.get('playbooks') or 'agent/playbooks.json')
    path = rel if os.path.isabs(rel) else os.path.join(ROOT, rel)
    if not os.path.isfile(path):
        return {}
    try:
        return _load_json(path)
    except Exception as e:
        sys.stderr.write('playbooks load failed: %s\n' % e)
        return {}


def attach_diagnosis(check, playbooks):
    cid = check.get('id') or ''
    typ = check.get('type') or ''
    pb = playbooks.get(cid) or playbooks.get(typ) or playbooks.get('_default') or {}
    check['diagnosis'] = {
        'likely': pb.get('likely') or [],
        'actions': pb.get('actions') or [],
        'escalate_if': pb.get('escalate_if') or '',
    }
    return check


def build_summary(checks):
    counts = {'ok': 0, 'warn': 0, 'crit': 0, 'unknown': 0}
    min_cert = None
    backup_ok = True
    for c in checks:
        lv = c.get('level') or 'unknown'
        if lv not in counts:
            counts['unknown'] += 1
        else:
            counts[lv] += 1
        if c.get('type') == 'tls' and c.get('days_left') is not None:
            d = c['days_left']
            if min_cert is None or d < min_cert:
                min_cert = d
        if c.get('type') in ('backup', 'restore_drill') and c.get('level') in ('crit', 'warn'):
            if c.get('type') == 'backup' and c.get('level') == 'crit':
                backup_ok = False
            if c.get('type') == 'restore_drill' and c.get('level') != 'ok':
                backup_ok = False
    return {
        'counts': counts,
        'min_cert_days': min_cert,
        'backup_trust': 'ok' if backup_ok and counts['crit'] == 0 else ('warn' if counts['crit'] == 0 else 'crit'),
    }


def group_instances(checks):
    groups = {}
    for c in checks:
        inst = c.get('instance') or 'infra'
        if inst not in groups:
            groups[inst] = {'id': inst, 'overall': 'ok', 'checks': []}
        groups[inst]['checks'].append(c['id'])
    for inst, g in groups.items():
        levels = [c.get('level') for c in checks if c.get('id') in g['checks']]
        g['overall'] = _worst(levels)
        g['count'] = len(g['checks'])
    return groups


def append_history(history_path, payload, keep):
    keep = int(keep or 48)
    hist = []
    if os.path.isfile(history_path):
        try:
            hist = _load_json(history_path)
            if not isinstance(hist, list):
                hist = []
        except Exception:
            hist = []
    snap = {
        'ts': payload.get('generated_at'),
        'overall': payload.get('overall'),
        'counts': (payload.get('summary') or {}).get('counts'),
        'fingerprint': fingerprint(payload.get('checks') or []),
    }
    hist.append(snap)
    hist = hist[-keep:]
    _dump_json(history_path, hist)
    return hist[-20:]


def email_password_ok(cfg):
    """授权码已配置（非占位文案）"""
    pwd = cfg.get('password') or ''
    if isinstance(pwd, bytes):
        pwd = pwd.decode('utf-8', 'replace')
    if not isinstance(pwd, text_type):
        pwd = text_type(pwd)
    if not pwd.strip():
        return False
    if (u'授权码' in pwd) or (u'填写' in pwd):
        return False
    low = pwd.lower()
    if ('change_me' in low) or ('changeme' in low) or ('your_' in low) or (low == 'password'):
        return False
    return True


def send_email(cfg, subject, body, force=False):
    """
    发送纯文本邮件。返回 (ok: bool, detail: str)
    force=True 时忽略 enabled=false（仅用于 --test-email）
    """
    if (not cfg.get('enabled')) and (not force):
        return False, 'email.enabled=false'
    to_list = cfg.get('to') or []
    if not to_list:
        return False, 'email.to 为空'
    if not email_password_ok(cfg):
        return False, '未配置有效 SMTP 授权码（请改 config.json 的 email.password）'

    msg = MIMEText(body, 'plain', 'utf-8')
    msg['From'] = cfg.get('from') or cfg.get('username')
    msg['To'] = ', '.join(to_list)
    msg['Subject'] = Header(subject, 'utf-8')
    # 便于客户端归类
    try:
        msg['X-Mailer'] = AGENT_VER
    except Exception:
        pass

    server = None
    try:
        port = int(cfg.get('smtp_port', 587))
        use_tls = bool(cfg.get('use_tls', True))
        host = cfg.get('smtp_server') or 'smtp.qq.com'
        if port == 465:
            server = smtplib.SMTP_SSL(host, port, timeout=30)
        else:
            server = smtplib.SMTP(host, port, timeout=30)
            server.ehlo()
            if use_tls:
                server.starttls()
                server.ehlo()
        user = cfg.get('username')
        password = cfg.get('password') or ''
        if not user:
            return False, 'email.username 为空'
        server.login(user, password)
        server.sendmail(msg['From'], to_list, msg.as_string())
        return True, 'sent to %s' % ','.join(to_list)
    except Exception as e:
        detail = '%s: %s' % (type(e).__name__, e)
        sys.stderr.write('email send failed: %s\n' % detail)
        return False, detail
    finally:
        if server is not None:
            try:
                server.quit()
            except Exception:
                pass


def fingerprint(checks):
    parts = []
    for c in sorted(checks, key=lambda x: x.get('id', '')):
        parts.append('%s=%s' % (c.get('id'), c.get('level')))
    return '|'.join(parts)


def build_subject(email_cfg, project_name, overall, checks):
    prefix = email_cfg.get('subject_prefix') or ''
    if prefix and not prefix.endswith(' '):
        prefix = prefix + ' '
    # 主题里带上首个严重项名称，方便手机一眼扫
    top = None
    for c in checks:
        if c.get('level') == 'crit':
            top = c
            break
    if top is None:
        for c in checks:
            if c.get('level') == 'warn':
                top = c
                break
    tip = ''
    if top and overall != 'ok':
        tip = u' · %s' % (top.get('name') or top.get('id'))

    if overall == 'ok':
        return u'%s[%s][恢复] 监控已恢复正常' % (prefix, project_name)
    if overall == 'crit':
        return u'%s[%s][P0] 严重告警%s' % (prefix, project_name, tip)
    return u'%s[%s][P1] 告警%s' % (prefix, project_name, tip)


def format_alert_body(overall, checks, project_name, hostname=None, dashboard_hint=None):
    counts = {'ok': 0, 'warn': 0, 'crit': 0, 'unknown': 0}
    for c in checks:
        lv = c.get('level') or 'unknown'
        if lv in counts:
            counts[lv] += 1
        else:
            counts['unknown'] += 1

    lines = [
        u'【商城运维邮件通知】',
        u'项目: %s' % project_name,
        u'主机: %s' % (hostname or socket.gethostname()),
        u'总体: %s  （严重 %s / 警告 %s / 正常 %s）' % (
            overall, counts['crit'], counts['warn'], counts['ok']),
        u'时间: %s' % _now_iso(),
        u'',
        u'==== %s ====' % (u'异常项与处方' if overall != 'ok' else u'已全部恢复'),
    ]
    interesting = [c for c in checks if c.get('level') in ('crit', 'warn')]
    if overall == 'ok':
        # 恢复信：简短确认
        lines.append(u'')
        lines.append(u'所有监控项当前为正常。若刚处理过故障，请再打开看板确认。')
    else:
        if not interesting:
            interesting = checks
        for c in interesting:
            if c.get('level') not in ('crit', 'warn'):
                continue
            lines.append(u'')
            lines.append(u'[%s] %s' % ((c.get('level') or '?').upper(), c.get('name')))
            lines.append(u'  分组: %s  ID: %s' % (c.get('instance'), c.get('id')))
            lines.append(u'  现象: %s' % (c.get('message') or ''))
            diag = c.get('diagnosis') or {}
            likely = diag.get('likely') or []
            actions = diag.get('actions') or []
            if likely:
                lines.append(u'  可能原因: ' + u'；'.join(likely[:3]))
            if actions:
                lines.append(u'  推荐动作:')
                for i, a in enumerate(actions[:4], 1):
                    lines.append(u'    %s) %s' % (i, a))
            esc = diag.get('escalate_if') or ''
            if esc:
                lines.append(u'  升级条件: %s' % esc)

    lines.append(u'')
    lines.append(u'----')
    lines.append(dashboard_hint or u'看板: http://服务器IP:18080/ （Basic Auth + IP 白名单）')
    lines.append(u'说明: 仅在状态变化时发送，避免刷屏；测试请用 --test-email')
    return u'\n'.join(lines)


def maybe_alert(email_cfg, state_path, overall, checks, project_name, events_out, hostname=None):
    """状态指纹变化时发邮件。返回是否尝试发送。"""
    fp = fingerprint(checks)
    prev = {}
    if os.path.isfile(state_path):
        try:
            prev = _load_json(state_path)
        except Exception:
            prev = {}
    prev_fp = prev.get('fingerprint')
    only_change = email_cfg.get('only_on_change', True)
    notify_recovery = email_cfg.get('notify_recovery', True)
    events = prev.get('events') or []

    def _save_state(ev_list):
        _dump_json(state_path, {
            'fingerprint': fp, 'overall': overall, 'ts': _now_iso(), 'events': ev_list[-50:]
        })
        events_out.extend(ev_list[-20:])

    if only_change and fp == prev_fp:
        events_out.extend(events[-20:])
        return False

    # 首次全绿：只记状态不发（避免部署后刷一封「恢复」）
    if overall == 'ok' and prev_fp is None:
        _save_state(events)
        return False

    # 持续全绿且指纹变了但 overall 仍 ok：若无 warn/crit 可跳过
    if overall == 'ok' and prev.get('overall') == 'ok':
        if not notify_recovery:
            _save_state(events)
            return False
        # 从非 ok → ok 才发恢复信；同为 ok 不发
        _save_state(events)
        return False

    # 从异常恢复
    if overall == 'ok' and prev.get('overall') in ('warn', 'crit', 'unknown'):
        if not notify_recovery:
            _save_state(events)
            return False

    ev = {
        'ts': _now_iso(),
        'from': prev.get('overall'),
        'to': overall,
        'fingerprint': fp,
        'channel': 'email',
    }
    events.append(ev)
    events = events[-50:]

    body = format_alert_body(
        overall, checks, project_name,
        hostname=hostname,
        dashboard_hint=email_cfg.get('dashboard_hint'),
    )
    subject = build_subject(email_cfg, project_name, overall, checks)
    ok, detail = send_email(email_cfg, subject, body, force=False)
    if ok:
        print('email alert: %s' % detail)
    else:
        sys.stderr.write('email alert skipped/failed: %s\n' % detail)

    _save_state(events)
    return ok


def run_test_email(cfg):
    """发送一封测试信，验证 SMTP/授权码/收件人。"""
    email_cfg = cfg.get('email') or {}
    project_name = (cfg.get('meta') or {}).get('name') or 'mall-ops'
    to_list = email_cfg.get('to') or []
    body = u'\n'.join([
        u'【运维监控 · 邮件通道测试】',
        u'项目: %s' % project_name,
        u'主机: %s' % socket.gethostname(),
        u'时间: %s' % _now_iso(),
        u'',
        u'若你收到此信，说明 SMTP 与授权码配置正确。',
        u'正式告警仅在监控状态变化时发送（only_on_change）。',
        u'',
        u'收件人: %s' % u', '.join(to_list),
        u'发件人: %s' % (email_cfg.get('from') or email_cfg.get('username') or ''),
        u'SMTP: %s:%s' % (email_cfg.get('smtp_server'), email_cfg.get('smtp_port')),
    ])
    prefix = email_cfg.get('subject_prefix') or ''
    if prefix and not prefix.endswith(' '):
        prefix = prefix + ' '
    subject = u'%s[%s][测试] 运维邮件通道连通' % (prefix, project_name)
    # 测试信强制发送（即使 enabled=false 也提示用户）
    if not email_cfg.get('enabled', True):
        print('警告: email.enabled=false，测试仍尝试发送…')
    ok, detail = send_email(email_cfg, subject, body, force=True)
    if ok:
        print('TEST EMAIL OK: %s' % detail)
        return 0
    print('TEST EMAIL FAIL: %s' % detail)
    return 1


def resolve_path(base, p):
    if os.path.isabs(p):
        return p
    return os.path.join(base, p)


def parse_argv(argv):
    """返回 (cfg_path, flags_set)。兼容: agent.py [config] [--test-email]"""
    args = list(argv[1:])
    flags = set()
    paths = []
    for a in args:
        if a in ('--test-email', '--help', '-h'):
            flags.add(a)
        elif a.startswith('-'):
            flags.add(a)
        else:
            paths.append(a)
    cfg_path = paths[0] if paths else None
    return cfg_path, flags


def main():
    cfg_path, flags = parse_argv(sys.argv)
    if '--help' in flags or '-h' in flags:
        print('Usage: python mall_ops_agent.py [config.json] [--test-email]')
        print('  默认跑探测并写 status.json；状态变化时发邮件')
        print('  --test-email  只测 SMTP，不跑全量探测')
        return 0

    if not cfg_path:
        cfg_path = os.path.join(ROOT, 'config.json')
        if not os.path.isfile(cfg_path):
            cfg_path = os.path.join(ROOT, 'config.example.json')

    if not os.path.isfile(cfg_path):
        sys.stderr.write('config not found: %s\n' % cfg_path)
        sys.exit(2)

    cfg = _load_json(cfg_path)

    if '--test-email' in flags:
        return run_test_email(cfg)

    meta = cfg.get('meta') or {}
    project_name = meta.get('name') or 'mall-ops'
    out_rel = (cfg.get('output') or {}).get('status_json') or 'data/status.json'
    state_rel = (cfg.get('output') or {}).get('alert_state') or 'data/alert_state.json'
    hist_rel = (cfg.get('output') or {}).get('history_json') or 'data/history.json'
    out_path = resolve_path(ROOT, out_rel)
    state_path = resolve_path(ROOT, state_rel)
    hist_path = resolve_path(ROOT, hist_rel)

    playbooks = load_playbooks(cfg)
    checks = []

    for item in cfg.get('http_checks') or []:
        checks.append(check_http(item))
    for item in cfg.get('tls_checks') or []:
        checks.append(check_tls(item))
    for item in cfg.get('disk_checks') or []:
        checks.append(check_disk(item))
    for item in cfg.get('inode_checks') or []:
        checks.append(check_inode(item))
    for item in cfg.get('port_checks') or []:
        checks.append(check_port(item))
    for item in cfg.get('redis_checks') or []:
        checks.append(check_redis_ping(item))
    for item in cfg.get('backup_checks') or []:
        checks.append(check_backup(item))
    for item in cfg.get('log_checks') or []:
        checks.append(check_log_heartbeat(item))
    for item in cfg.get('restore_drill_checks') or []:
        checks.append(check_restore_drill(item))

    for c in checks:
        attach_diagnosis(c, playbooks)

    overall = _worst([c.get('level') for c in checks])
    summary = build_summary(checks)
    instances = group_instances(checks)
    hostname = socket.gethostname()

    payload = {
        'generated_at': _now_iso(),
        'overall': overall,
        'hostname': hostname,
        'agent': AGENT_VER,
        'project': project_name,
        'summary': summary,
        'instances': instances,
        'checks': checks,
        'events': [],
    }

    hist_keep = (cfg.get('output') or {}).get('history_keep', 48)
    recent_hist = append_history(hist_path, payload, hist_keep)
    payload['history_recent'] = recent_hist

    events_out = []
    email_cfg = cfg.get('email') or {}
    maybe_alert(
        email_cfg, state_path, overall, checks, project_name, events_out,
        hostname=hostname,
    )
    payload['events'] = events_out

    _dump_json(out_path, payload)
    print('wrote %s overall=%s crit=%s warn=%s' % (
        out_path, overall,
        summary['counts'].get('crit'), summary['counts'].get('warn')))
    return 0 if overall != 'crit' else 1


if __name__ == '__main__':
    try:
        sys.exit(main() or 0)
    except KeyboardInterrupt:
        sys.exit(130)
