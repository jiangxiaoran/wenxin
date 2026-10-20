<?php if (!defined('ROOT_PATH')) exit('No Permission');?>

<link rel="stylesheet" href="<?=$this->css('bootstrap-select', true)?>">


<style>
    .dropdown-menu>.active>a, .dropdown-menu>.active>a:focus, .dropdown-menu>.active>a:hover {
        background-color: #F4F6FF !important;
        color: #000;
    }

    .pro-mainxs{
      display:block ;
      margin:10px 0 10px 20px;
      white-space: normal; 
      word-break: break-all; 
      overflow: hidden;
      padding-left: 14px;
    }

</style>
    <div class="page-container">
     <div class="main-content">
          <section class="content-header">
            <div class="row">
               <div class="col-sm-8">

                  <ol class="breadcrumb">
                      <li>
                          <a href="#"><?=__('商品')?></a>
                      </li>
                      <li>
                          <strong><?=__('商品管理')?></strong>
                      </li>
                  </ol>
              </div>
            </div>

          </section>

        <div class="content-wrap">
            <div class="panel panel-default panel-intro">
                <div class="panel-heading">
                    <div class="panel-lead"></div>
                    <ul class="nav nav-tabs">
                        <li id="tab-all" class="active" data-state_id="-1"><a href="#tab-all-content" data-toggle="tab" aria-expanded="true"><?=__('所有商品')?></a></li>
                        <li id="tab-verify" class="" data-state_id="1003"><a href="#tab-verify-content" data-toggle="tab" aria-expanded="false"><?=__('等待审核')?></a></li>
                        <li id="tab-close" class="" data-state_id="1000"><a href="#tab-close-content" data-toggle="tab" aria-expanded="false"><?=__('违规下架')?></a></li>
                    </ul>
                </div>


                <div class="panel-body">
                    <div class="tab-content">
                          <div class="tab-pane active" id="tab-all-content">
                              <form class="form-inline search-form"  id="search-form">
                                <div class="row mt-10">
                                    <div class="col-sm-12">

                                        <div class="form-group">
                                            <label for="product_name" class="form-label"   ><?=__('商品名称')?>:</label>
                                            <input type="input" class="form-control input-text" name="product_name" placeholder=""  autocomplete="off" >
                                        </div>

                                        <div class="form-group">
                                            <label for="product_id" class="form-label"><?=__('产品SPU')?>:</label>
                                            <input type="input" id="product_id" class="form-control input-text" name="product_id" placeholder="" autocomplete="off"  >
                                        </div>

                                    </div>
                                </div>

                                <div class="row mt-10">
                                    <div class="col-sm-12">
                                        <div class="form-group">
                                            <label class="form-label" for="product_state_id"><?=__('商品状态')?>:</label>
                                            <select class="selectpicker form-control input-text" name="product_state_id">
                                                <option value="-1"><?=__('全部商品')?></option>
                                                <option value="1001"><?=__('销售中')?></option>
                                                <option value="1002"><?=__('仓库中')?></option>
                                                <option value="1000"><?=__('违规禁售')?></option>
                                              </select>
                                        </div>

                                        <div class="form-group">
                                            <label class="form-label" for="store_name"><?=__('店铺名称')?>:</label>
                                            <input type="email" class="form-control input-text" name="store_name" placeholder="" autocomplete="off"   >
                                        </div>

                                        <div class="btn-group form-group-xy">
                                            <a class="btn btn-default btn-primary btn-defined" data-id="btn-search"><?=__('查询')?></a>
                                            <a class="btn btn-default btn-defined" data-id="btn-reset" ><?=__('重置')?></a>
                                            <a class="btn btn-default btn-defined" data-id="btn-import" ><?=__('导出')?></a>

                                        </div>

                                    </div>
                                </div>

                              </form>
                          </div>

<!--                          <div class="tab-pane" id="tab-verify-content">-->
<!--                              <form class="form-inline search-form">-->
<!--                                <div class="row mt-10">-->
<!--                                    <div class="col-sm-12">-->
<!---->
<!--                                        <div class="form-group">-->
<!--                                            <label class="form-label" for="product_name">--><?//=__('商品名称')?><!--:</label>-->
<!--                                            <input type="input" class="form-control input-text" name="product_name2" placeholder="" autocomplete="off"  >-->
<!--                                        </div>-->
<!---->
<!--                                        <div class="form-group">-->
<!--                                            <label class="form-label" for="product_id">--><?//=__('产品SPU')?><!--:</label>-->
<!--                                            <input type="input" class="form-control input-text" name="product_id" id="product_id1" placeholder="" autocomplete="off"  >-->
<!--                                        </div>-->
<!---->
<!--                                        <div class="form-group">-->
<!--                                            <label class="form-label" for="store_name">--><?//=__('店铺名称')?><!--:</label>-->
<!--                                            <input type="input" class="form-control input-text" name="store_name1" placeholder="" autocomplete="off"  >-->
<!--                                        </div>-->
<!---->
<!--                                        <div class="btn-group form-group-xy">-->
<!--                                            <a class="btn btn-default btn-primary btn-defined" data-id="btn-search">--><?//=__('查询')?><!--</a>-->
<!--                                            <a class="btn btn-default btn-defined" data-id="btn-reset" >--><?//=__('重置')?><!--</a>-->
<!--                                            <a class="btn btn-default btn-defined" data-id="btn-import" >--><?//=__('导出')?><!--</a>-->
<!---->
<!--                                        </div>-->
<!---->
<!--                                    </div>-->
<!--                                </div>-->
<!---->
<!--                              </form>-->
<!--                          </div>-->
<!---->
<!--                          <div class="tab-pane" id="tab-close-content">-->
<!--                              <form class="form-inline search-form">-->
<!--                              <div class="row mt-10">-->
<!--                                    <div class="col-sm-12">-->
<!---->
<!--                                        <div class="form-group">-->
<!--                                            <label class="form-label" for="product_name1">--><?//=__('商品名称')?><!--:</label>-->
<!--                                            <input type="input" class="form-control input-text" name="product_name" placeholder="" autocomplete="off"  >-->
<!--                                        </div>-->
<!---->
<!--                                        <div class="form-group">-->
<!--                                            <label class="form-label" for="product_id">--><?//=__('产品SPU')?><!--:</label>-->
<!--                                            <input type="input" class="form-control input-text"  id="product_id2" name="product_id" placeholder="" autocomplete="off"  >-->
<!--                                        </div>-->
<!---->
<!--                                        <div class="form-group">-->
<!--                                            <label class="form-label" for="store_name">--><?//=__('店铺名称')?><!--:</label>-->
<!--                                            <input type="input" class="form-control input-text" name="store_name2" placeholder="" autocomplete="off"  >-->
<!--                                        </div>-->
<!--                                        <div class="btn-group form-group-xy">-->
<!--                                            <a class="btn btn-default btn-primary btn-defined" data-id="btn-search">--><?//=__('查询')?><!--</a>-->
<!--                                            <a class="btn btn-default btn-defined" data-id="btn-reset" >--><?//=__('重置')?><!--</a>-->
<!--                                            <a class="btn btn-default btn-defined" data-id="btn-import" >--><?//=__('导出')?><!--</a>-->
<!---->
<!--                                        </div>-->
<!---->
<!--                                    </div>-->
<!--                                </div>-->
<!--                                </form>-->
<!--                          </div>-->

                          <div class="tab-pane active" style="display: block !important;margin-top: 30px">

                                <table id="table" class="text-nowrap"></table>
                          </div>
                    </div>

                </div>


              </div>
        </div>

    </div>
    </div>



<script type="text/javascript">
    var product_state_id = <?=request_int('product_state_id', -1)?>;
    var product_verify_id = <?=request_int('product_verify_id', -1)?>;
</script>
<script src="<?=$this->js('bootstrap-select', true)?>"></script>
<script src="<?=$this->js('controllers/product/product_base_list')?>"></script>
<script>
    $("#product_id").blur(function () {
       if(isNaN($(this).val()))
       {
           alert("只能输入数字");
           $(this).val("");
       }
    })
    $("#product_id1").blur(function () {
        if(isNaN($(this).val()))
        {
            alert("只能输入数字");
            $(this).val("");
        }
    })
    $("#product_id2").blur(function () {
        if(isNaN($(this).val()))
        {
            alert("只能输入数字");
            $(this).val("");
        }
    })
</script>


