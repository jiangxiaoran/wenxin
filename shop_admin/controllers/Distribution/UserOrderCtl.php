<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 推广订单收益详情控制器
 *
 * @package    Controller
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2018-03-05, Javi
 * @request int $uo_id 订单收益Id
 * @request int $user_id 用户编号
 * @request string $order_id 订单编号
 * @request float $uo_buy_commission 推广员佣金
 * @request float $uo_directseller_commission 销售员佣金
 * @request int $uo_level 等级
 * @request int $uo_time 时间
 * @request int $uo_active 是否有效(BOOL):0-未生效;1-有效
 */
class Distribution_UserOrderCtl extends AdminController
{

    /**
     * 推广订单收益详情首页
     *
     * @access public
     */
    public function index()
    {
        $this->render('default');
    }

    /**
     * 推广订单收益详情管理界面
     *
     * @access public
     */
    public function manage()
    {
        $this->render('manage');
    }

    public function push(){
        $data = $this->getUrl('Distribution_UserOrder', 'lists');
        $letters = ['A','B','C','D','E','F','G','H','I','J','K','L','M','N','O','P'];
        $title = ['订单编号', '收益用户昵称','订单用户昵称','收益金额','分佣等级','是否有效','订单时间'];
        $content = [];
        foreach ($data['data']['items'] as $key => $item){
            $content[$key]['order_id'] = $item['order_id'];
            $content[$key]['user_nickname'] = $item['user_nickname'];
            $content[$key]['buyer_user_nickname'] = $item['buyer_user_nickname'];
            $content[$key]['uo_buy_commission'] = $item['uo_buy_commission'];
            $content[$key]['uo_level'] = $item['uo_level'];
            $content[$key]['uo_active'] = $item['uo_active'] ? "有效" : "无效";
            $content[$key]['uo_time'] = date("Y-m-d H:i:s",$item['uo_time']);
        }
        $PHPExcel = new PHPExcel();
        //订单信息表
        $PHPExcel->setActiveSheetIndex(0);
        $cols = 9;
        $orderSheet = $PHPExcel->getActiveSheet();
        $orderSheet->setTitle('粉丝订单');
        for ($i = 0; $i < $cols; $i++){
            if($i >= $cols){
                break;
            }
            $orderSheet->getColumnDimension($letters[$i])->setWidth(20);  //序号
            $orderSheet->setCellValue($letters[$i] . '1', $title[$i]);
        }

        $index = 2;
        foreach ($content as $item){
            $key = 0;
            foreach ($item as $value){
                $orderSheet->setCellValue($letters[$key] . $index, $value);
                $key++;
            }
            $index++;
        }

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        $fileName = "order_" . date('YmdHis') . '.xls';
        header("Content-Disposition: attachment; filename={$fileName}");
        header('Cache-Control: max-age=0');


        $objWriter = PHPExcel_IOFactory::createWriter($PHPExcel, 'Excel5');
        $objWriter->save('php://output');
        return;
    }
}
