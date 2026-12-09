# -*- coding: utf-8 -*-
"""本地压力 / 并发：幂等、签名、混合读写。"""
from __future__ import print_function
import json
import sys
import threading
import time
import uuid

from client import PropertyApiClient
from points_util import payment_period_kwargs


def _uid(prefix):
    return '%s_%s' % (prefix, uuid.uuid4().hex[:10])


class _Counter(object):
    def __init__(self):
        self.lock = threading.Lock()
        self.ok = 0
        self.fail = 0
        self.auth_fail = 0
        self.conflict = 0
        self.latencies = []
        self.codes = {}

    def add(self, r):
        with self.lock:
            self.latencies.append(r.get('latency_ms') or 0)
            c = r.get('code') or ('HTTP_%s' % r.get('http'))
            self.codes[c] = self.codes.get(c, 0) + 1
            if r.get('ok'):
                self.ok += 1
            elif c == 'AUTH_FAILED':
                self.auth_fail += 1
                self.fail += 1
            elif c == 'EVENT_ID_CONFLICT':
                self.conflict += 1
                self.fail += 1
            else:
                self.fail += 1


def _percentile(sorted_vals, p):
    if not sorted_vals:
        return 0
    k = int(round((len(sorted_vals) - 1) * p / 100.0))
    return sorted_vals[max(0, min(k, len(sorted_vals) - 1))]


def _make_client(cfg):
    return PropertyApiClient(
        cfg['base_url'], cfg['client_id'], cfg['key_id'], cfg['secret'],
        timeout=int(cfg.get('timeout_sec', 30)),
    )


def _payment_once(client, cfg, eid=None, oid=None, amount=None):
    eid = eid or _uid('evt_s')
    oid = oid or _uid('PAY_S')
    amount = amount or cfg.get('amount', '1.00')
    return client.payment_event(
        cfg['tenant_id'], cfg['community_mapped'], cfg['member_linked'],
        eid, oid, amount=amount, **payment_period_kwargs(cfg),
    )


def run_stress(cfg, workers=None, requests=None, mode=None, on_progress=None):
    st = cfg.get('stress') or {}
    workers = int(workers if workers is not None else st.get('workers', 10))
    total = int(requests if requests is not None else st.get('requests', 100))
    mode = mode or st.get('mode', 'mixed')

    counter = _Counter()
    q_lock = threading.Lock()
    remaining = [total]
    done_count = [0]
    if on_progress:
        on_progress({'type': 'stress_start', 'workers': workers, 'requests': total, 'mode': mode})

    # 幂等专用：固定少量 event_id 被多 worker 抢
    fixed_events = [(_uid('evt_idem'), _uid('PAY_IDEM')) for _ in range(max(1, workers // 2))]
    # 同订单不同 event：并发只应落一笔 GRANTED
    shared_order_id = _uid('PAY_ORD')
    order_events_lock = threading.Lock()
    order_event_ids = []

    def worker():
        c = _make_client(cfg)
        while True:
            with q_lock:
                if remaining[0] <= 0:
                    return
                remaining[0] -= 1
                n = remaining[0]
            try:
                if mode == 'idempotent':
                    eid, oid = fixed_events[n % len(fixed_events)]
                    r = _payment_once(c, cfg, eid=eid, oid=oid, amount='1.00')
                elif mode == 'order_idempotent':
                    eid = _uid('evt_ord')
                    with order_events_lock:
                        order_event_ids.append(eid)
                    r = _payment_once(c, cfg, eid=eid, oid=shared_order_id, amount='1.00')
                elif mode == 'grant':
                    r = _payment_once(c, cfg, amount='1.00')
                elif mode == 'auth_noise':
                    # 10% 坏签名，其余正常
                    if n % 10 == 0:
                        r = c.call(
                            'POST', '/open-api/property/v1/payments/events',
                            {
                                'property_tenant_id': cfg['tenant_id'],
                                'property_community_id': cfg['community_mapped'],
                                'property_member_id': cfg['member_linked'],
                                'event_id': _uid('evt_bad'),
                                'event_type': 'PAYMENT_SUCCEEDED',
                                'occurred_at': '2026-10-21T08:10:00Z',
                                'payment': {
                                    'property_order_id': _uid('PAY_BAD'),
                                    'payment_type': 'ONLINE',
                                    'business_type': 'PROPERTY_FEE',
                                    'payment_status': 'SUCCEEDED',
                                    'amount': '1.00',
                                    'currency': 'CNY',
                                    'paid_at': '2026-10-21T08:09:30Z',
                                },
                            },
                            force_sig='00' * 32,
                        )
                    else:
                        r = _payment_once(c, cfg, amount='1.00')
                else:
                    # mixed: grant + query + health
                    m = n % 5
                    if m == 0:
                        r = c.call('GET', '/open-api/property/v1/health')
                    elif m == 1:
                        r = c.call(
                            'GET',
                            '/open-api/property/v1/members/%s/link-status?property_tenant_id=%s' % (
                                cfg['member_linked'], cfg['tenant_id']),
                        )
                    else:
                        r = _payment_once(c, cfg, amount='1.00')
                counter.add(r)
            except Exception as e:
                counter.add({'ok': False, 'code': 'CLIENT_ERR', 'http': 0, 'latency_ms': 0, 'message': str(e)})
            with q_lock:
                done_count[0] += 1
                cur = done_count[0]
            if on_progress and (cur % max(1, total // 20) == 0 or cur == total):
                on_progress({
                    'type': 'stress_tick',
                    'done': cur,
                    'total': total,
                    'ok': counter.ok,
                    'fail': counter.fail,
                    'codes': dict(counter.codes),
                })

    threads = [threading.Thread(target=worker) for _ in range(workers)]
    t0 = time.time()
    for t in threads:
        t.start()
    for t in threads:
        t.join()
    elapsed = time.time() - t0
    lats = sorted(counter.latencies)
    report = {
        'mode': mode,
        'workers': workers,
        'requests': total,
        'elapsed_sec': round(elapsed, 3),
        'rps': round(total / elapsed, 2) if elapsed > 0 else 0,
        'ok': counter.ok,
        'fail': counter.fail,
        'auth_fail': counter.auth_fail,
        'conflict': counter.conflict,
        'latency_ms': {
            'p50': _percentile(lats, 50),
            'p95': _percentile(lats, 95),
            'p99': _percentile(lats, 99),
            'max': lats[-1] if lats else 0,
        },
        'codes': counter.codes,
    }
    if mode == 'order_idempotent':
        report['shared_order_id'] = shared_order_id
        report['distinct_event_ids'] = len(set(order_event_ids))
        try:
            import dbutil
            if dbutil.available(cfg):
                n_grant = dbutil.count_granted_for_order(cfg, shared_order_id)
                report['db_granted_rows'] = n_grant
                report['order_idempotent_ok'] = (n_grant == 1)
        except Exception as e:
            report['db_granted_rows'] = None
            report['order_idempotent_ok'] = None
            report['db_check_error'] = str(e)
    if on_progress:
        on_progress({'type': 'stress_done', 'report': report})
    return report


if __name__ == '__main__':
    cfg_path = sys.argv[1] if len(sys.argv) > 1 else 'config.json'
    with open(cfg_path, 'rb') as f:
        raw = f.read()
    if raw[:3] == b'\xef\xbb\xbf':
        raw = raw[3:]
    cfg = json.loads(raw.decode('utf-8') if not isinstance(raw, type(u'')) else raw)
    mode = sys.argv[2] if len(sys.argv) > 2 else None
    report = run_stress(cfg, mode=mode)
    print(json.dumps(report, ensure_ascii=False, indent=2))
