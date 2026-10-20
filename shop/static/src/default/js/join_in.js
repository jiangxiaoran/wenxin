product_category_ids = [];
;$(function () {
    $(document).on('click', '#J_next', function (e) {
        if ($('input[name="agreement"]').is(':checked')) {
            e.preventDefault();
            window.location.href = itemUtil.getUrl(SYS.URL.user.joinIn, {op: 1});
        } else {
            alert('请阅读并同意协议');
        }
    });

    $('#form').validator({
        theme: 'yellow_right',
        rules: {
            textVerify: function ( element, params, field ) {
                var reg = /[0-9]/,
                    codeVal = element.value;

                if ( reg.test(codeVal) ) {
                    return '不支持输入数字';
                }
            }
        },
        timely: true,
        fields: {
            'company_name':        'required;length[3~50];textVerify',
            'company_address':     'required;',
            'company_zipcode':     'required;integer[+0]',
            'company_phone':       'required;',
            'company_description': 'required;',
            'contacts_name':       'required;',
            'contacts_position':   'required;',
            'contacts_phone':      'required;',
            'contacts_email':      'required;email',
            'company_registered_capital': 'required;',
            'company_employee_count':'required;integer[+0]',
            'company_taxnum':      'required;',
            'company_invoice':     'required;',
            'business_license_electronic':'required;',
            'store_name':          'required;',
            'store_grade_id':      'required;',
            'store_category_id':   'required;',
        },
        valid: function(form){
            if( $('#store_grade_id').val() == '-1' ){
                alert( '请选择店铺等级' );
                return;
            }

            if( $('#store_category_id').val() == '-1' ){
                alert( '请选择店铺分类' );
                return;
            }

            if( product_category_ids.length < 1 ){
                alert( '请选择经营类目' );
                return;
            }

            var params = $('form').serializeArray();
            //params.business_license_electronic = params.upload_img;
            //params.product_category_ids = product_category_ids;
            params.push({name:"product_category_ids",value:product_category_ids});
            params.push({name:"district_ids",value:$('#company_area').data('citypicker').getCode()});


            $.send(SYS.URL.store.add, params, function (res) {
                
                if (200 === res.status) {
                    Public.showErrorModal('提交成功！');
                    window.location.href = itemUtil.getUrl(SYS.URL.user.joinIn, {op: 2});
                    location.reload();
                } else {
                    Public.showErrorModal(res.msg);
                }
            });
        }
    })

    // $(document).on('click', '.J_commit', function () {
    //     var params = $('form').serializeArray();
    //     params.payment_voucher_explain = params.upload_img;
    //     $.send(SYS.URL.store.commit_payment_voucher, params, function (res) {
    //         if (200 === res.status) {
    //             Public.showErrorModal('提交成功！');
    //             location.reload();
    //         } else {
    //             Public.showErrorModal(res.msg);
    //         }
    //     });
    // });

    $(document).on('click', '.J_commit', function () {

        $.send(SYS.CONFIG.index_url + '?ctl=Store&met=pay&typ=json', {}, function (res) {
            if (200 === res.status) {

                if(res.data.act == 1){
                    // 不用你缴费，提交成功
                    var msg = res.msg ;
                    Public.showErrorModal( msg);
                    // 跳转到首页去
                    window.location.href =SYS.CONFIG.index_url ;
                }else{
                    window.location.href =SYS.CONFIG.index_url + '?ctl=User_Order&met=confirmPayStore&typ=e&order_id='+res.data.pay_sn;
                }


            } else {
                Public.showErrorModal(res.msg);
            }
        });
    });


    if ($('#store_grade_id').length > 0) {
        $.send(SYS.URL.store.lists_store_grade, {}, function (res) {
            if (200 === res.status) {
                var apx = new Vue({
                    el: '#store_grade_id',
                    data: res.data
                });
            } else {
                //Public.showErrorModal(res.msg);
            }
        });
    };
    if ($('#store_category_id').length > 0) {
        $.send(SYS.URL.store.lists_store_category, {}, function (res) {
            if (200 === res.status) {
                var app1 = new Vue({
                    el: '#store_category_id',
                    data: res.data
                });
            } else {
                //Public.showErrorModal(res.msg);
            }
        });
    };
    $(document).on('change', '#store_category_id', function () {
        $.send(
           SYS.CONFIG.index_url + '?ctl=Product&met=treeview&typ=json', {},function(response) {
                if (response.status == 200) {
                    if (response.data.items.length > 0)
                    {

                        var options = {
                            bootstrap2: false,
                            levels: 0,
                            data: response.data.items,
                            collapsed: true,
                            multiSelect : true,// 不允许多选，因为我们要通过check框来控制

                            onNodeSelected : function(event, node) {
                            },
                            onNodeUnchecked : function(event, node) {
                            }
                        };


                        $('#store_category_ids').treeview(options);

                        $('#store_category_ids').on('nodeSelected', function(event, node) {
                            // 省级节点被选中，那么市级节点都要选中
                            if (node.nodes != null) {
                                $(this).treeview('toggleNodeExpanded', node.nodeId, { 
                                    silent: true 
                                });
                                //Public.showErrorModal(__('只允许选择最后一级分类'));

                                $(this).treeview('unselectNode', node.nodeId, {
                                    silent : false
                                });
                            } else {
                                //加入input value
                                var arr = $('#store_category_ids').treeview('getSelected');

                                var ids = [];
                                $.each(arr , function (index, val)
                                {
                                    ids.push(val.id);
                                });
                                $('input[name="' + $(this).prop('id') + '"]').val(ids);
                                product_category_ids = ids;
                            }
                        });
                    }
                    else
                    {
                        $('#store_category_ids').html('平台尚未初始化分类!');
                    }
                }

        });

    });
});
