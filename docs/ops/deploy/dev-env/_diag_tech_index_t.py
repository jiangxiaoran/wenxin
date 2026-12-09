# -*- coding: utf-8 -*-
from pathlib import Path
import paramiko
import subprocess
import sys

SECRETS = Path(r"Q:/work/wenxin/code/docs/ops/deploy/dev-env/.secrets.local")
REMOTE = "/home/wwwroot/default/wap/static/js/pages-technician-index.da6b04d4.js"
LOCAL = Path(r"Q:/work/wenxin/code/docs/ops/deploy/dev-env/_tmp_tech_index.js")


def load():
    d = {}
    for ln in SECRETS.read_text(encoding="utf-8").splitlines():
        ln = ln.strip()
        if ln and not ln.startswith("#") and "=" in ln:
            k, v = ln.split("=", 1)
            d[k.strip()] = v.strip()
    return d


def main():
    sec = load()
    ssh = paramiko.SSHClient()
    ssh.set_missing_host_key_policy(paramiko.AutoAddPolicy())
    ssh.connect(
        sec["TEST_SERVER_HOST"],
        username=sec["TEST_SERVER_SSH_USER"],
        password=sec["TEST_SERVER_SSH_PASS"],
        timeout=30,
    )
    sftp = ssh.open_sftp()
    sftp.get(REMOTE, str(LOCAL))
    sftp.close()
    _, o, _ = ssh.exec_command(
        "ls -lt /home/wwwroot/default/wap/static/js/pages-technician-index*.js* | head -15",
        timeout=20,
    )
    print("FILES\n", o.read().decode())
    _, o, _ = ssh.exec_command(
        "grep -oE 'pages-technician-index[^\"]+' /home/wwwroot/default/wap/static/js/index.*.js 2>/dev/null | sort | uniq -c | sort -rn | head -20",
        timeout=40,
    )
    print("REFS\n", o.read().decode())
    ssh.close()

    s = LOCAL.read_text(encoding="utf-8")
    print("len", len(s), "marker", "wx_accept_patch" in s)
    print(
        "balance braces",
        s.count("{") - s.count("}"),
        "parens",
        s.count("(") - s.count(")"),
        "brackets",
        s.count("[") - s.count("]"),
    )
    i = s.find("primaryActions:function")
    print("HELPERS", s[i : i + 450])
    i = s.find('t.hasAction(n,"accept")')
    print("BTNS", s[i : i + 700] if i >= 0 else "BTN NOT FOUND")

    # node --check
    try:
        p = subprocess.run(
            ["node", "--check", str(LOCAL)],
            capture_output=True,
            text=True,
            timeout=20,
        )
        print("node --check rc", p.returncode)
        if p.stderr:
            print(p.stderr[:1500])
    except Exception as e:
        print("node check skip", e)


if __name__ == "__main__":
    main()