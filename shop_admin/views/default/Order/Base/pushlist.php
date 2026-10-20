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
        }
    </style>
</head>
<body class="b1">

<table class="t1">
    <colgroup>
        <col width="180">
        <col width="150">
        <col width="150">
        <col width="150">
        <col width="210">
        <col width="200">
        <col width="200">
    </colgroup>
    <tbody>
    <tr class="r1">
        <td class="c1" colspan="7"><?=__('订 单')?></td>
    </tr>

    <tr class="r2">
        <td class="c2"><?=__('订单编号')?></td>
        <td class="c2"><?=__('买家姓名')?></td>
        <td class="c2"><?=__('卖家店铺名称')?></td>
        <td class="c2"><?=__('订单金额')?></td>
        <td class="c2"><?=__('订单状态')?></td>
        <td class="c2"><?=__('下单时间')?></td>
        <td class="c2"><?=__('付款时间')?></td>
<!--        <td class="c2">平台佣金</td>-->
<!--        <td class="c2">佣金退款</td>-->
<!--        <td class="c2">卖家店铺</td>-->
<!--            <td class="c2">买家ID</td>-->

    </tr>
    <?php foreach ($data['items'] as $key=>$item):?>
        <tr class="r2">
            <td class="c4"><?= $item['order_id']?></td>
            <td class="c2"><?= $item['buyer_user_name']?></td>
            <td class="c2"><?= $item['store_name']?>&nbsp;</td>
            <td class="c2"><?= $item['order_payment_amount']?></td>
            <td class="c2">
            <?php
            if( $item['order_state_id']==2011)
            {
                echo "待订单审核";
            }else if($item['order_state_id']==2013)
            {
                echo "待财务审核";
            }elseif ($item['order_state_id']==2020) {
               echo "待配货/待出库审核";
            }elseif ($item['order_state_id']==2030) {
                 echo "待发货";
            }elseif ($item['order_state_id']==2040) {
               echo "已发货/待收货确认";
            }elseif ($item['order_state_id']==2060) {
                echo "已完成/已签收";
            }else{
                echo "已取消/已作废";
            }
            
            ?>&nbsp;</td>
            <td class="c2"><?= $item['order_time']?></td>
            <td class="c2"><?= $item['payment_time']?></td>
<!--            <td class="c2">--><?//= $item['order_commission_fee']?><!--</td>-->
<!--            <td class="c2">--><?//= $item['order_commission_fee_refund']?><!--</td>-->
<!--            <td class="c2">--><?//= $item['store_id']?><!--</td>-->
<!--            <td class="c2">--><?//= $item['buyer_user_id']?><!--</td>-->
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>


<script type="text/javascript">
    window.onload = function () {
        if (navigator.userAgent.toLowerCase().indexOf('chrome') > -1) {
            alert(__('您的浏览器需要您同时按下 CTRL + P 来打印'));
        } else {
            window.print();
        }
    }
</script>

</body>
</html>