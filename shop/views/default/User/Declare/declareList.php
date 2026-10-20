<style type="text/css">
    a.more-delivery {
        color: #ff6700;
        margin-left: 10px;
    }
    a.more-delivery:after {
        content: "\f107";
        font-family: FontAwesome;
        font-size: 17px;
        vertical-align: 0;
        font-weight: 700;
    }
    #logistics_info {
        margin-top: -10px;
        padding-top: 20px;
        z-index: 99999;
        display: none;
        position: absolute;
    }
    .pc {
        background-color: #ffffff;
        line-height: 22px;
        box-shadow: 2px 2px 2px #ECECEC;
        color: #999;
        cursor: default;
        text-align: left;
        font-size: 12px;
    }
    .p-tit {
        font-size: 14px;
        border-bottom: 1px dashed #ddd;
        margin: 0px 10px;
        padding: 3px 0;
    }
    .logistics-cont {

    }
    .logistics-cont ul {
        padding: 5px 10px;
    }
    .logistics-cont ul li {

    }
    .track-list li.first{color: red;}
    .logistics-cont ul li span {
        margin-right: 10px;
    }
    .info-table tr{
         padding-top:10px !important;
         padding-bottom:10px !important;
    }
    .info-table th{
        width:120px !important;
        text-align: right !important;
        padding-right:20px !important; 
       
    }
    .info-table td{
        width:300px;
    }
</style>
<div class="uc-content">
    <div class="container columns">
        <!-- breadcrumb -->
        <div class="breadcrumb clearfix">
            <a class="home" href="<?=url('Index')?>" data-pjax="#page-container" title="<?=__('返回首页')?>"><?=__('首页')?></a>
            <span class="navigation-pipe">&nbsp;</span>
            <span class="navigation_page"><?=__('订单详情')?></span>
        </div>
        <!-- ./breadcrumb -->
    </div>
</div>

<div class="uc-content">
    <div class="container">
        <!-- row -->
        <div class="row">
            <!-- Left colunm -->
            <?php $this->userLeftWidgets(); ?>
            <!-- ./left colunm -->


            <!-- Center colunm-->
            <div class="center_column col-xs-12 col-sm-9">

                <div class="uc-content-box order-view-box">
                    <div class="box-hd">
                        <h1 class="title"><?=__('申报详情')?></h1>
                        
                    </div>
                    <div class="box-bd">
                        <div class="uc-order-item uc-order-item-finish">

                            <div class="order-detail-info">
                                <h3><?= $data['order_state_name']?></h3>
                                <table class="info-table">
                                    <tbody>
                                    <tr >
                                        <th><?=__('报备单号：')?></th>
                                        <td><?=  $data['declare']['id'];?></td>

                                        <th><?=__('申请时间：')?></th>
                                        <td><?=$data['declare']['add_time']?></td>
                                    </tr>
                                    
                                    <tr >
                                        <th><?=__('项目名称：')?></th>
                                        <td><?=  $data['declare']['project_name'];?></td>

                                        <th><?=__('平台名称：')?></th>
                                        <td><?=  $data['declare']['platform_name'];?></td>
                                    </tr>
                                    
                                    <tr >
                                        <th><?=__('报备供电局：')?></th>
                                        <td><?=  $data['declare']['title'];?></td>

                                        <th><?=__('公司名称：')?></th>
                                        <td>   <?=  $data['declare']['user_name'];?></td>
                                    </tr>
                                    
                                    <tr>
                                        <th><?=__('联系电话：')?></th>
                                        <td><?=$data['declare']['phone']?></td>
                                        
                                          <th><?=__('预计下单时间：')?></th>
                                        <td><?=date("Y-m-d",strtotime($data['declare']['expected_date']))?></td>
                                    </tr>
                                
                                    <tr>
                                        <th><?=__('地址：')?></th>
                                        <td><?=$data['declare']['address_info']?></td>
                                        
                                        <th><?=__('详情地址：')?></th>
                                        <td><?=$data['declare']['address']?></td>
                                    </tr>
                                    
                                    <tr>
                                        <th><?=__('审核状态：')?></th>
                                        <td><?php if($data['declare']['status'] == 0){
                                                echo "申报中";
                                            } else if($data['declare']['status'] == 1){
                                                echo "已通过";
                                            }else{ echo "已拒绝";} ?>
                                        </td>
                                            
                                        <?php if($data['declare']['status'] ==2){?>
                                        <th><?=__('拒绝原因：')?></th>
                                        <td style="color:orange;"><?=$data['declare']['reason']?></td>
                                        <?php }?>
                                        
                                        <?php if($data['declare']['status'] ==1){ ?>
                                        <th><?=__('有效日期：')?></th>
                                        <td><?=$data['declare']['effective_date']?></td>
                                        <?php } ?>
                                    </tr>
                                    
                                    <?php if($data['declare']['update_time']){ ?>
                                    <tr>
                                        <th><?=__('审核时间：')?></th>
                                        <td><?=$data['declare']['update_time']?></td>
                                    </tr>
                                    <?php } ?>
                                    
                                     <tr>
                                        <th><?=__('备注：')?></th>
                                        <td><?=$data['declare']['note']?></td>
                                    </tr>
                                    
                                    </tbody>
                                    </table>
                            </div>

                            <div id="editAddr" class="order-detail-info">

                                <h3><?=__('申报商品')?></h3>
                                <table class="info-table">
                                    <table class="table1">
                                        <tr style="border:1px solid #c1c1c1;height:40px;line-height: 40px">
                                            <td style="width:20%">商品id</td>
                                            <td style="width:50%">申报商品名称</td>
                                            <td style="width: 10%">商品数量</td>
                                        </tr>
                                        <?php foreach($data['declare_product'] as $item):?>
                                        <tr style="border:1px solid #c1c1c1;height:40px;line-height: 40px">
                                            <td style="width:20%"><?=$item['item_id'] ?></td>
                                            <td style="width:50%"><?=$item['product_name']?></td>
                                            <td style="width: 10%"><?=$item['num']?></td>
                                        </tr>
                                        <?php endforeach;?>
                                    </table>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
            <!-- ./ Center colunm -->
        </div>
        <!-- ./row-->
    </div>
</div>


<style>
    .table1 {
        width: 100%;
        text-align: center;
    }

    .table1 tr td {
        border: 1px solid #c1c1c1;
    }
</style>


