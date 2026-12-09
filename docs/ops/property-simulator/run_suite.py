# -*- coding: utf-8 -*-
"""
物业侧模拟调用套件（本地优先）

用法:
  copy config.example.json config.json   # 改 base_url / secret
  python run_suite.py                    # 功能用例 T01–T16 + 异常边界
  python run_suite.py --only T01,T06,T10
  python run_suite.py --bind-jump        # silentJump + 出站 bind（看板「跳转/绑定」）
  python run_suite.py --stress           # 按 config.stress 压测
  python run_suite.py --stress --mode idempotent --workers 20 --requests 200
"""
from __future__ import print_function
import argparse
import json
import os
import sys
import time

HERE = os.path.dirname(os.path.abspath(__file__))
if HERE not in sys.path:
    sys.path.insert(0, HERE)

from client import PropertyApiClient
from env_config import assert_run_allowed, resolve as resolve_env
from scenarios import build_scenarios
from scenarios_bind_jump import run_bind_jump
from stress import run_stress


def load_config(path, active_env=None):
    """加载并解析 environments（默认 test）；兼容旧扁平 JSON。"""
    return resolve_env(path, active_env=active_env)


def run_functional(cfg, only=None, on_progress=None, quiet=False):
    """
    on_progress(event) 可选回调:
      {type: 'start'|'case_start'|'case_done'|'done', ...}
    """
    client = PropertyApiClient(
        cfg['base_url'], cfg['client_id'], cfg['key_id'], cfg['secret'],
        timeout=int(cfg.get('timeout_sec', 30)),
    )
    cases = build_scenarios(cfg, client)
    if only:
        want = set(x.strip() for x in only.split(',') if x.strip())
        cases = [c for c in cases if c['id'] in want]

    passed = failed = skipped = 0
    rows = []
    total = len(cases)
    if not quiet:
        print('Env:      %s (%s)%s' % (
            cfg.get('active_env'), cfg.get('env_label'),
            ' [PRODUCTION]' if cfg.get('is_production') else ''))
        print('Base URL: %s' % cfg['base_url'])
        print('Client:   %s / %s' % (cfg['client_id'], cfg['key_id']))
        print('Tenant:   %s' % cfg.get('tenant_id'))
        print('Community:%s' % cfg.get('community_mapped'))
        print('Member:   %s' % cfg.get('member_linked'))
        print('-' * 72)
    if on_progress:
        on_progress({
            'type': 'start',
            'total': total,
            'base_url': cfg.get('base_url'),
            'client_id': cfg.get('client_id'),
            'cases': [{'id': c['id'], 'title': c['title'], 'status': 'PENDING'} for c in cases],
        })

    for idx, c in enumerate(cases):
        if on_progress:
            on_progress({
                'type': 'case_start',
                'index': idx,
                'total': total,
                'id': c['id'],
                'title': c['title'],
            })
        client.begin_case(c['id'])
        t0 = time.time()
        try:
            ok, msg = c['fn']()
        except Exception as e:
            ok, msg = False, 'EXCEPTION: %s' % e
        ms = int((time.time() - t0) * 1000)
        exchanges = client.drain_exchanges()
        if ok is None:
            status = 'SKIP'
            skipped += 1
        elif ok:
            status = 'PASS'
            passed += 1
        else:
            status = 'FAIL'
            failed += 1
        if not quiet:
            print('[%s] %s %s (%dms) %s' % (status, c['id'], c['title'], ms, msg))
        row = {
            'id': c['id'],
            'title': c['title'],
            'status': status,
            'ms': ms,
            'detail': msg,
            'index': idx,
            'exchanges': exchanges,
            'exchange_count': len(exchanges),
        }
        rows.append(row)
        if on_progress:
            on_progress({
                'type': 'case_done',
                'index': idx,
                'total': total,
                'passed': passed,
                'failed': failed,
                'skipped': skipped,
                'case': row,
            })

    if not quiet:
        print('-' * 72)
        print('PASS=%d FAIL=%d SKIP=%d TOTAL=%d' % (passed, failed, skipped, total))
    summary = {
        'passed': passed, 'failed': failed, 'skipped': skipped,
        'total': total, 'cases': rows,
        'base_url': cfg.get('base_url'),
        'client_id': cfg.get('client_id'),
    }
    if on_progress:
        on_progress({'type': 'done', 'summary': summary})
    return failed == 0, summary


def main():
    ap = argparse.ArgumentParser(description='Property Open API simulator')
    ap.add_argument('--config', default=None, help='默认优先 config.local.json')
    ap.add_argument('--env', default=None, help='test|prod（覆盖 config.active_env）')
    ap.add_argument('--confirm-prod', action='store_true',
                    help='允许在正式环境跑功能冒烟（仍禁压测）')
    ap.add_argument('--only', default=None, help='comma ids: T01,T06,EX00 或 JUMP01,BIND01')
    ap.add_argument('--bind-jump', action='store_true',
                    help='跑跳转/出站绑定套件（silentJump + outbound bind）')
    ap.add_argument('--stress', action='store_true')
    ap.add_argument('--mode', default=None, help='stress mode: mixed|grant|idempotent|auth_noise')
    ap.add_argument('--workers', type=int, default=None)
    ap.add_argument('--requests', type=int, default=None)
    ap.add_argument('--report', default=None, help='write JSON report path')
    args = ap.parse_args()

    cfg_path = args.config
    if not cfg_path:
        for name in ('config.local.json', 'config.json', 'config.example.json'):
            p = os.path.join(HERE, name)
            if os.path.isfile(p):
                cfg_path = p
                break
    if not cfg_path or not os.path.isfile(cfg_path):
        print('Missing config — copy config.example.json')
        sys.exit(2)

    cfg = load_config(cfg_path, active_env=args.env)
    if cfg.get('is_production') and not args.confirm_prod:
        print('当前指向正式环境，请加 --confirm-prod（仍禁压测），或 --env test')
        sys.exit(2)

    report = {
        'base_url': cfg.get('base_url'),
        'active_env': cfg.get('active_env'),
        'ts': int(time.time()),
    }

    ok = True
    if args.bind_jump:
        if cfg.get('is_production') and not (cfg.get('bind_jump') or {}).get('allow_prod'):
            print('正式环境默认禁跑跳转/绑定；设 bind_jump.allow_prod=true 并 --confirm-prod')
            sys.exit(2)
        rep_b = run_bind_jump(cfg, only=args.only)
        report['bind_jump'] = rep_b
        ok = ok and (rep_b.get('failed', 0) == 0)
    elif not args.stress or args.only:
        # 默认跑功能；仅 --stress 时可跳过功能
        if not args.stress:
            ok_f, rep_f = run_functional(cfg, only=args.only)
            report['functional'] = rep_f
            ok = ok and ok_f
        elif args.only:
            ok_f, rep_f = run_functional(cfg, only=args.only)
            report['functional'] = rep_f
            ok = ok and ok_f

    if args.stress:
        try:
            assert_run_allowed(cfg, 'stress')
        except Exception as e:
            print(str(e))
            sys.exit(2)
        print('=' * 72)
        print('STRESS mode=%s workers=%s requests=%s' % (
            args.mode or (cfg.get('stress') or {}).get('mode'),
            args.workers or (cfg.get('stress') or {}).get('workers'),
            args.requests or (cfg.get('stress') or {}).get('requests'),
        ))
        rep_s = run_stress(cfg, workers=args.workers, requests=args.requests, mode=args.mode)
        print(json.dumps(rep_s, ensure_ascii=False, indent=2))
        report['stress'] = rep_s
        # 压测：idempotent 允许部分 SUCCESS 重复；auth_noise 预期有 AUTH_FAILED
        if rep_s.get('ok', 0) == 0 and rep_s.get('requests', 0) > 0:
            ok = False

    if args.report:
        with open(args.report, 'w') as f:
            json.dump(report, f, ensure_ascii=False, indent=2)
        print('Report: %s' % args.report)

    sys.exit(0 if ok else 1)


if __name__ == '__main__':
    main()
