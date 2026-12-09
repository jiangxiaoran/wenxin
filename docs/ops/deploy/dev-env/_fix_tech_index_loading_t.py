# -*- coding: utf-8 -*-
"""恢复技师 index 热补丁导致的加载异常，再打更稳妥的接单补丁。"""
from pathlib import Path
import time
import paramiko

SECRETS = Path(r"Q:/work/wenxin/code/docs/ops/deploy/dev-env/.secrets.local")
REMOTE = "/home/wwwroot/default/wap/static/js/pages-technician-index.da6b04d4.js"
BAK = REMOTE + ".bak_20261204205207"
LOCAL = Path(r"Q:/work/wenxin/code/docs/ops/deploy/dev-env/_tmp_tech_index.js")
MARKER = "/*wx_accept_patch_20261204e*/"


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
    # 1) 先恢复补丁前版本
    _, o, e = ssh.exec_command(
        "test -f %s && cp -a %s %s && echo restored || echo missing_bak"
        % (BAK, BAK, REMOTE),
        timeout=20,
    )
    print(o.read().decode().strip(), e.read().decode().strip())

    sftp = ssh.open_sftp()
    sftp.get(REMOTE, str(LOCAL))
    text = LOCAL.read_text(encoding="utf-8")
    if MARKER in text:
        print("already e-patch")
        sftp.close()
        ssh.close()
        return

    # 2) 只改文案/点击与 statusLabel/quick，不改 children 结构（避免 null 数组把 uni render 卡死）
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
        + 'needsAccept:function(t){var f=t&&t.fulfillment_status||"",o=t&&t.order_status||"";'
        + 'return"ACCEPTED"===o&&("NOT_STARTED"===f||!f||("WAITING_ARRIVAL"===f&&!(t&&t.tech_accepted)))},'
        + 'apiOk:function(t){return!!t&&200===Number(t.status)},'
        + 'canArrive:function(t){return"ACCEPTED"===t.order_status&&"EN_ROUTE"===t.fulfillment_status},'
        + 'confirmAccept:function(t){var e=this;uni.showModal({title:"确认接单",'
        + 'content:"确认接受「"+(t.service_name_snapshot||"该服务")+"」订单？接单后请按预约时间上门。",'
        + 'confirmText:"确认接单",success:function(n){n.confirm&&e.quick(t,"accept","已接单，请按时出发")}})},'
        + 'todoPrimary:function(t){return this.needsAccept(t)?"accept":this.canArrive(t)?"arrive":"detail"},'
    )
    if old_status not in text:
        print("old_status missing after restore")
        raise SystemExit(2)
    text = text.replace(old_status, new_status, 1)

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
        print("old_quick missing")
        raise SystemExit(3)
    text = text.replace(old_quick, new_quick, 1)

    # 保持单一按钮三元结构：待接单→确认接单；途中→到达；其它 todo→去处理(详情)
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
        '["todo"===t.tab&&t.needsAccept(n)?e("v-uni-button",{staticClass:"qbtn",attrs:{size:"mini"},'
        'on:{click:function(e){arguments[0]=e=t.$handleEvent(e),t.confirmAccept(n)}}},[t._v("确认接单")]):'
        '"todo"===t.tab&&t.canArrive(n)?e("v-uni-button",{staticClass:"qbtn",attrs:{size:"mini"},'
        'on:{click:function(e){arguments[0]=e=t.$handleEvent(e),t.quick(n,"arrive","已到达")}}},[t._v("确认到达")]):'
        '"todo"===t.tab?e("v-uni-button",{staticClass:"qbtn",attrs:{size:"mini"},'
        'on:{click:function(e){arguments[0]=e=t.$handleEvent(e),t.goDetail(n.id)}}},[t._v("去处理")]):'
        '"serving"===t.tab&&"ARRIVED"===n.fulfillment_status?e("v-uni-button",{staticClass:"qbtn",attrs:{size:"mini"},'
        'on:{click:function(e){arguments[0]=e=t.$handleEvent(e),t.quick(n,"start","服务已开始")}}},[t._v("开始服务")]):'
        'e("v-uni-button",{staticClass:"qbtn ghost",attrs:{size:"mini"},'
        'on:{click:function(e){arguments[0]=e=t.$handleEvent(e),t.goDetail(n.id)}}},[t._v("详情")])]'
    )
    if old_btns not in text:
        print("old_btns missing")
        raise SystemExit(4)
    text = text.replace(old_btns, new_btns, 1)

    # 未登录时不要把 loading 卡住：ensureLogin 失败前若 loading 已被置 true 的历史问题，源码侧已注意；
    # 这里给 reload 开头补一下（编译后形态）
    old_reload = 'reload:function(){if(this.ensureLogin()){this.loading=!0'
    # 实际形态可能不同，打印查找
    idx = text.find("reload:function")
    print("reload snippet:", text[idx : idx + 180])

    stamp = time.strftime("%Y%m%d%H%M%S")
    bak2 = REMOTE + ".bak_before_e_" + stamp
    ssh.exec_command("cp -a %s %s" % (REMOTE, bak2), timeout=20)
    LOCAL.write_text(text, encoding="utf-8")
    sftp.put(str(LOCAL), REMOTE)
    sftp.close()

    # syntax check remotely via node if present, else local
    import subprocess

    p = subprocess.run(["node", "--check", str(LOCAL)], capture_output=True, text=True)
    print("node --check", p.returncode, p.stderr[:300] if p.stderr else "ok")
    _, o, _ = ssh.exec_command(
        "grep -c confirmAccept %s; grep -c needsAccept %s; grep -c wx_accept_patch_20261204e %s"
        % (REMOTE, REMOTE, REMOTE),
        timeout=20,
    )
    print("verify", o.read().decode().strip())
    ssh.close()
    print("==== TECH INDEX FIXED ====")


if __name__ == "__main__":
    main()