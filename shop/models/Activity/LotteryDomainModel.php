<?php if (!defined('ROOT_PATH')) exit('No Permission');

/**
 * 拼团记录模型
 *
 * @category   Framework
 * @package    Model
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2018-01-09, Javi
 * @version    1.0
 * @todo
 */
class Activity_LotteryDomainModel
{
    private $prize_arr   = array();
    private $lotteryAward   = array();
    private $awardsProbability   = array();
    private $activity_id = null;
    private $user_id     = null;

    /**
     * @return array
     * @throws Exception
     */
    public function getPrizeArr()
    {
        if (!$this->prize_arr) {
            throw new Exception(__('奖品信息错误'));
        }
        return $this->prize_arr;
    }

    /**
     * @param $prize_rows
     * @return Activity_LotteryDomainModel
     */
    public function setPrizeArr($prize_rows)
    {
        $this->lotteryAward = $prize_rows;
        
        foreach ($prize_rows as $key => $prize_row) {
            //if ($prize_row['awards_remain_quantity'] > 0 && $prize_row['awards_enable']) {
            if ($prize_row['awards_enable']) {
                array_push($this->prize_arr, array(
                    'index'        => $key,
                    'prize'        => $prize_row['awards_name'],
                    'v'            => $prize_row['awards_quantity'],
                    'awards_remain_quantity' => $prize_row['awards_remain_quantity'],
                    'awards_image' => $prize_row['awards_image'],
                    'awards_title' => $prize_row['awards_title'],
                ));
    
                $this->awardsProbability[$key] = $prize_row['awards_probability'];
            }
        }
        return $this;
    }


    /**
     * @param int $user_id
     * @return Activity_LotteryDomainModel
     */
    public function setUserId($user_id)
    {
        $this->user_id = $user_id;
        return $this;
    }

    /**
     * @return int
     * @throws Exception
     */
    public function getUserId()
    {
        if (!$this->user_id) {
            throw new Exception(__('用户ID错误'));
        }
        return $this->user_id;
    }

    /**
     * @return int
     * @throws Exception
     */
    public function getActivityId()
    {
        if (!$this->activity_id) {
            throw new Exception(__('活动ID错误'));
        }
        return $this->activity_id;
    }

    /**
     * @param int $activity_id
     * @return Activity_LotteryDomainModel
     */
    public function setActivityId($activity_id)
    {
        $this->activity_id = $activity_id;
        return $this;
    }


    /**
     * 判断是否中奖
     *
     * @return int|string
     */
    private function getAwardIndex()
    {
        $result = false;
    
        $rand_key = Zero_Utils_Check::getProbabilityKey($this->awardsProbability);
        if (false === $rand_key)
        {
            $result = false;
        }
        else
        {
            $rate = $this->awardsProbability[$rand_key];
            
            //中奖判断，判断当前商品是否还有。
            if ($this->lotteryAward[$rand_key]['awards_remain_quantity']>0 && true === Zero_Utils_Check::probability($rate))
            {
                $result = $rand_key;
            }
            else
            {
                $result = false;
            }
        }
        
        return $result;
    }

    /**
     * @param $index
     * @return bool
     * @throws Exception
     */
    private function editLotteryHistoryModel($index)
    {
        return Activity_LotteryHistoryModel::getInstance()
                                           ->add(array(
                                               'user_id'        => $this->getUserId(),
                                               'alh_item_id'    => $index,
                                               'activity_id'    => $this->getActivityId(),
                                               'alh_date'       => get_date(),
                                               'alh_datetime'   => get_datetime(),
                                               'alh_award_flag' => 1
                                           ));
    }

    /**
     * @param $index
     * @return bool
     * @throws Exception
     */
    private function editLotteryNumber($index)
    {
        $Store_ActivityBaseModel = Store_ActivityBaseModel::getInstance();

        $activity_row = $Store_ActivityBaseModel->getOne($this->getActivityId());
        unset($activity_row['id']);

        if (isset($activity_row['activity_rule']['lottery_award'][$index]['awards_remain_quantity'])) {
            $activity_row['activity_rule']['lottery_award'][$index]['awards_remain_quantity'] = $activity_row['activity_rule']['lottery_award'][$index]['awards_remain_quantity'] - 1;
        } else {
            $activity_row['activity_rule']['lottery_award'][$index]['awards_remain_quantity'] = $activity_row['activity_rule']['lottery_award'][$index]['awards_quantity'] - 1;
        }

        if ($activity_row['activity_rule']['lottery_award'][$index]['awards_remain_quantity'] < 0) {
            throw new Exception(__('剩余奖品数错误'));
        }

        return $Store_ActivityBaseModel->edit($this->getActivityId(), $activity_row);
    }

    /**
     * @return mixed 获取到奖品名称或者为false
     * @throws Exception
     */
    public function getPrize()
    {
        $rs_row = array();
    
        $lottery_award_index = $this->getAwardIndex(); //根据概率获取奖项id

        if (false === $lottery_award_index)
        {
            //未中奖
            $flag = Activity_LotteryHistoryModel::getInstance()
                ->add(array(
                          'user_id'      => $this->getUserId(),
                          'alh_item_id'  => 0,
                          'activity_id'  => $this->getActivityId(),
                          'alh_date'     => get_date(),
                          'alh_datetime' => get_datetime(),
                          'alh_award_flag' => 0
                      ));
            if (FALSE === check_rs($flag, $rs_row)) {
                throw new Exception(__('抽奖历史记录修改失败'));
            }
    
    
            return is_ok($rs_row) ? array() : FALSE;
        }
        else
        {
            $flag = $this->editLotteryHistoryModel($lottery_award_index);
            if (FALSE === check_rs($flag, $rs_row)) {
                throw new Exception(__('抽奖历史记录修改失败'));
            }
    
            $flag = $this->editLotteryNumber($lottery_award_index);
            if (FALSE === check_rs($flag, $rs_row)) {
                throw new Exception(__('抽奖数量修改失败'));
            }
    
    
            $data =  $this->lotteryAward[$lottery_award_index];
            $data['index'] = $lottery_award_index;
            $data['prize'] = $data['awards_name'];
            $data['v'] = $data['awards_quantity'];

            
            return is_ok($rs_row) ? $data : FALSE;
        }
    }

}
