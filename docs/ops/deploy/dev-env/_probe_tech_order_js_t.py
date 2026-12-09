# -*- coding: utf-8 -*-
from pathlib import Path
import paramiko

SECRETS = Path(r"Q:/work/wenxin/code/docs/ops/deploy/dev-env/.secrets.local")
REMOTE = "/home/wwwroot/default/wap/static/js/pages-technician-order.e8f871bd.js"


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
    cmds = [
        "ls -la /home/wwwroot/default/wap/static/js/pages-technician-order*.js",
        "wc -c %s" % REMOTE,
        "grep -o 'fixImgUrl\\|proof_images_list\\|image.php\\|uploadProof\\|proofList' %s | sort | uniq -c" % REMOTE,
        # extract a window around proof_images / image.php if any
        "python - <<'PY'\n"
        "import re\n"
        "p=%r\n"
        "s=open(p).read()\n"
        "print('len',len(s))\n"
        "for key in ['fixImgUrl','proof_images_list','image.php','proofList','previewImage']:\n"
        " print(key, s.find(key))\n"
        "for m in re.finditer(r'.{0,60}proof_images.{0,80}', s):\n"
        " print('CTX', m.group(0)[:140]); break\n"
        "for m in re.finditer(r'.{0,40}image\\.php.{0,60}', s):\n"
        " print('IMG', m.group(0)[:120]); break\n"
        "PY" % REMOTE,
    ]
    for c in cmds:
        print("====")
        _, o, e = ssh.exec_command(c, timeout=60)
        print(o.read().decode("utf-8", "ignore")[:3000])
        err = e.read().decode("utf-8", "ignore")
        if err.strip():
            print("[err]", err[:500])
    ssh.close()


if __name__ == "__main__":
    main()