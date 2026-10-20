E_ACCOUNT    = 1001;
E_PASSWORD   = 1002;
E_VERIFYCODE = 1003;


jQuery(document).ready(function ($)
{
    // Login Reg Form Label Focusing
    $(".login-form .form-group:has(label)").each(function(i, el)
    {
        var $this = $(el),
            $label = $this.find('label'),
            $input = $this.find('.form-control');

        $input.on('focus', function()
        {
            $this.addClass('is-focused');
        });

        $input.on('keydown', function()
        {
            $this.addClass('is-focused');
        });

        $input.on('blur', function()
        {
            $this.removeClass('is-focused');

            if($.trim($input.val()).length > 0)
            {
                $this.addClass('is-focused');
            }
        });

        $label.on('click', function()
        {
            $input.focus();
        });

        if($.trim($input.val()).length > 0)
        {
            $this.addClass('is-focused');
        }
    });

    $('.verify_code').on('click', function()
    {
        var rand_key = Math.random();
        var url = itemUtil.getUrl(SYS.URL.verify.image, {rand_key: rand_key});

        $(this).css("backgroundImage","url(" + url + ")");
        $('#rand_key').val(rand_key);
    });
    //end

    // Reveal Login form
    setTimeout(function ()
    {
        $(".fade-in-effect").addClass('in');
    }, 1);


    // Validation and Ajax action
    $("form#login").validate({
        rules: {
            user_account: {
                required: true
            },

            user_password: {
                required: true
            }
        },

        messages: {
            user_account: {
                required: 'Please enter your user_account.'
            },

            user_password: {
                required: 'Please enter your password.'
            }
        },

        // Form Processing via AJAX
        submitHandler: function (form)
        {
            show_loading_bar(70); // Fill progress bar to 70% (just a given value)

            var opts = {
                "closeButton": true,
                "debug": false,
                "positionClass": "toast-top-full-width",
                "onclick": null,
                "showDuration": "300",
                "hideDuration": "1000",
                "timeOut": "5000",
                "extendedTimeOut": "1000",
                "showEasing": "swing",
                "hideEasing": "linear",
                "showMethod": "fadeIn",
                "hideMethod": "fadeOut"
            };

            $.ajax({
                url: SYS.URL.login,
                method: 'POST',
                dataType: 'json',
                data: {
                    do_login: true,
                    user_account: $(form).find('#user_account').val(),
                    user_password: $(form).find('#user_password').val(),
                    bind_type: $.getUrlVar('bind_type'),
                    t: $.getUrlVar('t'),
                    from: $.getUrlVar('from'),
                    callback: $(form).find('#callback').length>0 ? $(form).find('#callback').val(): $.getUrlVar('callback'),
                },
                success: function (resp)
                {
                    show_loading_bar({
                        delay: .5,
                        pct: 100,
                        finish: function ()
                        {

                            // Redirect after successful login page (when progress bar reaches 100%)
                            if (200 == resp.status)
                            {
                                window.location.href = resp.data.callback_url;;
                            }
                        }
                    });


                    // Remove any alert
                    $(".errors-container .alert").slideUp('fast');


                    // Show errors
                    if (resp.status == 250)
                    {
                        $(".errors-container").html('<div class="alert alert-danger">\
                                <button type="button" class="close" data-dismiss="alert">\
                                    <span aria-hidden="true">&times;</span>\
                                    <span class="sr-only">Close</span>\
                                </button>\
                                ' + resp.msg + '\
                            </div>');


                        $(".errors-container .alert").hide().slideDown();

                        if (resp.code == E_ACCOUNT)
                        {
                            $(form).find('#user_account').select();
                        }
                        else if (resp.code == E_PASSWORD)
                        {
                            $(form).find('#user_password').select();
                        }
                        else if (resp.code == E_VERIFYCODE)
                        {
                            $(form).find('#verify_code').select();
                        }
                    }
                }
            });

        }
    });

    // Set Form focus
    $("form#login .form-group:has(.form-control):first .form-control").focus();


    // register Form Label Focusing

    // Validation and Ajax action
    $("form#register").validate({
        rules: {
            user_account: {
                required: true
            },

            user_password: {
                required: true
            },

            verify_code: {
                required: true
            }
        },

        messages: {
            user_account: {
                required: '请输入注册账号.'
            },

            user_password: {
                required: '请输入注册密码.'
            },

            verify_code: {
                required: ''
            }
        },

        // Form Processing via AJAX
        submitHandler: function (form)
        {
            show_loading_bar(70); // Fill progress bar to 70% (just a given value)

            var opts = {
                "closeButton": true,
                "debug": false,
                "positionClass": "toast-top-full-width",
                "onclick": null,
                "showDuration": "300",
                "hideDuration": "1000",
                "timeOut": "5000",
                "extendedTimeOut": "1000",
                "showEasing": "swing",
                "hideEasing": "linear",
                "showMethod": "fadeIn",
                "hideMethod": "fadeOut"
            };

            $.ajax({
                url: "./account.php?ctl=Login&met=doRegister&typ=json",
                method: 'POST',
                dataType: 'json',
                data: {
                    do_register: true,
                    user_account: $(form).find('#user_account').val(),
                    user_password: $(form).find('#user_password').val(),
                    rand_key: $(form).find('#rand_key').val(),
                    verify_code: $(form).find('#verify_code').val(),
                    bind_type: $.getUrlVar('bind_type'),
                    t: $.getUrlVar('t'),
                    from: $.getUrlVar('from'),
                    callback: $(form).find('#callback').length>0 ? $(form).find('#callback').val(): $.getUrlVar('callback'),
                },
                success: function (resp)
                {
                    console.info(resp);

                    show_loading_bar({
                        delay: .5,
                        pct: 100,
                        finish: function ()
                        {

                            // Redirect after successful login page (when progress bar reaches 100%)
                            if (200 == resp.status)
                            {
                                window.location.href = resp.data.callback_url;
                            }
                        }
                    });


                    // Remove any alert
                    $(".errors-container .alert").slideUp('fast');


                    // Show errors
                    if (resp.status == 250)
                    {
                        $(".errors-container").html('<div class="alert alert-danger">\
                                <button type="button" class="close" data-dismiss="alert">\
                                    <span aria-hidden="true">&times;</span>\
                                    <span class="sr-only">Close</span>\
                                </button>\
                                ' + resp.msg + '\
                            </div>');


                        $(".errors-container .alert").hide().slideDown();

                        if (resp.code == E_ACCOUNT)
                        {
                            $(form).find('#user_account').select();
                        }
                        else if (resp.code == E_PASSWORD)
                        {
                            $(form).find('#user_password').select();
                        }
                        else if (resp.code == E_VERIFYCODE)
                        {
                            $(form).find('#verify_code').select();
                        }
                    }
                }
            });

        }
    });

    // Set Form focus
    $("form#register .form-group:has(.form-control):first .form-control").focus();
});
