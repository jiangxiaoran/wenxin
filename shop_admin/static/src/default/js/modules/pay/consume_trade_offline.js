$(function() {

    setTimeout(function ()
    {
        var paymentChannelCombo = Business.categoryCombo($('#payment_channel_id'), {
            editable: false,
            extraListHtml: '',
            addOptions: {
                value: 0,
                text: __('选择收款账户')
            },
            defaultSelected: 0,
            trigger: true,
            wrapCls: 'ui-combo-wrap ui-combo-wrap-section',
            width: $('.J_payment_channel_id').width(),
            callback: {
                onFocus : null,
                onBlur: null,
                beforeChange: null,
                onChange: function (t)
                {
                },
                onExpand: null,
                onCollapse: null,
                onEnter:null,
                onListClick:null
            }
        }, 'payment_channel_id');
    }, 200)



    
    var offline = {
        $form:$('#manage-form'),

        //manage+++++++++++++++++++++++++++++
        initPopBtns : function (api, validator_opt)
        {
            this.$api = api;
            var $handle = this;
            var oper = api.data.oper, rowData = api.data.rowData || {}, callback = api.data.callback;

            $_form = this.$form;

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
                        return $handle.cancleGridEdit(), $_form.trigger("validate"), !1;
                    }
                }, {id: "cancel", name: btn[1]})
            }
        },

        postData : function (validator_opt)
        {
            var api = this.$api;
            var oper = api.data.oper, rowData = api.data.rowData || {}, callback = api.data.callback;

            var $grid = this.$grid;
            var $handle = this;
            var $_form = this.$form;

            var validator_opt = $.extend({
                ignore: ':hidden',
                errorElement: "div",
                errorPlacement: function ( error, element ) {
                    // Add the `help-block` class to the error element
                    error.addClass( "help-block" );

                    // Add `has-feedback` class to the parent div.form-group
                    // in order to add icons to inputs
                    element.parent().addClass( "has-feedback" );

                    if ( element.prop( "type" ) === "checkbox" ) {
                        error.insertAfter( element.parent( "label" ) );
                    } else {
                        error.insertAfter( element );
                    }

                    // Add the span element, if doesn't exists, and apply the icon classes to it.
                    if ( !element.next( "span" )[ 0 ] ) {
                        $( "<span class='glyphicon glyphicon-remove form-control-feedback'></span>" ).insertAfter( element );
                    }
                },
                success: function ( label, element ) {
                    // Add the span element, if doesn't exists, and apply the icon classes to it.
                    if ( !$( element ).next( "span" )[ 0 ] ) {
                        $( "<span class='glyphicon glyphicon-ok form-control-feedback'></span>" ).insertAfter( $( element ) );
                    }
                },
                highlight: function ( element, errorClass, validClass ) {
                    $( element ).parent().addClass( "has-error" ).removeClass( "has-success" );
                    $( element ).next( "span" ).addClass( "glyphicon-remove" ).removeClass( "glyphicon-ok" );
                },
                unhighlight: function ( element, errorClass, validClass ) {
                    $( element ).parents().addClass( "has-success" ).removeClass( "has-error" );
                    $( element ).next( "span" ).addClass( "glyphicon-ok" ).removeClass( "glyphicon-remove" );
                },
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

                            Public.ajaxPost(SYS.CONFIG.index_url + '?mdu=pay&ctl=Consume_Trade&met=offline&typ=json', params, function (resp)
                            {
                                if (200 == resp.status)
                                {
                                    resp.data['id'] = resp.data[$handle.$priKey];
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


        $('#order_id').val(frameElement.api.data.order_id);
        $('#deposit_total_fee').val(frameElement.api.data.payment.trade_payment_amount);
        $('#deposit_total_fee').attr('placeholder', frameElement.api.data.payment.trade_payment_amount);
        $('#deposit_total_fee').data('rule', "required; integer[+0]; range[~" + frameElement.api.data.payment.trade_payment_amount + "]");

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