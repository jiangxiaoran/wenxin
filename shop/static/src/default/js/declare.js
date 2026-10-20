$(function () {
    function  addCart(id){
        // var  data = {declare_id:id}
        // console.log(id);
        // $.request({
        //     type: "POST",
        //     url:  SYS.CONFIG.index_url + '?ctl=User_Declare&met=addCart&typ=json',
        //     data: data,
        //     dataType:'json',
        //     async: true,
        //     timeout: 1e4,
        //     error: function() {
        //         alert("加入购物车失败");
        //     },
        //
        //     success: function(data) {
        //         console.log(data);
        //         if(data.code == 0){
        //             alert("添加购物车成功");
        //         }
        //     }
        // });

    }
    $(document).on('click','#addCart',function(){
            var order_id =  $('.addCart').data('order_id');

    })

//删除地址
    $(document).on('click', '.address .remove', function ()
    {
        var that = $(this);


        if(confirm("确定删除吗？"))
        {
            $.send(SYS.URL.user.address_remove, {ud_id:that.data('ud_id')}, function(result){
                that.parent().parent().remove();
            });

        }

        return false;
    })

//取消添加

    $(document).on('click', '.address .cancel', function ()
    {
        $.fancybox.close();

        return false;
    })


    // $(document).on('click', '.address .add', function ()
    // {
    //     var ud_id = $('#ud_id').val();
    //
    //
    //     var data = $('#manage-form').serializeJSON();
    //
    //     if ($('#district_info[data-toggle="city-picker"]').length)
    //     {
    //         data['district_ids'] = $('#district_info[data-toggle="city-picker"]').data('citypicker').getCode();
    //     }
    //
    //
    //     $.request({
    //         type: "POST",
    //         // url:SYS.URL.user.address_add,
    //         url:  SYS.CONFIG.index_url + '?ctl=User_Declare&met=add&typ=json',
    //         data: data,
    //         dataType:'json',
    //         async: true,
    //         timeout: 1e4,
    //         error: function() {
    //             alert("failure");
    //         },
    //
    //         success: function(data) {
    //             var result = data.data;
    //             var district_info = result.ud_province + '/' + result.ud_city + '/' + result.ud_county;
    //
    //             if(ud_id == 0)
    //             {
    //                 var e = $('.address-item-new').hasClass('address-item-in-checkout');
    //
    //                 var append = ' <div class="address-item J_addressItem col-xs-6 col-sm-6 col-md-4">' +
    //                     '<input type="hidden" name="ud_id" value="'+ result.ud_id + '" class="ud_id">' +
    //                     '<dl>' +
    //                     '<dt class="uname">' + result.ud_name + '</dt>' +
    //                     '<dd class="utel">'+result.ud_mobile + '</dd>' +
    //                     '<dw class="uaddress">' + district_info + '<br>' + result.ud_address + '<br>(' + result.ud_postalcode + ')</dw>' +
    //                     '</dl>' +
    //                     '<div class="actions">' +
    //                     '<a class="modify J_addressModify fancybox" data-type="ajax" data-src="'+
    //                     itemUtil.getUrl(SYS.URL.user.address_manage, {ud_id:result.ud_id}) +
    //                     '">修改</a>' +
    //                     '<a class="modify J_addressDel remove" data-ud_id="' + result.ud_id + '">删除</a>' +
    //                     '</div></div>';
    //
    //                 var before = '<div class="col-md-3 address-item J_addressItem"' +
    //                     "data-ud_id='" + result.ud_id + "'" +
    //                     "data-consignee='" + result.ud_name + "'" +
    //                     "data-tel='" + result.ud_mobile + "'" +
    //                     "data-province_id='" + result.ud_province_id + "'" +
    //                     "data-province_name='" + result.ud_province + "'" +
    //                     "data-city_id='" + result.ud_city_id + "'" +
    //                     "data-city_name='" + result.ud_city + "'" +
    //                     "data-county_id='" + result.ud_county_id + "'" +
    //                     "data-county_name='" + result.ud_county + "'" +
    //                     "data-im='" + result.ud_im + "'" +
    //                     "data-is_default='" + result.ud_id_default + "'" +
    //                     "data-area='0'" +
    //                     "data-area_name=''" +
    //                     "data-address='" + result.ud_address + "'" +
    //                     "data-tag_name='" + result.ud_tag_name + "'" +
    //                     "data-postalcode='" + result.ud_postalcode + "'" +
    //                     "data-editable='Y'" +
    //                     "data-neededit='N'>" +
    //                     "<dl>" +
    //                     "<dt>" +
    //                     "<span class='tag'>" + result.ud_tag_name + "</span>" +
    //                     "<em class='uname'>" + result.ud_name + "</em>" +
    //                     "</dt>" +
    //                     "<dd class='utel'>" + result.ud_mobile +
    //                     "</dd>" +
    //                     "<dd class='uaddress'>" +
    //                     district_info + " <br>" +
    //                     result.ud_address +
    //                     "</dd>" +
    //                     "</dl>" +
    //                     "<div class='actions'>" +
    //                     "<a href='javascript:void(0);' class='modify J_addressModify fancybox' data-type='ajax' data-src='" +
    //                     itemUtil.getUrl(SYS.URL.user.address_manage, {ud_id:result.ud_id,_pjax:1,fancybox:1}) +
    //                     "'>修改</a>" +
    //                     "</div>" +
    //                     "</div>";
    //                 //checkout页面的使用before样式，个人中心使用append样式
    //                 !e ? $('.user-address-list').append(append) : $('.address-item-new').before(before);
    //
    //             }
    //             else
    //             {
    //                 var ud_row = document.getElementsByClassName('ud_id');
    //                 for(var i=0; i<ud_row.length; i++)
    //                 {
    //                     var tmp = $(ud_row[i]).val();
    //                     if(tmp == ud_id)
    //                     {
    //                         $(ud_row[i]).next().find('dt').html(result.ud_name).next().html(result.ud_mobile).next().html(district_info + '<br>' + result.ud_address + '<br>(' + result.ud_postalcode + ')');
    //                     }
    //                 }
    //             }
    //
    //             $.fancybox.close();
    //             window.location.reload(true);
    //         }
    //     });
    //
    //     return false;
    // })

//订单搜索
    $(document).on('click', '.search-btn', function(){

        var order_key = $('#order_key').val();
        $('#search').attr('href',itemUtil.getUrl(SYS.URL.user.order_index, {order_key:order_key}));

    });
})