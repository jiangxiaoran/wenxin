<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 采购订单控制器
 *
 * @package    Controller
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-06-22, Javi
 * @request string $po_id 购货(退货)单id
 * @request string $po_number 购货(退货)编号
 * @request int $po_checked 是否审核  - 1:checked:已审核  0:non-checked:未审核
 * @request string $po_date 单据日期
 * @request string $po_modify_time 更新时间
 * @request string $pol_time 创建时间
 * @request int $store_id 所属店铺
 * @request int $supplier_id 供应商
 * @request string $po_remark 备注
 * @request int $employee_id 采购员
 * @request int $admin_id 制单人
 * @request float $po_other_money 其他金额
 * @request float $po_amount 应付金额
 * @request string $po_items 采购商品信息
 */
class Api_Stock_PoCtl extends Api_Controller
{
    /* @var $stockPoModel Stock_PoModel */
    public $stockPoModel = null;

    /**
     * Constructor
     *
     * @param  string $ctl 控制器目录
     * @param  string $met 控制器方法
     * @param  string $typ 返回数据类型
     * @access public
     */
    public function __construct(&$ctl, $met, $typ)
    {
        parent::__construct($ctl, $met, $typ);

        //$this->stockPoModel = new Stock_PoModel();
        $this->stockPoModel = Stock_PoModel::getInstance();
        
        $this->model = $this->stockPoModel;
    }

    /**
     * 采购订单列表数据
     * 
     * @access public
     */
    public function lists()
    {

        $page = i('page', 1);  //当前页码
        $rows = i('rows', 500); //每页记录条数
        $sort = grid_sort();

        $column_row = array();


        if($po_id = s('po_id'))
        {
            $column_row['po_id'] = $po_id;
        }


        $po_checked = i('po_checked');

        if($po_checked != 2)
        {
            $column_row['po_checked'] = $po_checked;
        }

        //权限判断
        if (!Zero_Api_Controller::getPlantformRole())
        {
            $store_id = Zero_Perm::getStoreId();
            $column_row['store_id'] = $store_id;
        }
    

        $data = $this->stockPoModel->getLists($column_row, $sort, $page, $rows);

        $this->render('default', $data);
    }

    /**
     * 读取采购订单
     * 
     * @access public
     */
    public function get()
    {
        $po_id_str = s('po_id'); //购货(退货)单id ","分割
        $po_id_row = explode(',', $po_id_str);

        $rows = $this->stockPoModel->get($po_id_row);

        //权限判断
        if (!Zero_Api_Controller::getPlantformRole())
        {
            $store_id = Zero_Perm::getStoreId();
    
            if (!Zero_Perm::checkDataRights($store_id, $rows, 'store_id'))
            {
                $rows = array();
            }
        }
        

        $this->render('default', $rows);
    }

    /**
     * 添加采购订单
     *
     * @access public
     */
    public function add()
    {

        $type_code =  StateCode::getCode(i('bill_type_id'));
        $po_id = Number_SeqModel::getInstance()->createNextSeq(sprintf('%s-%s-', $type_code, date('Ymd')));

        $data['po_id'] = $po_id;
        $data['po_number'] = $po_id;
        $data['po_checked']             = 0                               ; // 是否审核  - 1:checked:已审核  0:non-checked:未审核
        $data['po_date']                = s('po_date')                    ; // 单据日期        
        $data['po_modify_time']         = date('Y-m-d H:i:s',time())      ; // 更新时间
        $data['po_time']               = date('Y-m-d H:i:s',time())      ; // 创建时间
        $data['store_id']               = i('store_id')                   ; // 所属店铺        
        $data['supplier_id']            = i('supplier_id')                ; // 供应商          
        $data['po_remark']              = s('po_remark')                  ; // 备注            
        $data['employee_id']            = i('employee_id')                ; // 采购员          
        $data['admin_id']               = i('admin_id')                   ; // 制单人          
        $data['po_other_money']         = f('po_other_money')             ; // 其他金额        
        $data['po_amount']              = f('po_amount')                  ; // 应付金额        
        $data['po_items']               = r('items')                      ; // 采购商品信息

       //权限判断
        $store_id = Zero_Perm::getStoreId();
        $data['store_id'] = $store_id;

        $po_id = $this->stockPoModel->add($data, true);

        if ($po_id)
        {
            $msg = __('操作成功');
            $status = 200;
        }
        else
        {
            $msg = __('操作失败');
            $status = 250;
        }

        $data['po_id'] = $po_id;

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 删除采购订单
     *
     * @access public
     */
    public function remove()
    {
        $po_id = s('po_id'); //购货(退货)单id ","分割

        if (Zero_Api_Controller::getPlantformRole())
        {
            $row = $this->stockPoModel->getOne($po_id);

            if($row['po_checked'])
            {
                $msg = __('已通过审核，不可删除！');
                $status = 250;
            }
            else
            {

                $flag = $this->stockPoModel->remove($po_id);

                if ($flag !== false)
                {
                    $msg = __('操作成功');
                    $status = 200;
                }
                else
                {
                    $msg = __('操作失败');
                    $status = 250;
                }
            }

        }
        else
        {
            $msg = __('操作失败');
            $status = 250;
        }

        $data['po_id'][] = $po_id;

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 修改采购订单
     *
     * @access public
     */
    public function edit()
    {
        $data['po']['po_id']                  = s('po_id')                      ; // 购货(退货)单id
        $data['po']['po_number']              = s('po_id')                      ; // 购货(退货)编号
        $data['po']['po_checked']             = i('po_checked')                 ; // 是否审核  - 1:checked:已审核  0:non-checked:未审核
        $data['po']['po_date']                = s('po_date')                    ; // 单据日期
        $data['po']['po_modify_time']         = date('Y-m-d H:i:s', time())     ; // 更新时间

        //$data['po']['store_id']               = i('store_id')                   ; // 所属店铺
        $data['po']['supplier_id']            = i('supplier_id')                ; // 供应商
        $data['po']['po_remark']              = s('po_remark')                  ; // 备注
        $data['po']['employee_id']            = i('employee_id')                ; // 采购员
        $data['po']['admin_id']               = i('admin_id')                   ; // 制单人
        $data['po']['po_other_money']         = f('po_other_money')             ; // 其他金额
        $data['po']['po_amount']              = f('po_amount')                  ; // 应付金额
        $data['po']['po_items']               = r('items')                      ; // 采购商品信息

        if($data['po']['po_checked'])
        {
            $data['bill']['warehouse_id'] = i('warehouse_id');
        }

        $po_id = $data['po']['po_id'];
        $data_rs = $data['po'];
        unset($data['po_id']);

        //权限判断
        $store_id = Zero_Perm::getStoreId();

        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($store_id, $rows=$this->stockPoModel->get($po_id), 'store_id'))
        {

            $row = $this->stockPoModel->getOne($po_id);

            if($row['po_checked'])
            {
                $msg = __('已通过审核，不可修改！');
                $status = 250;
            }
            else
            {

                $this->stockPoModel->sql->startTransactionDb();

                $flag = $this->stockPoModel->editPo($po_id, $data);

                if ($flag && $this->stockPoModel->sql->commitDb())
                {
                    $msg = __('操作成功');
                    $status = 200;
                }
                else
                {
                    $this->stockPoModel->sql->rollBackDb();

                    $msg = __('操作失败');
                    $status = 250;
                }
            }
        }
        else
        {
            $msg = __('操作失败');
            $status = 250;
        }

        $this->render('default', $data_rs, $msg, $status);
    }
    
    
}
