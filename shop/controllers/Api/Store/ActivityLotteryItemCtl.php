<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 活动-通过插件实现控制器
 *
 * @package    Controller
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-06-24, Javi
 * @request int $activity_id 活动编号
 * @request int $store_id 店铺编号
 * @request int $store_id 用户编号
 * @request string $activity_name 活动名称
 * @request string $activity_title 活动标题
 * @request string $activity_remark 活动说明
 * @request int $activity_combo_id 套餐编号
 * @request int $activity_type_id 活动类型
 * @request string $activity_starttime 活动开始时间
 * @request string $activity_endtime 活动结束时间
 * @request int $activity_state 活动状态(ENUM):0-未开启;1-正常;2-已结束;3-管理员关闭
 * @request string $activity_rule 活动规则(json):不检索{rule_id:{}, rule_id:{}},统一解析规则{"requirement":{"buy":{"item":[1,2,3],"subtotal":"通过计算修正满足的条件"}},"rule":[{"total":100,"max_num":1,"item":{"1":1,"1200":3}},{"total":200,"max_num":1,"item":{"1":1,"1200":3}}]}
 */
class Api_Store_ActivityLotteryItemCtl extends Api_Controller
{
    /* @var $storeActivityBaseModel Store_ActivityBaseModel */
    public $storeActivityBaseModel = null;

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

        //$this->storeActivityBaseModel = new Store_ActivityBaseModel();
        $this->storeActivityBaseModel = Store_ActivityBaseModel::getInstance();

        $this->model = $this->storeActivityBaseModel;
    }

    /**
     * 活动-通过插件实现首页
     *
     * @access public
     */
    public function index()
    {
        $this->render('default');
    }

    /**
     * 活动-通过插件实现管理界面
     *
     * @access public
     */
    public function manage()
    {
        $this->render('manage');
    }


    public function listsLotteryItems()
    {
        $activity_id = s('activity_id');

        $activity_row = $this->storeActivityBaseModel->getOne($activity_id);

        $lottery_award_rows =  $activity_row['activity_rule']['lottery_award'];

        $data          = array();
        $data['items'] = array();
        foreach($lottery_award_rows as $key=>$val) {
            $data['items'][$key]['index']                  = $key;
            $data['items'][$key]['awards_name']            = $val['awards_name'];
            $data['items'][$key]['awards_quantity']        = $val['awards_quantity'];
            $data['items'][$key]['awards_remain_quantity'] = $val['awards_remain_quantity'];
            $data['items'][$key]['awards_image']           = $val['awards_image'];
            $data['items'][$key]['awards_probability']     = $val['awards_probability'];
            $data['items'][$key]['awards_title']           = $val['awards_title'];
            $data['items'][$key]['awards_enable']          = $val['awards_enable'];
            $data['items'][$key]['awards_type']            = $val['awards_type'];
        }
        $data["page"]    = 1;
        $data["total"]   = 1;
        $data["records"] = count($lottery_award_rows);

        $this->render('default', $data);

    }

    public function removeLotteryItem()
    {

        $activity_id = i('activity_id'); //活动编号 ","分割
        $index       = i('index'); //活动编号 ","分割
        $data        = array();

        //权限判断
        $store_id = Zero_Perm::getStoreId();

        $row = $this->storeActivityBaseModel->getOne($activity_id);
        if (Zero_Perm::checkDataRights($store_id, $row, 'store_id')) {

            unset($row['id']);
            unset($row['activity_rule']['lottery_award'][$index]);
            $row['activity_rule']['lottery_award'] = array_values($row['activity_rule']['lottery_award']);

            $flag = $this->storeActivityBaseModel->edit($activity_id, $row);

            if ($flag !== FALSE) {
                $data['index'] = array($index);
                $msg           = __('操作成功');
                $status        = 200;
            } else {
                $msg    = __('操作失败');
                $status = 250;
            }

        } else {
            $msg = __('操作失败');
            $status = 250;
        }

        $this->render('default', $data, $msg, $status);

    }


    public function saveLotteryItem()
    {
        $activity_id                    = i('activity_id'); //活动编号 ","分割
        $index                          = i('index'); //活动编号 ","分割
        $data['awards_name']            = s('awards_name');
        $data['awards_quantity']        = i('awards_quantity');
        $data['awards_remain_quantity'] = i('awards_remain_quantity') ? i('awards_remain_quantity') : $data['awards_quantity'];
        $data['awards_image']           = s('awards_image');
        $data['awards_probability']     = s('awards_probability');
        $data['awards_title']           = s('awards_title');
        $data['awards_enable']          = s('awards_enable');
        $data['awards_type']            = s('awards_type');

        //权限判断
        $store_id = Zero_Perm::getStoreId();

        $row = $this->storeActivityBaseModel->getOne($activity_id);
        if (Zero_Perm::checkDataRights($store_id, $row, 'store_id')) {
            if ($index < 0) {
                $index = count($row['activity_rule']['lottery_award']);
            }

            unset($row['id']);
            $row['activity_rule']['lottery_award'][$index] = $data;
            $row['activity_rule']['lottery_award'] = array_values($row['activity_rule']['lottery_award']);
            $flag = $this->storeActivityBaseModel->edit($activity_id, $row);

            if ($flag !== FALSE) {
                $data['index'] = $index;
                $msg        = __('操作成功');
                $status     = 200;
            } else {
                $msg    = __('操作失败');
                $status = 250;
            }

        } else {
            $msg = __('操作失败');
            $status = 250;
        }

        $this->render('default', $data, $msg, $status);
    }



}
