$(function() {
    var offline = {
        $form:$('#manage-form'),

        //manage+++++++++++++++++++++++++++++
        initPopBtns : function (api, validator_opt)
        {
            this.$api = api;
            var $handle = this;
            var oper = api.data.oper, rowData = api.data.rowData || {}, callback = api.data.callback;

            $_form = this.$form;
             console.log($_form);
            var btn = "add" == oper ? [__("保存"), __("关闭")] : [__("确定"), __("取消")];


            if (api.config.ok)
            {

            }
            else
            {
                api.button({
                    id: "confirm", name: btn[0], focus: !0, callback: function ()
                    {
                        $handle.postData(validator_opt);
                        return $handle.cancleGridEdit(), $_form.trigger("submit"), !1;
                    }
                }, {id: "cancel", name: btn[1]})
            }
        },

        postData : function (validator_opt)
        {
            var api = this.$api;
            var oper = api.data.oper, rowData = api.data.rowData || {}, callback = api.data.callback;
            
            var met = api.data.met;
            var $grid = this.$grid;
            var $handle = this;
            var $_form = this.$form;

            var validator_opt = $.extend({
                ignore: ':hidden',
                /*rules: {
                },*/
                submitHandler: function (form)
                {
                    var me = this;
                    // 提交表单之前，hold住表单，防止重复提交
                    
                    $.dialog.confirm(__("修改立马生效,是否继续？"), function ()
                        {
                            var n = "add" == oper ? __("新增") : __("修改");

                            //
                            if (typeof CKEDITOR != 'undefined')
                            {
                                for ( instance in CKEDITOR.instances )
                                    CKEDITOR.instances[instance].updateElement();
                            }


                            var  params = $_form.serializeJSON();


                            if ($grid)
                            {
                                $grid.jqGrid('saveCell', curRow, curCol);

                                var por = $grid.jqGrid('getRowData');
                                /*
                                 var default_search_rows = {'aaa':111};

                                 console.info(por);
                                 $.each(por,function(name, value){
                                 var array = {};
                                 array['default_search_label'] = value.default_search_label;
                                 array['default_search_words'] = value.default_search_words;
                                 //array['default_search_words_id']  = $(value.operate).data('id');
                                 default_search_rows[name] = array;
                                 });
                                 */

                                params['items'] = por;
                            }

                            Public.ajaxPost(SYS.CONFIG.index_url + '?mdu=seller&ctl=Order_Return&met=' +met+ '&typ=json', params, function (resp)
                            {
                                if (200 == resp.status )
                                {
                                    resp.data['id'] = resp.data['return_id'];
                                    resp.data['operate'] = null;

                                    parent.parent.Public.tips({content: n + __("成功！")});
                                    //callback && "function" == typeof callback && callback(resp.data, oper, window)
                                    callback && "function" == typeof callback && callback(resp.data, oper, $handle, window)
                                }
                                else
                                {
                                    parent.parent.Public.tips({type: 1, content: n + __("failure") + resp.msg})
                                }
                                // 提交表单成功后，释放hold，如果不释放hold，就变成了只能提交一次的表单
                                
                            })
                        },
                        function ()
                        {
                            
                        });
                },
            }, validator_opt);

            $_form.validate(validator_opt);$_form.on("click", "a.submit-btn", function (e)
            {
                $(e.delegateTarget).trigger("submit");
            });
        },
        cancleGridEdit : function ()
        {
        }
    };

    //manage
    if (frameElement && frameElement.api) {
        //var curRow, curCol, curArrears;
        var api = frameElement.api;

        if (api.data.isFilter)
        {
            $opt = {
                multiselect: true
            };

            $('#search_box').show()
        }
        else
        {
            $('#search_box').hide()
        }


        $('#return_id').val(frameElement.api.data.return_id);
        offline.initPopBtns(api, {});



        $(".box-main .form-section:has(label)").each(function(i, el)
        {
            var $this = $(el),
                $label = $this.find('label'),
                $input = $this.find('.form-control');

            $input.on('focus', function()
            {
                $this.addClass('form-section-active');
                $this.addClass('form-section-focus');
            });

            $input.on('keydown', function()
            {
                $this.addClass('form-section-active');
                $this.addClass('form-section-focus');
            });

            $input.on('blur', function()
            {
                $this.removeClass('form-section-focus');

                if(!$.trim($input.val()))
                {
                    $this.removeClass('form-section-active');
                }
            });

            $label.on('click', function()
            {
                $input.focus();
            });

            if($.trim($input.val()))
            {
                $this.addClass('form-section-active');
            }
        });
    }
});