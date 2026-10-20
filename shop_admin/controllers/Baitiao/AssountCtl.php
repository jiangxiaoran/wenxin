<?php if (!defined('ROOT_PATH'))
{
	exit('No Permission');
}

/**
 * @author     Javi <javi@xunyou021.com>
 */
class Baitiao_AssountCtl extends AdminController
{
	public function __construct(&$ctl, $met, $typ)
	{
		
		parent::__construct($ctl, $met, $typ);
	}


    /**
     * 编辑信息
     * @return [type] [description]
     */
	public function returnpayManage(){

	    $editid = s("editid");

	    $Baitiao_RepayrecordModel = new Baitiao_RepayrecordModel();
	    $where = [] ;
        $where["id"] = $editid;
        $recorddetail = $Baitiao_RepayrecordModel ->findOne($where);


        $idcardpicslist = [];
        if($recorddetail && $recorddetail["idcardpics"]){
            $idcardpicslist = explode(",",$recorddetail["idcardpics"]);
        }

        if($recorddetail){
            $recorddetail["retypelabel"] =  Baitiao_RepayrecordModel::retyprLabel($recorddetail["retype"]);
            $recorddetail["verifystatuslabel"] =  Baitiao_RepayrecordModel::verifyLabel($recorddetail["verifystatus"]);
        }


        // 开启的分账方式
        $data = array();
        $data["idcardpicslist"] = $idcardpicslist ;
        $data["info"] = $recorddetail ;
		$this->render('manage',$data);
	}





	
}

?>