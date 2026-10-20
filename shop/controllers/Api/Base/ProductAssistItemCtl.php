<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * @author     Javi <javi@xunyou021.com>
 */
class Api_Base_ProductAssistItemCtl extends Api_Controller
{
    public $baseProductAssistItemModel = null;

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

        $this->baseProductAssistItemModel = new Base_ProductAssistItemModel();
    }

    /**
     * 列表数据
     * 
     * @access public
     */
    public function lists()
    {
        $user_id = Zero_Perm::getUserId();

		$sort = grid_sort();

		$data = $this->baseProductAssistItemModel->getLists(array('assist_id'=>i('assist_id')), $sort);

		$this->render('default', $data);
    }

    /**
     * 修改
     *
     * @access public
     */
    public function save()
    {
        $data['assist_item_id']         = i('assist_item_id')             ; // 辅助属性id      
        $data['assist_item_name']       = s('assist_item_name')           ; // 辅助属性值名称  
        $data['assist_id']              = i('assist_id')                  ; // 所属属性id      
        $data['assist_item_order']      = i('assist_item_order')          ; // 辅助属性值排序  


		$assist_item_id = $data['assist_item_id'];
		$data_rs = $data;
        unset($data['assist_item_id']);

		//权限判断

        $flag = $this->baseProductAssistItemModel->edit($assist_item_id, $data);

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

        $this->render('default', $data_rs, $msg, $status);
    }

     /**
     * 删除快递
     *
     * @access public
     */
    public function remove()
    {
        $assist_item_id = id('assist_item_id'); //快递公司Id
        
        //权限判断
        $user_id = Zero_Perm::getUserId();
        
        if (Zero_Api_Controller::getPlantformRole())
        {   
            $rs_row = array();

            $this->baseProductAssistItemModel->sql->startTransactionDb();

            $row  = $this->baseProductAssistItemModel->getOne($assist_item_id);

            $flag = $this->baseProductAssistItemModel->remove($assist_item_id);
            check_rs($flag, $rs_row);

            $assist_id = $row['assist_id'];
            $rows = $this->baseProductAssistItemModel->find(array('assist_id'=>$assist_id));
            $assist_item_rows = array_column($rows, 'assist_item_name');
            $assist_item = implode(',',$assist_item_rows);

            $flag = Base_ProductAssistModel::getInstance()->edit($assist_id,['assist_item'=>$assist_item]);
            check_rs($flag, $rs_row);

            $data['assist'] = Base_ProductAssistModel::getInstance()->getOne($assist_id);
            $data['assist']['assist_item_row'] = array_values($rows);
            
            if (is_ok($rs_row) && $this->baseProductAssistItemModel->sql->commitDb()) {
                $msg    = __('操作成功');
                $status = 200;
            } else {
                $this->baseProductAssistItemModel->sql->rollBackDb();
                $msg    = __('操作失败');
                $status = 250;
            }
        }
        else
        {
            $msg = __('操作失败');
            $status = 250;
        }
        
        $data['assist_item_id'] = $assist_item_id;

        $this->render('default', $data, $msg, $status);
    }
}
?>