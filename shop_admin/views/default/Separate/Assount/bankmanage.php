 <?php if (!defined('ROOT_PATH')) {exit('No Permission');}?>
<link rel="stylesheet" href="<?=$this->css('bootstrap-select', true)?>">

<style type="text/css">
.item-txt{  text-align: center; }
</style>

<div id="manage-wrap">
    <div class="manage-edit-box">
        <div class="box-main">
            

            <form method="post" enctype="multipart/form-data" id="manage-form" name="manage-form">

                <input type="hidden" class="form-control" name="id" id="id"  placeholder="<?=__('ID')?>" autocomplete="off" />

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="bankname"><?=__('银行名称')?></label>
                    <div class="col-8">
                    <input type="text" class="form-control" name="bankname" id="bankname"  placeholder="<?=__('请输入银行名称')?>" autocomplete="off" />
                        <p class="tips">备注：请根据真实银行信息填写，以防影响分账等</p>
                    </div>

                </div>

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="bankcode"><?=__('银行行号')?></label>
                    <div class="col-8">
                    <input type="text" class="form-control" name="bankcode" id="bankcode"  placeholder="<?=__('请输入银行行号')?>" autocomplete="off" />
                        <p class="tips">备注：请根据真实银行信息填写，以防影响分账等</p>
                    </div>

                </div>

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="sortnum"><?=__('排序')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="sortnum" id="sortnum"  placeholder="<?=__('请输入整数')?>" autocomplete="off" />
                    </div>

                </div>

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="col-radio-label"><?=__('是否启用：')?></label>
                    <div class="col-8">
                         <label class="col-form-label col-radio-label" title="<?=__('启用')?>" for="status_1">
                            <input class="cbr cbr-success form-control" id="status_1" name="status" value="1" type="radio" checked ><?=__('启用')?>
                         </label>
                        <label class="col-form-label col-radio-label" title="<?=__('禁用')?>" for="status_2">
                            <input class="cbr cbr-success form-control" id="status_2" name="status" value="2" type="radio"  ><?=__('禁用')?>
                        </label>

                    </div>
                </div>

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="notes"><?=__('备注：')?></label>
                    <div class="col-8">
                        <textarea  class="form-control  notes" id="notes" name="notes" ></textarea>
                    </div>
                </div>

            </form>


        </div>
    </div>
</div>
<script src="<?=$this->js('bootstrap-select', true)?>"></script>

 <script>

     $(function() {
         var $grid = $("#table");
         var $form = $("#manage-form");
         var $handle = $.extend(handle, {
             setting: function(e, t, i) {

             },
             addPayInfo: function() {

             },
             operFormatter: function(val, row, index) {

             },
             initEvent: function() {

                 return this;
             },
             initGridEvent:function(){


                 return this;
             },




             initField: function(rowData) {

                 if (rowData.id) {
                     $('#id').val(rowData.id);
                     $('#bankname').val(rowData.bankname);
                     $('#bankcode').val(rowData.bankcode);
                     $("input[name='status'][value='" + rowData.status + "']").click();

                     $('#sortnum').val(rowData.sortnum);


                     this.initState();
                 } else {
                     this.resetForm(rowData);
                 }

                 return this;
             },

             resetForm: function(rowData) {
                 $('#id').val(rowData.id);
                 $('#bankname').val("");
                 $('#bankcode').val("");
                 $("input[name='status'][value='1']").click();
                 $('#sortnum').val("");

                 this.initState();


                 return this;
             }
         });

         $handle.init($grid, $form, 'id', 'Separate_Assount',"");
         // 编辑页面信息
         $handle.$url.edit =  $handle.ctl + '&met=editBanks&typ=json';
         $handle.$url.add =  $handle.ctl + '&met=addBanks&typ=json';

         //manage
         if (frameElement && frameElement.api) {
             //var curRow, curCol, curArrears;
             var api = frameElement.api;

             $handle.initPopBtns(api, {
                 fields: {},
             });

             $handle.initField(api.data.rowData || {}).initState();
         }
     });


 </script>