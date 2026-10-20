<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * @author     Javi <javi@xunyou021.com>
 */
class Api_Base_ProductAssistCtl extends Api_Controller
{
    public $baseProductAssistModel = null;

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

        $this->baseProductAssistModel = new Base_ProductAssistModel();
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

		$type_id = i('type_id');

		$data = $this->baseProductAssistModel->getLists(array('type_id'=>$type_id), $sort);

		$data['items'] = Base_ProductAssistItemModel::getInstance()->fixProductAssistItem( $data['items'] );
		$this->render('default', $data);
    }


	/**
	 * 读取
	 *
	 * @access public
	 */
	public function get()
	{
		$user_id = Zero_Perm::getUserId();

		$assist_id_str = s('assist_id');
		$assist_id_row = explode(',', $assist_id_str);

		//权限判断

		$rows = $this->baseProductAssistModel->get($assist_id_row);

		$this->render('default', $rows);
	}

	/**
	 * 添加
	 *
	 * @access public
	 */
	public function save()
	{
		$data['assist_id']              = i('assist_id')                  ; // 辅助属性id
		$data['assist_name']            = s('assist_name')                ; // 辅助属性名称
		$data['type_id']                = i('type_id')                    ; // 所属类型id
		$data['assist_item']            = s('assist_item')                ; // 辅助属性值列
		$data['assist_is_search']       = i('assist_is_search')           ; // 是否被搜索。0为不搜索、1为搜索
		$data['assist_format']          = s('assist_format')              ; // 显示类型-根据检索需要checkbox多选类型要使用，不使用搜索引擎如何高效？
		$data['assist_order']           = i('assist_order')               ; // 排序
	
		$type_id = $data['type_id'];

		$Base_ProductTypeModel = new Base_ProductTypeModel();

		if ($type_id && $base_type_row = $Base_ProductTypeModel->getOne($type_id))
		{
			$assist_id = $this->baseProductAssistModel->save($data, true);


			$Base_ProductAssistItemModel = new Base_ProductAssistItemModel();
			$assist_item_id_del_row = $Base_ProductAssistItemModel->findKey(array('assist_id'=>$assist_id));
			
			
			$assist_item_rows = explode(',',$data['assist_item']);
			// $assist_item_rows = r('assist_item_rows');
			// foreach ($assist_item_rows as $key=>$assist_item_row)
			// {
			// 	$assist_item_rows[$key]['assist_item_order'] = intval($assist_item_row['assist_item_order']);
			// 	$assist_item_rows[$key]['assist_id'] = $assist_id;

			// 	if ($assist_item_row['assist_item_id'] && (false!==($del_key=array_search($assist_item_row['assist_item_id'], $assist_item_id_del_row))))
			// 	{
			// 		unset($assist_item_id_del_row[$del_key]);
			// 	}

			// }
			// $assist_item_res = $Base_ProductAssistItemModel->find(array('assist_id'=>$assist_id));
			// $assist_item_id_del_row = [];
			// if( $assist_item_res ){
			// 	foreach ($assist_item_res as $key => $val ) {
			// 		if( !in_array($val['assist_item_name'], $assist_item_rows) ){
			// 			$assist_item_id_del_row[] = $val['assist_item_id'];
			// 		}
			// 	}
			// }

			//删除items
			// $flag = $Base_ProductAssistItemModel->remove($assist_item_id_del_row);
			
			$assist_item_data = array();
			foreach ($assist_item_rows as $key => $assist_item_row ) {
				$assist_item_data[$key]['assist_id'] = $assist_id;
				$assist_item_data[$key]['assist_item_name'] = $assist_item_row;
			}
			$data['assist_item_row'] = $assist_item_data;
			
			//添加修改属性值
			$Base_ProductAssistItemModel->save($assist_item_data);

			//修改表
			if (!$data['assist_id'] && $assist_id)
			{
				//
				//$Product_AssistDataModel = new Product_AssistDataModel($data['type_id']);
				//$flag = $Product_AssistDataModel->addProductTypeDataTableField($assist_id, $data['type_id']);
			}
   
			
			if (!in_array($assist_id, $base_type_row['type_assist_ids']))
            {
                $base_type_row['type_assist_ids'][] = $assist_id;
                $Base_ProductTypeModel->edit($type_id, array('type_assist_ids'=>$base_type_row['type_assist_ids']));
            }
		}

		if ($assist_id)
		{
			$msg = __('操作成功');
			$status = 200;
		}
		else
		{
			$msg = __('操作失败');
			$status = 250;
		}

		$data['assist_id'] = $assist_id;

		$this->render('default', $data, $msg, $status);
	}

	/**
	 * 删除操作
	 *
	 * @access public
	 */
	public function remove()
	{
		$assist_id = i('assist_id');
        
        $assist_row = $this->baseProductAssistModel->getOne($assist_id);
        
		//权限判断
        $type_id = $assist_row['type_id'];
        $Base_ProductTypeModel = new Base_ProductTypeModel();
        $base_type_row = $Base_ProductTypeModel->getOne($type_id);
        
        foreach( $base_type_row['type_assist_ids'] as $k=>$v) {
            if($assist_id == $v) unset($base_type_row['type_assist_ids'][$k]);
        }
        
        $Base_ProductTypeModel->edit($type_id, array('type_assist_ids'=>$base_type_row['type_assist_ids']));

		$flag = $this->baseProductAssistModel->removeAssist($assist_id);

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

		$data['assist_id'] = array($assist_id);

		$this->render('default', $data, $msg, $status);
	}


	/**
	 * 编辑属性值
	 *
	 * @access public
	 */
	public function  edit()
	{
		
		$assist_id = i('assist_id')  ; // 辅助属性id
		if($assist_id >0){

		}else{
            $data = array();
            $msg = "缺少参数";
            $status = 250 ;

            return $this->render('default', $data, $msg, $status);
		}

	
		$data = array();
		$data['assist_name']            = s('assist_name')                ; // 辅助属性名称
		//$data['type_id']                = i('type_id')                    ; // 所属类型id
		$data['assist_item']            = s('assist_item')                ; // 辅助属性值列
		//$data['assist_is_search']       = i('assist_is_search')           ; // 是否被搜索。0为不搜索、1为搜索
		$data['assist_format']          = s('assist_format')              ; //
		$data['assist_order']           = i('assist_order')               ; // 排序
		// $type_id = $data['type_id'];
        

        $Base_ProductAssistItemModel = new Base_ProductAssistItemModel();
		$Base_ProductTypeModel = new Base_ProductTypeModel();

		

		

		$assist_item = explode(',',$data['assist_item']);
		if($assist_item){

		}else{

			$data = array();
	        $msg = "数值不能为空";
	        $status = 250 ;
	 		return $this->render('default', $data, $msg, $status);
		}
        
        // 过滤规格名称信
        // 整理规格信息
	    $assist_item_rows = array();
	    foreach($assist_item as $k=>$v){
              $v = trim($v);
              if($v){
              	 $assist_item_rows[] = $v ;
              }   
	    }
	    // 去除重复的值
	    $assist_item_rows = array_unique($assist_item_rows);
	    $assist_item_rows = array_values($assist_item_rows);
	    $data['assist_item'] = implode(",",$assist_item_rows);

        
        $flag  = true ;
		 $this->baseProductAssistModel->sql->startTransactionDb();
          $data["uptime"] = time();
		$flag1  = $this->baseProductAssistModel->edit($assist_id,$data);
		$flag = $flag && $flag1 ;
        
        // 查询属性值
        // 当前现有的数值
        $where = array();
        $where["assist_id"] =  $assist_id ;
		$assist_item_old_row = $Base_ProductAssistItemModel->find($where);


	
        $newAssItemIds = array();
		foreach($assist_item_rows as $key => $assist_item_row ) {
				// 查询，查到了就更新，查不到就添加保存
				$assist_item_row = trim($assist_item_row);
				$where  = array();
				$where["assist_id"] =   $assist_id; 
				//$where["assist_item_name"] =   $assist_item_row; 
				$where["assist_item_order"] =   $key ;
				$onetItem = $Base_ProductAssistItemModel->findOne($where);
				if($onetItem){
                    
                    $assist_item_id =  $onetItem["assist_item_id"]; 
                    $assist_item_data = array();
				    $assist_item_data['assist_item_order'] =  $key ;
				    $assist_item_data['assist_item_name'] =  $assist_item_row ;
				    $assist_item_data['uptime'] =  time() ;
					$flag1 = $Base_ProductAssistItemModel->edit($assist_item_id ,$assist_item_data);

					$flag = $flag && $flag1 ;


					$newAssItemIds[] = $assist_item_id ;
				}else{


                    $assist_item_data = array();
                    $assist_item_data['assist_id'] = $assist_id;
				    $assist_item_data['assist_item_name'] = $assist_item_row;
				    $assist_item_data['assist_item_order'] =  $key ;
					$itemid = $Base_ProductAssistItemModel->save($assist_item_data,true);


					$flag = $flag && $itemid ;

					$newAssItemIds[] = $itemid ;
				}

		}



		// 删除多余的属性值
	    // 关于删除的问题，可以手动删除，也可以这个地方自动删除，看情况。
		
		foreach($assist_item_old_row as $k=>$v){
             
             $assist_item_name = $v["assist_item_name"] ;
             $assist_item_id = $v["assist_item_id"] ;
             $assist_item_row = trim($assist_item_row);
             if(!in_array($assist_item_id,$newAssItemIds)){
              // 不在这个里面就删除掉
              $flag2 = $Base_ProductAssistItemModel->remove($assist_item_id);

              $flag = $flag && $flag2 ;
             }
		}
		

         if ($flag && $this->baseProductAssistModel->sql->commitDb()) {
           
           $msg = __('操作成功');
		   $status = 200;


         }else{

            $this->baseProductAssistModel->sql->rollBackDb();
            $msg = __('操作失败');
			$status = 250;
         }


		

		$data['assist_id'] = $assist_id;
		$this->render('default', $data, $msg, $status);
	}




}
?>