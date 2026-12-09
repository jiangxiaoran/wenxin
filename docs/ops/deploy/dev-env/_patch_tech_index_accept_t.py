# -*- coding: utf-8 -*-
"""测站热补丁：技师「待处理」列表露出确认接单/拒单（正式以 HBuilderX 重发为准）。"""
from pathlib import Path
import time
import paramiko

SECRETS = Path(r"Q:/work/wenxin/code/docs/ops/deploy/dev-env/.secrets.local")
REMOTE = "/home/wwwroot/default/wap/static/js/pages-technician-index.da6b04d4.js"
LOCAL = Path(r"Q:/work/wenxin/code/docs/ops/deploy/dev-env/_tmp_tech_index.js")
MARKER = "/*wx_accept_patch_20261204d*/"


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
    if MARKER in text:
        print("already patched")
        sftp.close()
        ssh.close()
        return

    old_status = (
        'statusLabel:function(t){var n={ACCEPTED:"待上门",IN_SERVICE:"ARRIVED"===t.fulfillment_status?"已到达":"服务中",'
        'PENDING_CONFIRM:"待用户确认",COMPLETED:"已完成",CANCELLED:"已取消"};return n[t.order_status]||t.order_status},'
        'canArrive:function(t){return"ACCEPTED"===t.order_status&&"EN_ROUTE"===t.fulfillment_status},'
    )
    new_status = (
        MARKER
        + 'statusLabel:function(t){if(t&&t.tech_stage_label)return t.tech_stage_label;'
        + 'var f=t&&t.fulfillment_status,m={NOT_STARTED:"待确认接单",WAITING_ARRIVAL:"已接单·待出发",EN_ROUTE:"前往客户途中",'
        + 'ARRIVED:"已到达·待开始",QUOTING:"报价确认中",IN_PROGRESS:"服务中",WAITING_CONFIRM:"待用户确认",COMPLETED:"已完成"};'
        + 'if(f&&m[f])return m[f];var n={ACCEPTED:"待确认接单",IN_SERVICE:"服务中",PENDING_CONFIRM:"待用户确认",'
        + 'COMPLETED:"已完成",CANCELLED:"已取消"};return n[t.order_status]||t.order_status},'
        + 'primaryActions:function(t){if(t&&Array.isArray(t.tech_next_actions)&&t.tech_next_actions.length)'
        + 'return t.tech_next_actions.filter(function(a){return"quote"!==a&&"complete"!==a});'
        + 'var f=t&&t.fulfillment_status||"",o=t&&t.order_status||"";'
        + 'return"ACCEPTED"===o&&("NOT_STARTED"===f||!f)?["accept","reject"]:'
        + '"ACCEPTED"===o&&"WAITING_ARRIVAL"===f?["depart","reject"]:'
        + '("ACCEPTED"===o||"IN_SERVICE"===o)&&"EN_ROUTE"===f?["arrive"]:'
        + '"ARRIVED"===f?["start"]:[]},'
        + 'hasAction:function(t,n){return this.primaryActions(t).indexOf(n)>=0},'
        + 'apiOk:function(t){return!!t&&200===Number(t.status)},'
        + 'canArrive:function(t){return this.hasAction(t,"arrive")},'
        + 'confirmAccept:function(t){var e=this;uni.showModal({title:"确认接单",'
        + 'content:"确认接受「"+(t.service_name_snapshot||"该服务")+"」订单？接单后请按预约时间上门。",'
        + 'confirmText:"确认接单",success:function(n){n.confirm&&e.quick(t,"accept","已接单，请按时出发")}})},'
        + 'confirmReject:function(t){var e=this;uni.showModal({title:"拒单",content:"拒单后订单将退回平台待派，确认拒绝？",'
        + 'confirmText:"确认拒单",confirmColor:"#ec673e",success:function(n){if(n.confirm)'
        + 'e.$post("index.php?ctl=Service_Tech&met=reject&typ=json",{order_id:t.id,reason:"技师拒单"})'
        + '.then(function(n){if(!e.apiOk(n))return void uni.showToast({title:n&&n.msg||"拒单失败",icon:"none"});'
        + 'uni.showToast({title:"已拒单"}),e.reload()}).catch(function(t){uni.showToast({title:t&&t.msg||"拒单失败",icon:"none"})})}})},'
        + 'confirmAct:function(t,n,i,a){var e=this;uni.showModal({title:i||"确认操作",content:a||"确认执行该操作？",'
        + 'confirmText:"确认",success:function(i){i.confirm&&e.quick(t,n)}})},'
    )
    if old_status not in text:
        print("old_status missing")
        raise SystemExit(2)
    text = text.replace(old_status, new_status, 1)
    print("status/helpers patched")

    old_quick = (
        'quick:function(t,n){var e=this;this.$post("index.php?ctl=Service_Tech&met="+n+"&typ=json",{order_id:t.id})'
        '.then((function(){uni.showToast({title:"已更新"}),e.reload()}))'
        '.catch((function(t){uni.showToast({title:t&&t.msg||"操作失败",icon:"none"})}))},'
    )
    new_quick = (
        'quick:function(t,n,i){var e=this;this.$post("index.php?ctl=Service_Tech&met="+n+"&typ=json",{order_id:t.id})'
        '.then((function(a){if(!e.apiOk(a))return void uni.showToast({title:a&&a.msg||"操作失败",icon:"none",duration:3e3});'
        'uni.showToast({title:i||"已更新"}),e.reload()}))'
        '.catch((function(t){uni.showToast({title:t&&t.msg||"操作失败",icon:"none"})}))},'
    )
    if old_quick not in text:
        print("old_quick missing", text[text.find("quick:function") : text.find("quick:function") + 260])
        raise SystemExit(3)
    text = text.replace(old_quick, new_quick, 1)
    print("quick patched")

    # 按钮区：待确认接单→确认接单+拒单；待出发→出发；途中→到达；已到达→开始
    old_btns = (
        '["todo"===t.tab&&t.canArrive(n)?e("v-uni-button",{staticClass:"qbtn",attrs:{size:"mini"},'
        'on:{click:function(e){arguments[0]=e=t.$handleEvent(e),t.quick(n,"arrive")}}},[t._v("到达")]):'
        '"todo"===t.tab?e("v-uni-button",{staticClass:"qbtn",attrs:{size:"mini"},'
        'on:{click:function(e){arguments[0]=e=t.$handleEvent(e),t.goDetail(n.id)}}},[t._v("去处理")]):'
        '"serving"===t.tab&&"ARRIVED"===n.fulfillment_status?e("v-uni-button",{staticClass:"qbtn",attrs:{size:"mini"},'
        'on:{click:function(e){arguments[0]=e=t.$handleEvent(e),t.quick(n,"start")}}},[t._v("开始服务")]):'
        'e("v-uni-button",{staticClass:"qbtn ghost",attrs:{size:"mini"},'
        'on:{click:function(e){arguments[0]=e=t.$handleEvent(e),t.goDetail(n.id)}}},[t._v("详情")])]'
    )
    new_btns = (
        '[t.hasAction(n,"accept")?e("v-uni-button",{staticClass:"qbtn",attrs:{size:"mini"},'
        'on:{click:function(e){arguments[0]=e=t.$handleEvent(e),t.confirmAccept(n)}}},[t._v("确认接单")]):null,'
        't.hasAction(n,"reject")?e("v-uni-button",{staticClass:"qbtn ghost",attrs:{size:"mini"},'
        'on:{click:function(e){arguments[0]=e=t.$handleEvent(e),t.confirmReject(n)}}},[t._v("拒单")]):null,'
        't.hasAction(n,"depart")?e("v-uni-button",{staticClass:"qbtn",attrs:{size:"mini"},'
        'on:{click:function(e){arguments[0]=e=t.$handleEvent(e),t.confirmAct(n,"depart","出发上门","确认出发前往客户地址？")}}},[t._v("出发上门")]):null,'
        't.hasAction(n,"arrive")?e("v-uni-button",{staticClass:"qbtn",attrs:{size:"mini"},'
        'on:{click:function(e){arguments[0]=e=t.$handleEvent(e),t.confirmAct(n,"arrive","确认到达","确认已到达客户地址？")}}},[t._v("确认到达")]):null,'
        't.hasAction(n,"start")?e("v-uni-button",{staticClass:"qbtn",attrs:{size:"mini"},'
        'on:{click:function(e){arguments[0]=e=t.$handleEvent(e),t.confirmAct(n,"start","开始服务","确认开始上门服务？")}}},[t._v("开始服务")]):null,'
        'e("v-uni-button",{staticClass:"qbtn ghost",attrs:{size:"mini"},'
        'on:{click:function(e){arguments[0]=e=t.$handleEvent(e),t.goDetail(n.id)}}},[t._v(t.primaryActions(n).length?"详情":"去处理")])]'
    )
    if old_btns not in text:
        print("old_btns missing")
        raise SystemExit(4)
    text = text.replace(old_btns, new_btns, 1)
    print("buttons patched")

    stamp = time.strftime("%Y%m%d%H%M%S")
    bak = REMOTE + ".bak_" + stamp
    _, o, e = ssh.exec_command("cp -a %s %s && echo ok" % (REMOTE, bak), timeout=20)
    print("backup", bak, o.read().decode().strip(), e.read().decode().strip())
    LOCAL.write_text(text, encoding="utf-8")
    sftp.put(str(LOCAL), REMOTE)
    sftp.close()
    _, o, _ = ssh.exec_command(
        "grep -c confirmAccept %s; grep -c '待确认接单' %s; grep -c wx_accept_patch %s"
        % (REMOTE, REMOTE, REMOTE),
        timeout=20,
    )
    print("verify", o.read().decode().strip())
    ssh.close()
    print("==== TECH INDEX ACCEPT PATCHED ====")


if __name__ == "__main__":
    main()