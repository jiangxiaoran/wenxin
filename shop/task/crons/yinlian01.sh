#! /bin/sh  
#*/5 * 25-28  * * sh  yinlian01.sh
# 755 
#统计分账记录信息
curl https://域名/shop/task/crons/unipay_static_records.php
#划付指令
curl https://域名/shop/task/crons/unipay_sftp_transend.php
#分账指令
curl https://域名/shop/task/crons/unipay_sftp_send.php
#分账回盘处理
curl https://域名/shop/task/crons/unipay_sftp_receive.php
#划付混盘处理
curl https://域名/shop/task/crons/unipay_sftp_tranreceive.php