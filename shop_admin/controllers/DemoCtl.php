<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * @author     Javi <javi@xunyou021.com>
 */
class DemoCtl extends Zero_Api_AdminController
{   

    public function __construct(&$ctl, $met, $typ)
    {
       
        parent::__construct($ctl, $met, $typ);

    }

    public function setting(){
        $this->render('demo');
    }


    public function form(){
        $this->render('demo');
    }   


    public function table(){
        $this->render('demo');
    }

    public function radio() {
        $this->render('demo');
    }

    public function g(){

        $menu = Base_MenuModel::getInstance()->find(['menu_role'=>1],['menu_id'=>'desc']);
       
    
        foreach ($menu as $key => $value) {
            
        
            $add_row['rights_id'] = $value['menu_id'];
            $add_row['rights_name'] = $value['menu_name'];
            $add_row['rights_parent_id'] = $value['menu_parent_id'];
            $add_row['rights_remark'] = $value['menu_name'];
            $add_row['rights_order'] = $value['menu_order'];
            
            $flag = Rights_BaseModel::getInstance()->add( $add_row );

            
        }
       
        
    }

}
?>