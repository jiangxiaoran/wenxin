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
    .numtip{ font-size: 14px;}
    .balance{ margin-bottom: 20px;}

    .nav.nav-tabs.nav-tabs-line>li.active>a, .nav.nav-tabs.nav-tabs-line>li.active>a:focus, .nav.nav-tabs.nav-tabs-line>li.active>a:hover {
        color: #ff6700;
        background-color: transparent;
        border-bottom: 2px solid #ff6700;
    }
    #J_balanceTable3{ width: 100% !important;}
    #J_balanceTable2{ width: 100% !important;}
    #J_balanceTable{ width: 100% !important;}

    .resonsinfo{ margin-right: 10px;}
    .editinfo{ margin-right: 10px;color: #ff6700;}
</style>
<div class="uc-content">
    <div class="container columns">
        <!-- breadcrumb -->
        <div class="breadcrumb clearfix">
            <a class="home" href="<?=url('Index')?>" data-pjax="#page-container" title="<?=__('返回首页')?>"><?=__('首页')?></a>
            <span class="navigation-pipe">&nbsp;</span>
            <span class="navigation_page"><?=__('我的白条')?></span>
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

            <div class="center_column col-xs-12 col-sm-9">
                <!-- view-product-list-->
                <div class="uc-box uc-main-box">
                    <div class="uc-content-box">
                        <div class="box-hd">
                            <h1 class="title"><?=('我的白条')?></h1>
                            <div class="page-heading" style="margin-top:-40px"></div>
                        </div>

                        <div class="box-bd" style="margin-top: 25px;">
                            <div class="cash-overall clearfix">
                                <div class="balance">
                                    <span class="type" style=""><?=__('可用额度：')?><span class="numtip">￥<?=$data["baitiaoInfo"]["avaiablelimit"]?></span></span>
                                </div>
                                <div class="balance">
                                    <span class="type" style=""><?=__('总额度：')?><span class="numtip">￥<?=$data["baitiaoInfo"]["cashlimit"]?></span></span>
                                </div>
                                <div class="balance">
                                    <span class="type" style=""><?=__('利率：')?><span class="numtip" ><?=$data["baitiaoInfo"]["rates"]?> %/天</span></span>
                                </div>
                                <div class="balance">
                                    <span class="type" style=""><?=__('我的账单：')?><span  class="numtip">  <?=$data["baitiaoInfo"]["usedlimitlabel"]?>  </span></span>
                                </div>

                                <div class="balance">
                                    <span class="type" style=""><?=__('状态：')?><span class="numtip"  > <?=$data["baitiaoInfo"]["statuslabel"]?>  </span></span>
                                    <?php  if($data["baitiaoInfo"]["status"] == 3){  ?>
                                        <span class="resonsinfo"> <?=$data["baitiaoInfo"]["notes"]?> </span>
                                        <a href="?ctl=User_Baitiao&met=info" class="editinfo">编辑</a>
                                    <?php  }  ?>



                                </div>

                            </div>
                            <div class="page-heading" style="margin-top:-40px"></div>
                        </div>




                        <div  class="panel">
                            <div  class="panel-body nav-tabs-animate">
                                <ul class="nav nav-tabs nav-tabs-line tabList" role="tablist">
                                    <li role="presentation" class="news active">
                                        <a href="#baitiaorecord" role="tab" data-toggle="tab"  aria-expanded="false">白条明细</a>
                                    </li>
                                    <li  role="presentation"  class="news ">
                                        <a href="#consumerccord"  role="tab" data-toggle="tab"  aria-expanded="false">白条账单</a>
                                    </li>
                                    <li role="presentation" class="news  ">
                                        <a href="#repayrecord"  role="tab" data-toggle="tab" aria-expanded="false">还款记录</a>
                                    </li>
                                </ul>

                                <div class="tab-content  pd0 pt20">
                                    <div  role="tabpanel"  class="tab-pane  active" id="baitiaorecord">
                                    <table id="J_balanceTable" class="table table-bordered table-hover dataTable table-striped width-full text-center no-footer ecard-table">
                                        <thead>
                                        <tr>
                                            <th style="width:40%"><?=__('添加时间')?></th>
                                            <th style="width:25%"><?=__('额度变更')?></th>
                                            <th style="width:35%;padding-left:40px" ><?=__('描述')?></th>
                                        </tr>
                                        </thead>
                                    </table>
                                    </div>


                                    <div  role="tabpanel"  class="tab-pane" id="consumerccord">

                                        <table id="J_balanceTable2" class="table table-bordered table-hover dataTable table-striped width-full text-center no-footer ecard-table">
                                            <thead>
                                            <tr>
                                                <th style="width:10%"><?=__('消费金额(￥)')?></th>
                                                <th style="width:10%"><?=__('付款时间')?></th>
                                                <th style="width:10%"><?=__('分期(天)')?></th>
                                                <th style="width:5%"><?=__('利率(%/天)')?></th>
                                                <th style="width:10%"><?=__('实际还款')?></th>
                                                <th style="width:10%"><?=__('还款状态')?></th>
                                                <th style="width:10%"><?=__('还款日期')?></th>
                                                <th style="width:10%"><?=__('操作')?></th>
                                            </tr>
                                            </thead>
                                        </table>

                                    </div>
                                    <div  role="tabpanel"  class="tab-pane" id="repayrecord">

                                        <table id="J_balanceTable3" class="table table-bordered table-hover dataTable table-striped width-full text-center no-footer ecard-table">
                                            <thead>
                                            <tr>
                                                <th style="width:40%"><?=__('时间')?></th>
                                                <th style="width:25%"><?=__('金额(￥)')?></th>
                                                <th style="width:25%"><?=__('状态')?></th>
                                                <th style="" ><?=__('描述')?></th>
                                            </tr>
                                            </thead>
                                        </table>
                                    </div>


                                </div>

                            </div>
                        </div>






                    </div>

                    <div class="sortPagiBar">
                        <div class="bottom-pagination">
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
                <!-- ./ Center colunm -->
            </div>
            <!-- ./row-->
        </div>
    </div>

    <?php $this->lazyJs('plugins/datatables/jquery.dataTables', true) ?>
    <?php $this->lazyJs('plugins/datatables/dataTables.bootstrap', true) ?>

    <?php $this->lazyJs('plugins/scrollMonitor', true) ?>
    <?php $this->lazyJs('qianyi-widgets') ?>
    <?php $this->lazyJs('modules/baitiao/index') ?>



