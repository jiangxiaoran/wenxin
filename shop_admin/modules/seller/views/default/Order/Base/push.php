<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">

    <style type="text/css">.b1 {
            text-align: center;
            white-space-collapsing: preserve;
        }

        .t1 {
            border-collapse: collapse;
            border-spacing: 0;
        }

        .r1 {
            height: 37.5pt;
        }

        .r2 {
            height: 25.5pt;
        }

        .r3 {
            height: 40.5pt;
        }

        .c1 {
            white-space: pre-wrap;
            text-align: center;
            background-color: silver;
            border-top: thin solid;
            border-right: thin solid;
            border-bottom: thin solid;
            border-left: thin solid;
            font-weight: bold;
            color: black;
            font-size: 20pt;
        }

        .c2 {
            white-space: pre-wrap;
            text-align: center;
            border-top: thin solid;
            border-right: thin solid;
            border-bottom: thin solid;
            border-left: thin solid;
            color: black;
            font-size: 11pt;
        }

        .c3 {
            white-space: pre-wrap;
            text-align: center;
            background-color: silver;
            border-top: thin solid;
            border-right: thin solid;
            border-bottom: thin solid;
            border-left: thin solid;
            color: black;
            font-size: 18pt;
        }

        .c4 {
            white-space: pre-wrap;
            border-top: thin solid;
            border-right: thin solid;
            border-bottom: thin solid;
            border-left: thin solid;
            color: black;
            font-size: 11pt;
        }

        .c5 {
            white-space: pre-wrap;
            text-align: left;
            border-top: thin solid;
            border-right: thin solid;
            border-bottom: thin solid;
            border-left: thin solid;
            color: black;
            font-size: 11pt;
            width: 99px;
        }
    </style>
</head>
<body class="b1">

<table class="t1">
    <colgroup>
        <col width="74">
        <col width="160">
        <col width="152">
        <col width="212">
        <col width="85">
        <col width="62">
        <col width="64">
        <col width="75">
        <col width="87">
        <col width="56">
    </colgroup>
    <tbody>
    <tr class="r1">
        <td class="c1" colspan="9"><?= $data['store_name']?><?=__('订货单')?></td>
    </tr>
    <tr class="r2">
        <td class="c2"><?=__('订单编号')?></td>
        <td class="c2"><?= $data['order_id']?></td>
        <td class="c2"><?=__('下单时间')?></td>
        <td class="c2"><?= $data['order_time']?></td>
        <td class="c2" colspan="2"><?=__('客户名称')?></td>
        <td class="c2" colspan="3"><?= $data['user_nickname']?></td>
    </tr>
<!--     <tr class="r2">
        <td class="c2"><?=__('公司名称')?></td>
        <td class="c2" colspan="3"><?= $data['delivery']['da_name']?></td>
        <td class="c2" colspan="2"><?=__('联系人')?></td>
        <td class="c2" colspan="4"><?= $data['delivery']['da_name']?></td>
    </tr> -->
    <tr class="r2">
       <td class="c2"><?=__('收货人姓名')?></td>
        <td class="c2"><?= $data['delivery']['da_name']?></td>
        <td class="c2"><?=__('收货人地址')?></td>
        <td class="c2" colspan="3"><?= $data['delivery']['da_province'] . '/' . $data['delivery']['da_city'] . '/' . $data['delivery']['da_county'] . ',' . $data['delivery']['da_address']?></td>
        <td class="c2" colspan="2"><?=__('收货人电话')?></td>
        <td class="c2"><?= $data['delivery']['da_mobile'] ?></td>
    </tr>
    <tr class="r3">
        <td class="c3" colspan="9"><?=__('商 品 明 细')?></td>
    </tr>
    <tr class="r2">
        <td class="c2"><?=__('序号')?></td>
        <td class="c2" colspan="3"><?=__('商品名称')?></td>
        <td class="c2"><?=__('单价(元)')?></td>
        <td class="c2"><?=__('数量')?></td>
     <!--    <td class="c2"><?=__('计量单位')?></td> -->
        <td class="c2"><?=__('金额小计(元)')?></td>
        <td class="c2"><?=__('所需积分')?></td>
        <td class="c2"><?=__('备注')?></td>
    </tr>
    <?php foreach ($data['items'] as $key=>$item):?>
        <tr class="r2"  style="text-align:center" >
            <td class="c4" ><?= $key+1 ?></td>
            <td class="c2" colspan="3"><?= $item['item_name']?></td>
            <td class="c4"  ><?=  sprintf("%.2f", $item['order_item_unit_price'])?></td>
            <td class="c4"><?= $item['order_item_quantity']?></td>
           <!--  <td class="c2"><?= $item['unit_name']?></td> -->
            <td class="c4"><?=  sprintf("%.2f", $item['order_item_quantity'] * $item['order_item_unit_price'])?></td>
            <td class="c4"></td>
            <td class="c2"><?= $item['order_item_note']?>&nbsp;</td>
        </tr>
    <?php endforeach; ?>
    <tr class="r2"   style="text-align:center" >
        <td class="c2">&nbsp;</td>
        <td class="c2" colspan="3">&nbsp;</td>
        <td class="c2">&nbsp;</td>
        <td class="c2">&nbsp;</td>
     <!--    <td class="c2">&nbsp;</td> -->
        <td class="c2">&nbsp;</td>
        <td class="c2">&nbsp;</td>
        <td class="c2">&nbsp;</td>
    </tr>
    <tr class="r2"   style="text-align:center" >
        <td class="c2">&nbsp;</td>
        <td class="c2" colspan="3">&nbsp;</td>
        <td class="c2">&nbsp;</td>
        <td class="c2">&nbsp;</td>
      <!--   <td class="c2">&nbsp;</td> -->
        <td class="c2">&nbsp;</td>
        <td class="c2">&nbsp;</td>
        <td class="c2">&nbsp;</td>
    </tr>
    <tr class="r2"    style="text-align:center" >
        <td class="c2">&nbsp;</td>
        <td class="c2" colspan="3">&nbsp;</td>
        <td class="c2">&nbsp;</td>
        <td class="c2">&nbsp;</td>
 <!--        <td class="c2">&nbsp;</td> -->
        <td class="c2">&nbsp;</td>
        <td class="c2">&nbsp;</td>
        <td class="c2">&nbsp;</td>
    </tr>
    <tr class="r2"   style="text-align:center" >
        <td class="c5" colspan="4" ><?=__('订单运费（元）')?>：</td>
        <td class="c2">&nbsp;</td>
        <td class="c2">&nbsp;</td>
 <!--        <td class="c2">&nbsp;</td> -->
        <td class="c4"><?=  sprintf("%.2f", $data['order_shipping_fee'])?></td>
        <td class="c4">&nbsp;</td>
        <td class="c4">&nbsp;</td>
    </tr>
    <tr class="r2"   style="text-align:center" >
        <td class="c5" colspan="4"><?=__('优惠券抵扣（元）')?>：</td>
        <td class="c2">&nbsp;</td>
        <td class="c2">&nbsp;</td>
    <!--     <td class="c2">&nbsp;</td> -->
        <td class="c4">-<?= sprintf("%.2f", $data['voucher_price'])?></td>
        <td class="c4">&nbsp;</td>
        <td class="c4">&nbsp;</td>
    </tr>
    <tr class="r2"   style="text-align:center" >
        <td class="c5" colspan="4"><?=__('合计')?> <?php if($data['order_message']=="积分换购"){echo "【积分订单】";}else{echo "【购买订单】";}?>:</td>
        <td class="c2">&nbsp;</td>
        <td class="c4"><?= array_sum(array_column($data['items'], 'order_item_quantity'))?></td>
   <!--      <td class="c4"></td> -->
        <td class="c4"><?php if($data['order_message']=="积分换购") { ?>0<?php }else{ ?><?=  sprintf("%.2f", $data['order_item_amount'] + $data['order_shipping_fee'] - $data['order_discount_amount'] - $data['order_points_fee']  - $data['order_adjust_fee'] - $data['voucher_price'])?><?php } ?></td>
        <td class="c2"><?php if($data['order_message']=="积分换购") { ?><?=$data['order_points_fee']?><?php }else{ ?>0<?php } ?></td>
        <td class="c4">&nbsp;</td>
    </tr>
    <tr class="r2" >
        <td class="c5" ><?=__('订单备注')?>：</td>
        <td class="c2" colspan="8" ><?= $data['order_message']?></td>
    </tr>
    </tbody>
</table>


<script type="text/javascript">
    window.onload = function () {
        if (navigator.userAgent.toLowerCase().indexOf('chrome') > -1) {
            alert('您的浏览器需要您同时按下 CTRL + P 来打印');
        } else {
            window.print();
        }
    }
</script>

</body>
</html>