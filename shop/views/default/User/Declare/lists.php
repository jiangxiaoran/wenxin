<!--<script src="--><?//= $this->js('bootstrap/jquery.min')?><!-- " type="text/javascript"></script>-->
<!--<script src="--><?//= $this->js('bootstrap/bootstrap.min')?><!-- " type="text/javascript"></script>-->
<!--<script src="--><?//= $this->js('bootstrap/bootstrap-select.min')?><!-- " type="text/javascript"></script>-->
<script src="<?= $this->js('bootstrap/bootstrap-datepicker.min')?> " type="text/javascript"></script>
<!--<script src="--><?//= $this->js('bootstrap/bootstrap-datepicker.zh-CN.min')?><!-- " type="text/javascript"></script>-->

<script>
    $(window).on('load',function(){


        $('#expected_date').datepicker();
    })
        </script>
<style>
    .ecard-table {
        width: 100%;
        margin: 30px 0 20px;
    }

    .ecard-table th, .ecard-table td {
        padding: 10px 20px;
        border-bottom: 1px solid #fff;
        line-height: 30px;
        text-align: left;
    }
    .ecard-table th {
        font-weight: 400;
        background-color: #eee;
    }

    .ecard-table .item-empty {
        text-align: left;
    }

    .ecard-table td {
        background-color: #fafafa;
    }

</style>
<style>

    .address-item-new .fa-plus {
        display: block;
        width: 30px;
        height: 30px;
        margin: 63px auto 8px;
        font-size: 30px;
        line-height: 30px;
        background-color: #e0e0e0;
        border-radius: 17px;
        text-align: center;
        -webkit-transition: all .4s ease;
        transition: all .4s ease;
        color: #fff;
        padding-left:3px
    }


</style>
<div class="uc-content">
    <div class="container columns">
        <!-- breadcrumb -->
        <div class="breadcrumb clearfix">
            <a class="home" href="<?=url('Index')?>" data-pjax="#page-container" title="<?=__('返回首页')?>"><?=__('首页')?></a>
            <span class="navigation-pipe">&nbsp;</span>
            <span class="navigation_page"><?=__('报备单管理')?></span>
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

                <div class="uc-box uc-main-box">
                    <div class="uc-content-box">
                        <div class="box-hd">
                            <h1 class="title"><?=__('报备单管理')?></h1>
                        </div>
                        <div class="box-bd">
                            <div class="cash-overall clearfix">
                                <a class="btn btn-sm btn-line-gray" href="<?=url('User_Declare', 'manage', '', '')?>" data-pjax="#page-container" ><?=__('新增报备')?></a>
                            </div>

                        </div>
                    </div>
                    <div class="uc-content-box">
                        <table id="J_ecardTable" class="ecard-table">
                            <thead>
                            <tr>
                                <th style="width:10%;text-align: center"><?=__('报备单号')?></th>
                                <th style="width:15%;text-align: center"><?=__('报备供电局')?></th>
                                <th style="width:15%;text-align: center"><?=__('公司名称')?></th>
                                <th style="width:10%;text-align: center"><?=__('报备人电话')?></th>
                                <th style="width:10%;text-align: center"><?=__('审核状态')?></th>
                                <th style="width:14%;text-align: center"><?=__('申报时间')?></th>
                                <th style="width:15%;text-align: center" ><?=__('操作')?></th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php if(!empty($data['items'])){?>

                                <?php foreach($data['items'] as $item):?>
                                    <tr>
                                        <td class="item-empty"><?= $item['id']?></td>
                                        <td class="item-empty"><?= $item['title']?></td>
                                        <td class="item-empty"><?= $item['user_name']?></td>
                                        <td class="item-empty"><?= $item['phone']?></td>
                                        <td class="item-empty" style="text-align: center">
                                            <?php if($item['status'] == 0){
                                                echo "申报中";
                                            } else if($item['status'] == 1){
                                                echo "已通过";
                                            }else{ echo "已拒绝";} ?>
                                        </td>
                                        <td class="item-empty"><?= $item['add_time'] ?></td>
                                        <td class="order-actions order_btn"  id="addCart">

                                            <?php if($item['status'] == 1) :?>
                                                <a  style="width: 80px;font-size: 12px" class="btn  btn-line-gray " onclick="addCart(<?=$item['id']?>)" data-order_id="<?= $item['id']?>" ><?=__('加入购物车')?></a>
                                            <?php endif;?>
                                            <a  style="margin-top: 10px;width: 80px;font-size: 12px" class="btn btn-line-gray" href="<?=url('User_Declare', 'declareList', '', 'declare_id='.$item['id'])?>" data-pjax="#page-container" ><?=__('申报详情')?></a>
                                        </td>

                                    </tr>
                                <?php endforeach;?>
                            <?php }else{ ?>
                                <tr>
                                    <td class="item-empty" colspan="5"><?=__('暂无记录')?></td>
                                </tr>
                            <?php }?>
                            </tbody>
                        </table>

                    </div>

                    <div class="sortPagiBar">
                        <div class="bottom-pagination" style="margin-right:50px;">
                            <nav>
                                <?php
                                $tmp = $_GET;
                                unset($tmp['page']);
                                echo Zero_Page::multipage($data['total'],  $data['page'],  $tmp);
                                ?>
                            </nav>
                        </div>
                    </div>
                </div>
                <div class="uc-box uc-main-box">

                </div>
            </div>
            <div class="center_column col-xs-12 col-sm-9">
                <!-- view-product-list-->

                <!-- ./ Center colunm -->
            </div>
            <!-- ./view-product-list-->
            <div class="sortPagiBar">
                <div class="bottom-pagination">
                    <nav>

                    </nav>
                </div>
            </div>
        </div>
        <!-- ./ Center colunm -->



    </div>
    <!-- ./row-->
</div>
</div>

<?php $this->lazyJs('plugins/autosize', true) ?>
<?php $this->lazyJs('plugins/citypicker/city-picker.data.min', true) ?>
<?php $this->lazyJs('plugins/citypicker/city-picker.min', true) ?>

<?php $this->lazyJs('declare') ?>
<script>



    function addCart(id){
        Public.tipMsg('确定加入购物车？',function(){
            var  data = {declare_id:id}
            console.log(id);
            $.request({
                type: "POST",
                url:  SYS.CONFIG.index_url + '?ctl=User_Declare&met=addCart&typ=json',
                data: data,
                dataType:'json',
                async: true,
                timeout: 1e4,
                error: function() {
                    alert("加入购物车失败");
                },

                success: function(data) {
                    console.log(data);
                    if(data.code == 0){
                        alert("添加购物车成功");
                    }
                }
            });


        })


    }
</script>
