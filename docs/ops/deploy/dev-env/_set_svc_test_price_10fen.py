# -*- coding: utf-8 -*-
"""本机：把演示服务「空调安装」改为 0.1 元（10 分）便于支付测试。"""
from __future__ import print_function

import pymysql

DB = dict(
    host="127.0.0.1",
    port=3307,
    user="wfwx",
    password="z3hrNypL2spfFn7S@&",
    database="wfwx",
    charset="utf8mb4",
    cursorclass=pymysql.cursors.DictCursor,
    autocommit=True,
)

FEN = 10  # 0.1 元


def main():
    conn = pymysql.connect(**DB)
    cur = conn.cursor()
    cur.execute(
        "UPDATE `svc_item` SET `base_price`=%s, `updated_at`=NOW() "
        "WHERE `service_code`='SVC_DEMO_AC_INSTALL' AND `deleted_at` IS NULL",
        (FEN,),
    )
    if cur.rowcount == 0:
        cur.execute(
            "UPDATE `svc_item` SET `base_price`=%s, `updated_at`=NOW() "
            "WHERE `service_name`='空调安装' AND `deleted_at` IS NULL LIMIT 1",
            (FEN,),
        )
    cur.execute(
        "SELECT `id`,`service_code`,`service_name`,`base_price`,`status` FROM `svc_item` "
        "WHERE `base_price`=%s AND `deleted_at` IS NULL ORDER BY `updated_at` DESC LIMIT 5",
        (FEN,),
    )
    for row in cur.fetchall():
        print(row)


if __name__ == "__main__":
    main()