# -*- coding: utf-8 -*-
from pathlib import Path
import json
import paramiko

SECRETS = Path(r"Q:/work/wenxin/code/docs/ops/deploy/dev-env/.secrets.local")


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
    # 不加载整站 config，只抽方法逻辑用 PHP 复现
    php = r"""<?php
function techStage($os,$fs){
  if($os==='CANCELLED')return 'cancelled';
  if($os==='COMPLETED'||$fs==='COMPLETED')return 'done';
  if($os==='PENDING_CONFIRM'||$fs==='WAITING_CONFIRM')return 'wait_confirm';
  if($fs==='IN_PROGRESS')return 'in_progress';
  if($fs==='QUOTING')return 'quoting';
  if($fs==='ARRIVED')return 'arrived';
  if($fs==='EN_ROUTE')return 'en_route';
  if($fs==='WAITING_ARRIVAL')return 'wait_depart';
  if($os==='ACCEPTED'||$fs==='NOT_STARTED')return 'wait_accept';
  return 'other';
}
function techNext($stage){
  switch($stage){
    case 'wait_accept': return array('accept','reject');
    case 'wait_depart': return array('depart','reject');
    case 'en_route': return array('arrive');
    case 'arrived': return array('start','quote');
    case 'quoting': return array('quote');
    case 'in_progress': return array('complete');
    default: return array();
  }
}
$m=new mysqli('127.0.0.1','%s','%s','%s');
$m->set_charset('utf8mb4');
$r=$m->query('SELECT id,order_status,fulfillment_status FROM svc_order WHERE id IN (10,11)');
while($row=$r->fetch_assoc()){
  $st=techStage($row['order_status'],$row['fulfillment_status']);
  echo $row['id'],'|',$row['order_status'],'|',$row['fulfillment_status'],'|',$st,'|',json_encode(techNext($st)),"\n";
}
// 确认远端文件含 techNextActions
$f=file_get_contents('/home/wwwroot/default/shop/modules/service/services/ServiceOrderService.php');
echo 'has_techNextActions=', (strpos($f,'function techNextActions')!==false?'yes':'no'), "\n";
echo 'has_hasAccepted=', (strpos(file_get_contents('/home/wwwroot/default/shop/controllers/Service/TechCtl.php'),'hasAcceptedAfterAssign')!==false?'yes':'no'), "\n";
""" % (
        sec["TEST_SERVER_MYSQL_USER"],
        sec["TEST_SERVER_MYSQL_PASS"].replace("\\", "\\\\").replace("'", "\\'"),
        sec["TEST_SERVER_MYSQL_DB"],
    )
    ssh = paramiko.SSHClient()
    ssh.set_missing_host_key_policy(paramiko.AutoAddPolicy())
    ssh.connect(
        sec["TEST_SERVER_HOST"],
        username=sec["TEST_SERVER_SSH_USER"],
        password=sec["TEST_SERVER_SSH_PASS"],
        timeout=30,
    )
    sftp = ssh.open_sftp()
    with sftp.file("/tmp/_verify_tech_actions.php", "w") as f:
        f.write(php)
    sftp.close()
    _, o, e = ssh.exec_command("/usr/bin/php56 /tmp/_verify_tech_actions.php", timeout=20)
    print(o.read().decode())
    print(e.read().decode())
    ssh.close()


if __name__ == "__main__":
    main()