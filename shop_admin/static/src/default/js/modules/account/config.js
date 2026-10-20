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

        if(defaultPage.SYSTEM.categoryInfo && defaultPage.SYSTEM.categoryInfo['language']) {
        } else {
            defaultPage.SYSTEM.categoryInfo['language'] = language_row;
        }

        if(defaultPage.SYSTEM.categoryInfo && defaultPage.SYSTEM.categoryInfo['theme']) {
        } else {
            defaultPage.SYSTEM.categoryInfo['theme'] = theme_row;
        }

        var timeZoneCombo = Business.categoryCombo($('#date_default_timezone_set_wrap'), {
            editable: false,
            extraListHtml: '',
            //addOptions: {value: -1, text: '选择类别'},
            defaultSelected: null,
            trigger: true,
            width: 120 * 3,
            callback: {
                onChange: function (data)
                {
                    $('#date_default_timezone_set').val(this.getValue());
                }
            }
        }, 'time_zone');

        timeZoneCombo.selectByValue(date_default_timezone_set);


        var dateFormatCombo = Business.categoryCombo($('#date_format_wrap'), {
            editable: false,
            extraListHtml: '',
            //addOptions: {value: -1, text: '选择类别'},
            defaultSelected: null,
            trigger: true,
            width: 120 * 3,
            callback: {
                onChange: function (data)
                {
                    //alert(this.getText());
                    $('#date_format').val(this.getValue());
                }
            }
        }, 'date_format');

        dateFormatCombo.selectByValue(date_format_combo);

        var timeFormatCombo = Business.categoryCombo($('#time_format_wrap'), {
            editable: false,
            extraListHtml: '',
            //addOptions: {value: -1, text: '选择类别'},
            defaultSelected: null,
            trigger: true,
            width: 120 * 3,
            callback: {
                onChange: function (data)
                {
                    //alert(this.getText());
                    $('#time_format').val(this.getValue());
                }
            }
        }, 'time_format');

        timeFormatCombo.selectByValue(time_format_combo);



        var languageCombo = Business.categoryCombo($('#language_id_wrap'), {
            editable: false,
            extraListHtml: '',
            //addOptions: {value: -1, text: '选择类别'},
            defaultSelected: null,
            trigger: true,
            width: 120 * 3,
            callback: {
                onChange: function (data)
                {
                    //alert(this.getText());
                    $('#language_id').val(this.getValue());
                }
            }
        }, 'language');

        languageCombo.selectByValue(language_id);


        var themeCombo = Business.categoryCombo($('#theme_id_wrap'), {
            editable: false,
            extraListHtml: '',
            //addOptions: {value: -1, text: '选择类别'},
            defaultSelected: null,
            trigger: true,
            width: 120 * 3,
            callback: {
                onChange: function (data)
                {
                    //alert(this.getText());
                    $('#theme_id').val(this.getValue());
                }
            }
        }, 'theme');

        themeCombo.selectByValue(theme_id);


        $('#site-setting-form').validate({
            ignore: ':hidden',
            
            submitHandler: function (form)
            {
                var me = this;
                // 提交表单之前，hold住表单，防止重复提交
                

               $.dialog.confirm(__('修改立马生效,是否继续？'), function ()
                    {
                        Public.ajaxPost(SYS.CONFIG.index_url + '?mdu=account&ctl=Config&met=edit&typ=json', $('#site-setting-form').serialize(), function (data)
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
        });$('#site-setting-form').on("click", "a#submit-btn", function (e)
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
                    Public.ajaxPost(SYS.CONFIG.index_url + '?mdu=account&ctl=Config&met=edit&typ=json', $('#dump-setting-form').serialize(), function (data)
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
                        Public.ajaxPost(SYS.CONFIG.index_url + '?mdu=account&ctl=Config&met=edit&typ=json', $('#upload-setting-form').serialize(), function (data)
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
                        Public.ajaxPost(SYS.CONFIG.index_url + '?mdu=account&ctl=Config&met=editShopApi&typ=json', $('#shop_api-setting-form').serialize(), function (data)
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
                        Public.ajaxPost(SYS.CONFIG.index_url + '?mdu=account&ctl=Config&met=editPassportApi&typ=json', $('#ucenter-shop_api-setting-form').serialize(), function (data)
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
                                Public.ajaxPost(SYS.CONFIG.index_url + '?mdu=account&ctl=Config&met=save&typ=json', $form.serializeAll(), function (data)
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
            });

        }
    });

    $('#send_test_email').click(function ()
    {
        $.ajax({
            type: 'POST',
            url: SYS.CONFIG.index_url + '?mdu=account&ctl=Config&met=testEmail&typ=json',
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
