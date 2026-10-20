<?php if (!defined('ROOT_PATH'))
{
	exit('No Permission');
}

/**
 * @author     Javi <javi@xunyou021.com>
 */
class Separate_AssountCtl extends AdminController
{
	public function __construct(&$ctl, $met, $typ)
	{
		
		parent::__construct($ctl, $met, $typ);
	}



	
    /**
     * 编辑信息
     * @return [type] [description]
     */
	public function manage(){
        $data = $this->getUrl('Separate_Assount', 'getSeparateConfig');

        $accounttype = 0 ;
        if($data['data']['accounttype']){
        	$accounttype = $data['data']['accounttype'] ;
        }
        // 开启的分账方式
        $data = array();
        $data["accounttype"] = $accounttype  ;


		$this->render('manage',$data);


	}

	// 银行卡信息
    public function bankmanage(){

        // 开启的分账方式
        $data = array();
        $this->render('manage',$data);
    }






    //导出
    public function getExportAccountLists()
    {

        $where = " 1=1 ";
        if(s('username')){
            $username = s('username') ;
            $where .="  and username like '%".$username."%'";
        }
        if(s('status')){
            $status = s('status') ;
            $where .="  and status='".$status."' ";
        }

        $sql = "select * from  `shop_store_sepeartaccount`  where  ".$where;

        $Separate_AccountModel = new Separate_AccountModel();
        $result = $Separate_AccountModel ->sql ->getAll( $sql) ;

        $title = '分账账号导出';

        foreach ($result as $k=>$v){


            $typename = "";
            if($v["type"] == "1"){
                $typename = "银联商务";
            }

            $actype = $v["actype"] ;
            $actypename = "";
            if($actype == "1"){
                $actypename = "普通账号";
            }elseif($actype == "2"){
                $actypename = "店铺账号";
            }elseif($actype == "3"){
                $actypename = "供应商账号";
            }

            $statutxt = "";
            $sarr = array();
            $sarr[1] = "启用";
            $sarr[2] = "禁用";
            $sarr[3] = "待审核";

            $statutxt = $sarr[$v["status"]] ;
            $result[$k]["statutxt"] = $statutxt ;
            $result[$k]["actypename"] = $actypename ;
            $result[$k]["typename"] = $typename ;

        }


        $con                      = array();
        $con = $result;
        $this->excelOrder($title,$con);
    }



    public function excelOrder($title,$data)
    {
        ob_end_clean();   //***这里再加一个
        $PHPExcel = new PHPExcel();

        ini_set("memory_limit", "5120M"); // 设置php可使用内存
        set_time_limit(0);  # 设置执行时间最大值
        $cacheMethod = PHPExcel_CachedObjectStorageFactory::cache_in_memory_gzip;
        if (!PHPExcel_Settings::setCacheStorageMethod($cacheMethod)) {
            die($cacheMethod . " 缓存方法不可用" . EOL);
        }

        $PHPExcel->setActiveSheetIndex(0);
        $PHPExcel->getActiveSheet()->setTitle("$title");

        //表格宽度
        $PHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(40);  //商城账号
        $PHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(50);  //企业用户号
        $PHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(50);  //开户行账号
        $PHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(50);  //开户行名称
        $PHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth(50);  //开户行行号
        $PHPExcel->getActiveSheet()->getColumnDimension('F')->setWidth(50);  //收款人姓名
        $PHPExcel->getActiveSheet()->getColumnDimension('G')->setWidth(50);  //商户号
        $PHPExcel->getActiveSheet()->getColumnDimension('H')->setWidth(20);  //类型
        $PHPExcel->getActiveSheet()->getColumnDimension('I')->setWidth(20);  //账号类型
        $PHPExcel->getActiveSheet()->getColumnDimension('J')->setWidth(20);  //状态


        //表格标题
        $PHPExcel->getActiveSheet()->setCellValue('A1', '商城账号');
        $PHPExcel->getActiveSheet()->setCellValue('B1', '企业用户号');
        $PHPExcel->getActiveSheet()->setCellValue('C1', '开户行账号[银联]');
        $PHPExcel->getActiveSheet()->setCellValue('D1', '开户行名称[银联]');
        $PHPExcel->getActiveSheet()->setCellValue('E1', '开户行行号[银联]');
        $PHPExcel->getActiveSheet()->setCellValue('F1', '收款人姓名[银联]');
        $PHPExcel->getActiveSheet()->setCellValue('G1', '商户号[银联]');
        $PHPExcel->getActiveSheet()->setCellValue('H1', '类型');
        $PHPExcel->getActiveSheet()->setCellValue('I1', '账号类型');
        $PHPExcel->getActiveSheet()->setCellValue('J1', '状态');

        $hang = 2;

        foreach ($data as $key=>$val)
        {

            $PHPExcel->getActiveSheet()->setCellValue('A' . ($hang), $val['username']." ");
            $PHPExcel->getActiveSheet()->setCellValue('B' . ($hang), $val['companycode']." ");
            $PHPExcel->getActiveSheet()->setCellValue('C' . ($hang), $val['banknum']." ");
            $PHPExcel->getActiveSheet()->setCellValue('D' . ($hang), $val['backname']." ");
            $PHPExcel->getActiveSheet()->setCellValue('E' . ($hang), $val['bankcode']." ");
            $PHPExcel->getActiveSheet()->setCellValue('F' . ($hang), $val['bankusername']." ");
            $PHPExcel->getActiveSheet()->setCellValue('G' . ($hang), $val['mid']." ");
            $PHPExcel->getActiveSheet()->setCellValue('H' . ($hang), $val['typename']." ");
            $PHPExcel->getActiveSheet()->setCellValue('I' . ($hang), $val['actypename']." ");
            $PHPExcel->getActiveSheet()->setCellValue('J' . ($hang), $val['statutxt']." ");

            $hang = $hang + 1 ;
        }




        $title =  urlencode($title).date("Y-m-dHis");

        ob_end_clean();   //***这里再加一个
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header("Content-Disposition: attachment; filename=\"$title.xls\"");
        header('Cache-Control: max-age=0');
        $objWriter = PHPExcel_IOFactory::createWriter($PHPExcel, 'Excel5');
        $objWriter->save('php://output');
        exit;
        die();
    }

	
}

?>