<?php
if (!defined('ROOT_PATH'))
{
    if (is_file('../../../shop/configs/config.ini.php'))
    {
        require_once '../../../shop/configs/config.ini.php';
    }
    else
    {
        die("BBB");
    }
}

$product_item = Product_ItemModel::getInstance()->find(array('item_warn_quantity:>'=>0));
foreach ($product_item as $item)
{
    if($item["item_quantity"] <= $item["item_warn_quantity"])
    {
        $product = Product_BaseModel::getInstance()->findOne(array("product_id"=>$item["product_id"]));
        $store_id = $product["store_id"];
        $message_id = 'commodity-inventory-notice';
        $args = array(
            'chain_name' => $product["store_name"],
            'product_id' => $product["product_id"],
            'item_id' => $item["item_id"],
        );
        Message_TemplateModel::getInstance()->sendNoticeMsg(0, $store_id, $message_id, $args);
    }
}