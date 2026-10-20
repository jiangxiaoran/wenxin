<?php
/**
 * Friend Url 规则, 需要先制定出规则,方便程序调用
 *
 * @var string
 */
$routes_rows = array(
    'default' => array(
        'pattern' => ':ctl/:met/*',
        'rules' => array('ctl'=>'[A-Za-z_]+', 'met'=>'[A-Za-z]+', 'typ'=>'[ejm]+'),
        'defaults' => array('ctl'=>'Index', 'met'=>'index', 'typ'=>'e')
    ),

	'defaults' => array(
		'pattern' => ':ctl/:met/:typ/*',
		'rules' => array('ctl'=>'[A-Za-z_]+', 'met'=>'[A-Za-z]+', 'typ'=>'[ejm]+'),
		'defaults' => array('ctl'=>'Index', 'met'=>'index', 'typ'=>'e')
	),

    'list' => array(
        'pattern' => 'List/:share_channel/:page_id/:met/:typ/*',
        'rules' => array(),
        'defaults' => array('ctl'=>'List', 'share_channel'=>0, 'page_id'=>1, 'met'=>'index', 'typ'=>'e')
    ),
    'news' => array(
        'pattern' => 'News/:id/:met/:typ/*',
        'rules' => array(),
        'defaults' => array('ctl'=>'News', 'id'=>1, 'met'=>'index', 'typ'=>'e')
    ),

    'mobile_index' => array(
        'pattern' => 'Mobile_Index/:met/:typ/*',
        'rules' => array(),
        'defaults' => array('ctl'=>'Mobile_Index', 'met'=>'index', 'typ'=>'e')
    ),
    'mobile_list' => array(
        'pattern' => 'Mobile_List/:share_channel/:page_id/:met/:typ/*',
        'rules' => array(),
        'defaults' => array('ctl'=>'Mobile_List', 'share_channel'=>0, 'page_id'=>1, 'met'=>'index', 'typ'=>'e')
    ),
    'mobile_news' => array(
        'pattern' => 'Mobile_News/:id/:met/:typ/*',
        'rules' => array(),
        'defaults' => array('ctl'=>'Mobile_News', 'id'=>'1', 'met'=>'index', 'typ'=>'e')
    ),
    'download' => array(
        'pattern' => 'Download/:met/:company_id/:typ/*',
        'rules' => array('ctl'=>'[A-Za-z_]+', 'met'=>'[a-z]+', 'typ'=>'[ejm]+'),
        'defaults' => array('ctl'=>'Download', 'company_id'=>'1', 'met'=>'index', 'typ'=>'e')
    ),

    //module
    'seller' => array(
        'pattern' => 'seller/:ctl/:met/*',
        'rules' => array(),
        'defaults' => array('mdu'=>'seller', 'ctl'=>'Index', 'met'=>'index', 'typ'=>'e')
    ),

    'chain' => array(
        'pattern' => 'chain/:ctl/:met/*',
        'rules' => array(),
        'defaults' => array('mdu'=>'chain', 'ctl'=>'Index', 'met'=>'index', 'typ'=>'e')
    ),

    'mobile' => array(
        'pattern' => 'mobile/:ctl/:met/*',
        'rules' => array(),
        'defaults' => array('mdu'=>'mobile', 'ctl'=>'Index', 'met'=>'index', 'typ'=>'e')
    ),
    
    'account' => array(
        'pattern' => 'account/:ctl/:met/*',
        'rules' => array(),
        'defaults' => array('mdu'=>'account', 'ctl'=>'Index', 'met'=>'index', 'typ'=>'e')
    ),
    
    'pay' => array(
        'pattern' => 'pay/:ctl/:met/*',
        'rules' => array(),
        'defaults' => array('mdu'=>'pay', 'ctl'=>'Index', 'met'=>'index', 'typ'=>'e')
    ),

    'sns' => array(
        'pattern' => 'sns/:ctl/:met/*',
        'rules' => array(),
        'defaults' => array('mdu'=>'sns', 'ctl'=>'Index', 'met'=>'index', 'typ'=>'e')
    ),
    
    'cms' => array(
        'pattern' => 'cms/:ctl/:met/*',
        'rules' => array(),
        'defaults' => array('mdu'=>'cms', 'ctl'=>'Article', 'met'=>'index', 'typ'=>'e')
    ),
    'exchange' => array(
        'pattern' => 'exchange/:ctl/:met/*',
        'rules' => array(),
        'defaults' => array('mdu'=>'exchange', 'ctl'=>'Index', 'met'=>'index', 'typ'=>'e')
    )
);

$config_row['routes_rows'] = $routes_rows;

return $config_row;
