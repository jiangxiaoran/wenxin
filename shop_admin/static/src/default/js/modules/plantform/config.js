

//搜索默认次
$(function ()
{

    $('#email_addr').blur(function (e)
    {
        var d = {'email_addr': $(this).val()};
        Public.ajaxPost(SYS.CONFIG.index_url + '?mdu=plantform&ctl=Config&met=getMailDetect&typ=json', d, function (data)
        {
            if (data.status == 200)
            {
                $('#email_fromname').val(data.data['fromName']);
                $('#email_host').val(data.data['host']);
                $('#email_port').val(data.data['port']);
                $('#email_id').val(data.data['username']);
                $('#email_pass').val(data.data['password']);

                $("input[name='email[email_secure]'][value='" + data.data['secure'] + "']").click();
                $("input[name='email[email_debug]'][value='" + data.data['debug'] + "']").click();
            }
            else
            {
                parent.Public.tips({type: 1, content: data.msg || __('操作无法成功，请稍后重试！')});
            }
        });

    });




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


    $('#send_test_sms').click(function ()
    {
        $.ajax({
            type: 'POST',
            url: SYS.CONFIG.index_url + '?ctl=Config&met=testSms&typ=json',
            data: $('#service-setting-form').serialize(),
            error: function ()
            {
                alert(__('测试短信发送失败，请重新配置短信服务器'));
            },
            success: function (html)
            {
                alert(html.msg);
            },
            dataType: 'json'
        });
    });
});