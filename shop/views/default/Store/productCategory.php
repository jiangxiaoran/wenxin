<?php
// 将数据使用HTML再次展现 见图3
function tree2html($tree, $root=false, $store_id)
{
    echo $root ? '<ul class="tree-menu">' : '<ul>';
    
    foreach ($tree as $k=>$leaf)
    {
        echo '<li class="">';
        if (!empty($leaf['sub']))
        {
            echo '<span></span>';
        }
        else
        {
            echo '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;';
        }
        
        $url = url("Store", 'get', null, sprintf('store_id=%d&store_category_ids=%d', $store_id, $leaf['store_product_cat_id']));
        //$url = url("Product", 'lists', null, sprintf('store_id=%d&store_category_ids=%d', $leaf['store_product_cat_id'], $store_id));
        
        echo sprintf('<a href="%s" >%s</a>', $url, $leaf['store_product_cat_name']);
        
        if (!empty($leaf['sub']))
        {
            tree2html($leaf['sub'], true, $store_id);
        }
        
        echo '</li>';
    }
    
    echo '</ul>';
}
?>
<div class="layered-content">
    <?php tree2html($data['items'], true, $data['store_id']); ?>
</div>