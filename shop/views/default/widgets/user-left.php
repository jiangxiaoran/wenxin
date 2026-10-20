<?php
$user_menu_row = array();
$user_menu_row[] = array(
    'name' => __('订单中心'),
    'url' => null,
    'sub' => array(
        array(
            'name' => __('我的订单'),
            'ctl' => 'User_Order',
            'met' => 'index',
            'action' => ''
        ),
        array(
            'name' => __('商品评价'),
            'ctl' => 'User_Order',
            'met' => 'comment',
            'action' => ''
        ),   array(
            'name' => __('积分订单'),
            'ctl' => 'User_Order',
            'met' => 'index1',
            'action' => ''
        ),
        /* array(
             'name' => __('店铺评价'),
             'ctl' => 'User_Order',
             'met' => 'storeComment',
             'action' => ''
         ),*/
    )
);

$fav = array(
    'name' => __('关注中心'),
    'url' => null,
    'sub' => array(
        array(
            'name' => __('商品收藏'),
            'ctl' => 'User_Favorites',
            'met' => 'item',
            'action' => '',
        ),
        array(
            'name' => __('店铺收藏'),
            'ctl' => 'User_Favorites',
            'met' => 'store',
            'action' => ''
        ),
        array(
            'name' => __('我的足迹'),
            'ctl' => 'User_Favorites',
            'met' => 'browser',
            'action' => ''
        )
    )
);

if (!Base_ConfigModel::ifMultishop())
{
    unset($fav['sub'][1]);
}

$user_menu_row[] = $fav;


$user_menu_row[] = array(
    'name' => __('个人中心'),
    'url' => null,
    'sub' => array(
        array(
            'name' => __('个人信息'),
            'ctl' => 'User_Account',
            'met' => 'index',
            'action' => ''
        ),
        array(
            'name' => __('帐号安全'),
            'ctl' => 'User_Security',
            'met' => 'index',
            'app' => 'account',
            'mdu' => null,
            'action' => ''
        ),
        array(
            'name' => __('绑定授权'),
            'ctl' => 'User_Connect',
            'met' => 'index',
            'app' => 'account',
            'mdu' => null,
            'action' => ''
        ),
        array(
            'name' => __('收货地址'),
            'ctl' => 'User_DeliveryAddress',
            'met' => 'lists',
            'action' => ''
        ),
        array(
            'name' => __('报备单管理'),
            'ctl' => 'User_Declare',
            'met' => 'lists',
            'action' => ''
        )
    )
);


$user_menu_row[] = array(
    'name' => __('客户服务'),
    'url' => null,
    'sub' => array(
        array(
            'name' => __('退款退货'),
            'ctl' => 'User_Return',
            'met' => 'lists',
            'action' => ''
        ),
        array(
            'name' => __('商品咨询'),
            'ctl' => 'User_Ask',
            'met' => 'lists',
            'action' => ''
        ),
        array(
            'name' => __('问卷调查'),
            'ctl' => 'Exam_Base',
            'met' => 'lists',
            'action' => ''
        )
    )
);

//通过代理读取或者页面跳转。 目前采用wap方式，html+ajax读取显示。
$resource = array(
    'name' => __('财产中心'),
    'url' => null,
    'sub' => array(
        array(
            'name' => __('我的积分'),
            'ctl' => 'User_Resource',
            'met' => 'pointsHistory',
            'action' => ''
        ),
        array(
            'name' => __('账户余额'),
            'ctl' => 'Index',
            'met' => 'resourceIndex',
            'app' => 'account',
            'mdu' => 'pay',
            'action' => '',
        ),
        array(
            'name' => __('我的红包'),
            'ctl' => 'User_Redenvelopes',
            'met' => 'lists',
            'action' => ''
        ),
        array(
            'name' => __('我的充值卡'),
            'ctl' => 'Card',
            'met' => 'index',
            'app' => 'account',
            'mdu' => 'pay',
            'action' => ''
        ),
//        array(
//            'name' => __('我的充值卡'),
//            'ctl' => 'Card',
//            'met' => 'index',
//            'app' => 'account',
//            'mdu' => 'pay',
//            'action' => ''
//        ),
        array(
            'name' => __('我的白条'),
            'ctl' => 'User_Baitiao',
            'met' => 'index',
            'action' => ''
        )
        // array(
        //     'name' => __('我的优惠券'),
        //     'ctl' => 'User_Voucher',
        //     'met' => 'lists',
        //     'action' => ''
        // ),


//        array(
//            'name' => __('我的积分'),
//            'ctl' => 'User_Resource',
//            'met' => 'pointsHistory',
//            'action' => ''
//        ),

        /*array(
            'name' => __('信用支付-白条'),
            'ctl' => 'Credit',
            'met' => 'index',
            'app' => 'account',
            'mdu' => 'pay',
            'action' => ''
        )*/
    )
);


// 银联资管分账信息
if(Base_ConfigModel::SeparateStatus() && Base_ConfigModel::SeparateStatus() == "2"){

    $item = [] ;
    $item["name"] = __('分账配置') ;
    $item["ctl"] = "Separate_Account" ;
    $item["met"] = "index" ;
    $item["action"] = "" ;
    $resource["sub"][] =  $item ;
}




if (!Base_ConfigModel::getConfig('redpacket_enable', false))
{
    unset($resource['sub'][3]);
}

if (!Base_ConfigModel::getConfig('credit_enable', false))
{
    unset($resource['sub'][5]);
}


$user_menu_row[] = $resource;

$current_name = '';
?>


<!-- Left colunm -->
<div class="column col-xs-12 col-sm-3" id="left_column">
    <!-- block filter -->
    <div class="uc-box uc-sub-box">
        <?php foreach ($user_menu_row as $item):?>
            <div class="uc-nav-box">
                <div class="box-hd">
                    <h3 class="title"><?=$item['name']?></h3>
                </div>
                <div class="box-bd">
                    <ul class="uc-nav-list">
                        <?php foreach ($item['sub'] as $menu):?>
                            <?php
                            $host = null;
                            if (isset($menu['app']) && 'account'==$menu['app'])
                            {
                                $host = Base_ConfigModel::getConfig('passport_app_url');

                                if ('account.php' == Zero_Registry::get('index_page'))
                                {
                                    $host = null;
                                }
                            }
                            else
                            {
                                $host = Zero_Registry::get('base_url') . '/index.php';

                                if ('index.php' == Zero_Registry::get('index_page'))
                                {
                                    $host = null;
                                }
                            }


                            ?>
                            <li <?php if ($menu['ctl']==s('ctl') && $menu['met']==s('met')  && $menu['action']==s('action')){ echo 'class="active"';$current_name=$menu['name'];} ?>><a href="<?=url($menu['ctl'], $menu['met'], isset($menu['mdu']) ? $menu['mdu'] : null, sprintf('action=%s', $menu['action'], @$menu['app']), array(), 'default', 'e', $host, true)?>" <?=( $host ? '' : 'data-pjax="#page-container"')?> ><?=$menu['name']?></a></li>
                        <?php endforeach;?>
                    </ul>
                </div>
            </div>
        <?php endforeach;?>
    </div>
    <!-- ./block filter  -->

</div>
<!-- ./left colunm -->

