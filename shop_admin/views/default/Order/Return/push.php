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
        <col width="80">
        <col width="200">
        <col width="200">
        <col width="240">
        <col width="100">
        <col width="100">
        <col width="100">
        <col width="160">
        <col width="200">
        <col width="180">
        <col width="100">
        <col width="200">
    </colgroup>
    <tbody>
    <tr class="r1">
        <td class="c1" colspan="12"> <?=__('售 后 订 单')?> </td>
    </tr>
    <tr class="r2">
        <td class="c2" colspan="1" rowspan="1"><?=__('序号')?></td>
        <td class="c2" colspan="1" rowspan="1"><?=__('退单号')?></td>
        <td class="c2" colspan="1" rowspan="1"><?=__('订单号')?></td>
        <td class="c2" colspan="1" rowspan="1"><?=__('退款商品')?></td>
        <td class="c2" colspan="1" rowspan="1"><?=__('退款类型')?></td>
        <td class="c2" colspan="1" rowspan="1"><?=__('退款总金额')?></td>
        <td class="c2" colspan="1" rowspan="1"><?=__('买家ID')?></td>
        <td class="c2" colspan="1" rowspan="1"><?=__('客户名称')?></td>
        <td class="c2" colspan="1" rowspan="1"><?=__('添加时间')?></td>
        <td class="c2" colspan="1" rowspan="1"><?=__('退款理由')?></td>
        <td class="c2" colspan="1" rowspan="1"><?=__('卖家处理状态')?></td>
        <td class="c2" colspan="1" rowspan="1"><?=__('退款完成时间')?></td>
    </tr>
    <?php foreach ($data['items'] as $k =>$v):?>
        <tr class="r2" style="text-align:center;">
            <td class="c4"><?php echo $k;?></td>
            <td class="c4"><?php echo $v['return_id'];?></td>
            <td class="c4"><?php echo $v['order_id'];?></td>
            <td class="c4"><?php echo $v['item_name'];?></td>
            <td class="c4"><?php if($v['service_type_id']==1){echo "换货";}else if($v['service_type_id']==2){echo "退货";}else{echo "维修";}?></td>
            <td class="c4"><?php echo $v['return_refund_amount'];?></td>
            <td class="c4"><?php echo $v['buyer_user_id'];?></td>
            <td class="c4"><?php echo $v['user_name'];?></td>
            <td class="c4"><?php echo $v['return_add_time'];?></td>
            <td class="c4"><?php echo $v['return_reason_name'];?></td>
            <td class="c4"><?php if($return_state_id==3100){echo "【客户】提交退单";}else if($return_state_id==3105){echo "退单审核";}else if($return_state_id==3110){echo "收货确认";}else if($return_state_id==3115){echo "退款确认";}else if($return_state_id==3120){echo "【客户】收款确认";}else if($return_state_id==3130){echo "商家拒绝退货";}else if($return_state_id==3135){echo "买家取消";}else{echo "完成";}
               ?></td>
            <td class="c4"><?php echo $v['return_finish_time'];?></td>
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
