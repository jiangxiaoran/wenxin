<?php if (!defined('ROOT_PATH')) exit('No Permission');
class Card_InfoCtl extends PayAdminController
{

    /**
     * 卡片信息首页
     * 
     * @access public
     */
    public function index()
    {
        $this->render('default');
    }
    
    /**
     * 卡片信息管理界面
     * 
     * @access public
     */
    public function manage()
    {
        $this->render('manage');
    }
    public function pushlist()
    {

        $page = i('page', 1);  //当前页码
        $rows = i('rows', 500); //每页记录条数
        $sort = grid_sort();

        $column_row = array();

        if($card_type_ids = i('card_type_id'))
        {
            $column_row['card_type_id'] = $card_type_ids;
        }


        $data['items'] =  Card_InfoModel::getInstance()->getALL($column_row, $sort, $page, $rows);

        $card_type_id = array_column_unique($data['items'],'card_type_id');

        $card_type_row = Card_TypeModel::getInstance()->getOne($card_type_id);

        $media_id_row = array_column_unique($data['items'],'card_media_id');
        $card_media_row = Card_MediaModel::getInstance()->get($media_id_row);

        foreach($data['items'] as $k=>$item)
        {
            $data['items'][$k]['card_type_name'] = $card_type_row['card_type_name'];
            $data['items'][$k]['card_media_name'] = $card_media_row[$item['card_media_id']]['card_media_name'];

        }

//echo "<pre>";print_r($data['items']);die;
        if (i('export', 0) === 1) {

            $doc[] = ['卡片激活码', '卡片名', '使用时间', '卡牌生成时间'];
            foreach ($data['items'] as $one) {
                $doc[] = [
                    $one['card_code'],
                    $one['card_type_name'],
                    $one['card_fetch_time'],
                    $one['card_time']
                ];
            }

            Tool_Excel::header_file($doc, '充值卡详情.xls', '充值卡详情');
            exit();
        }
    }

}
