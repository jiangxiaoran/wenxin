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
        <col width="150">
        <col width="120">
        <col width="120">
        <col width="120">
        <col width="120">
        <col width="120">
        <col width="120">
        <col width="120">
        <col width="120">
        <col width="120">
    </colgroup>
    <tbody>
    <tr class="r1">
        <td class="c1" colspan="10"><?=__('店 铺')?> </td>
    </tr>

    <tr class="r2">
        <td class="c2"><?=__('店铺名称')?></td>
        <td class="c2"><?=__('用户账号')?></td>
        <td class="c2"><?=__('店铺LOGO')?></td>
        <td class="c2"><?=__('店铺类型')?></td>
        <td class="c2"><?=__('开启状态')?></td>
        <td class="c2"><?=__('店铺分类')?></td>
        <td class="c2"><?=__('是否自营')?></td>
    </tr>
    <?php foreach ($data['items'] as $key=>$item):?>
        <tr class="r2">
            <td class="c4"><?= $item['store_name']?></td>
            <td class="c2"><?= $item['user_account']?></td>
            <td class="c2"><?= $item['store_logo']?></td>
            <td class="c2">
                <?php if($item['store_type']==1001) :?>
                    <?=__('供应商')?>
                <?php else: ?>
                   <?=__('普通店铺')?>
                <?php endif; ?>
            </td>
            <td class="c2">
                <?php if($item['store_is_selfsupport']==0) :?>
                    <?=__('已启用')?>
                <?php else: ?>
                    <?=__('已禁用')?>
                <?php endif; ?>
            </td>、
            <td class="c2"><?= $item['store_category_name']?></td>
            <td class="c2">
                <?php if($item['store_is_selfsupport']==0) :?>
                    <?=__('否')?>
                <?php else: ?>
                    <?=__('是')?>
                <?php endif; ?>
            </td>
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