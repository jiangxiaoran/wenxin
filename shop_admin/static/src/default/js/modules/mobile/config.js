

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

    var form_row = [];


    form_row = form_row.concat(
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
                                Public.ajaxPost(SYS.CONFIG.index_url + '?mdu=mobile&ctl=Config&met=save&typ=json', $form.serializeAll(), function (data)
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

});
