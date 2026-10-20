<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 平台推广员控制器
 *
 * @package    Controller
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2018-03-05, Javi
 * @request int $user_id 用户id
 * @request int $user_fans_num 粉丝数量:冗余
 * @request int $user_active 是否有效(BOOL):0-未生效;1-有效
 * @request int $user_time 注册时间
 */
class Api_Distribution_ProportionCtl extends Api_Controller
{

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

        //$this->distributionUserModel = new Distribution_UserModel();
    }

 
     
    public function proportionList(){
        $page = i('page',1);
        $rows = i('rows',10);
        $Distribution_ProportionModel = new Distribution_ProportionModel();
        $data = $Distribution_ProportionModel->lists(array(),array(),$page,$rows);
        foreach ($data['items'] as $key => $value) {
           $data['items'][$key]['one_config'] = '初级:'.$value['one_primary'].'%  中级：'.$value['one_intermediate'].'%  高级：'.$value['one_senior'].'%';
           $data['items'][$key]['two_config'] = '初级:'.$value['two_primary'].'%  中级：'.$value['two_intermediate'].'%  高级：'.$value['two_senior'].'%';
           $data['items'][$key]['three_config'] = '初级:'.$value['three_primary'].'%  中级：'.$value['three_intermediate'].'%  高级：'.$value['three_senior'].'%';
        }
        $this->render('default', $data);
    }

    public function addProportions(){
        $add_row = array();
        $add_row['one_primary'] = i('one_primary');
        $add_row['one_intermediate'] = i('one_intermediate');
        $add_row['one_senior'] = i('one_senior');    
        $add_row['two_primary'] = i('two_primary');
        $add_row['two_intermediate'] = i('two_intermediate');
        $add_row['two_senior'] = i('two_senior');    
        $add_row['three_primary'] = i('three_primary');
        $add_row['three_intermediate'] = i('three_intermediate');
        $add_row['three_senior'] = i('three_senior');
        $add_row['name'] = s('name');
        $add_row['add_time'] = get_date();
        $Distribution_ProportionModel = new Distribution_ProportionModel();
        $flag = $Distribution_ProportionModel->add($add_row);
        if($flag){
            $status = 200;
            $msg = '操作成功';
        }else{
            $status = 250;
            $msg = '操作失败';
        }
        $this->render('default',array(),$msg, $status);
    }

    public function editProportions(){
        $edit_row = array();
        $id = i('id');
        $edit_row['one_primary'] = f('one_primary');
        $edit_row['one_intermediate'] = f('one_intermediate');
        $edit_row['one_senior'] = f('one_senior');
        $edit_row['two_primary'] = f('two_primary');
        $edit_row['two_intermediate'] = f('two_intermediate');
        $edit_row['two_senior'] = f('two_senior');
        $edit_row['three_primary'] = f('three_primary');
        $edit_row['three_intermediate'] = f('three_intermediate');
        $edit_row['three_senior'] = f('three_senior');
        $edit_row['name'] = s('name');
        $edit_row['add_time'] = get_date();
        $Distribution_ProportionModel = new Distribution_ProportionModel();
        $flag = $Distribution_ProportionModel->edit($id,$edit_row);
        if($flag){
            $status = 200;
            $msg = '操作成功';
        }else{
            $status = 250;
            $msg = '操作失败';
        }
        $this->render('default',array(),$msg, $status);
    }

    public function remove(){
        $id = i('id');
        $Distribution_ProportionModel = new Distribution_ProportionModel();
        $flag = $Distribution_ProportionModel->remove($id);
        if($flag){
            $status = 200;
            $msg = '操作成功';
        }else{
            $status = 250;
            $msg = '操作失败';
        }
        $this->render('default',array(),$msg, $status);
    }

    
}
