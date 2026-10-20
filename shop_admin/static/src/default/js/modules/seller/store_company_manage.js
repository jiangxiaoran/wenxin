$(function(){
    Public.ajaxGet(SYS.CONFIG.index_url + "?mdu=seller&ctl=Store_Company&met=get&typ=json", {}, function(data){

        if(data.status === 200) {

            var company_row = data.data;

            $('#company_id').val(company_row.company_id);
            $('#user_id').val(company_row.user_id);
            $('#store_id').val(company_row.store_id);
            $('#company_name').val(company_row.company_name);
            $('#company_area').val(company_row.company_area);
            $('#company_address').val(company_row.company_address);
            $('#company_phone').val(company_row.company_phone);
            $('#company_website').val(company_row.company_website);
            $('#company_description').val(company_row.company_description);
            $('#contacts_name').val(company_row.contacts_name);
            $('#contacts_position').val(company_row.contacts_position);
            $('#contacts_phone').val(company_row.contacts_phone);
            $('#contacts_email').val(company_row.contacts_email);
            $('#company_registered_capital').val(company_row.company_registered_capital);
            $('#company_taxnum').val(company_row.company_taxnum);
            $('#company_invoice').val(company_row.company_invoice);


            $('#company_area').citypicker();
        }
        else
        {
            Public.tips({type: 1, content : data.msg});
        }
    });
});