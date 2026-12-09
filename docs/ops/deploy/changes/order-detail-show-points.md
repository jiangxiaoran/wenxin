# 改动清单：order-detail-show-points

| 项 | 内容 |
|----|------|
| 功能 | 订单详情在价格下展示积分（日常购物 unit_points / 换购 points_fee） |
| 目标站点 | 小程序 `uniapp`；商城用户端 `default`（shop 视图） |
| 日期 | 2026-11-16 |

## 改动文件表

| 路径 | 操作 | 标记 | 可覆盖 | 说明 |
|------|------|------|--------|------|
| `uniapp/pages/order/orderDetail.vue` | 修改 | `TOUCH_EXISTING` | 是 | 商品价下积分；汇总「积分」行；合计逻辑 |
| `shop/views/default/User/Order/detail.php` | 修改 | `TOUCH_EXISTING` | 是 | H5/PC 订单详情同步展示 |
| 本清单 | 新增 | `DO_NOT_DEPLOY` | — | |

## 展示规则

- 换购：`order_item_points_fee`
- 日常购物：`item_unit_points × quantity`（>0 才显示）
- 汇总区在「实付款/总金额」下增加「积分」行
