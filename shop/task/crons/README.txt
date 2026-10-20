2021/02/02
配置京东商品池计划任务

*/10 * * * * curl -L 域名/shop/task/crons/update_jd_goods_test.php
*/10 * * * * curl -L 域名/shop/task/crons/update_jd_sxj_change.php
*/10 * * * * curl -L 域名/shop/task/crons/update_jd_product_change.php
*/10 * * * * curl -L 域名/shop/task/crons/update_jd_price_change.php
*/90 * * * * curl -L 域名/shop/task/crons/update_jd_return.php
*/10 * * * * curl -L 域名/shop/task/crons/update_jd_checkgoods.php

初始化京东商品池商品
cd    商城目录/shop/controllers/Product
执行脚本拉取京东商品到京东商品池子，注意修改,里面的商城目录为绝对目录
start_jdgoodspool.sh
结束任务参考 
end_jdgoodspool.sh


更新订单状态
*/5 * * * * curl -L 域名/shop/task/crons/update_order_status.php
更新活动
*/5 * * * * curl -L 域名/shop/task/crons/update_activity_base.php

同步商品名称索引的计划任务
*/10 * * * * curl -L 域名/shop/task/crons/product_name.php



银联商务分账：
脚本文件是
yinlian02.sh  发送分账文件
yinlian03.sh  发送划付文件
yinlian04.sh  接收划付文件
yinlian05.sh  接收分账文件
yinlian06.sh  发送带付文件
yinlian07.sh  接收代付文件
store_new_settlement.php  店铺结算单脚本
*/10 * * * * curl -L 域名/shop/task/crons/store_new_settlement.php
*/10 * * * * curl -L 域名/shop/task/crons/unipay_sftp_transend.php
*/10 * * * * curl -L 域名/shop/task/crons/unipay_sftp_send.php
*/10 * * * * curl -L 域名/shop/task/crons/unipay_sftp_receive.php
*/10 * * * * curl -L 域名/shop/task/crons/unipay_sftp_tranreceive.php
*/10 * * * * curl -L 域名/shop/task/crons/unipay_sftp_daipaysend.php
*/10 * * * * curl -L 域名/shop/task/crons/unipay_sftp_daipayreceive.php


更新订单状态
update_order_status.php
生成订单结算单
store_settlement.php(这个不用了)
生成分站的结算单
subsite_settlement.php
商品定时上架
update_product_shelves_status.php
拼团失败的订单自动取消
groupbooking_cancel.php

