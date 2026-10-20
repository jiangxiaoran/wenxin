<?php if (!defined('ROOT_PATH')) exit('No Permission');

class Exam_RecordCtl extends AdminController
{
    /**
     * 退款退货-未发货退款，发货退货,卖家也可以决定不退货退款，买家申请退款不支持。卖家可以主动退款。首页
     *
     * @access public
     */
    public function index()
    {
        $data = array();

        $this->render('default', $data);
    }

    /**
     * 编辑
     *
     * @access public
     */
    public function manage()
    {
        $data = array();

        $this->render('manage', $data);
    }
    public function detail()
    {
        $id = s("id") ;

        $Exam_AnswerModel = Exam_AnswerModel::getInstance();
        $Exam_ItemModel   = Exam_ItemModel::getInstance();
        $exammodel = new Exam_BaseModel();
        $model = new Exam_UserModel();
        $where = [] ;
        $where["record_id"] =  $id ;
        $base = $model ->findOne($where);

        $contents = [] ;
        if($base["contents"]){
            $contents = json_decode($base["contents"],true);
        }
        
        $data = array();
        $data['items'] = $contents;
        $this->render('default', $data);
    }






}
