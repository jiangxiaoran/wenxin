
<div class="page-container">
    <div class="main-content">
        <section class="content-header">
            <div class="row">
                <div class="col-sm-12">

                    <ol class="breadcrumb">
                        <li>
                            <a href="#"><?=__('外卖')?></a>
                        </li>
                        <li>
                            <strong><?=__('外卖设置')?></strong>
                        </li>
                    </ol>
                </div>
                <div class="col-sm-8">
                    <div class="title-action pull-right">

                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-sm-12">
                    <div class="panel panel-default">
                        <div class="panel-heading">
                            <div class="panel-title"><?=__('易联云设置')?></div>
                        </div>
                        <div class="panel-body">
                        <form method="post" enctype="multipart/form-data" class="form-horizontal setting-form" novalidate="novalidate">

                                 <input type="hidden" name="config_type[]" value="yilianyun"/>
                                <div class="form-group">
                                    <label class="col-sm-3 control-label" for="clientId">APPID</label>
                                    <div class="col-sm-8">

                                        <input type="text" id="clientId" value="<?=@$data['client_id']['config_value']?>" name="yilianyun[client_id]" class="form-control">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="col-sm-3 control-label" for="clientSecret">APP SECRET</label>
                                    <div class="col-sm-8">
                                        <input type="text" id="clientSecret" value="<?=@$data['client_secret']['config_value']?>" name="yilianyun[client_secret]" class="form-control">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <a type="submit"
                                       class="btn btn-primary btn-single btn-block"
                                       id="submit-btn">
                                        <span><?=__('修改')?></span>
                                    </a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
</div>
</div>

<script type="text/javascript" src="<?=$this->js('controllers/config')?>" charset="utf-8"></script>
