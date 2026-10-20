if (SYS.I18N_ENABLE)
{       
    var locales = {};
    //请求资源
    $.ajax({
        url: SYS.CONFIG.admin_url + '?ctl=Index&met=locales&typ=json',
        type: 'get',
        dataType: 'json',
        data:{},
        async: false,
        success: function( res ) {
            locales = res.data;
        }
    });

    function __( key ){
        if( !locales ){
           return key;
        }
        if( locales[key] ){
            return locales[key];
        } else {

            $.ajax({
                url: SYS.CONFIG.admin_url + '?ctl=Index&met=translate&typ=json',
                type: 'get',
                dataType: 'json',
                data:{key:key},
                async: false,
                success: function( res ) {
                    key = res.data[key];
                }
            });

            return key;
        }
    }
}