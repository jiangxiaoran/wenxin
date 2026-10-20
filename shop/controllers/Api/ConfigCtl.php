<?php if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}

/**
 * Api接口, 让App等调用
 *
 *
 * @category   Game
 * @package    User
 * @author     Javi <javi@xunyou021.com>
 * @copyright  Copyright (c) 2015, 讯有公司
 * @version    1.0
 * @todo
 */
class Api_ConfigCtl extends Zero_Api_ConfigController {
    /**
     * Constructor
     *
     * @param  string $ctl 控制器目录
     * @param  string $met 控制器方法
     * @param  string $typ 返回数据类型
     *
     * @access public
     */
    public function __construct(&$ctl, $met, $typ)
    {
       
        //API PERM
        $this->key = Base_ConfigModel::getConfig('shop_app_key');
        
        parent::__construct($ctl, $met, $typ);

    
        if (!Zero_Api_Controller::getPlantformRole())
        {
            throw new Exception(__('权限错误！'));
        }
    }
    
    /**
     * 初始化db
     *
     * @access public
     */
    public function initDb()
    {
        
        $table_sys_row = array(
            'account_base_app',
            'account_base_config',
            'account_base_config_store',
            'account_base_protocol',
            'account_base_user_level',
            
            'admin_base_config',
            'admin_base_menu',
            'admin_base_protocol',
            'admin_rights_base',
            'admin_rights_data_type',
            'admin_rights_group',
            'admin_user_rights_data',

            'cms_article_base',
            'cms_article_category',

            'seller_base_menu',


            'pay_base_bank',
            'pay_base_config',
            'pay_base_recharge_level',
            'pay_base_settlement_account',
            'pay_base_settlement_account_type',
            'pay_payment_channel',
            'pay_payment_type',
            'pay_trade_type',


            'service_app_licence',
            'service_app_licence_domain',
            'service_app_licence_log',
            'service_base_app',
            'service_base_app_notice',
            'service_base_app_server',
            'service_base_app_version',
            'service_base_app_version_release',
            'service_base_country',
            'service_base_district',
            'service_base_express',
            'service_base_filetype',
            'service_base_filter_keyword',
            'service_base_language',
            'service_base_module',
            'service_base_waybill_tpl',
            'service_extension_base',
            'service_extension_type',
            'service_geo_zone',
            'service_geo_zone_item',
            'service_user_app_server',
            'service_user_app_server_company',


            'shop_base_activity_type',
            'shop_base_area',
            'shop_base_ask_category',
            'shop_base_config',
            'shop_base_contract_type',
            'shop_base_crontab',
            'shop_base_currency',
            'shop_base_delivery_time',
            'shop_base_delivery_type',
            'shop_base_district',


            'shop_base_layout',
            'shop_base_layout_module',
            'shop_base_layout_route',
            'shop_base_menu',
            'shop_base_option',
            
            'shop_base_product_kind',
            'shop_base_product_state',
            'shop_base_product_unit',
            'shop_base_product_unit_type',
            'shop_base_product_verify',
            'shop_base_protocol',
            'shop_base_readme',
            'shop_base_state_code',
            'shop_base_store_grade',
            'shop_base_store_category',
            'shop_base_site_nav',
            'shop_base_store_template',
            'shop_base_user_level',
            'shop_base_user_type',
            'shop_base_user_tag',
            'shop_message_template',
            'shop_order_cancel_reason',
            'shop_order_process_state',
            'shop_order_service_type',
            'shop_order_state',
            'shop_page_base',
            'shop_page_module',
            'shop_plantform_feedback_type',
            'shop_wechat_keyword',
            'shop_wechat_menu',
        );
        
        
        $table_data_row = array('_invoicing_warehouse_product',
                                '_product_spec_item_rel',
                                'account_base_app',
                                'account_base_config',
                                'account_base_config_store',
                                'account_base_protocol',
                                'account_base_user_level',
                                'account_number_seq',
                                'account_user_base',
                                'account_user_bind_account',
                                'account_user_bind_connect',
                                'account_user_bind_email',
                                'account_user_bind_mobile',
                                'account_user_chain',
                                'account_user_history',
                                'account_user_info',
                                'account_user_login',
                                'account_user_login_history',
                                'account_user_sns',
                                'account_wechat_access_token',
                                'admin_base_config',
                                'admin_base_menu',
                                'admin_base_protocol',
                                'admin_log_action',
                                'admin_rights_base',
                                'admin_rights_data_type',
                                'admin_rights_group',
                                'admin_seller_menu',
                                'admin_user_rights_data',
                                'cms_article_analytics',
                                'cms_article_attachment',
                                'cms_article_base',
                                'cms_article_base_user',
                                'cms_article_category',
                                'cms_article_category_relationship',
                                'cms_article_comment',
                                'cms_article_comment_helpful',
                                'cms_article_comment_reply',
                                'cms_article_comment_reply_helpful',
                                'cms_article_group',
                                'cms_article_id_number',
                                'cms_article_praise',
                                'cms_article_read',
                                'cms_article_recommend',
                                'cms_article_reply',
                                'cms_article_tag',
                                'cms_article_tag_relationship',
                                'exchange_bonus_history',
                                'exchange_user_bp_history',
                                'exchange_user_bp_trade',
                                'exchange_user_sp_history',
                                'exchange_user_sp_trade',
                                'exchange_user_funds',
                                'exchange_user_funds_profit_history',
                                'invoicing_bill_type_id',
                                'invoicing_customer_base',
                                'invoicing_customer_contacter',
                                'invoicing_customer_level',
                                'invoicing_stock_bill',
                                'invoicing_stock_bill_item',
                                'invoicing_stock_po',
                                'invoicing_stock_po_item',
                                'invoicing_stock_transport_type',
                                'invoicing_supplier_base',
                                'invoicing_supplier_contacter',
                                'invoicing_supplier_level',
                                'invoicing_supplier_product',
                                'invoicing_supplier_type',
                                'invoicing_warehouse_base',
                                'invoicing_warehouse_item',
                                'invoicing_warehouse_type',
                                'invoicing_warehouse_warning',
                                'oauth_access_tokens',
                                'oauth_authorization_codes',
                                'oauth_clients',
                                'oauth_jti',
                                'oauth_jwt',
                                'oauth_public_keys',
                                'oauth_refresh_tokens',
                                'oauth_scopes',
                                'oauth_users',
                                'pay_base_bank',
                                'pay_base_config',
                                'pay_base_settlement_account',
                                'pay_base_settlement_account_type',
                                'pay_card_history',
                                'pay_card_info',
                                'pay_card_media',
                                'pay_card_type',
                                'pay_consume_deposit',
                                'pay_consume_record',
                                'pay_consume_trade',
                                'pay_consume_trade_combine',
                                'pay_consume_withdraw',
                                'pay_payment_channel',
                                'pay_payment_type',
                                'pay_service_fee',
                                'pay_trade_type',
                                'pay_user_bank_card',
                                'pay_user_pay',
                                'pay_user_resource',
                                'seller_base_menu',
                                'service_app_licence',
                                'service_app_licence_domain',
                                'service_app_licence_log',
                                'service_base_app',
                                'service_base_app_notice',
                                'service_base_app_server',
                                'service_base_app_tpl',
                                'service_base_app_version',
                                'service_base_app_version_release',
                                'service_base_country',
                                'service_base_district',
                                'service_base_express',
                                'service_base_filetype',
                                'service_base_filter_keyword',
                                'service_base_language',
                                'service_base_module',
                                'service_base_waybill_tpl',
                                'service_extension_base',
                                'service_extension_type',
                                'service_geo_zone',
                                'service_geo_zone_item',
                                'service_sms_record',
                                'service_user_app_server',
                                'service_user_app_server_company',
                                'service_user_sms',
                                'shop_activity_cutprice_history',
                                'shop_activity_flashsale_history',
                                'shop_activity_groupbooking_history',
                                'shop_activity_lottery',
                                'shop_activity_lottery_history',
                                'shop_activity_marketing_history',
                                'shop_award',
                                'shop_base_activity_type',
                                'shop_base_area',
                                'shop_base_ask_category',
                                'shop_base_config',
                                'shop_base_contract_type',
                                'shop_base_crontab',
                                'shop_base_currency',
                                'shop_base_delivery_time',
                                'shop_base_delivery_type',
                                'shop_base_district',
                                'shop_base_express',
                                'shop_base_layout',
                                'shop_base_layout_module',
                                'shop_base_layout_route',
                                'shop_base_menu',
                                'shop_base_meta_item',
                                'shop_base_meta_key',
                                'shop_base_option',
                                'shop_base_product_assist',
                                'shop_base_product_assist_item',
                                'shop_base_product_brand',
                                'shop_base_product_category',
                                'shop_base_product_category_nav',
                                'shop_base_product_category_recommend_item',
                                'shop_base_product_category_tag',
                                'shop_base_product_extension',
                                'shop_base_product_extension_item',
                                'shop_base_product_kind',
                                'shop_base_product_spec',
                                'shop_base_product_state',
                                'shop_base_product_tag',
                                'shop_base_product_type',
                                'shop_base_product_type_brand_rel',
                                'shop_base_product_type_spec_rel',
                                'shop_base_product_unit',
                                'shop_base_product_unit_type',
                                'shop_base_product_verify',
                                'shop_base_protocol',
                                'shop_base_readme',
                                'shop_base_site_nav',
                                'shop_base_state_code',
                                'shop_base_store_category',
                                'shop_base_store_grade',
                                'shop_base_store_template',
                                'shop_base_user_tag',
                                'shop_base_user_type',
                                'shop_chain_base',
                                'shop_chain_item',
                                'shop_chain_user',
                                'shop_distribution_base_config',
                                'shop_distribution_order_base',
                                'shop_distribution_order_item',
                                'shop_distribution_plantform_user',
                                'shop_distribution_plantform_user_generated_commission',
                                'shop_distribution_product',
                                'shop_distribution_product_item',
                                'shop_distribution_store_agent',
                                'shop_distribution_store_agent_generated_commission',
                                'shop_distribution_store_agent_level',
                                'shop_distribution_store_base',
                                'shop_distribution_store_commission',
                                'shop_distribution_store_directseller',
                                'shop_distribution_store_directseller_config',
                                'shop_distribution_store_directseller_customer',
                                'shop_distribution_store_directseller_generated_commission',
                                'shop_distribution_store_directseller_level',
                                'shop_distribution_store_directseller_product',
                                'shop_distribution_store_distributor',
                                'shop_distribution_store_distributor_generated_commission',
                                'shop_distribution_store_distributor_level',
                                'shop_distribution_store_distributor_product_cat',
                                'shop_distribution_store_team',
                                'shop_distribution_store_team_member',
                                'shop_distribution_store_type',
                                'shop_distribution_user',
                                'shop_distribution_user_commission',
                                'shop_distribution_user_order',
                                'shop_distribution_user_order_item',
                                'shop_distribution_user_withdraw',
                                'shop_goods_base',
                                'shop_log_action',
                                'shop_message_template',
                                'shop_number_seq',
                                'shop_order_base',
                                'shop_order_cancel_reason',
                                'shop_order_chain_code',
                                'shop_order_comment',
                                'shop_order_data',
                                'shop_order_delivery_address',
                                'shop_order_exchange',
                                'shop_order_info',
                                'shop_order_item',
                                'shop_order_logistics',
                                'shop_order_payment',
                                'shop_order_process_state',
                                'shop_order_repair',
                                'shop_order_return',
                                'shop_order_return_item',
                                'shop_order_return_reason',
                                'shop_order_service_type',
                                'shop_order_settlement',
                                'shop_order_shipping_address',
                                'shop_order_state',
                                'shop_order_state_log',
                                'shop_order_trace',
                                'shop_page_app',
                                'shop_page_base',
                                'shop_page_module',
                                'shop_plantform_ban_ip',
                                'shop_plantform_feedback',
                                'shop_plantform_feedback_category',
                                'shop_plantform_feedback_type',
                                'shop_plantform_notice',
                                'shop_product_analytics',
                                'shop_product_ask_base',
                                'shop_product_ask_helpful',
                                'shop_product_assist_index',
                                'shop_product_base',
                                'shop_product_comment',
                                'shop_product_comment_helpful',
                                'shop_product_comment_reply',
                                'shop_product_data',
                                'shop_product_detail',
                                'shop_product_image',
                                'shop_product_index',
                                'shop_product_info',
                                'shop_product_item',
                                'shop_product_item_seq',
                                'shop_product_meta',
                                'shop_product_option',
                                'shop_product_option_value',
                                'shop_product_pre_sale',
                                'shop_product_pricing_policy',
                                'shop_product_pricing_policy_level',
                                'shop_product_pricing_policy_wholesale',
                                'shop_product_spec_item',
                                'shop_product_valid_period',
                                'shop_rights_base',
                                'shop_rights_data',
                                'shop_rights_data_type',
                                'shop_rights_group',
                                'shop_store_activity_base',
                                'shop_store_activity_combo',
                                'shop_store_activity_item',
                                'shop_store_analytics',
                                'shop_store_base',
                                'shop_store_business_category',
                                'shop_store_company',
                                'shop_store_config',
                                'shop_store_contract',
                                'shop_store_contract_log',
                                'shop_store_custom_service',
                                'shop_store_domain',
                                'shop_store_employee',
                                'shop_store_employee_department',
                                'shop_store_employee_log',
                                'shop_store_employee_rights',
                                'shop_store_employee_rights_base',
                                'shop_store_employee_rights_group',
                                'shop_store_entity',
                                'shop_store_expense',
                                'shop_store_express_logistics',
                                'shop_store_express_logistics_contactor',
                                'shop_store_extend',
                                'shop_store_info',
                                'shop_store_media',
                                'shop_store_media_gallery',
                                'shop_store_message_setting',
                                'shop_store_meta',
                                'shop_store_nav',
                                'shop_store_product_category',
                                'shop_store_product_format',
                                'shop_store_product_tag',
                                'shop_store_renewal_apply',
                                'shop_store_setting',
                                'shop_store_shipping_address',
                                'shop_store_themes',
                                'shop_store_transport_item',
                                'shop_store_transport_offpay_area',
                                'shop_store_transport_type',
                                'shop_store_waybill_tpl',
                                'shop_user_base',
                                'shop_user_cart',
                                'shop_user_delivery_address',
                                'shop_user_exp_history',
                                'shop_user_favorites_brand',
                                'shop_user_favorites_item',
                                'shop_user_favorites_store',
                                'shop_user_invoice',
                                'shop_user_message',
                                'shop_user_message_setting',
                                'shop_user_meta',
                                'shop_user_points_history',
                                'shop_user_privacy',
                                'shop_user_product_browse',
                                'shop_user_saas',
                                'shop_user_search_history',
                                'shop_user_tag',
                                'shop_user_voucher',
                                'shop_user_wechat',
                                'shop_wechat_access_token',
                                'shop_wechat_keyword',
                                'shop_wechat_menu',
                                'shop_wechat_tplmsg',
                                'sns_base_filter_keyword',
                                'sns_story_base',
                                'sns_story_collection',
                                'sns_story_comment',
                                'sns_story_forward',
                                'sns_story_like',
                                'sns_story_timeline',
                                'sns_user_block',
                                'sns_user_friend',
                                'sns_user_group',
                                'sns_user_group_rel',
                                'sns_user_message',
                                'sns_user_message_analytics',
                                'sns_user_zone',
                                'sns_user_zone_message',
                                'sns_user_zone_rel'
        );
        
        echo "SET FOREIGN_KEY_CHECKS=0;\n";
        
        foreach ($table_data_row as $table_name)
        {
            if (!in_array($table_name, $table_sys_row))
            {
                $sql   = sprintf('truncate table `%s`;', $table_name);
                
                echo $sql;
                echo "\n";
    
                $sql   = sprintf('ALTER TABLE `%s` auto_increment=%s ;', $table_name, 1001);
    
                echo $sql;
                echo "\n";
                
                $Base_ConfigModel = new Base_ConfigModel();
                //$Base_ConfigModel->sql->exec($sql);
            }
        }
        
        //初始化管理员数据
        $init_sql =  <<<EOT
INSERT INTO `shop_number_seq` (`prefix`, `number`) VALUES ('user_id', '10000');
#UPDATE shop_number_seq SET number=number + "1" WHERE 1 AND prefix="user_id";
#INSERT INTO account_user_base (user_id, user_account, user_password, user_nickname, user_state, user_key, user_salt, rights_group_id, user_is_admin, store_ids, user_token) VALUES ("10001", "admin", "3ad3ca57dd3a4e149c1efb9307ce7797", "系统管理员", "1", "1173559c528bc9daa0", "997659c528bc9daa7", "1", "1", "0", "1183059c528bc9dab9");
#INSERT INTO account_user_login (user_id, user_reg_time, user_reg_ip, user_lastlogin_time, user_lastlogin_ip, user_count_login) VALUES ("10001", "2017-09-22 23:14:04", "127.0.0.1", "2017-09-22 23:14:04", "127.0.0.1", "1");
#INSERT INTO account_user_info (user_id, user_mobile) VALUES ("10001", "");

#规格颜色默认
insert into `shop_base_product_spec` ( `spec_name`, `spec_category_id`, `spec_order`, `spec_remark`, `spec_buildin`, `spec_format`) values ( '颜色', '0', '0', '系统默认添加图形', '1', 'image');

#通用类型
INSERT INTO `shop_base_product_type` (`type_id`, `type_name`, `type_remark`, `type_is_assist`, `type_is_param`, `type_is_brand`, `type_is_entity`, `type_category_id`, `type_is_draft`, `type_spec_ids`, `type_brand_ids`, `type_assist_ids`, `type_buildin`) VALUES ('1001', '通用类型', '', '0', '0', '0', '0', '0', '1', '', '', '', '1');

#设置分类为通用类型
UPDATE `shop_base_product_category` SET `type_id`='1001';

#配置
UPDATE `account_base_config` SET `config_value`='0' WHERE (`config_key`='site_is_https');
UPDATE `account_base_config` SET `config_value`='0' WHERE (`config_key`='rewrite_open');
UPDATE `account_base_config` SET `config_value`='0' WHERE (`config_key`='friendly_url_flag');

#默认关掉SNS
UPDATE `account_base_config` SET `config_value`='0' WHERE (`config_key`='sns_enable');

#默认关掉交易菜单
UPDATE `admin_base_menu` SET `menu_enable`='0' WHERE (`menu_id`='1006') LIMIT 1;
UPDATE `admin_base_menu` SET `menu_enable`='0' WHERE (`menu_id`='1008') LIMIT 1;
UPDATE `admin_base_menu` SET `menu_enable`='0' WHERE (`menu_id`='1009') LIMIT 1;
EOT;
        echo $init_sql;
    
    
        echo "SET FOREIGN_KEY_CHECKS=1;\n";
        
        $this->render('default', array());
    }
    
    public function initSitemap()
    {
        set_time_limit(60 * 10);
        $base_url = Zero_Registry::get('base_url') . '/';
        
        // create sitemap
        $sitemap = new \Zero\Utils\Sitemap(ROOT_PATH . '/sitemap.xml');
    
        // add some URLs
        //商品product url
        //array('item_enable'=>StateCode::PRODUCT_STATE_NORMAL)
        $product_item_id_row = Product_ItemModel::getInstance()->findKey(array(), array(), 1, 999999999);
    
        foreach ($product_item_id_row as $item_id)
        {
            $sitemap->addItem(url('Product', 'detail', '', '', array('item_id'=>$item_id)));
        }
    
        //文章
        $article_id_row = Article_BaseModel::getInstance()->findKey(array(), array(), 1, 999999999);
    
        foreach ($article_id_row as $article_id)
        {
            $sitemap->addItem(url('Article', 'get', 'cms', '', array('article_id'=>$article_id)));
        }
        
//        $sitemap->addItem('http://example.com/mylink1');
//        $sitemap->addItem('http://example.com/mylink2', time());
//        $sitemap->addItem('http://example.com/mylink3', time(), \Zero\Utils\Sitemap::HOURLY);
//        $sitemap->addItem('http://example.com/mylink4', time(), \Zero\Utils\Sitemap::DAILY, 0.3);
    
        // write it
        $sitemap->write();
    
        // get URLs of sitemaps written
        $sitemapFileUrls = $sitemap->getSitemapUrls($base_url);
    /*
        // create sitemap for static files
        $staticSitemap = new \Zero\Utils\Sitemap(ROOT_PATH . '/sitemap_static.xml');
    
        // add some URLs
        $staticSitemap->addItem('http://example.com/about');
        $staticSitemap->addItem('http://example.com/tos');
        $staticSitemap->addItem('http://example.com/jobs');
    
        // write it
        $staticSitemap->write();
    
        // get URLs of sitemaps written
        $staticSitemapUrls = $staticSitemap->getSitemapUrls($base_url);
    */
        // create sitemap index file
        $index = new Zero\Utils\SitemapIndex(ROOT_PATH . '/sitemap_index.xml');
    
        // add URLs
        foreach ($sitemapFileUrls as $sitemapUrl) {
            $index->addSitemap($sitemapUrl);
        }
/*
        // add more URLs
        foreach ($staticSitemapUrls as $sitemapUrl) {
            $index->addSitemap($sitemapUrl);
        }
    */
        // write it
        $index->write();
    
    
        $this->render('default', array('sitemap'=>$base_url . 'sitemap.xml'));
    }


    // 添加基础设置信息
     public function editBaseInfo()
    {   

        
        // 验证一下数据
        $configModel = new Base_ConfigModel();
        $config_types = request_row('config_type');

        $config_row = array();
        foreach ($config_types as $config_type) {
            $config_rows[$config_type] = request_row($config_type);
        }



        $flag = $configModel->editConfigFormatByType($config_types, $config_rows);
        $this->render('default', array($config_types, $config_rows));
    }
}

?>