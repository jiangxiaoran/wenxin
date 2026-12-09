# -*- coding: utf-8 -*-
"""测站：给已部署的 pages-technician-order.e8f871bd.js 打上 image.php?path= 规范化补丁。"""
from pathlib import Path
import time
import paramiko

SECRETS = Path(r"Q:/work/wenxin/code/docs/ops/deploy/dev-env/.secrets.local")
REMOTE = "/home/wwwroot/default/wap/static/js/pages-technician-order.e8f871bd.js"
LOCAL = Path(r"Q:/work/wenxin/code/docs/ops/deploy/dev-env/_tmp_tech_order.js")

# 与线上包一致（从 e8f871bd 抽出）
OLD = (
    'fixImgUrl:function(t){if(!t)return"";var e=String(t);'
    'if(e.indexOf("&quot;")>=0&&(e=e.replace(/&quot;/g,\'"\').replace(/&amp;/g,"&")),'
    '"["===e.charAt(0))try{var i=JSON.parse(e);Array.isArray(i)&&i[0]&&(e=String(i[0]))}catch(a){}'
    'var n=e.match(/https?:\\/\\/[^\\s"\'<>\\]]+/);'
    'return n?n[0]:0===e.indexOf("/")&&this.baseUrl?this.baseUrl+e:'
    'e.indexOf("image.php")>=0&&this.baseUrl&&0!==e.indexOf("http")?'
    'this.baseUrl.replace(/\\/$/,"")+("/"===e.charAt(0)?e:"/"+e):e}'
)

# 注意：下面是写入 JS 文件的字面内容
NEW = r'''fixImgUrl:function(t){if(!t)return"";var e=String(t);if(e.indexOf("&quot;")>=0&&(e=e.replace(/&quot;/g,'"').replace(/&amp;/g,"&"));if(e.indexOf("\\")>=0&&(e=e.replace(/\\\//g,"/").replace(/\\/g,""));if("["===e.charAt(0))try{var i=JSON.parse(e);Array.isArray(i)&&i[0]&&(e=String(i[0]))}catch(a){}var n=e.match(/https?:\/\/[^\s"'<>\]]+/);n&&(e=n[0]);e=e.replace(/^(https?:\/\/[^/]+)\/image\.php\/(.+)$/i,function(m,h,p){return h+"/image.php?path="+p}).replace(/^\/image\.php\/(.+)$/i,function(m,p){return "/image.php?path="+p});return 0===e.indexOf("http")?e:0===e.indexOf("/")&&this.baseUrl?this.baseUrl.replace(/\/$/,"")+e:e.indexOf("image.php")>=0&&this.baseUrl?this.baseUrl.replace(/\/$/,"")+"/"+e.replace(/^\//,""):e}'''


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
    text = LOCAL.read_text(encoding="utf-8")
    if "image.php?path=" in text and 'replace(/^(https?' in text:
        print("already patched")
        sftp.close()
        ssh.close()
        return
    if OLD not in text:
        i = text.find("fixImgUrl:function")
        print("OLD not found; snippet:")
        print(repr(text[i : i + 480]))
        raise SystemExit(2)
    patched = text.replace(OLD, NEW, 1)
    stamp = time.strftime("%Y%m%d%H%M%S")
    bak = REMOTE + ".bak_" + stamp
    _, o, e = ssh.exec_command("cp -a %s %s && echo ok" % (REMOTE, bak), timeout=20)
    print("backup", bak, o.read().decode(), e.read().decode())
    LOCAL.write_text(patched, encoding="utf-8")
    sftp.put(str(LOCAL), REMOTE)
    sftp.close()
    _, o, _ = ssh.exec_command(
        "grep -o 'image.php?path=' %s | wc -l; grep -c fixImgUrl %s" % (REMOTE, REMOTE),
        timeout=20,
    )
    print("verify counts:", o.read().decode().strip())
    ssh.close()
    print("==== WAP fixImgUrl PATCHED ====")


if __name__ == "__main__":
    main()