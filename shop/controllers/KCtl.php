<?php if (!defined('ROOT_PATH')) {
    exit('No Permission');
}
class KCtl extends PlatformController
{
    /**
     * Constructor
     *
     * @global string $themes 视图风格
     * @param  string $ctl 控制器目录
     * @param  string $met 控制器方法
     * @param  string $typ 返回数据类型
     * @access public
     */
    public function __construct(&$ctl, $met, $typ)
    {
        parent::__construct($ctl, $met, $typ);


    }
    public function k()
    {
      $data['store_grade_id']      = 1003           ;
      $data['store_grade_name']    = '白金店铺'          ;
      $data['store_grade_fee']     = 1003          ;
      $data['store_grade_desc']    = 212121        ;
      $data['store_grade_product_limit']    = 212121         ;
      $data['store_grade_album_limit']      = 2121           ;
      $data['store_grade_sort']      = 21          ;
      $flag=Base_StoreGradeModel::getInstance()->save($data);
      var_dump($flag);die;
      var_dump(Base_StoreGradeModel::getInstance());die;
    }

  }
