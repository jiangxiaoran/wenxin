# -*- coding: utf-8 -*-
import pymysql
for port in (3307, 3306):
    try:
        c = pymysql.connect(
            host='127.0.0.1', port=port, user='wfwx',
            password='z3hrNypL2spfFn7S@&', database='wfwx', connect_timeout=5,
        )
        cur = c.cursor()
        cur.execute(
            "SELECT COUNT(*) FROM information_schema.tables WHERE table_schema=%s",
            ('wfwx',),
        )
        print('port', port, 'OK tables', cur.fetchone()[0])
        c.close()
    except Exception as e:
        print('port', port, 'FAIL', e)
