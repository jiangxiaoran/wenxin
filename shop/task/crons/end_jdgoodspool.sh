#! /bin/sh  
# 查看数据表shop_jd_config 字段 pullnumms < pullreadnumer 的值
# 表示京东商品池子导入结束
# 结束start_jdgoodspool.sh的计划任务
# 查看php脚本是否结束 
# ps -ef|grep cli_product.php
# 如果没有结束，等
# 如果想技术，执行三步
# ps -ef|grep cli_product.php  获取PID
# kill -9 [PID]   结束PID
# ps -ef|grep cli_product.php  验证检查

