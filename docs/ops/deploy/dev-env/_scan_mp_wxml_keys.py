# -*- coding: utf-8 -*-
import glob
import os
import re

root = os.path.join(os.path.dirname(__file__), "../../../uniapp/unpackage/dist/build/mp-weixin")
root = os.path.normpath(root)
bad_subs = ("'a'+", "'p'+", "'ts'+", "'cs'+", "'svc-'+")
for path in glob.glob(os.path.join(root, "**", "*.wxml"), recursive=True):
    text = open(path, encoding="utf-8", errors="ignore").read()
    hits = [s for s in bad_subs if s in text]
    if hits:
        print(path.replace(root, ""), hits)