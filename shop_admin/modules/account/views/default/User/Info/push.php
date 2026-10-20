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
        <col width="100">
        <col width="180">
        <col width="180">
        <col width="80">

        <col width="200">
        <col width="200">
        <col width="200">

    </colgroup>
    <tbody>
    <tr class="r1">
        <td class="c1" colspan="10"> <?=__('会 员 管 理')?> </td>
    </tr>
    <tr class="r2">
        <td class="c2" colspan="1" rowspan="1"><?=__('序号')?></td>
        <td class="c2" colspan="1" rowspan="1"><?=__('用户id')?></td>
        <td class="c2" colspan="1" rowspan="1"><?=__('用户名')?></td>
        <td class="c2" colspan="1" rowspan="1"><?=__('用户昵称')?></td>
        <td class="c2" colspan="1" rowspan="1"><?=__('用户性别')?></td>

        <td class="c2" colspan="1" rowspan="1"><?=__('手机号码')?></td>
        <td class="c2" colspan="1" rowspan="1"><?=__('注册时间')?></td>
        <td class="c2" colspan="1" rowspan="1"><?=__('登录时间')?></td>

    </tr>
    <?php foreach ($data['items'] as $k =>$v):?>
        <tr class="r2" style="text-align:center;">
            <td class="c4"><?php echo $k;?></td>
            <td class="c4"><?php echo $v['user_id'];?></td>
            <td class="c4"><?php echo $v['user_account'];?></td>
            <td class="c4"><?php echo $v['user_nickname'];?></td>
            <td class="c4"><?php if($v['user_gender']==1){echo "男";}else{echo "女";}?></td>
            <td class="c4"><?php echo $v['user_mobile'];?></td>
            <td class="c4"><?php echo $v['user_reg_time'];?></td>
            <td class="c4"><?php echo $v['user_lastlogin_time'];?></td>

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
