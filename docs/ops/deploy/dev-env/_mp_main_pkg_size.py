# -*- coding: utf-8 -*-
"""估算微信小程序主包体积（KB）：app.json 主包页面 + common + static + components + 根文件。"""
from __future__ import print_function
import json
import os

ROOT = os.path.normpath(
    os.path.join(os.path.dirname(__file__), "../../../../uniapp/unpackage/dist/build/mp-weixin")
)


def dir_size(path):
    total = 0
    for dp, _, files in os.walk(path):
        for f in files:
            total += os.path.getsize(os.path.join(dp, f))
    return total


def main():
    app = json.load(open(os.path.join(ROOT, "app.json"), encoding="utf-8"))
    sub_roots = {p["root"].replace("\\", "/") for p in app.get("subPackages", [])}
    main_pages = app.get("pages", [])
    # 主包 pages 目录下的顶层目录
    main_dirs = set()
    for p in main_pages:
        parts = p.split("/")
        if len(parts) >= 2:
            main_dirs.add("pages/" + parts[1])

    total = 0
    parts = []
    for name in ["common", "static", "components", "app.js", "app.wxss", "app.json"]:
        p = os.path.join(ROOT, name)
        if os.path.exists(p):
            sz = dir_size(p) if os.path.isdir(p) else os.path.getsize(p)
            parts.append((name, sz))
            total += sz

    pages_root = os.path.join(ROOT, "pages")
    for d in os.listdir(pages_root):
        rel = "pages/" + d
        if rel in sub_roots:
            continue
        p = os.path.join(pages_root, d)
        if os.path.isdir(p):
            sz = dir_size(p)
            parts.append((rel, sz))
            total += sz

    parts.sort(key=lambda x: -x[1])
    print("Main package estimate: %.1f KB (limit 2048)" % (total / 1024.0))
    for n, sz in parts[:15]:
        print("  %s: %.1f KB" % (n, sz / 1024.0))
    print("Subpackages:")
    for sp in sorted(sub_roots):
        p = os.path.join(ROOT, sp)
        if os.path.isdir(p):
            print("  %s: %.1f KB" % (sp, dir_size(p) / 1024.0))


if __name__ == "__main__":
    main()