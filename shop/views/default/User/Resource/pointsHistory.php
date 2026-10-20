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
<div class="uc-content">
    <div class="container columns">
        <!-- breadcrumb -->
        <div class="breadcrumb clearfix">
            <a class="home" href="<?=url('Index')?>" data-pjax="#page-container" title="<?=__('返回首页')?>"><?=__('首页')?></a>
            <span class="navigation-pipe">&nbsp;</span>
            <span class="navigation_page"><?=__('我的积分')?></span>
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
                            <h1 class="title"><?=('我的积分')?></h1>
                            <div class="page-heading" style="margin-top:-40px"></div>
                        </div>

                        <div class="box-bd" style="margin-top: 25px;height:60px">
                            <div class="cash-overall clearfix">
                                <div class="balance"><span class="type" style=""><?=__('可用积分：')?><b><?=@$data['user_points']?></b></span></div>

                            </div>
                            <div class="page-heading" style="margin-top:-40px"></div>
                        </div>

                        <table id="J_ecardTable" class="ecard-table">
                            <thead>
                            <tr>
                                <th style="width:40%"><?=__('添加时间')?></th>
                                <th style="width:25%"><?=__('积分变更')?></th>
                                <th style="width:35%;padding-left:40px" ><?=__('描述')?></th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php if(!empty($data['items'])){?>
                                <?php foreach($data['items'] as $item):?>
                                    <tr>
                                        <td class="item-empty"><?= $item['points_log_time'] ?></td>
                                        <td class="item-empty"><?= $item['points_kind_id']==1 ? "+" : "" ?><?= $item['points_log_points']?></td>
                                        <td class="item-empty" style="padding-left:40px"><?=$item['points_log_desc']?></td>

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


