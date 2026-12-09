# -*- coding: utf-8 -*-
from __future__ import print_function
import pymysql
from env_config import resolve

def check(label, cfg):
    db = cfg.get('db') or {}
    print('===', label, cfg.get('base_url'), 'db', db.get('host'), db.get('port'), db.get('database'))
    if not db.get('host'):
        print('no db')
        return
    try:
        c = pymysql.connect(
            host=db['host'], port=int(db.get('port') or 3306),
            user=db['user'], password=db.get('password') or '',
            database=db['database'], charset='utf8mb4',
            cursorclass=pymysql.cursors.DictCursor, connect_timeout=8,
        )
    except Exception as e:
        print('connect fail', e)
        return
    cur = c.cursor()
    cur.execute(
        "SELECT user_level_id, user_level_name FROM account_base_user_level "
        "WHERE user_level_id IN (6,7) ORDER BY user_level_id"
    )
    print('levels', cur.fetchall())
    cur.execute(
        "SELECT channel_id, channel_code, channel_name, user_level_id FROM shop_external_channel "
        "WHERE channel_id IN (1001,1003)"
    )
    print('channels', cur.fetchall())
    cur.execute(
        "SELECT access_user_level_id, COUNT(*) AS cnt FROM shop_product_index "
        "WHERE store_id=14 AND product_state_id=1001 "
        "AND (FIND_IN_SET('6', access_user_level_id) OR FIND_IN_SET('7', access_user_level_id)) "
        "GROUP BY access_user_level_id"
    )
    print('onsale by level', cur.fetchall())
    cur.execute(
        "SELECT COUNT(*) AS c FROM shop_product_index "
        "WHERE store_id=14 AND IFNULL(copy_product_id,0)>0 AND FIND_IN_SET('7', access_user_level_id)"
    )
    print('level7 copies', cur.fetchone())
    cur.execute(
        "SELECT COUNT(*) AS c FROM shop_product_index "
        "WHERE store_id=14 AND IFNULL(copy_product_id,0)>0 AND FIND_IN_SET('6', access_user_level_id)"
    )
    print('level6 copies', cur.fetchone())
    c.close()

for env in ('local', 'test'):
    try:
        cfg = resolve('config.local.json', env)
        check(env, cfg)
    except Exception as e:
        print(env, 'resolve fail', e)
