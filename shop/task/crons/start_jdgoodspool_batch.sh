#! /bin/sh  
#批量执行京东导入的脚本
cd     商城目录/shop/controllers/Product
j=5000
for ((i=0; i<=j; i++))
do  
    echo "循环编号:$i start" 
    php cli_product.php $i
    echo "end"
    sleep 10 
done




