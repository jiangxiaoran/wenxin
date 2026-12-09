# -*- coding: utf-8 -*-
from __future__ import print_function
import os
import paramiko

c = paramiko.SSHClient()
c.set_missing_host_key_policy(paramiko.AutoAddPolicy())
c.connect(
    '154.9.226.169', username='root', password=os.environ['OPS_SSH_PASS'],
    timeout=25, allow_agent=False, look_for_keys=False,
)
cmds = [
    'grep -nE "Forward|Gateway|AllowTcp" /etc/ssh/sshd_config /etc/ssh/sshd_config.d/* 2>/dev/null || true',
    r'''python - <<'PY'
path='/etc/ssh/sshd_config'
text=open(path).read().splitlines()
out=[]
seen=False
for line in text:
    if line.strip().startswith('AllowTcpForwarding'):
        out.append('AllowTcpForwarding yes')
        seen=True
    elif line.strip().startswith('GatewayPorts'):
        out.append('GatewayPorts clientspecified')
    elif line.strip().startswith('PermitTunnel'):
        out.append('PermitTunnel yes')
    else:
        out.append(line)
if not seen:
    out.append('AllowTcpForwarding yes')
open(path,'w').write('\n'.join(out)+'\n')
print('updated')
PY''',
    'grep -nE "AllowTcpForwarding|GatewayPorts|PermitTunnel" /etc/ssh/sshd_config',
    'systemctl reload sshd || service sshd reload; echo reload_done',
]
for cmd in cmds:
    print('====', cmd[:80])
    _, o, e = c.exec_command(cmd, timeout=60)
    print(o.read().decode('utf-8', 'replace'))
    err = e.read().decode('utf-8', 'replace')
    if err:
        print(err[:500])
c.close()
