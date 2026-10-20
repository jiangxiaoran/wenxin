# 07 后台管理权限

## 1. 后台模块

入口 `administrator.php`，应用 `shop_admin`。

已读到的与本次相关模块：

| 模块 | 路径 | 作用 |
|---|---|---|
| 登录与角色门槛 | `shop_admin/controllers/AdminController.php` | `Zero_Perm::checkLogin()`，再按角色放行 |
| 权限组 | `shop_admin/controllers/Rights/GroupCtl.php`、`models/Rights/GroupModel.php` | 表 `admin_rights_group` |
| 权限点 | 表 `admin_rights_base` | `rights_id` 树 |
| 菜单 | `admin_base_menu`、`admin_seller_menu` | `menu_url_mdu/ctl/met` 对应权限 |
| 外部渠道 | `shop_admin/controllers/Base/OuterCtl.php` | 渠道 CRUD、渠道用户、渠道订单、积分流水 |
| 积分调整页 | `shop_admin/modules/pay/controllers/User/ResourceCtl.php` | `setPoints()` 仅渲染页面 |
| 操作日志页 | `shop_admin/controllers/Log/ActionCtl.php` | 表 `admin_log_action` |
| 分站权限 | `shop/modules/subsite` 的 `Subsite_RightsGroupModel` | 分站一套权限组 |
| 店铺员工 | `Store_EmployeeRightsGroupModel` | 店铺员工权限 |

`seller.php` 包含不存在的 `admin.php`。商家端是否另有部署入口，待核实。

## 2. 角色模型

`AdminController` 约 45 行：用户必须满足其一，否则不能进后台：

- `user_is_admin`
- `store_ids`
- `chain_ids`
- 分站 `Zero_Perm::getSubsiteId()`
- `admin_channel_id`

`checkRoleRights()` 用当前 ctl/met/mdu 找菜单 `rights_id`，再看权限组字段 `rights_group_rights_ids` 是否包含该 id。

dump 中的权限组名称包括：系统管理员、业务负责人、订单审核员、财务审核员、发货审核员、业务经理、仓库管理员、湖南省、设计。这是菜单权限包，不是审批角色。

数据范围字段 `rights_group_rights_data` 注释为“较小结果集的数据权限”。抽查的权限组该列为空。是否有组真正配置了数据权限，待核实。

隔离维度是：平台、店铺、门店、分站、渠道管理员。没有小区、楼栋、业主委员会这一层。

## 3. 渠道数据隔离

`OuterCtl` 多处读取 `$user_row['admin_channel_id']`，把列表限制在该渠道（约 187、358、675、816、919 行）。

dump 的 `CREATE TABLE account_user_base` 没有 `admin_channel_id`。后台代码与这份 dump 不一致。可能生产已加列而 dump 未更新，也可能该分支在当前库上会 SQL 报错。标记待核实，不能当成已上线的小区级隔离。

渠道主数据本身没有“哪个管理员可改积分比例”的权限点。后台权限是 ctl/met 粒度。新增一个“修改小区奖励比例”页面后，可以把对应 ctl/met 配进 `admin_rights_base`，现有机制能挂菜单权限。现有权限点里没有这个操作。

## 4. 操作审计

| 项 | 证据 | 结论 |
|---|---|---|
| 行为日志表 | `admin_log_action`，字段含 `user_id`、`action_id`、`log_param`、`log_ip` | 表存在 |
| dump 数据 | `AUTO_INCREMENT=1`，无记录 | 至少这份 dump 没有后台操作日志 |
| 日志插件 | `libraries/vendor/php5.6/Zero/Plugin/Log.php::addLog()` 直接 `return` | 插件未实现 |
| 积分流水 | `shop_user_points_history` | 能看到“管理员修改积分”，看不到审批人单独字段。`store_id`、`user_id_other` 可附带，不是操作者审计 |
| 审批流 | 未发现缴费补录、积分调整、渠道变更的审批单表 | 未发现实现 |

敏感操作（改积分、改渠道密钥、改会员等级）没有独立的双人复核。

## 5. 对后续需求的权限含义

| 需求操作 | 现在能否按角色授权 | 说明 |
|---|---|---|
| 新增渠道 | 部分实现 | `OuterCtl` 已有保存。能否操作取决于菜单权限是否分配。无小区维度 |
| 下载渠道二维码 | 未发现实现 | 没有对应方法和权限点 |
| 修改积分比例 | 未发现实现 | 购物比例是全局配置键，不是渠道/小区配置 |
| 关闭某小区奖励 | 未发现实现 | 无小区实体 |
| 手工补录线下缴费 | 未发现实现 | 商城有线下支付类型，不是物业缴费补录 |
| 看本渠道会员积分 | 部分实现 | `OuterCtl::userPointsHistory()`，且依赖待核实的 `admin_channel_id` |

分站（subsite）是地理运营单元，表和权限都在。它不是房屋小区主数据，不能直接当成“按小区开关积分奖励”。
