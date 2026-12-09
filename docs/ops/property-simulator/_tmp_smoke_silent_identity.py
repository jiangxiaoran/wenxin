# -*- coding: utf-8 -*-
"""本机冒烟：silentJump 身份加固（仅 127.0.0.1）。"""
from __future__ import print_function
import hashlib
import json
import time

import pymysql
import requests

from env_config import resolve

BASE = None
CHANNEL_CODE = '10003'
CHANNEL_SECRET = 'local_wy1000'
PASS = 0
FAIL = 0
SKIP = 0
CASES = []


def _ok(name, cond, detail=''):
    global PASS, FAIL
    if cond:
        PASS += 1
        print('[PASS]', name, detail)
        CASES.append({'id': name, 'status': 'PASS', 'detail': detail})
    else:
        FAIL += 1
        print('[FAIL]', name, detail)
        CASES.append({'id': name, 'status': 'FAIL', 'detail': detail})


def _skip(name, detail=''):
    global SKIP
    SKIP += 1
    print('[SKIP]', name, detail)
    CASES.append({'id': name, 'status': 'SKIP', 'detail': detail})


def db_conn(cfg):
    db = cfg['db']
    return pymysql.connect(
        host=db.get('host', '127.0.0.1'),
        port=int(db.get('port') or 3307),
        user=db['user'],
        password=db.get('password', ''),
        database=db['database'],
        charset='utf8mb4',
        autocommit=True,
        cursorclass=pymysql.cursors.DictCursor,
    )


def jump_sign(params, secret):
    build = {}
    for k in ('channel_code', 'channel_id', 'comm_id', 'mobile', 'timestamp'):
        if k not in params:
            continue
        v = params.get(k)
        if v is None:
            continue
        v = str(v).strip()
        if v == '':
            continue
        build[k] = v
    parts = ['%s=%s' % (k, build[k]) for k in sorted(build.keys())]
    return hashlib.md5(('&'.join(parts) + str(secret)).encode('utf-8')).hexdigest()


def silent_jump(mobile, channel_code=CHANNEL_CODE, timeout=30):
    url = BASE.rstrip('/') + '/index.php?ctl=Property_Entry&met=silentJump&typ=json'
    ts = str(int(time.time()))
    data = {
        'mobile': mobile,
        'timestamp': ts,
        'channel_code': channel_code,
    }
    data['sign'] = jump_sign(data, CHANNEL_SECRET)
    r = requests.post(url, data=data, timeout=timeout)
    try:
        body = r.json()
    except Exception:
        body = {'raw': r.text[:500]}
    return r.status_code, body


def fetch_user_mobile(conn, user_id):
    cur = conn.cursor()
    cur.execute(
        'SELECT user_id, user_mobile FROM account_user_info WHERE user_id=%s',
        (user_id,),
    )
    return cur.fetchone()


def gen_mobile(prefix='18'):
    return '%s%09d' % (prefix, int(time.time() * 1000) % 1000000000)


def ensure_channel(conn):
    global CHANNEL_SECRET
    cur = conn.cursor()
    cur.execute(
        "SELECT channel_id, channel_code, channel_name, channel_secret FROM shop_external_channel "
        "WHERE channel_code=%s AND IFNULL(is_delete,0)=0 LIMIT 1",
        (CHANNEL_CODE,),
    )
    row = cur.fetchone()
    if row and row.get('channel_secret'):
        CHANNEL_SECRET = str(row['channel_secret'])
    return row


def insert_mobile_bind(conn, mobile, user_id):
    cur = conn.cursor()
    cur.execute('DELETE FROM account_user_bind_connect WHERE bind_type=1 AND bind_id=%s', (mobile,))
    # placeholders: bind_id,user_id,nickname,icon,client_id,country,province,city,county,openid,unionid,access,refresh = 13
    cur.execute(
        'INSERT INTO account_user_bind_connect ('
        'bind_id, bind_type, user_id, bind_time, bind_nickname, bind_icon, bind_gender, '
        'bind_vip, bind_level, bind_client_id, bind_country, bind_province, bind_city, '
        'bind_county, bind_openid, bind_unionid, bind_access_token, bind_expires_in, '
        'bind_refresh_token, bind_token_ttl, bind_active'
        ') VALUES ('
        '%s, 1, %s, NOW(), %s, %s, 0, 0, 0, %s, %s, %s, %s, %s, %s, %s, %s, 0, %s, 0, 1'
        ')',
        (mobile, user_id, '', '', '', '', '', '', '', mobile, '', '', ''),
    )


def pick_users(conn):
    cur = conn.cursor()
    cur.execute(
        "SELECT i.user_id, i.user_mobile, b.user_account "
        "FROM account_user_info i "
        "INNER JOIN account_user_base b ON b.user_id=i.user_id "
        "WHERE i.user_mobile REGEXP '^1[0-9]{10}$' "
        "AND b.user_account NOT IN ('admin') "
        "ORDER BY i.user_id DESC LIMIT 30"
    )
    return cur.fetchall() or []


def clone_user_for_account(conn, template_uid, new_account, new_mobile):
    """从模板用户克隆一条可登录账号（绕过本机 register 缺省字段问题）。"""
    cur = conn.cursor()
    cur.execute('SELECT * FROM account_user_base WHERE user_id=%s', (template_uid,))
    base = cur.fetchone()
    cur.execute('SELECT * FROM account_user_info WHERE user_id=%s', (template_uid,))
    info = cur.fetchone()
    if not base or not info:
        return 0
    # 新 user_id
    cur.execute('SELECT IFNULL(MAX(user_id),0)+1 AS nid FROM account_user_base')
    nid = int(cur.fetchone()['nid'])
    base_cols = [k for k in base.keys() if k != 'user_id']
    base_vals = []
    uniq = 'sm%x' % (int(time.time() * 1000) % 0xFFFFFFFF)
    for k in base_cols:
        if k == 'user_account':
            base_vals.append(new_account)
        elif k == 'user_nickname':
            base_vals.append('smoke_' + str(nid))
        elif k in ('user_key', 'user_token', 'user_salt'):
            base_vals.append(uniq + k[-4:])
        else:
            base_vals.append(base[k])
    sql = 'INSERT INTO account_user_base (user_id,%s) VALUES (%s,%s)' % (
        ','.join('`%s`' % c for c in base_cols),
        nid,
        ','.join(['%s'] * len(base_cols)),
    )
    cur.execute(sql, base_vals)

    info_cols = [k for k in info.keys() if k != 'user_id']
    info_vals = []
    for k in info_cols:
        if k == 'user_mobile':
            info_vals.append(new_mobile)
        else:
            info_vals.append(info[k])
    sql2 = 'INSERT INTO account_user_info (user_id,%s) VALUES (%s,%s)' % (
        ','.join('`%s`' % c for c in info_cols),
        nid,
        ','.join(['%s'] * len(info_cols)),
    )
    cur.execute(sql2, info_vals)
    insert_mobile_bind(conn, new_mobile, nid)
    return nid


def cleanup_cloned_user(conn, uid, mobile):
    cur = conn.cursor()
    cur.execute('DELETE FROM account_user_bind_connect WHERE user_id=%s', (uid,))
    cur.execute('DELETE FROM account_user_info WHERE user_id=%s', (uid,))
    cur.execute('DELETE FROM account_user_base WHERE user_id=%s', (uid,))
    cur.execute('DELETE FROM account_user_bind_connect WHERE bind_type=1 AND bind_id=%s', (mobile,))


def main():
    global BASE
    cfg = resolve('config.local.json', 'local')
    BASE = cfg.get('base_url') or 'http://127.0.0.1:8080'
    assert '127.0.0.1' in BASE or 'localhost' in BASE, 'must be local'

    print('Env: local')
    print('Base:', BASE)
    print('-' * 60)

    try:
        h = requests.get(BASE.rstrip('/') + '/open-api/property/v1/health', timeout=10)
        hj = h.json()
        _ok('P0_health', h.status_code == 200 and hj.get('code') == 'SUCCESS', str(hj.get('code')))
    except Exception as e:
        _ok('P0_health', False, str(e))
        return 1

    conn = db_conn(cfg)
    ch = ensure_channel(conn)
    _ok('P0_channel_10003', bool(ch), 'id=%s secret=%s' % (
        (ch or {}).get('channel_id'), 'yes' if (ch or {}).get('channel_secret') else 'no'))
    if not ch:
        conn.close()
        return 1

    users = pick_users(conn)
    _ok('P0_users', len(users) >= 2, 'n=%s' % len(users))
    if len(users) < 2:
        conn.close()
        return 1

    # --- S1: 已有账号（account=mobile）静默登录成功 + 回包字段 ---
    # 本机 register 缺 user_runner_radius 等默认值会失败，改测「已存在账号」主路径
    u_exist = None
    for u in users:
        if str(u['user_account']).strip() == str(u['user_mobile']).strip():
            u_exist = u
            break
    if not u_exist:
        # 克隆一条 account=mobile 的账号
        tpl = int(users[0]['user_id'])
        m = gen_mobile('17')
        nid = clone_user_for_account(conn, tpl, m, m)
        if nid:
            u_exist = {'user_id': nid, 'user_mobile': m, 'user_account': m, '_cloned': True}
        else:
            _skip('S1_existing_account', 'cannot clone')
    if u_exist:
        m1 = str(u_exist['user_mobile'])
        http, body = silent_jump(m1)
        d = body.get('data') or {}
        user = d.get('user') or {}
        uid = int(user.get('user_id') or 0)
        _ok('S1_login_http', http == 200 and body.get('status') == 200, 'status=%s msg=%s' % (
            body.get('status'), body.get('msg')))
        _ok('S1_user_id', uid == int(u_exist['user_id']), 'uid=%s expect=%s' % (uid, u_exist['user_id']))
        _ok('S1_need_openid', int(d.get('need_openid') or 0) == 1, str(d.get('need_openid')))
        _ok('S1_wx_bound_field', 'wx_bound' in d, 'wx_bound=%s' % d.get('wx_bound'))
        _ok('S1_mobile_preserved_field', 'mobile_preserved' in d, 'mobile_preserved=%s' % d.get('mobile_preserved'))
        if isinstance(user, dict) and user.get('user_mobile'):
            _ok('S1_resp_user_mobile', str(user.get('user_mobile')) == m1, str(user.get('user_mobile')))

    # --- S1r: 尝试全新注册（记录环境限制，不阻断主结论）---
    new_m = gen_mobile('19')
    http_r, body_r = silent_jump(new_m)
    if body_r.get('status') == 200 and (body_r.get('data') or {}).get('created'):
        d_r = body_r.get('data') or {}
        uid_r = int((d_r.get('user') or {}).get('user_id') or 0)
        info_r = fetch_user_mobile(conn, uid_r) if uid_r else None
        _ok('S1r_register_created', True, 'uid=%s' % uid_r)
        _ok('S1r_mobile_set', info_r and str(info_r['user_mobile']) == new_m, str((info_r or {}).get('user_mobile')))
    else:
        _skip(
            'S1r_register_new_user',
            'local register blocked: status=%s msg=%s (db defaults)' % (
                body_r.get('status'), body_r.get('msg')),
        )

    # --- S2: 不覆盖原资料手机号 ---
    old = users[0]
    old_uid = int(old['user_id'])
    old_mobile = str(old['user_mobile']).strip()
    jump_b = gen_mobile('16')
    while jump_b == old_mobile:
        jump_b = gen_mobile('16')
    insert_mobile_bind(conn, jump_b, old_uid)
    before = fetch_user_mobile(conn, old_uid)
    http2, body2 = silent_jump(jump_b)
    d2 = body2.get('data') or {}
    u2 = d2.get('user') or {}
    uid2 = int(u2.get('user_id') or 0)
    after = fetch_user_mobile(conn, old_uid)
    _ok('S2_login_as_old', body2.get('status') == 200 and uid2 == old_uid, 'uid=%s msg=%s' % (
        uid2, body2.get('msg')))
    _ok('S2_mobile_preserved_flag', bool(d2.get('mobile_preserved')), str(d2.get('mobile_preserved')))
    _ok(
        'S2_db_mobile_unchanged',
        after and str(after['user_mobile']) == old_mobile and before and str(before['user_mobile']) == old_mobile,
        'before=%s after=%s' % (old_mobile, (after or {}).get('user_mobile')),
    )
    cur = conn.cursor()
    cur.execute(
        'DELETE FROM account_user_bind_connect WHERE bind_type=1 AND bind_id=%s AND user_id=%s',
        (jump_b, old_uid),
    )

    # --- S3: 账号 A 存在，但 MOBILE 绑到 B → 拒绝 ---
    tpl = int(users[0]['user_id'])
    other_uid = int(users[1]['user_id'])
    if other_uid == tpl:
        other_uid = int(users[-1]['user_id'])
    jump_c = gen_mobile('15')
    uid_a = clone_user_for_account(conn, tpl, jump_c, jump_c)
    if uid_a and uid_a != other_uid:
        # 改绑到 other
        cur.execute(
            'UPDATE account_user_bind_connect SET user_id=%s WHERE bind_type=1 AND bind_id=%s',
            (other_uid, jump_c),
        )
        http3, body3 = silent_jump(jump_c)
        _ok(
            'S3_conflict_http250',
            body3.get('status') == 250,
            'status=%s msg=%s' % (body3.get('status'), body3.get('msg')),
        )
        _ok(
            'S3_conflict_msg',
            '其他' in str(body3.get('msg') or '') or '绑定' in str(body3.get('msg') or ''),
            str(body3.get('msg')),
        )
        # 资料未被改成成功会话
        _ok('S3_no_success_user', not ((body3.get('data') or {}).get('user')), 'data=%s' % body3.get('data'))
        cleanup_cloned_user(conn, uid_a, jump_c)
    else:
        _skip('S3_conflict', 'clone failed')

    # cleanup cloned from S1 if any
    if u_exist and u_exist.get('_cloned'):
        cleanup_cloned_user(conn, int(u_exist['user_id']), str(u_exist['user_mobile']))

    conn.close()
    print('-' * 60)
    print('PASS=%s FAIL=%s SKIP=%s TOTAL=%s' % (PASS, FAIL, SKIP, PASS + FAIL + SKIP))
    out = {
        'base_url': BASE,
        'passed': PASS,
        'failed': FAIL,
        'skipped': SKIP,
        'cases': CASES,
        'ts': int(time.time()),
    }
    with open('report-silent-identity-local.json', 'w', encoding='utf-8') as f:
        json.dump(out, f, ensure_ascii=False, indent=2)
    print('Report: report-silent-identity-local.json')
    return 0 if FAIL == 0 else 1


if __name__ == '__main__':
    raise SystemExit(main())
