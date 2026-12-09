# -*- coding: utf-8 -*-
"""物业侧 Open API 模拟客户端（HMAC-SHA256，契约 V1.x）。"""
from __future__ import print_function
import hashlib
import hmac
import json
import sys
import time
import uuid

try:
    import urllib2 as urlreq
    from urllib2 import HTTPError, URLError
except ImportError:
    import urllib.request as urlreq
    from urllib.error import HTTPError, URLError

_PY3 = sys.version_info[0] >= 3
if not _PY3:
    unicode  # noqa: F821 — py2 builtin


class PropertyApiClient(object):
    def __init__(self, base_url, client_id, key_id, secret, timeout=30):
        self.base_url = base_url.rstrip('/')
        self.client_id = client_id
        self.key_id = key_id
        if _PY3:
            self.secret = secret.encode('utf-8') if isinstance(secret, str) else secret
        else:
            if isinstance(secret, unicode):  # noqa: F821
                self.secret = secret.encode('utf-8')
            else:
                self.secret = secret
        self.timeout = timeout
        self.last_nonce = None
        self.last_ts = None
        self.last_req_id = None
        self.last_exchange = None
        self.exchanges = []
        self._case_tag = None

    def begin_case(self, case_id):
        """用例开始：清空本用例调用轨迹。"""
        self._case_tag = case_id
        self.exchanges = []
        self.last_exchange = None

    def drain_exchanges(self):
        items = list(self.exchanges)
        self.exchanges = []
        return items

    def _to_bytes(self, s):
        if s is None:
            return b'' if _PY3 else b''
        if _PY3:
            return s.encode('utf-8') if isinstance(s, str) else s
        if isinstance(s, unicode):  # noqa: F821
            return s.encode('utf-8')
        return s

    def _body_bytes(self, obj):
        if obj is None:
            return b''
        s = json.dumps(obj, ensure_ascii=False, separators=(',', ':'))
        return self._to_bytes(s)

    def call(self, method, path, obj=None, headers_extra=None,
             force_sig=None, force_ts=None, force_nonce=None, reuse_nonce=False,
             auth=True, force_key_id=None):
        """返回 dict: http, code, message, data, raw, latency_ms, ok, request_id."""
        body_bytes = self._body_bytes(obj)
        ts = force_ts if force_ts is not None else str(int(time.time() * 1000))
        if reuse_nonce and self.last_nonce:
            nonce = self.last_nonce
        else:
            nonce = force_nonce if force_nonce is not None else uuid.uuid4().hex
        req_id = 'sim_' + uuid.uuid4().hex[:16]
        self.last_nonce = nonce
        self.last_ts = ts
        self.last_req_id = req_id

        key_id = force_key_id if force_key_id is not None else self.key_id
        sign_path = path.split('?', 1)[0]
        body_hash = hashlib.sha256(body_bytes).hexdigest()
        canonical = '\n'.join([method.upper(), sign_path, str(ts), nonce, req_id, body_hash])
        if force_sig is not None:
            sig = force_sig
        else:
            msg = canonical.encode('utf-8') if _PY3 else canonical
            sig = hmac.new(self.secret, msg, hashlib.sha256).hexdigest()

        headers = {
            'Content-Type': 'application/json',
        }
        if auth:
            headers.update({
                'X-Client-Id': self.client_id,
                'X-Timestamp': str(ts),
                'X-Nonce': nonce,
                'X-Request-Id': req_id,
                'X-Key-Id': key_id,
                'X-Signature': sig,
            })
        if headers_extra:
            headers.update(headers_extra)

        url = self.base_url + path
        data = None if method.upper() == 'GET' else body_bytes
        req = urlreq.Request(url, data=data, headers=headers)
        if _PY3:
            req.method = method.upper()
        else:
            req.get_method = lambda: method.upper()

        t0 = time.time()
        http = 0
        raw = ''
        try:
            resp = urlreq.urlopen(req, timeout=self.timeout)
            http = resp.getcode()
            raw = resp.read()
        except HTTPError as e:
            http = getattr(e, 'code', 0) or 0
            try:
                raw = e.read()
            except Exception:
                raw = str(e)
        except URLError as e:
            http = 0
            raw = 'URLError:' + str(getattr(e, 'reason', e))
        except Exception as e:
            http = 0
            raw = 'ERR:' + str(e)

        latency = int((time.time() - t0) * 1000)
        if not isinstance(raw, type(u'' if not _PY3 else str)):
            try:
                raw = raw.decode('utf-8', 'replace')
            except Exception:
                raw = repr(raw)

        biz_code = None
        message = None
        data_out = None
        try:
            j = json.loads(raw) if raw and raw[:1] in ('{', '[') else None
            if isinstance(j, dict):
                biz_code = j.get('code')
                message = j.get('message')
                data_out = j.get('data')
        except Exception:
            pass

        body_preview = None
        if obj is not None:
            try:
                body_preview = json.loads(json.dumps(obj, ensure_ascii=False))
            except Exception:
                body_preview = obj

        property_side = {
            'method': method.upper(),
            'url': url,
            'path': path,
            'headers': {
                'X-Client-Id': self.client_id,
                'X-Key-Id': self.key_id,
                'X-Timestamp': str(ts),
                'X-Nonce': nonce,
                'X-Request-Id': req_id,
                'X-Signature': (sig[:12] + '…') if sig and len(sig) > 12 else sig,
            },
            'body': body_preview,
            'body_sha256': body_hash,
        }
        mall_side = {
            'http': http,
            'code': biz_code,
            'message': message,
            'data': data_out,
            'raw': (raw or '')[:4000],
            'latency_ms': latency,
            'ok': http in (200, 202) and biz_code in ('SUCCESS', 'ACCEPTED'),
        }
        # 商城侧关注字段快捷摘录
        focus = {}
        if isinstance(data_out, dict):
            for k in (
                'event_id', 'event_status', 'reward_status', 'points_granted',
                'mall_points_balance', 'property_order_id', 'reason',
                'link_status', 'mall_user_id', 'mapping_status', 'items',
                'refund_allowed', 'points_sufficient', 'required_deduct_points',
                'current_available_points', 'points_shortage',
                'need_member_compensation',
            ):
                if k in data_out:
                    focus[k] = data_out[k]
        mall_side['focus'] = focus

        result = {
            'http': http,
            'code': biz_code,
            'message': message,
            'data': data_out,
            'raw': (raw or '')[:2000],
            'latency_ms': latency,
            'ok': mall_side['ok'],
            'request_id': req_id,
            'path': path,
            'method': method.upper(),
            'property_side': property_side,
            'mall_side': mall_side,
        }
        exchange = {
            'case_id': self._case_tag,
            'at': int(time.time() * 1000),
            'property': property_side,
            'mall': mall_side,
        }
        self.last_exchange = exchange
        self.exchanges.append(exchange)
        return result

    def payment_event(self, tenant, community, member, event_id, order_id,
                      amount='30.00', event_type='PAYMENT_SUCCEEDED', **kw):
        """
        缴费事件。V1.2 可选 kw：
          fee_item_code, period_start, period_end, billing_months
        """
        payment = {
            'property_order_id': order_id,
            'payment_type': kw.get('payment_type', 'ONLINE'),
            'business_type': 'PROPERTY_FEE',
            'payment_status': kw.get(
                'payment_status',
                'SUCCEEDED' if event_type == 'PAYMENT_SUCCEEDED' else 'REVERSED',
            ),
            'amount': amount,
            'currency': 'CNY',
        }
        # 契约 V1.2：费项 + 应收起止 / 月数
        if kw.get('fee_item_code') is not None:
            payment['fee_item_code'] = kw.get('fee_item_code')
        if kw.get('period_start') is not None:
            payment['period_start'] = kw.get('period_start')
        if kw.get('period_end') is not None:
            payment['period_end'] = kw.get('period_end')
        if kw.get('billing_months') is not None:
            payment['billing_months'] = int(kw.get('billing_months'))
        if event_type == 'PAYMENT_SUCCEEDED':
            payment['paid_at'] = kw.get('paid_at', '2026-10-21T08:09:30Z')
        else:
            payment['reversal_of_order_id'] = kw.get('reversal_of_order_id', order_id)
        body = {
            'property_tenant_id': tenant,
            'property_community_id': community,
            'property_member_id': member,
            'event_id': event_id,
            'event_type': event_type,
            'occurred_at': kw.get('occurred_at', '2026-10-21T08:10:00Z'),
            'payment': payment,
            'metadata': {
                'source_system': 'property-simulator',
                'source_version': '1.2',
            },
        }
        if 'points' in kw:
            body['points'] = kw['points']
        return self.call('POST', '/open-api/property/v1/payments/events', body)

    def refund_check(self, tenant, member, order_id, original_payment_amount, refund_amount):
        """退款前置积分校验 V1.2：POST /refunds/check（金额单位：元）"""
        body = {
            'property_tenant_id': tenant,
            'property_member_id': member,
            'property_order_id': order_id,
            'original_payment_amount': original_payment_amount,
            'refund_amount': refund_amount,
        }
        return self.call('POST', '/open-api/property/v1/refunds/check', body)
