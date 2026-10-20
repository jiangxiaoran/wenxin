function get_brand_list()
{
    $('#brand_id').select2({
        ajax: {
            url: SYS.CONFIG.admin_url + '?ctl=Select&met=getBrandList&typ=json',
            data: function (params) {
                var query = {
                    q: params.term,
                    page: params.page,
                }
                return query;
            },
            processResults: function (data) {
                var data = JSON.parse(data);
                return data.data;
            }
        }
    });
}

function get_category_1_lists()
{
    $('#categoryId1').select2({
        ajax: {
            url: SYS.CONFIG.admin_url + '?ctl=Select&met=platform_category_1_lists&typ=json',
            data: function (params) {
                var query = {
                    q: params.term,
                    page: params.page,
                }
                return query;
            },
            processResults: function (data) {
                var data = JSON.parse(data);
                return data.data;
            }
        }
    });
}

function get_category_2_lists()
{
    $('#categoryId2').select2({
        ajax: {
            url: SYS.CONFIG.admin_url + '?ctl=Select&met=platform_category_2_lists&typ=json',
            data: function (params) {
                var category_id_1 = $('#categoryId1').val();
                var query = {
                    q: params.term,
                    page: params.page,
                }
                if(category_id_1){
                    query.category_id_1 = category_id_1;
                }
                return query;
            },
            processResults: function (data) {
                var data = JSON.parse(data);
                return data.data;
            }
        }
    });
}

function get_category_3_lists()
{
    $('#categoryId3').select2({
        ajax: {
            url: SYS.CONFIG.admin_url + '?ctl=Select&met=platform_category_3_lists&typ=json',
            data: function (params) {
                var categoryId1 = $('#categoryId1').val();
                var categoryId2 = $('#categoryId2').val();
                var query = {
                    q: params.term,
                    page: params.page,
                }
                if(categoryId1){
                    query.category_id_1 = categoryId1;
                }
                if(categoryId2){
                    query.category_id_2 = categoryId2;
                }
                return query;
            },
            processResults: function (data) {
                var data = JSON.parse(data);
                return data.data;
            }
        }
    });
}