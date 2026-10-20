<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 用户好友关系控制器
 *
 * @package    Controller
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-09-01, Javi
 * @request int $user_friend_id 
 * @request int $user_id 用户ID
 * @request int $friend_id 好友id
 * @request string $friend_note 备注名称
 * @request string $user_friend_addtime 添加时间
 * @request int $friend_state 关注状态(ENUM):1-单向关注;2-双向关注
 * @request int $friend_invite 邀请状态(ENUM):0-新邀请;2-处理完成后邀请
 */
class User_FriendCtl extends SnsController
{
    /* @var $userFriendModel User_FriendModel */
    public $userFriendModel = null;
    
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
        
        //$this->userFriendModel = new User_FriendModel();
        $this->userFriendModel = User_FriendModel::getInstance();
        
        $this->model = $this->userFriendModel;
    }
    
    /**
     * 用户好友关系首页
     *
     * @access public
     */
    public function index()
    {
        $this->render('default');
    }
    
    /**
     * 用户好友关系管理界面
     *
     * @access public
     */
    public function manage()
    {
        $this->render('manage');
    }
}
