$(document).ready(function(){        
	$(".more-delivery").hover(
		function(){  
			_this = $(this);     
			_this.next().show();

			
			// if( $(this).next().find('.pc') ){
			// 	return;
			// }
			var order_id = $(this).data('order_id');
			var order_tracking_number = $(this).data('order_tracking_number');
			$.request({
	            type: 'post',
	            url: ApiUrl + '/shop/api/delivery.php?typ=json',
	            data:{order_id:order_id,order_tracking_number:order_tracking_number},
	            dataType:'json',
	            success:function(result) {

	                if(result.status == 200 )
	                {
	                    _this.next().html(da);
	                }
	                else
	                {
	                    _this.next().html('<div class="error_msg">接口出现异常</div>');
	                }

	            }
	        });

		},
		function(){            
			$("#logistics_info").hide();        
		}
	);                 
	$("#logistics_info").hover(
		function(){            
			$("#logistics_info").show();        
		},
		function(){            
			$("#logistics_info").hide();        
		}
	);


    $('body').on('click','#submitButton',function () {
	/*	const img = $('.img-space img');
        // 获取图片的 src 属性值
        const imgSrc = img.attr('src');
        if (imgSrc == '') {
            Public.showErrorModal('请上传支付凭证');
            return false;
        }*/
        
        var imgArray = [];
            // 使用jQuery选择器选中所有的img元素
        $('#ul_pics img').each(function () {
            // 获取每个img元素的src属性值（即图片链接），并添加到数组中
            imgArray.push($(this).attr('src'));
        });
            
        if (imgArray.length == 0) {
            Public.showErrorModal('请上传支付凭证');
            return false;
        }
            
		$.request({
			type:'post',
			url: SYS.CONFIG.index_url+"?ctl=User_Order&met=uploadPaymentVoucherImg&typ=json",
			dataType:'json',
			async: false,
			data: {order_id:order_id,payment_voucher_url:imgArray},
			success:function(result){
				if (result.status != 200) {
					Public.showErrorModal(result.msg);
					return false;
				}
				window.location.href = SYS.CONFIG.index_url+"?ctl=User_Order&met=detail&order_id="+order_id;
			}
		});

	}); 
	
	
	
	
	$('body').on('click','#submit-btn',function () {
		var _form_param = $('form.orderInvoice').serializeObject();

		if (_form_param.invoice_title.length == 0) {
			Public.showErrorModal('请填写发票抬头');
			return false;
		}

		if (_form_param.invoice_company_code.length == 0) {
			Public.showErrorModal('请填写纳税人识别号');
			return false;
		}

			$.request({
				type:'post',
				url: SYS.CONFIG.index_url+"?ctl=User_Order&met=saveOrderInvoiceApply&typ=json",
				dataType:'json',
				async: false,
				data: _form_param,
				success:function(result){
					if (result.status != 200) {
						Public.showErrorModal(result.msg);
						return false;
					}
					window.location.href = SYS.CONFIG.index_url+"?ctl=User_Order&met=detail&order_id="+_form_param.order_id;
				}
			});

	});



});


