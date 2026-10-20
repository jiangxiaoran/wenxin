<?php

class CategoryCtl extends Zero_Api_AdminController
{
    public function __construct(&$ctl, $met, $typ)
    {
        //本地读取远程信息
        $this->key = Base_ConfigModel::getConfig('shop_app_key');;
        $this->url = Base_ConfigModel::getConfig('shop_app_url');
        $this->appId = Base_ConfigModel::getConfig('shop_app_id');
        
        parent::__construct($ctl, $met, $typ);

        if (Zero_Perm::checkLogin())
        {
            $user_row = Zero_Perm::getUserRow();
    
            if ($user_row['user_is_admin'])
            {
                $this->isPlantformRole = true;
            }
            else
            {
                $this->isPlantformRole = false;
            }
            
            if (!$user_row['user_is_admin'] && !$user_row['store_ids'] && !$user_row['chain_ids'])
            {
                throw new Exception(__('无管理中心访问权限'));
            }
            else
            {
                if (!Zero_Perm::checkUserRights())
                {
                    throw new Exception(__('无操作权限'));
                }
            }
        }
        else
        {
            throw new Exception(__('无访问权限, 请先登录系统'));
        }
    }
    
    public function index()
    {
        include $this->getView();
    }

    /**
     * 获取lists
     *
     * @access public
     */
    public function lists()
    {
        if (request_string('type_number'))
        {
            $type_name = explode('_', request_string('type_number'));
            array_map('ucfirst', $type_name);

            if (method_exists($this, 'list' . implode('', $type_name)) || in_array(request_string('type_number'), array('time_zone', 'task_file')))
            {
                call_user_func(array($this, 'list' . implode('', $type_name)));
            }
            else
            {
                //尝试读取state code
                $data = StateCode::getInstance()->getCategory(array('state_category'=>strtoupper(request_string('type_number'))));
                $this->render('default', $data);
            }
        }
    }
    
    
    public function listDateFormat()
    {
        $data['items'] = array(
            array('id' => __('Y-m-d'), 'name'=>__('Y-m-d')),
            array('id' => __('Y年m月d日'), 'name'=>__('Y年m月d日')),
            array('id' => __('date_format-1'), 'name'=>__('date_format-1')),
            array('id' => __('date_format-2'), 'name'=>__('date_format-2')),
            array('id' => __('date_format-3'), 'name'=>__('date_format-3')),
        );
        $this->render('default', $data);
    }
    
    public function listTimeFormat()
    {
        $data['items'] = array(
            array('id' => __('H:i:s'), 'name'=>__('H:i:s')),
            array('id' => __('H时i分s秒'), 'name'=>__('H时i分s秒')),
            array('id' => __('time_format-1'), 'name'=>__('time_format-1')),
            array('id' => __('time_format-2'), 'name'=>__('time_format-2')),
            array('id' => __('time_format-3'), 'name'=>__('time_format-3')),
        );
        
        $this->render('default', $data);
    }

    /**
     * 列出城市分站
     *
     */
    public function listSubsiteId()
    {
        $_REQUEST['subsite_enable'] = 1;

        $data = $this->getUrl('Plantform_Subsite', 'lists', 'plantform');

        foreach ($data['data']['items'] as $k=>$datum)
        {
            $data['data']['items'][$k]['name'] = $datum['subsite_name'];
        }
        $this->render('default', $data['data'], $data['msg'], $data['status']);

    }
    
    /**
     * 获取用户 lists
     *
     * @access public
     */
    public function listUser()
    {
        $User_BaseModel = new User_BaseModel();

        $data = $User_BaseModel->lists(array('user_is_admin'=>1));

        $this->render('default', $data);
    }

    public function listProductType()
    {
        $data = $this->getUrl('Base_ProductType', 'lists');

        $this->render('default', $data['data'], $data['msg'], $data['status']);
    }

    public function listProductStateId()
    {
        //$data = $this->getUrl('Base_ProductType', 'lists');
        $data['items'] = array(
            array('id'=>StateCode::PRODUCT_STATE_NORMAL, 'name'=>__('正常')),
            array('id'=>StateCode::PRODUCT_STATE_OFF_THE_SHELF, 'name'=>__('仓库中')),
            array('id'=>StateCode::PRODUCT_STATE_ILLEGAL, 'name'=>__('违规')),
        );

        $this->render('default', $data);
    }

    public function listProductVerifyId()
    {
        //$data = $this->getUrl('Base_ProductType', 'lists');
        $data['items'] = array(
            array('id'=>StateCode::PRODUCT_VERIFY_REFUSED, 'name'=>__('未通过')),
            array('id'=>StateCode::PRODUCT_VERIFY_PASSED, 'name'=>__('通过')),
            array('id'=>StateCode::PRODUCT_VERIFY_WAITING, 'name'=>__('待审核')),
        );

        $this->render('default', $data);
    }
    
    public function listRightsGroupId()
    {
        $data = Rights_GroupModel::getInstance()->getLists();
        
        foreach ($data['data']['items'] as $k=>$datum)
        {
            $data['data']['items'][$k]['name'] = $datum['rights_group_name'];
        }
        
        $this->render('default', $data);
    }

    public function listEmployeeRightsGroupId()
    {
        $_POST['store_id'] = Zero_Perm::getStoreId();

        $data = $this->getUrl('Store_EmployeeRightsGroup', 'lists', null);

        foreach ($data['data']['items'] as $k=>$datum)
        {
            $data['data']['items'][$k]['name'] = $datum['rights_group_name'];
        }
        $this->render('default', $data['data'], $data['msg'], $data['status']);

    }
    
    
    public function listWarehouseId()
    {
        $data = $this->getUrl('Warehouse_Base', 'lists', 'invoicing');
        
        foreach ($data['data']['items'] as $k=>$datum)
        {
            $data['data']['items'][$k]['name'] = $datum['warehouse_name'];
        }
        $this->render('default', $data['data'], $data['msg'], $data['status']);
    }


    public function listPaymentChannelId()
    {
        $data = $this->getUrl('Payment_Channel', 'lists', 'pay');
    
        foreach ($data['data']['items'] as $k=>$datum)
        {
            $data['data']['items'][$k]['name'] = $datum['payment_channel_name'];
        }
        $this->render('default', $data['data'], $data['msg'], $data['status']);
    }
    


    public function listSupplierId()
    {
        $data = $this->getUrl('Supplier_Base', 'lists', 'invoicing');

        foreach ($data['data']['items'] as $k=>$datum)
        {
            $data['data']['items'][$k]['name'] = $datum['supplier_name'];
        }
        $this->render('default', $data['data'], $data['msg'], $data['status']);


    }
    public function listBillTypeAll()
    {
    
        $data['items'] = array(array('id'=>StateCode::STOCK_IN_PURCHASE, 'name'=>'采购入库'));
    
        $this->render('default', $data);
    }
    
    public function listBillTypeIn()
    {

        $data['items'] = array(
            array('id'=>StateCode::STOCK_IN_PURCHASE, 'name'=>'采购入库'),
            array('id'=>StateCode::STOCK_IN_RETURN, 'name'=>'退货入库'),
            array('id'=>StateCode::STOCK_IN_ALLOCATE, 'name'=>'调库入库'),
            array('id'=>StateCode::STOCK_IN_INVENTORY_P, 'name'=>'盘盈入库'),
            array('id'=>StateCode::STOCK_IN_INIT, 'name'=>'期初入库'),
            array('id'=>StateCode::STOCK_IN_OTHER, 'name'=>'手工入库'),

        );
    
        $this->render('default', $data);
    }
    
    public function listBillTypeOut()
    {
        $data['items'] = array(
                array('id'=>StateCode::STOCK_OUT_SALE, 'name'=>'销售出库'),
                array('id'=>StateCode::STOCK_OUT_PO_RETURN, 'name'=>'采购退回'),
                array('id'=>StateCode::STOCK_OUT_DAMAGED, 'name'=>'损坏出库'),
                array('id'=>StateCode::STOCK_OUT_ALLOCATE, 'name'=>'调库出库'),
                array('id'=>StateCode::STOCK_OUT_LOSSES, 'name'=>'盘亏出库'),
                array('id'=>StateCode::STOCK_OUT_OTHER, 'name'=>'手工出库'),
            );

        $this->render('default', $data);
    }
    
    public function listCategoryId()
    {
        $data = $this->getUrl('Article_Category', 'lists', 'cms');

        foreach ($data['data']['items'] as $k=>$datum)
        {
            $data['data']['items'][$k]['name'] = $datum['category_name'];
        }
        $this->render('default', $data['data'], $data['msg'], $data['status']);

    }

    public function listStoreGradeId()
    {
        $data = $this->getUrl('Base_StoreGrade', 'lists');

        foreach ($data['data']['items'] as $k=>$datum)
        {
            $data['data']['items'][$k]['name'] = $datum['store_grade_name'];
        }
        $this->render('default', $data['data'], $data['msg'], $data['status']);

    }

    public function listStoreStateId()
    {
        $data['items'] = array(
            array('id'=>StateCode::STORE_STATE_WAIT_PROFILE, 'name'=>'待完善资料'),
            array('id'=>StateCode::STORE_STATE_WAIT_VERIFY, 'name'=>'等待审核'),
            array('id'=>StateCode::STORE_STATE_NO, 'name'=>'资料审核没有通过'),
            array('id'=>StateCode::STORE_STATE_YES, 'name'=>'审核资料通过,待付款'),
        );

        $this->render('default', $data);
    }


    public function listContractTypeId()
    {
        $data = $this->getUrl('Base_ContractType', 'lists');

        foreach ($data['data']['items'] as $k=>$datum)
        {
            $data['data']['items'][$k]['name'] = $datum['contract_type_name'];
        }
        $this->render('default', $data['data'], $data['msg'], $data['status']);
    }


    public function listProductCategoryId()
    {

        $_POST['category_parent_id'] = 0;

        $data = $this->getUrl('Base_ProductCategory', 'lists', null);

        foreach ($data['data']['items'] as $k=>$datum)
        {
            $data['data']['items'][$k]['name'] = $datum['category_name'];
        }
        $this->render('default', $data['data'], $data['msg'], $data['status']);

    }

    public function listStoreLogisticsId()
    {
        $_REQUEST['logistics_is_enable'] = 1;

        $data = $this->getUrl('Store_ExpressLogistics', 'lists', 'seller');

        foreach ($data['data']['items'] as $k=>$datum)
        {
            $data['data']['items'][$k]['name'] = $datum['logistics_name'];
        }
        $this->render('default', $data['data'], $data['msg'], $data['status']);

    }
    
    public function listStoreCategoryId()
    {
        $data = $this->getUrl('Base_StoreCategory', 'lists', null);
        
        foreach ($data['data']['items'] as $k=>$datum)
        {
            $data['data']['items'][$k]['name'] = $datum['store_category_name'];
        }
        $this->render('default', $data['data'], $data['msg'], $data['status']);
        
    }
    
    public function listUnitId()
    {
        $_POST['store_id'] = Zero_Perm::getStoreId();
        
        $data = $this->getUrl('Base_ProductUnit', 'lists', null);
        
        foreach ($data['data']['items'] as $k=>$datum)
        {
            $data['data']['items'][$k]['name'] = $datum['unit_name'];
        }
        $this->render('default', $data['data'], $data['msg'], $data['status']);
        
    }
    
    
    
    public function listExpressId()
    {
        $_POST['store_id'] = Zero_Perm::getStoreId();
        $_POST['express_enable'] = 1;
        $_POST['rows'] = 99999;
        
        $data = $this->getUrl('Base_Express', 'lists', null);
        
        foreach ($data['data']['items'] as $k=>$datum)
        {
            $data['data']['items'][$k]['name'] = $datum['express_name'];
        }
        
        $this->render('default', $data['data'], $data['msg'], $data['status']);
        
    }


    public function listDistributorLevelId()
    {
        $data = $this->getUrl('Supplier_Grade', 'lists');

        foreach ($data['data']['items'] as $k=>$datum)
        {
            $data['data']['items'][$k]['name'] = $datum['distributor_level_name'].":".$datum['distributor_level_discount_rate']."%";
        }
        $this->render('default', $data['data'], $data['msg'], $data['status']);

    }
}
?>


