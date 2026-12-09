# -*- coding: utf-8 -*-
"""测站同步前门槛：本机上门服务冒烟必须通过。"""
from __future__ import print_function
import subprocess
import sys
from pathlib import Path

ROOT = Path(__file__).resolve().parents[4]


def run_local_smoke():
    php_script = ROOT / "docs/ops/deploy/dev-env/smoke_svc_mvp.php"
    candidates = [
        "php",
        r"C:\php\php.exe",
        "/opt/remi/php56/root/usr/bin/php",
    ]
    php = None
    for c in candidates:
        try:
            r = subprocess.run(
                [c, "-v"],
                stdout=subprocess.PIPE,
                stderr=subprocess.PIPE,
                timeout=15,
            )
            if r.returncode == 0:
                php = c
                break
        except (OSError, subprocess.TimeoutExpired):
            continue
    if php:
        cmd = [php, str(php_script), "--root=" + str(ROOT)]
        print(">>", " ".join(cmd))
        p = subprocess.run(cmd, cwd=str(ROOT))
        if p.returncode == 0:
            return True
        print("PHP smoke failed exit", p.returncode)
    else:
        print(">> php 未在 PATH，改用 Python 库级冒烟（建议本机装 php56 跑 smoke_svc_mvp.php）")
    py_script = ROOT / "docs/ops/deploy/dev-env/smoke_svc_mvp.py"
    if py_script.is_file():
        print(">> fallback", py_script)
        p = subprocess.run(
            [sys.executable, str(py_script)],
            cwd=str(ROOT),
            timeout=180,
        )
        if p.returncode == 0:
            return True
    return False


def require_smoke_or_exit():
    if not run_local_smoke():
        print("==== ABORT: 本地冒烟未通过，禁止同步测站 T ====")
        sys.exit(10)


if __name__ == "__main__":
    if run_local_smoke():
        print("==== LOCAL SMOKE PASS ====")
    else:
        sys.exit(10)