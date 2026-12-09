# -*- coding: utf-8 -*-
"""生成：单站新主体上线 — 外部资源配合检查表（Word）。"""
from __future__ import print_function

from pathlib import Path

from docx import Document
from docx.enum.text import WD_ALIGN_PARAGRAPH
from docx.shared import Cm, Pt
OUT = Path(__file__).resolve().parent / "单站新主体上线-外部资源配合检查表.docx"

# (类别, 外部资源/事项, 说明与配合要点)
ROWS = [
    ("主体资质", "企业营业执照", "新运营主体执照；经营范围与线上售卖/小程序类目一致。"),
    ("主体资质", "对公银行账户", "微信支付进件、部分云厂商与短信实名核验。"),
    ("主体资质", "法定代表人身份证", "备案、支付、小程序管理员核验。"),
    ("主体资质", "管理员身份证与手机", "备案负责人、微信/支付宝管理员扫码与验证。"),
    ("主体资质", "公章 / 法人授权书", "域名过户、ICP、支付及合同签署（按服务商要求）。"),
    ("主体资质", "行业许可证（按类目）", "食品、医疗器械等类目按监管要求；与小程序类目匹配。"),
    ("域名", "主域名注册与实名", "建议同时注册 www 所用主域；注册商账号由新主体持有。"),
    ("域名", "DNS 解析托管", "A/CNAME 指向云资源；记录备案前后变更。"),
    ("域名", "备案用域名持有者信息", "与备案主体一致，避免过户未完成即提交备案。"),
    ("备案合规", "ICP 备案（境内服务器）", "云厂商备案服务；资料：执照、负责人、核验照、接入 IP。"),
    ("备案合规", "公安联网备案", "ICP 通过后按属地完成（云厂商通常有入口）。"),
    ("备案合规", "网站备案号展示", "首页页脚公示备案号（与备案系统一致）。"),
    ("云资源", "云厂商主账号 / 子账号", "RAM 最小权限；运维、财务、只读角色分离。"),
    ("云资源", "ECS（或等价计算）", "单站 Web + PHP；规格按预估流量；建议独立数据盘。"),
    ("云资源", "MySQL（RDS 或自建）", "单库实例；应用账号与备份账号分离；不对公网开放。"),
    ("云资源", "Redis", "缓存与会话相关；设密码；不对公网开放。"),
    ("云资源", "安全组 / 防火墙", "公网仅 80/443 + 受控 SSH；数据库与 Redis 仅内网。"),
    ("云资源", "弹性公网 IP 或负载均衡", "对外 HTTPS 入口；与备案接入 IP 一致。"),
    ("云资源", "对象存储 OSS/COS（若采用）", "Bucket、地域、子账号 AK/SK、跨域与 CDN 回源。"),
    ("云资源", "CDN（建议）", "静态与图片加速；HTTPS 证书；回源配置。"),
    ("云资源", "WAF（可选）", "公网 Web 防护；支付回调路径需放行规则核对。"),
    ("云资源", "异地备份存储", "备份文件上传桶或另一区域存储；保留周期与权限。"),
    ("证书", "HTTPS 证书", "覆盖主站域名（及后台子域若单独使用）；自动续期与到期告警。"),
    ("证书", "证书与域名一致性", "小程序、支付回调、H5 均依赖有效 HTTPS。"),
    ("微信", "微信小程序注册（企业）", "微信公众平台；企业认证；AppID/AppSecret。"),
    ("微信", "小程序服务类目与资质", "与营业执照范围一致；特殊类目上传许可证。"),
    ("微信", "小程序服务器域名白名单", "request/upload/download/web-view 合法域名（HTTPS）。"),
    ("微信", "小程序隐私保护指引", "用户隐私协议链接；收集信息类型在后台声明。"),
    ("微信", "微信支付商户号", "同主体进件或服务商子商户；结算账户、场景资料。"),
    ("微信", "微信支付产品与密钥", "JSAPI（小程序）等；API 密钥；退款用商户证书。"),
    ("微信", "微信支付回调与授权配置", "商户平台配置支付目录、回调 URL（与正式域名一致）。"),
    ("微信", "微信开放平台（可选）", "App 微信登录、多应用统一 openid 时注册并绑定小程序。"),
    ("微信", "微信公众号（可选）", "服务号/订阅号；网页授权域名、JS 安全域名（若做 H5 授权）。"),
    ("支付宝", "支付宝开放平台应用（按需）", "若开通支付宝收款：应用创建、签约、密钥对。"),
    ("支付宝", "支付宝异步/同步回调域名", "HTTPS 正式域；与进件填写一致。"),
    ("短信", "短信服务商账号", "阿里云/腾讯云等；企业实名。"),
    ("短信", "短信签名", "一般为公司名或商标；运营商审核。"),
    ("短信", "短信模板", "验证码、通知类模板审核；内容与发送场景一致。"),
    ("短信", "短信余额 / 套餐", "上线前充值；设置余额告警。"),
    ("邮件", "企业邮箱或 SMTP 服务", "发信域名；QQ/163 授权码或企业邮 SMTP。"),
    ("邮件", "发信域 SPF/DKIM（建议）", "降低进垃圾箱概率；按邮服商指引配置 DNS。"),
    ("地图", "高德开放平台 Key（按需）", "小程序/App 定位、地图；绑定包名与签名。"),
    ("物流", "快递鸟（或同类）账号（按需）", "实物发货时：用户 ID、API Key、套餐。"),
    ("支付扩展", "银联/通联等（按需）", "若业务选用对应收单：商户号、证书、SFTP 等按银行要求。"),
    ("监控告警", "运维告警接收通道", "企业微信/钉钉/飞书 webhook 或邮件；On-call 手机号。"),
    ("监控告警", "第三方拨测 / 证书监控（建议）", "可用性与证书到期提醒（云监控或 SaaS）。"),
    ("法务展示", "用户协议与隐私政策 URL", "可托管在正式域 H5 页；小程序审核与备案常需。"),
]

CHECK_COLS = ["序号", "类别", "外部资源/事项", "说明与配合要点", "负责方", "计划完成日", "状态"]


def set_cell_font(cell, size=9):
    for p in cell.paragraphs:
        for run in p.runs:
            run.font.size = Pt(size)
            run.font.name = "宋体"


def main():
    doc = Document()
    section = doc.sections[0]
    section.top_margin = Cm(2)
    section.bottom_margin = Cm(2)
    section.left_margin = Cm(2)
    section.right_margin = Cm(2)

    title = doc.add_paragraph()
    title.alignment = WD_ALIGN_PARAGRAPH.CENTER
    run = title.add_run("单站新主体上线 — 外部资源配合检查表")
    run.bold = True
    run.font.size = Pt(16)
    run.font.name = "黑体"

    sub = doc.add_paragraph()
    sub.alignment = WD_ALIGN_PARAGRAPH.CENTER
    r2 = sub.add_run(
        "适用范围：独立公司、单站部署｜仅列需外部协调的资源与资质，不含商城内部功能模块\n"
        "填写说明：「状态」建议用：未开始 / 进行中 / 已完成 / 不适用"
    )
    r2.font.size = Pt(10)

    meta = doc.add_paragraph()
    meta.add_run("项目名称：________________    运营主体：________________    计划上线日：________________")

    table = doc.add_table(rows=1, cols=len(CHECK_COLS))
    table.style = "Table Grid"
    hdr = table.rows[0].cells
    for i, col in enumerate(CHECK_COLS):
        hdr[i].text = col
        for p in hdr[i].paragraphs:
            for run in p.runs:
                run.bold = True
                run.font.size = Pt(9)

    for idx, (cat, item, note) in enumerate(ROWS, 1):
        row = table.add_row().cells
        row[0].text = str(idx)
        row[1].text = cat
        row[2].text = item
        row[3].text = note
        row[4].text = ""
        row[5].text = ""
        row[6].text = ""
        for c in row:
            set_cell_font(c)

    doc.add_paragraph()
    sign = doc.add_paragraph(
        "签收：业务负责人 __________  技术负责人 __________  运维/外包 __________  日期 __________"
    )
    sign.runs[0].font.size = Pt(10)

    doc.save(str(OUT))
    print(str(OUT))


if __name__ == "__main__":
    main()