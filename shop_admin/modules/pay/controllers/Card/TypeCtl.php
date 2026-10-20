<?php if (!defined('ROOT_PATH')) exit('No Permission');
class Card_TypeCtl extends PayAdminController
{
    /**
     * 卡片基础信息首页
     * 
     * @access public
     */
    public function index()
    {
        $this->render('default');
    }
    
    /**
     * 卡片基础信息管理界面
     * 
     * @access public
     */
    public function manage()
    {
        $this->render('manage');
    }
    
    /**
     * 生成卡片
     *
     * @access public
     */
    public function generate()
    {
        $this->render('manage');
    }
    public function pushlist()
    {
        $page = i('page', 1);  //当前页码
        $rows = i('rows', 999999999); //每页记录条数
        $sort = grid_sort();

        $data = Card_TypeModel::getInstance()->getLists();

        foreach ($data['items'] as $key=>$val )
        {
            $data['items'][$key]['card_type_prize_desc']="额度:".$val['card_type_prize']['c']."积分：".$val['card_type_prize']['p']."金额：".$val['card_type_prize']['m'];
        }

//echo "<pre>";print_r($data['items']);die;
        if (i('export', 0) === 1) {

            $doc[] = ['充值卡名称', '充值卡内容', '类型描述', '有效开始时间', '有效结束时间'];
            foreach ($data['items'] as $one) {
                $doc[] = [
                    $one['card_type_name'],
                    $one['card_type_prize_desc'],
                    $one['card_type_desc'],
                    $one['card_type_starttime'],
                    $one['card_type_endtime'],
                ];
            }

            Tool_Excel::header_file($doc, '充值卡管理.xls', '充值卡管理');
            exit();
        }
    }
}
