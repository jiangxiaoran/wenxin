# -*- coding: utf-8 -*-
import os
import time
import paramiko

host = "154.9.226.169"
remote = "/home/wwwroot/mall-dev/shop/modules/property/config/bind_outbound.json"
local = r"q:\work\wenxin\code\shop\modules\property\config\bind_outbound.json"
bak = remote + ".bak." + time.strftime("%Y%m%d%H%M%S")

cli = paramiko.SSHClient()
cli.set_missing_host_key_policy(paramiko.AutoAddPolicy())
cli.connect(
    host,
    username="root",
    password=os.environ["OPS_SSH_PASS"],
    timeout=30,
    allow_agent=False,
    look_for_keys=False,
)
stdin, stdout, stderr = cli.exec_command("cp -a %s %s; ls -l %s %s" % (remote, bak, remote, bak))
print(stdout.read().decode("utf-8", "replace"))
print(stderr.read().decode("utf-8", "replace"))
sftp = cli.open_sftp()
sftp.put(local, remote)
sftp.close()
stdin, stdout, stderr = cli.exec_command("python -m json.tool %s | head -35" % remote)
print(stdout.read().decode("utf-8", "replace"))
cli.close()
print("OK deployed", remote)
