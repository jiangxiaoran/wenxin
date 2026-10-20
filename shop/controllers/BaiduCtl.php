<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * @author     Javi <javi@xunyou021.com>
 */
class BaiduCtl extends PlatformController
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
        $this->name = 'home';
    }
    
    /**
     *  语音识别
     *
     * @access public
    */
    public function speeks(){

        $model = new BaiduHelper();
        $res = $model ->speck();
        $data = [] ;
        if($res){
            $data["res"] = $res ;
        }else{
            $data["res"] = [] ;
        }
        $this->render('default', $data);
    }


    
}
?>