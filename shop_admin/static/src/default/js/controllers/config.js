
  //site-setting-form
$(function ()
{   
    $.validator.setDefaults({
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
    });

    if ($('#site-setting-form').length > 0)
    {
        var defaultPage = Public.getDefaultPage();


        // if(defaultPage.SYSTEM.categoryInfo) {
        // } else {
        //     defaultPage.SYSTEM.categoryInfo = {};
        // }

        // if(defaultPage.SYSTEM.categoryInfo && defaultPage.SYSTEM.categoryInfo['language']) {
        // } else {
        //     defaultPage.SYSTEM.categoryInfo['language'] = language_row;
        // }

        // if(defaultPage.SYSTEM.categoryInfo && defaultPage.SYSTEM.categoryInfo['theme']) {
        // } else {
        //     defaultPage.SYSTEM.categoryInfo['theme'] = theme_row;
        // }

        // var timeZoneCombo = Business.categoryCombo($('#date_default_timezone_set_wrap'), {
        //     editable: false,
        //     extraListHtml: '',
        //     //addOptions: {value: -1, text: '选择类别'},
        //     defaultSelected: ['id', date_default_timezone_set],//默认选中的项。如为数字或转为数字的字符串，视为索引，选中该索引项；如果为数组，第一项视为Key,第二项视为value，匹配对应项
        //     trigger: true,
        //     width: 120 * 3,
        //     callback: {
        //         onChange: function (data)
        //         {
        //             $('#date_default_timezone_set').val(this.getValue());
        //         }
        //     }
        // }, 'time_zone');

        // //timeZoneCombo.selectByValue(date_default_timezone_set);


        // var dateFormatCombo = Business.categoryCombo($('#date_format_wrap'), {
        //     editable: false,
        //     extraListHtml: '',
        //     //addOptions: {value: -1, text: '选择类别'},
        //     defaultSelected: ['id', date_format_combo],
        //     trigger: true,
        //     width: 120 * 3,
        //     callback: {
        //         onChange: function (data)
        //         {
        //             //alert(this.getText());
        //             $('#date_format').val(this.getValue());
        //         }
        //     }
        // }, 'date_format');

        // //dateFormatCombo.selectByValue(date_format_combo);

        // var timeFormatCombo = Business.categoryCombo($('#time_format_wrap'), {
        //     editable: false,
        //     extraListHtml: '',
        //     //addOptions: {value: -1, text: '选择类别'},
        //     defaultSelected: ['id', time_format_combo],
        //     trigger: true,
        //     width: 120 * 3,
        //     callback: {
        //         onChange: function (data)
        //         {
        //             //alert(this.getText());
        //             $('#time_format').val(this.getValue());
        //         }
        //     }
        // }, 'time_format');

        // //timeFormatCombo.selectByValue(time_format_combo);



        // var languageCombo = Business.categoryCombo($('#language_id_wrap'), {
        //     editable: false,
        //     extraListHtml: '',
        //     //addOptions: {value: -1, text: '选择类别'},
        //     defaultSelected:  ['id', language_id],
        //     trigger: true,
        //     width: 120 * 3,
        //     callback: {
        //         onChange: function (data)
        //         {
        //             //alert(this.getText());
        //             $('#language_id').val(this.getValue());
        //         }
        //     }
        // }, 'language');

        // //languageCombo.selectByValue(language_id);


        // var themeCombo = Business.categoryCombo($('#theme_id_wrap'), {
        //     editable: false,
        //     extraListHtml: '',
        //     //addOptions: {value: -1, text: '选择类别'},
        //     defaultSelected: ['id', theme_id],
        //     trigger: true,
        //     width: 120 * 3,
        //     callback: {
        //         onChange: function (data)
        //         {
        //             //alert(this.getText());
        //             $('#theme_id').val(this.getValue());
        //         }
        //     }
        // }, 'theme');

        //themeCombo.selectByValue(theme_id);


        $('#site-setting-form').validate({
            ignore: ':hidden',
            rules: {
                //'icp_number': 'required;email;'
            },
            submitHandler: function (form)
            {
                var me = this;
                // 提交表单之前，hold住表单，防止重复提交
               
               $.dialog.confirm(__('修改立马生效,是否继续？'), function ()
                    {
                        Public.ajaxPost(SYS.CONFIG.index_url + '?ctl=Config&met=edit&typ=json', $('#site-setting-form').serialize(), function (data)
                        {
                            if (data.status == 200)
                            {
                                parent.Public.tips({content: __('修改操作成功！')});
                            }
                            else
                            {
                                parent.Public.tips({type: 1, content: data.msg || __('操作无法成功，请稍后重试！')});
                            }

                            // 提交表单成功后，释放hold，如果不释放hold，就变成了只能提交一次的表单
                           
                        });
                    },
                    function ()
                    {
                       
                    });
            },
        }); $('#site-setting-form').on("click", "a#submit-btn", function (e)
        {
            $(e.delegateTarget).trigger("submit");
        });
    }

});

//pictures  msg
$(function ()
{
    if ($('#pictures-setting-form').length > 0)
    {
        $('#pictures-setting-form').validate({
            ignore: ':hidden',
            
            submitHandler: function (form)
            {
               $.dialog.confirm(__('修改立马生效,是否继续？'), function ()
                    {
                        Public.ajaxPost(SYS.CONFIG.index_url + '?ctl=Config&met=edit&typ=json', $('#pictures-setting-form').serialize(), function (data)
                        {
                            if (data.status == 200)
                            {
                                parent.Public.tips({content: __('修改操作成功！')});
                            }
                            else
                            {
                                parent.Public.tips({type: 1, content: data.msg || __('操作无法成功，请稍后重试！')});
                            }
                        });
                    },
                    function ()
                    {
                    });
            },
        });$('#pictures-setting-form').on("click", "a#submit-btn", function (e)
        {
            $(e.delegateTarget).trigger("submit");
        });

    }
});

//pictures  msg
$(function ()
{
    if ($('#pictures-setting-form').length > 0)
    {
        $('#pictures-setting-form').validate({
            ignore: ':hidden',
            
            submitHandler: function (form)
            {
               $.dialog.confirm(__('修改立马生效,是否继续？'), function ()
                    {
                        Public.ajaxPost(SYS.CONFIG.index_url + '?ctl=Config&met=edit&typ=json', $('#pictures-setting-form').serialize(), function (data)
                        {
                            if (data.status == 200)
                            {
                                parent.Public.tips({content: __('修改操作成功！')});
                            }
                            else
                            {
                                parent.Public.tips({type: 1, content: data.msg || __('操作无法成功，请稍后重试！')});
                            }
                        });
                    },
                    function ()
                    {
                    });
            },
        });$('#pictures-setting-form').on("click", "a#submit-btn", function (e)
        {
            $(e.delegateTarget).trigger("submit");
        });

    }
});

//email  msg
$(function ()
{
    if ($('#activity-setting-form').length > 0)
    {
        $('#activity-setting-form').validate({
            ignore: ':hidden',
            rules: {
                'activity[cutprice_banner]': 'required;',
                'activity[groupbook_banner]': 'required;',
            },
            submitHandler: function (form)
            {
               $.dialog.confirm(__('修改立马生效,是否继续？'), function ()
                    {
                        Public.ajaxPost(SYS.CONFIG.index_url + '?ctl=Config&met=edit&typ=json', $('#activity-setting-form').serialize(), function (data)
                        {
                            if (data.status == 200)
                            {
                                parent.Public.tips({content: __('修改操作成功！')});
                            }
                            else
                            {
                                parent.Public.tips({type: 1, content: data.msg || __('操作无法成功，请稍后重试！')});
                            }
                        });
                    },
                    function ()
                    {
                    });
            },
        });
        $('#activity-setting-form').on("click", "a#submit-btn", function (e)
        {
            $(e.delegateTarget).trigger("submit");
        });

    }
});

//防灌水
$(function ()
{
    if ($('#dump-setting-form').length > 0)
    {
        $('#dump-setting-form').on("click", "a#submit-btn", function (e)
        {
           $.dialog.confirm(__('修改立马生效,是否继续？'), function ()
                {
                    Public.ajaxPost(SYS.CONFIG.index_url + '?ctl=Config&met=edit&typ=json', $('#dump-setting-form').serialize(), function (data)
                    {
                        if (data.status == 200)
                        {
                            parent.Public.tips({content: __('修改操作成功！')});
                        }
                        else
                        {
                            parent.Public.tips({type: 1, content: data.msg || __('操作无法成功，请稍后重试！')});
                        }
                    });
                },
                function ()
                {
                });
        });
    }
});

//upload
$(function ()
{
    if ($('#upload-setting-form').length > 0)
    {
        $('#upload-setting-form').validate({
            ignore: ':hidden',
            rules: {
                'upload[image_max_filesize]': 'required;integer[+];range[0~' + max_upload_file_size + ']',
                'upload[image_allow_ext]': 'required;'
            },
            submitHandler: function (form)
            {
               $.dialog.confirm(__('修改立马生效,是否继续？'), function ()
                    {
                        Public.ajaxPost(SYS.CONFIG.index_url + '?ctl=Config&met=edit&typ=json', $('#upload-setting-form').serialize(), function (data)
                        {
                            if (data.status == 200)
                            {
                                parent.Public.tips({content: __('修改操作成功！')});
                            }
                            else
                            {
                                parent.Public.tips({type: 1, content: data.msg || __('操作无法成功，请稍后重试！')});
                            }
                        });
                    },
                    function ()
                    {
                    });
            },
        });$('#upload-setting-form').on("click", "a#submit-btn", function (e)
        {
            $(e.delegateTarget).trigger("submit");
        });
    }
});

//shop api


$(function ()
{
    if ($('#shop_api-setting-form').length > 0)
    {

        $('#shop_api-setting-form').validate({
            ignore: ':hidden',
            rules: {
                'shop_api[shop_app_url]': 'required;',
                'shop_api[shop_app_key]': 'required;'
            },
            submitHandler: function (form)
            {
               $.dialog.confirm(__('修改立马生效,是否继续？'), function ()
                    {
                        Public.ajaxPost(SYS.CONFIG.index_url + '?ctl=Config&met=editShopApi&typ=json', $('#shop_api-setting-form').serialize(), function (data)
                        {
                            if (data.status == 200)
                            {
                                parent.Public.tips({content: __('修改操作成功！')});
                            }
                            else
                            {
                                parent.Public.tips({type: 1, content: data.msg || __('操作无法成功，请稍后重试！')});
                            }
                        });
                    },
                    function ()
                    {
                    });
            },
        });$('#shop_api-setting-form').on("click", "a#submit-btn", function (e)
        {
            $(e.delegateTarget).trigger("submit");
        });


        $('#ucenter-shop_api-setting-form').validate({
            ignore: ':hidden',
            rules: {
                'passport_api[passport_app_url]': 'required;',
                'passport_api[passport_app_key]': 'required;'
            },
            submitHandler: function (form)
            {
               $.dialog.confirm(__('修改立马生效,是否继续？'), function ()
                    {
                        Public.ajaxPost(SYS.CONFIG.index_url + '?ctl=Config&met=editPassportApi&typ=json', $('#ucenter-shop_api-setting-form').serialize(), function (data)
                        {
                            if (data.status == 200)
                            {
                                parent.Public.tips({content: __('修改操作成功！')});
                            }
                            else
                            {
                                parent.Public.tips({type: 1, content: data.msg || __('操作无法成功，请稍后重试！')});
                            }
                        });
                    },
                    function ()
                    {
                    });
            },
        });$('#ucenter-shop_api-setting-form').on("click", "a#submit-btn", function (e)
        {
            $(e.delegateTarget).trigger("submit");
        });
    }
});

//email  msg
$(function ()
{
    if ($('#email_msg-setting-form').length > 0)
    {
        $('#email_msg-setting-form').validate({
            ignore: ':hidden',
            rules: {
                'email[email_host]': 'required;',
                'email[email_addr]': 'required;',
                'email[email_pass]': 'required;'
            },
            submitHandler: function (form)
            {
               $.dialog.confirm(__('修改立马生效,是否继续？'), function ()
                    {
                        Public.ajaxPost(SYS.CONFIG.index_url + '?ctl=Config&met=edit&typ=json', $('#email_msg-setting-form').serialize(), function (data)
                        {
                            if (data.status == 200)
                            {
                                parent.Public.tips({content: __('修改操作成功！')});
                            }
                            else
                            {
                                parent.Public.tips({type: 1, content: data.msg || __('操作无法成功，请稍后重试！')});
                            }
                        });
                    },
                    function ()
                    {
                    });
            },
        });$('#email_msg-setting-form').on("click", "a#submit-btn", function (e)
        {
            $(e.delegateTarget).trigger("submit");
        });


        $('#send_test_email').click(function ()
        {
            $.ajax({
                type: 'POST',
                url: SYS.CONFIG.index_url + '?ctl=Config&met=testEmail&typ=json',
                data: $('#email_msg-setting-form').serialize(),
                error: function ()
                {
                    alert(__('测试邮件发送失败，请重新配置邮件服务器'));
                },
                success: function (html)
                {
                    alert(html.msg);
                },
                dataType: 'json'
            });
        });

    }
});

//消息模板

//促销设置
$(function ()
{
    if ($('#promotion-setting-form').length > 0)
    {
        $('#promotion-setting-form').validate({
            ignore: ':hidden',
            
            /* fields: {
                'voucher[promotion_voucher_price]': 'required;integer[+];',
                'voucher[promotion_voucher_storetimes_limit]': 'required;integer[+];',
                'voucher[promotion_voucher_buyertimes_limit]': 'required;integer[+];range[1~20]'
            }, */
            submitHandler: function (form)
            {
               $.dialog.confirm(__('修改立马生效,是否继续？'), function ()
                    {
                        Public.ajaxPost(SYS.CONFIG.index_url + '?ctl=Config&met=edit&typ=json', $('#promotion-setting-form').serialize(), function (data)
                        {
                            if (data.status == 200)
                            {
                                parent.Public.tips({content: __('修改操作成功！')});
                            }
                            else
                            {
                                parent.Public.tips({type: 1, content: data.msg || __('操作无法成功，请稍后重试！')});
                            }
                        });
                    },
                    function ()
                    {

                    });
            },
        });$('#promotion-setting-form').on("click", "a#submit-btn", function (e)
        {
            $(e.delegateTarget).trigger("submit");
        });
    }

});


//优惠券设置
$(function ()
{
    if ($('#voucher-setting-form').length > 0)
    {
        $('#voucher-setting-form').validate({
            ignore: ':hidden',
            rules: {
                'voucher[promotion_voucher_price]': 'required;integer[+];',
                'voucher[promotion_voucher_storetimes_limit]': 'required;integer[+];',
                'voucher[promotion_voucher_buyertimes_limit]': 'required;integer[+];range[1~20]'
            },
            submitHandler: function (form)
            {
               $.dialog.confirm(__('修改立马生效,是否继续？'), function ()
                    {
                        Public.ajaxPost(SYS.CONFIG.index_url + '?ctl=Config&met=edit&typ=json', $('#voucher-setting-form').serialize(), function (data)
                        {
                            if (data.status == 200)
                            {
                                parent.Public.tips({content: __('修改操作成功！')});
                            }
                            else
                            {
                                parent.Public.tips({type: 1, content: data.msg || __('操作无法成功，请稍后重试！')});
                            }
                        });
                    },
                    function ()
                    {

                    });
            },
        });$('#voucher-setting-form').on("click", "a#submit-btn", function (e)
        {
            $(e.delegateTarget).trigger("submit");
        });
    }

});


//满送设置
$(function ()
{
    if ($('#mansong-form').length > 0)
    {
        $('#mansong-form').validate({
            ignore: ':hidden',
            rules: {
                'mansong[promotion_mansong_price]': 'required;integer[+0];'
            },
            submitHandler: function (form)
            {
               $.dialog.confirm(__('修改立马生效,是否继续？'), function ()
                    {
                        Public.ajaxPost(SYS.CONFIG.index_url + '?ctl=Config&met=edit&typ=json', $('#mansong-form').serialize(), function (data)
                        {
                            if (data.status == 200)
                            {
                                parent.Public.tips({content: __('修改操作成功！')});
                            }
                            else
                            {
                                parent.Public.tips({type: 1, content: data.msg || __('操作无法成功，请稍后重试！')});
                            }
                        });
                    },
                    function ()
                    {

                    });
            },
        });$('#mansong-form').on("click", "a#submit-btn", function (e)
        {
            $(e.delegateTarget).trigger("submit");
        });
    }

});
//满送设置


//限时活动
$(function ()
{
    if ($('#discount-form').length > 0)
    {
        $('#discount-form').validate({
            ignore: ':hidden',
            rules: {
                'discount[promotion_discount_price]': 'required;integer[+0];'
            },
            submitHandler: function (form)
            {
               $.dialog.confirm(__('修改立马生效,是否继续？'), function ()
                    {
                        Public.ajaxPost(SYS.CONFIG.index_url + '?ctl=Config&met=edit&typ=json', $('#discount-form').serialize(), function (data)
                        {
                            if (data.status == 200)
                            {
                                parent.Public.tips({content: __('修改操作成功！')});
                            }
                            else
                            {
                                parent.Public.tips({type: 1, content: data.msg || __('操作无法成功，请稍后重试！')});
                            }
                        });
                    },
                    function ()
                    {

                    });
            },
        });$('#discount-form').on("click", "a#submit-btn", function (e)
        {
            $(e.delegateTarget).trigger("submit");
        });
    }

});
//限时活动


//加价购
$(function ()
{
    if ($('#increase-form').length > 0)
    {
        $('#increase-form').validate({
            ignore: ':hidden',
            rules: {
                'increase[promotion_increase_price]': 'required;integer[+0];'
            },
            submitHandler: function (form)
            {
               $.dialog.confirm(__('修改立马生效,是否继续？'), function ()
                    {
                        Public.ajaxPost(SYS.CONFIG.index_url + '?ctl=Config&met=edit&typ=json', $('#increase-form').serialize(), function (data)
                        {
                            if (data.status == 200)
                            {
                                parent.Public.tips({content: __('修改操作成功！')});
                            }
                            else
                            {
                                parent.Public.tips({type: 1, content: data.msg || __('操作无法成功，请稍后重试！')});
                            }
                        });
                    },
                    function ()
                    {

                    });
            },
        });$('#increase-form').on("click", "a#submit-btn", function (e)
        {
            $(e.delegateTarget).trigger("submit");
        });
    }

});

//团购
$(function ()
{
    if ($('#groupbuy-setting-form').length > 0)
    {
        $('#groupbuy-setting-form').validate({
            ignore: ':hidden',
            rules: {
                'groupbuy[groupbuy_price]': 'required;integer[+0];',
                'groupbuy[groupbuy_review_day]': 'required;integer[+0];'
            },
            submitHandler: function (form)
            {
               $.dialog.confirm(__('修改立马生效,是否继续？'), function ()
                    {
                        Public.ajaxPost(SYS.CONFIG.index_url + '?ctl=Config&met=edit&typ=json', $('#groupbuy-setting-form').serialize(), function (data)
                        {
                            if (data.status == 200)
                            {
                                parent.Public.tips({content: __('修改操作成功！')});
                            }
                            else
                            {
                                parent.Public.tips({type: 1, content: data.msg || __('操作无法成功，请稍后重试！')});
                            }
                        });
                    },
                    function ()
                    {

                    });
            },
        });$('#groupbuy-setting-form').on("click", "a#submit-btn", function (e)
        {
            $(e.delegateTarget).trigger("submit");
        });
    }

});

//二级域名
$(function ()
{
    if ($('#shop_domain_form').length > 0)
    {
        $('#shop_domain_form').validate({
            ignore: ':hidden',
            rules: {
                'domain[domain_modify_frequency]': 'required;integer[+];',

            },
            submitHandler: function (form)
            {
               $.dialog.confirm(__('修改立马生效,是否继续？'), function ()
                    {
                        Public.ajaxPost(SYS.CONFIG.index_url + '?ctl=Config&met=edit&typ=json', $('#shop_domain_form').serialize(), function (data)
                        {
                            if (data.status == 200)
                            {
                                parent.Public.tips({content: __('修改操作成功！')});
                            }
                            else
                            {
                                parent.Public.tips({type: 1, content: data.msg || __('操作无法成功，请稍后重试！')});
                            }
                        });
                    },
                    function ()
                    {

                    });
            },
        });$('#shop_domain_form').on("click", "a#submit-btn", function (e)
        {
            $(e.delegateTarget).trigger("submit");
        });
    }

});

//商城设置
$(function ()
{
    if ($('#setting-setting-form').length > 0)
    {

        $('#setting-setting-form').validate({
            ignore: ':hidden',
            rules: {
               'setting[setting_email]': 'email;'

            },
            submitHandler: function (form)
            {
               $.dialog.confirm(__('修改立马生效,是否继续？'), function ()
                    {

                        Public.ajaxPost(SYS.CONFIG.index_url + '?ctl=Config&met=edit&typ=json', $('#setting-setting-form').serialize(), function (data)
                        {
                            if (data.status == 200)
                            {
                                parent.Public.tips({content: __('修改操作成功！')});
                            }
                            else
                            {
                                parent.Public.tips({type: 1, content: data.msg || __('操作无法成功，请稍后重试！')});
                            }
                        });
                    },
                    function ()
                    {

                    });
            },
        });$('#setting-setting-form').on("click", "a#submit-btn", function (e)
        {
            $(e.delegateTarget).trigger("submit");
        });
    }

});
//商城防灌水
$(function ()
{
    if ($('#dumps-setting-form').length > 0)
    {
  //console.log($('#dumps-setting-form').serialize());
        $('#dumps-setting-form').on("click", "a#submit-btn", function (e)
        {
           $.dialog.confirm(__('修改立马生效,是否继续？'), function ()
                {
                    Public.ajaxPost(SYS.CONFIG.index_url + '?ctl=Config&met=edit&typ=json', $('#dumps-setting-form').serialize(), function (data)
                    {
                        if (data.status == 200)
                        {
                            parent.Public.tips({content: __('修改操作成功！')});
                        }
                        else
                        {
                            parent.Public.tips({type: 1, content: data.msg || __('操作无法成功，请稍后重试！')});
                        }
                    });
                },
                function ()
                {
                });
        });
    }
});

//运营设置
$(function ()
{
    if ($('#operation-setting-form').length > 0)
    {
        $('#operation-setting-form').on("click", "a#submit-btn", function (e)
        {
           $.dialog.confirm(__('修改立马生效,是否继续？'), function ()
                {
                    Public.ajaxPost(SYS.CONFIG.index_url + '?ctl=Config&met=edit&typ=json', $('#operation-setting-form').serialize(), function (data)
                    {
                        if (data.status == 200)
                        {
                            parent.Public.tips({content: __('修改操作成功！')});
                        }
                        else
                        {
                            parent.Public.tips({type: 1, content: data.msg || __('操作无法成功，请稍后重试！')});
                        }
                    });
                },
                function ()
                {
                });
        });
    }
});
//seo设置 首页
$(function ()
{
    if ($('#seo-setting-form').length > 0)
    {
        $('#seo-setting-form').validate({
            ignore: ':hidden',
            rules: {

            },
            submitHandler: function (form)
            {
               $.dialog.confirm(__('修改立马生效,是否继续？'), function ()
                    {
                        Public.ajaxPost(SYS.CONFIG.index_url + '?ctl=Config&met=edit&typ=json', $('#seo-setting-form').serialize(), function (data)
                        {
                            if (data.status == 200)
                            {
                                parent.Public.tips({content: __('修改操作成功！')});
                            }
                            else
                            {
                                parent.Public.tips({type: 1, content: data.msg || __('操作无法成功，请稍后重试！')});
                            }
                        });
                    },
                    function ()
                    {

                    });
            },
        });$('#seo-setting-form').on("click", "a#submit-btn", function (e)
        {
            $(e.delegateTarget).trigger("submit");
        });
    }

});

//seo设置 团购
$(function ()
{
    if ($('#tg-setting-form').length > 0)
    {
        $('#tg-setting-form').validate({
            ignore: ':hidden',
            rules: {

            },
            submitHandler: function (form)
            {
               $.dialog.confirm(__('修改立马生效,是否继续？'), function ()
                    {
                        Public.ajaxPost(SYS.CONFIG.index_url + '?ctl=Config&met=edit&typ=json', $('#tg-setting-form').serialize(), function (data)
                        {
                            if (data.status == 200)
                            {
                                parent.Public.tips({content: __('修改操作成功！')});
                            }
                            else
                            {
                                parent.Public.tips({type: 1, content: data.msg || __('操作无法成功，请稍后重试！')});
                            }
                        });
                    },
                    function ()
                    {

                    });
            },
        });$('#tg-setting-form').on("click", "a#submit-btn", function (e)
        {
            $(e.delegateTarget).trigger("submit");
        });
    }

});
//seo设置 品牌
$(function ()
{
    if ($('#brand-setting-form').length > 0)
    {
        $('#brand-setting-form').validate({
            ignore: ':hidden',
            rules: {

            },
            submitHandler: function (form)
            {
               $.dialog.confirm(__('修改立马生效,是否继续？'), function ()
                    {
                        Public.ajaxPost(SYS.CONFIG.index_url + '?ctl=Config&met=edit&typ=json', $('#brand-setting-form').serialize(), function (data)
                        {
                            if (data.status == 200)
                            {
                                parent.Public.tips({content: __('修改操作成功！')});
                            }
                            else
                            {
                                parent.Public.tips({type: 1, content: data.msg || __('操作无法成功，请稍后重试！')});
                            }
                        });
                    },
                    function ()
                    {

                    });
            },
        });$('#brand-setting-form').on("click", "a#submit-btn", function (e)
        {
            $(e.delegateTarget).trigger("submit");
        });
    }

});
//seo设置 积分
$(function ()
{
    if ($('#point-setting-form').length > 0)
    {
        $('#point-setting-form').validate({
            ignore: ':hidden',
            rules: {

            },
            submitHandler: function (form)
            {
               $.dialog.confirm(__('修改立马生效,是否继续？'), function ()
                    {
                        Public.ajaxPost(SYS.CONFIG.index_url + '?ctl=Config&met=edit&typ=json', $('#point-setting-form').serialize(), function (data)
                        {
                            if (data.status == 200)
                            {
                                parent.Public.tips({content: __('修改操作成功！')});
                            }
                            else
                            {
                                parent.Public.tips({type: 1, content: data.msg || __('操作无法成功，请稍后重试！')});
                            }
                        });
                    },
                    function ()
                    {

                    });
            },
        });$('#point-setting-form').on("click", "a#submit-btn", function (e)
        {
            $(e.delegateTarget).trigger("submit");
        });
    }

});
//seo设置 文章
$(function ()
{
    if ($('#article-setting-form').length > 0)
    {
        $('#article-setting-form').validate({
            ignore: ':hidden',
            rules: {

            },
            submitHandler: function (form)
            {
               $.dialog.confirm(__('修改立马生效,是否继续？'), function ()
                    {
                        Public.ajaxPost(SYS.CONFIG.index_url + '?ctl=Config&met=edit&typ=json', $('#article-setting-form').serialize(), function (data)
                        {
                            if (data.status == 200)
                            {
                                parent.Public.tips({content: __('修改操作成功！')});
                            }
                            else
                            {
                                parent.Public.tips({type: 1, content: data.msg || __('操作无法成功，请稍后重试！')});
                            }
                        });
                    },
                    function ()
                    {

                    });
            },
        });$('#article-setting-form').on("click", "a#submit-btn", function (e)
        {
            $(e.delegateTarget).trigger("submit");
        });
    }

});
//seo设置 店铺
$(function ()
{
    if ($('#store-setting-form').length > 0)
    {
   
        $('#store-setting-form').validate({
            ignore: ':hidden',
            rules: {

            },
            submitHandler: function (form)
            {
               $.dialog.confirm(__('修改立马生效,是否继续？'), function ()
                    {
                        Public.ajaxPost(SYS.CONFIG.index_url + '?ctl=Config&met=edit&typ=json', $('#store-setting-form').serialize(), function (data)
                        {
                            if (data.status == 200)
                            {
                                parent.Public.tips({content: __('修改操作成功！')});
                            }
                            else
                            {
                                parent.Public.tips({type: 1, content: data.msg || __('操作无法成功，请稍后重试！')});
                            }
                        });
                    },
                    function ()
                    {

                    });
            },
        });$('#store-setting-form').on("click", "a#submit-btn", function (e)
        {
            $(e.delegateTarget).trigger("submit");
        });
    }

});
//seo设置 商品
$(function ()
{
    if ($('#product-setting-form').length > 0)
    {
        $('#product-setting-form').validate({
            ignore: ':hidden',
            rules: {

            },
            submitHandler: function (form)
            {
               $.dialog.confirm(__('修改立马生效,是否继续？'), function ()
                    {
                        Public.ajaxPost(SYS.CONFIG.index_url + '?ctl=Config&met=edit&typ=json', $('#product-setting-form').serialize(), function (data)
                        {
                            if (data.status == 200)
                            {
                                parent.Public.tips({content: __('修改操作成功！')});
                            }
                            else
                            {
                                parent.Public.tips({type: 1, content: data.msg || __('操作无法成功，请稍后重试！')});
                            }
                        });
                    },
                    function ()
                    {

                    });
            },
        });$('#product-setting-form').on("click", "a#submit-btn", function (e)
        {
            $(e.delegateTarget).trigger("submit");
        });
    }

});
//seo设置 商品分类
$(function ()
{
    if ($('#category-setting-form').length > 0)
    {
        $('#category-setting-form').validate({
            ignore: ':hidden',
            rules: {

            },
            submitHandler: function (form)
            {
               $.dialog.confirm(__('修改立马生效,是否继续？'), function ()
                    {
                        Public.ajaxPost(SYS.CONFIG.index_url + '?ctl=Config&met=edit&typ=json', $('#category-setting-form').serialize(), function (data)
                        {
                            if (data.status == 200)
                            {
                                parent.Public.tips({content: __('修改操作成功！')});
                            }
                            else
                            {
                                parent.Public.tips({type: 1, content: data.msg || __('操作无法成功，请稍后重试！')});
                            }
                        });
                    },
                    function ()
                    {

                    });
            },
        });$('#category-setting-form').on("click", "a#submit-btn", function (e)
        {
            $(e.delegateTarget).trigger("submit");
        });
    }

});
//seo设置 sns
$(function ()
{
    if ($('#sns-setting-form').length > 0)
    {
        $('#sns-setting-form').validate({
            ignore: ':hidden',
            rules: {

            },
            submitHandler: function (form)
            {
               $.dialog.confirm(__('修改立马生效,是否继续？'), function ()
                    {
                        Public.ajaxPost(SYS.CONFIG.index_url + '?ctl=Config&met=edit&typ=json', $('#sns-setting-form').serialize(), function (data)
                        {
                            if (data.status == 200)
                            {
                                parent.Public.tips({content: __('修改操作成功！')});
                            }
                            else
                            {
                                parent.Public.tips({type: 1, content: data.msg || __('操作无法成功，请稍后重试！')});
                            }
                        });
                    },
                    function ()
                    {

                    });
            },
        });$('#sns-setting-form').on("click", "a#submit-btn", function (e)
        {
            $(e.delegateTarget).trigger("submit");
        });
    }

});

//会员积分设置
$(function ()
{
    if ($('#points-setting-form').length > 0)
    {
        $('#points-setting-form').validate({
            ignore: ':hidden',
            rules: {
               'points[points_reg]': 'integer[+0];',
               'points[points_login]': 'integer[+0];',
               'points[points_evaluate]': 'integer[+0];',
               'points[points_recharge]': 'integer[+0];',
               'points[points_order]': 'integer[+0];'

            },
            submitHandler: function (form)
            {
               $.dialog.confirm(__('修改立马生效,是否继续？'), function ()
                    {
                        Public.ajaxPost(SYS.CONFIG.index_url + '?ctl=Config&met=edit&typ=json', $('#points-setting-form').serialize(), function (data)
                        {
                            if (data.status == 200)
                            {
                                parent.Public.tips({content: __('修改操作成功！')});
                            }
                            else
                            {
                                parent.Public.tips({type: 1, content: data.msg || __('操作无法成功，请稍后重试！')});
                            }
                        });
                    },
                    function ()
                    {

                    });
            },
        });$('#points-setting-form').on("click", "a#submit-btn", function (e)
        {
            $(e.delegateTarget).trigger("submit");
        });
    }

});
//会员经验值设置
$(function ()
{
    if ($('#grade-setting-form').length > 0)
    {
        $('#grade-setting-form').validate({
            ignore: ':hidden',
            rules: {
               'grade[grade_login]': 'integer[+0];',
               'grade[grade_evaluate]': 'integer[+0];',
               'grade[grade_recharge]': 'integer[+0];',
               'grade[grade_order]': 'integer[+0];'

            },
            submitHandler: function (form)
            {
               $.dialog.confirm(__('修改立马生效,是否继续？'), function ()
                    {
                        Public.ajaxPost(SYS.CONFIG.index_url + '?ctl=Config&met=edit&typ=json', $('#grade-setting-form').serialize(), function (data)
                        {
                            if (data.status == 200)
                            {
                                parent.Public.tips({content: __('修改操作成功！')});
                            }
                            else
                            {
                                parent.Public.tips({type: 1, content: data.msg || __('操作无法成功，请稍后重试！')});
                            }
                        });
                    },
                    function ()
                    {

                    });
            },
        });$('#grade-setting-form').on("click", "a#submit-btn", function (e)
        {
            $(e.delegateTarget).trigger("submit");
        });
    }

});
//图片管理-上传参数
$(function ()
{
    if ($('#parameters-setting-form').length > 0)
    {
        $('#parameters-setting-form').validate({
            ignore: ':hidden',
            rules: {

            },
            submitHandler: function (form)
            {
               $.dialog.confirm(__('修改立马生效,是否继续？'), function ()
                    {
                        Public.ajaxPost(SYS.CONFIG.index_url + '?ctl=Config&met=edit&typ=json', $('#parameters-setting-form').serialize(), function (data)
                        {
                            if (data.status == 200)
                            {
                                parent.Public.tips({content: __('修改操作成功！')});
                            }
                            else
                            {
                                parent.Public.tips({type: 1, content: data.msg || __('操作无法成功，请稍后重试！')});
                            }
                        });
                    },
                    function ()
                    {

                    });
            },
        });$('#parameters-setting-form').on("click", "a#submit-btn", function (e)
        {
            $(e.delegateTarget).trigger("submit");
        });
    }

});
//图片管理-默认图片
$(function ()
{
    if ($('#acquiesce-setting-form').length > 0)
    {
        $('#acquiesce-setting-form').validate({
            ignore: ':hidden',
            rules: {

            },
            submitHandler: function (form)
            {
               $.dialog.confirm(__('修改立马生效,是否继续？'), function ()
                    {
                        Public.ajaxPost(SYS.CONFIG.index_url + '?ctl=Config&met=edit&typ=json', $('#acquiesce-setting-form').serialize(), function (data)
                        {
                            if (data.status == 200)
                            {
                                parent.Public.tips({content: __('修改操作成功！')});
                            }
                            else
                            {
                                parent.Public.tips({type: 1, content: data.msg || __('操作无法成功，请稍后重试！')});
                            }
                        });
                    },
                    function ()
                    {

                    });
            },
        });$('#acquiesce-setting-form').on("click", "a#submit-btn", function (e)
        {
            $(e.delegateTarget).trigger("submit");
        });
    }

});
//搜索管理-默认搜索词
$(function ()
{
    if ($('#search-setting-form').length > 0)
    {
        $('#search-setting-form').validate({
            ignore: ':hidden',
            rules: {

            },
            submitHandler: function (form)
            {
               $.dialog.confirm(__('修改立马生效,是否继续？'), function ()
                    {
                        Public.ajaxPost(SYS.CONFIG.index_url + '?ctl=Config&met=edit&typ=json', $('#search-setting-form').serialize(), function (data)
                        {
                            if (data.status == 200)
                            {
                                parent.Public.tips({content: __('修改操作成功！')});
                            }
                            else
                            {
                                parent.Public.tips({type: 1, content: data.msg || __('操作无法成功，请稍后重试！')});
                            }
                        });
                    },
                    function ()
                    {

                    });
            },
        });$('#search-setting-form').on("click", "a#submit-btn", function (e)
        {
            $(e.delegateTarget).trigger("submit");
        });
    }

});


//
$(function ()
{
    if ($('#shop-sphinx-form').length > 0)
    {
        $('#shop-sphinx-form').on("click", "a#submit-btn", function (e)
        {
           $.dialog.confirm(__('修改立马生效,是否继续？'), function ()
                {
                    Public.ajaxPost(SYS.CONFIG.index_url + '?ctl=Config&met=edit&typ=json', $('#shop-sphinx-form').serialize(), function (data)
                    {
                        if (data.status == 200)
                        {
                            parent.Public.tips({content: __('修改操作成功！')});
                        }
                        else
                        {
                            parent.Public.tips({type: 1, content: data.msg || __('操作无法成功，请稍后重试！')});
                        }
                    });
                },
                function ()
                {
                });
        });
    }
});


//热门搜索
/*
$(function ()
{
    if ($('#hot-search-setting-form').length > 0)
    {
        $('#hot-search-setting-form').on("click", "a#submit-btn", function (e)
        {
            $.dialog.confirm(__('修改立马生效,是否继续？'), function ()
                {
                    Public.ajaxPost(SYS.CONFIG.index_url + '?ctl=Config&met=edit&typ=json', $('#hot-search-setting-form').serialize(), function (data)
                    {
                        if (data.status == 200)
                        {
                            parent.Public.tips({content: '修改操作成功！'});
                        }
                        else
                        {
                            parent.Public.tips({type: 1, content: data.msg || '操作无法成功，请稍后重试！'});
                        }
                    });
                },
                function ()
                {
                });
        });
    }
});
*/

$(function ()
{
    var form_row = [];


    form_row = form_row.concat(
        ['#suggest-search-setting-form', '#hot-search-setting-form'],   //搜索设置
        ['#site-seo-setting-form', '#product-seo-setting-form', '#category-seo-setting-form', '#store-seo-setting-form', '#point-seo-setting-form', '#brand-seo-setting-form', '#article-seo-setting-form', '#gb-seo-setting-form', '#sns-seo-setting-form'],     //seo
        ['#email-setting-form', '#sms-setting-form'],
        ['.setting-form']
    );

    $.each($.unique(form_row), function(index, data){
        var $form_row = $(data);
        if ($form_row.length > 0)
        {
            $form_row.each(function(i){
                var $form = $(this);

                console.info($form)
                $form.validate({
                    ignore: ':hidden',
                    rules: {

                    },
                    submitHandler: function (e)
                    {
                        $.dialog.confirm(__('修改立马生效,是否继续？'), function ()
                            {

                                console.info($form)
                                console.info($form.serialize())
                                Public.ajaxPost(SYS.CONFIG.index_url + '?ctl=Config&met=save&typ=json', $form.serializeAll(), function (data)
                                {
                                    if (data.status == 200)
                                    {
                                        parent.Public.tips({content: __('修改操作成功！')});
                                    }
                                    else
                                    {
                                        parent.Public.tips({type: 1, content: data.msg || __('操作无法成功，请稍后重试！')});
                                    }
                                });
                            },
                            function ()
                            {
                            });
                    },
                });$form_row.on("click", "a#submit-btn", function (e)
                {
                    $(e.delegateTarget).trigger("submit");
                });
            });

        }
    });

    var $form = $('#site-passport-setting-form');
    if ($form.length > 0)
    {

        $form.validate({
            ignore: ':hidden',
            rules: {

            },
            submitHandler: function (e)
            {
                $.dialog.confirm(__('修改立马生效,是否继续？'), function ()
                    {
                        Public.ajaxPost(SYS.CONFIG.index_url + '?mdu=plantform&ctl=Config&met=editPassportApi&typ=json', $form.serialize(), function (data)
                        {
                            if (data.status == 200)
                            {
                                parent.Public.tips({content: __('修改操作成功！')});
                            }
                            else
                            {
                                parent.Public.tips({type: 1, content: data.msg || __('操作无法成功，请稍后重试！')});
                            }
                        });
                    },
                    function ()
                    {
                    });
            },
        });$form.on("click", "a#submit-btn", function (e)
        {
            $(e.delegateTarget).trigger("submit");
        });
    }
    /*
    $.each($.unique(form_row), function(index, data){
        $form = $(data);
        if ($form.length > 0)
        {
            $form.on("click", "a#submit-btn", function (e)
            {
                $.dialog.confirm(__('修改立马生效,是否继续？'), function ()
                    {
                        Public.ajaxPost(SYS.CONFIG.index_url + '?ctl=Config&met=edit&typ=json', $(e.delegateTarget).serialize(), function (data)
                        {
                            if (data.status == 200)
                            {
                                parent.Public.tips({content: '修改操作成功！'});
                            }
                            else
                            {
                                parent.Public.tips({type: 1, content: data.msg || '操作无法成功，请稍后重试！'});
                            }
                        });
                    },
                    function ()
                    {
                    });
            });
        }
    });
    */


    $('#send_test_email').click(function ()
    {
        $.ajax({
            type: 'POST',
            url: SYS.CONFIG.index_url + '?ctl=Config&met=testEmail&typ=json',
            data: $('#email-setting-form').serialize(),
            error: function ()
            {
                alert(__('测试邮件发送失败，请重新配置邮件服务器'));
            },
            success: function (html)
            {
                alert(html.msg);
            },
            dataType: 'json'
        });
    });
});



// 基础资金设置
$(function ()
{
    if ($('#baessets-form').length > 0)
    {
        $('#baessets-form').validate({
            ignore: ':hidden',
            
            submitHandler: function (form)
            {
               $.dialog.confirm(__('修改立马生效,是否继续？'), function ()
                    {
                        Public.ajaxPost(SYS.CONFIG.index_url + '?ctl=Config&met=editBaseInfo&typ=json', $('#baessets-form').serialize(), function (data)
                        {
                            if (data.status == 200)
                            {
                                parent.Public.tips({content: __('修改操作成功！')});
                            }
                            else
                            {
                                parent.Public.tips({type: 1, content: data.msg || __('操作无法成功，请稍后重试！')});
                            }
                        });
                    },
                    function ()
                    {
                    });
            },
        });$('#baessets-form').on("click", "a#submit-btn", function (e)
        {
            $(e.delegateTarget).trigger("submit");
        });

    }
});



//图片管理-默认图片
$(function ()
{
    if ($('#payeeAccount-setting-form').length > 0)
    {
        $('#payeeAccount-setting-form').validate({  
            ignore: ':hidden',
            rules: {
 
            },
            submitHandler: function (form)
            {
               $.dialog.confirm(__('修改立马生效,是否继续？'), function ()
                    {
                        Public.ajaxPost(SYS.CONFIG.index_url + '?ctl=Config&met=edit&typ=json', $('#payeeAccount-setting-form').serialize(), function (data)
                        {
                            if (data.status == 200)
                            {
                                parent.Public.tips({content: __('修改操作成功！')});
                            }
                            else
                            {
                                parent.Public.tips({type: 1, content: data.msg || __('操作无法成功，请稍后重试！')});
                            }
                        });
                    },
                    function ()
                    {

                    });
            },
        });$('#payeeAccount-setting-form').on("click", "a#submit-btn", function (e)
        {
            $(e.delegateTarget).trigger("submit");
        });
    }

});


