<?php if (!defined('ROOT_PATH')) {exit('No Permission');}?>
<style type="text/css">
    body {
        background-color: #fff;
        min-width: 200px;
    }
    .option{
        display: flex!important;
        margin-bottom: 20px;
    }
    .option > label{
        margin-left: 10px;
    }
    .option > input{
        width: 80%;
    }
    .btn-option{
        cursor: pointer;
        color: #21b521;
    }
    #btn-option{
        width: 7%;
    }
    .btn-move{
        color: red;
        cursor: pointer;
        padding-top: 8px;
    }
</style>
<div id="manage-wrap">
    <div class="manage-edit-box">
        <div class="box-main">
            <form method="post" enctype="multipart/form-data" id="manage-form" name="manage-form">

                <input type="hidden" class="form-control" name="exam_id" id="exam_id"  placeholder="题目ID" autocomplete="off" />


                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="exam_title"><?=__('题目：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="exam_title" id="exam_title"  placeholder="<?=__('题目')?>" autocomplete="off" />
                    </div>
                    
                </div>

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="exam_type"><?=__('类型')?>：</label>
                     <div class="col-8">

                        <label class="col-form-label col-radio-label" title="<?=__('单选')?>" for="exam_type_1"><input class="cbr cbr-success" id="exam_type_1" name="exam_type" value="1" type="radio"  checked><?=__('单选')?></label>

                      <label class="col-form-label col-radio-label" title="<?=__('多选')?>" for="exam_type_2"><input class="cbr cbr-success" id="exam_type_2" name="exam_type" value="2" type="radio"  ><?=__('多选')?></label>

                       <label class="col-form-label col-radio-label" title="<?=__('问答')?>" for="exam_type_3"><input class="cbr cbr-success" id="exam_type_3" name="exam_type" value="3" type="radio"  ><?=__('问答')?></label>

                    </div>
                </div>

                <div class="form-group flex-row ">
                    <label class="col-3 col-form-label" for="exam_state"><?=__('状态：')?></label>
                     <div class="col-8">
                         <label class="col-form-label col-radio-label" title="<?=__('启用')?>" for="exam_state_1"><input class="cbr cbr-success form-control" id="exam_state_1" name="exam_state" value="1" type="radio" checked ><?=__('启用')?></label>
                         <label class="col-form-label col-radio-label" title="<?=__('禁用')?>" for="exam_state_2"><input class="cbr cbr-success form-control" id="exam_state_2" name="exam_state" value="2" type="radio"  ><?=__('禁用')?></label>
                    </div>
                </div>

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="exam_analysis"><?=__('解析：')?></label>
                    <div class="col-8">
                        <textarea class="form-control"  id="exam_analysis"></textarea>
                    </div>

                </div>

                <div class="form-group flex-row ">
                    <label class="col-3 col-form-label" for="item_answer"><?=__('选项：')?></label>
                    <div class="col-8" id="item_answer">
<!--                        <div class="option">-->
<!--                            <input type="text" class="form-control" name="item_option_1" id="eitem_option_1"  placeholder="--><?//=__('选项')?><!--" autocomplete="off" />-->
<!--                            <label class="col-form-label col-radio-label" >-->
<!--                                <input title="默认答案" class="cbr cbr-success form-control" id="item_answer_1" name="item_answer" value="1" type="radio"  >-->
<!--                            </label>-->
<!--                            <span class="btn-move">删除</span>-->
<!--                        </div>-->



                    </div>
                </div>

                <div class="form-group flex-row ">
                    <label class="col-3 col-form-label" for="item_answer"><?=__('')?></label>
                    <div class="col-8" id="item_answer">

                       <div class="btn-option" id="btn-option">

                        +添加

                       </div>
                    </div>
                </div>

            </form>
        </div>
    </div>
</div>

<script type="text/javascript" src="<?= $this->js('plugins/plupload/plupload.full.min', true) ?>"></script>
<script type="text/javascript" src="<?= $this->js('img-upload') ?>"></script>
<script type="text/javascript">
    var $api     = frameElement.api;
    var oper     = $api.data.oper;
    var rowData  = $api.data.rowData || {};
    var callback = $api.data.callback;
    var $_form   = $("#manage-form");

    initPopBtns();
    initField();
    initEvent();


    function initField(){
        if(rowData.id){
            $('#exam_id').val(rowData.exam_id);
            $('#exam_analysis').val(rowData.exam_analysis);
            var exam_type  =  '#exam_type_' + rowData.exam_type;
            var exam_state =  '#exam_state_' + rowData.exam_state;
            $(exam_type).attr("checked","checked");
            $(exam_state).attr("checked","checked");


            $('#exam_title').val(rowData.exam_title);

            var item_option = rowData.item.item_option;


            for(var i = 0; i < item_option.length;i++){
                var lists = item_option[i];
                radioHtml(lists.number_sort, lists.item_name, lists.item_check);
            }

            console.log(item_option)

        }else{

            if(oper == "add"){
                radioHtml();
            }

        }
    }

    //新增选项
    $(document).on('click', '#btn-option', function () {

        var itemAnswerObj = $('#item_answer');

        var lastContent = itemAnswerObj.children("div:last-child").children('input').val();

        if(lastContent == ''){
            parent.parent.Public.tips({type: 1, content:  __("选项不能为空！")});
            return false;
        }

        var id      = itemAnswerObj.children("div:last-child").data('id');

        if(itemAnswerObj.children('div').length < 1){
            var indexId = 1;
        }else{
            var indexId = parseInt(id) + 1;
        }

        var html    = radioHtml(indexId);
        itemAnswerObj.append(html);
    });

    //删除选项
    $(document).on('click', '.btn-move', function () {
        var _this = $(this);
        _this.parent('.option').remove();
    });


    //生成单选选项内容标签
    function radioHtml(id = 1, htmlCentont = '', isCheck = false) {
        //外层Div
        var _Div = $('<div>');
            _Div.attr("class","option");
            _Div.attr("data-id",id);

        //选项input
        var _Input = $('<input>');
        var _Name  = 'item_option_'  + id;
        var _Id    = 'item_option_' + id;
            _Input.attr("type","text");
            _Input.attr("class","form-control");
            _Input.attr("placeholder","选项");
            _Input.attr("autocomplete","off");
            _Input.attr("name", _Name);
            _Input.attr("id", _Id);
            if(htmlCentont != ''){
                _Input.attr("value", htmlCentont);
            }


        //答案input
        var _Label = $('<label>');
            _Label.attr("class","col-form-label col-radio-label");
        var _LabelInput = $('<input>');
        var _LabelId    = 'item_answer_' + id;
            _LabelInput.attr("type", 'radio');
            _LabelInput.attr("name", 'item_answer');

            if(isCheck){
                _LabelInput.attr("checked", 'checked');
            }

            _LabelInput.attr("id", _LabelId);
            _LabelInput.attr("value", id);

            //插入
           _Label.append(_LabelInput);

           var _spanMove = $('<span>');
           // if(id > 1){
               _spanMove.attr("class", 'btn-move');
               _spanMove.attr("data-id",id);
               _spanMove.html('删除');
           // }

        //输出
        return  $('#item_answer').append(_Div.append(_Input).append(_Label).append(_spanMove));
    }

    //生成多选选项内容标签
    function checkBoxHtml(){

        var html = '';



        return html;
    }


    function initEvent(){

    }

    function initPopBtns(){




        var operName = oper == "add" ? [__("保存"), __("关闭")] : [__("确定"), __("取消")];

        $api.button({
            id: 'confirm',
            name: operName[0],
            focus: true,
            callback: function() {


                //判断是否设置了题目选项
                var itemAnswerObj = $('#item_answer');

                var answerSize    = itemAnswerObj.children('div').length;

                if(answerSize < 1){
                    parent.parent.Public.tips({type: 1, content:  __("请设置题目选项！")});
                    return false;
                }

                //判断是否设置了题目选项 End

                //选项内容
                var param = {};  //值
                var _div          = itemAnswerObj.find("div");
                _div.each(function(index, e){
                    var _this      = $(this);
                    var _thisId    = _this.data('id');
                    var _optionObj = '#item_option_' + _thisId;
                    param[_thisId] = _this.children(_optionObj).val();
                });

                var checkId = $('input:radio[name="item_answer"]:checked').val();  //选中的值ID
                if(checkId == null || checkId == ''){
                    parent.parent.Public.tips({type: 1, content:  __("请设置选项的答案！")});
                    return false;
                }
                //选项内容 End


                //传参
                var data_rs = {};
                    data_rs.item_option   = param;
                    data_rs.checkId       = checkId;
                    data_rs.exam_title    = $('#exam_title').val();                            //题目
                    data_rs.exam_type     = $('input:radio[name="exam_type"]:checked').val();  //类型
                    data_rs.exam_state    = $('input:radio[name="exam_state"]:checked').val(); //状态
                    data_rs.exam_id       = $('#exam_id').val();
                    data_rs.exam_analysis = $('#exam_analysis').val();

                postData(oper, rowData.id, data_rs);
                return $_form.trigger("submit"), !1;
            }
        },{
            id: 'cancel',
            name: operName[1]
        });
    }

    function postData(oper, id, data_rs){




        $_form.validate({
            ignore: ':hidden',
            submitHandler: function (form)
            {
                var me = this;
                // 提交表单之前，hold住表单，防止重复提交


                $.dialog.confirm(__('提交立马生效,是否继续？'), function ()
                    {

                        var n =  __("提交");

                        Public.ajaxPost(SYS.CONFIG.index_url + '?mdu=&ctl=Exam_Base&met=save&typ=json', data_rs, function (data)
                        {
                            if (200 == data.status)
                            {
                                rowData = data.data;
                                rowData.oper = oper;
                                parent.parent.Public.tips({content : 'success！'});
                                if(callback && typeof callback == 'function'){
                                    callback(rowData, 'edit',  window, window);
                                }
                                $api.reload();
                            }
                            else
                            {
                                parent.parent.Public.tips({type: 1, content: n + __("失败！") + data.msg})
                            }
                            // 提交表单成功后，释放hold，如果不释放hold，就变成了只能提交一次的表单
                        })
                    },
                    function ()
                    {

                    });
            },
        });

        $_form.on("click", "a.submit-btn", function (e)
        {
            $(e.delegateTarget).trigger("submit");
        });

    }


</script>

