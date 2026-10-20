<?php if (!defined('ROOT_PATH')) exit('No Permission');?>



<style type="text/css">
	body {
		min-width: auto
	}

	.address-edit-box {
		width: 334px
	}

	.address-edit-box .box-main {
		height: 405px;
		padding: 30px 20px 13px
	}

	.address-edit-box .input-text {
		width: 260px
	}

	.address-edit-box textarea {
		height: 40px;
		line-height: 20px;
		resize: none
	}

	.address-edit-box .form-group flex-row .zss-select {
		width: 294px;
		margin-right: 0
	}

	.address-edit-box .form-select-2 .zss-select {
		float: left;
		width: 140px
	}

	.address-edit-box .form-select-2 .select-province,.address-edit-box .form-select-2 .select-county {
		margin-right: 14px
	}

	.address-edit-box .form-confirm {
		padding: 14px 4px 15px 20px;
		border-top: 1px solid #f5f5f5
	}

	.address-edit-box .form-confirm .btn {
		float: left;
		width: 140px;
		height: 30px;
		line-height: 30px;
		margin-right: 14px
	}

	.address-edit-box .form-confirm .btn-primary {
		margin-right: 10px
	}

</style>
<style type="text/css">

	body {
		font: 14px / 1.5 "Helvetica Neue",Helvetica,Arial,"Microsoft Yahei","Hiragino Sans GB","Heiti SC","WenQuanYi Micro Hei",sans-serif;
		color: #333;
		background-color: #fff;
		min-width: 1226px
	}


	.col-3 col-form-label {
		position: absolute;
		left: 12px;
		top: 11px;
		z-index: 2;
		padding: 0 3px;
		font-size: 14px;
		line-height: 18px;
		color: #b0b0b0;
		background: transparent;
		cursor: text;
		-webkit-transition: all .2s linear;
		transition: all .2s linear
	}


	.input-text:hover {
		border-color: #b0b0b0
	}

	.input-text:focus {
		outline: 0
	}

	textarea.input-text {
		height: 3em;
		resize: vertical
	}

	.form-group flex-row {
		position: relative;
		margin: 0 0 14px;
		padding: 0;
		border: 0;
		text-align: left
	}

	.form-group flex-row .input-text::-webkit-input-placeholder {
		color: #fff
	}

	.form-group flex-row .input-text::-moz-placeholder {
		color: #fff
	}

	.form-group flex-row .input-text:-ms-input-placeholder {
		color: #fff
	}

	.form-group flex-row .input-text::placeholder {
		color: #fff
	}

	.form-group flex-row .input-text[disabled] {
		background-color: #f5f5f5
	}

	.form-group flex-row .input-text[disabled]::-webkit-input-placeholder {
		color: #f5f5f5
	}

	.form-group flex-row .input-text[disabled]::-moz-placeholder {
		color: #f5f5f5
	}

	.form-group flex-row .input-text[disabled]:-ms-input-placeholder {
		color: #f5f5f5
	}

	.form-group flex-row .input-text[disabled]::placeholder {
		color: #f5f5f5
	}

	.form-group flex-row .msg {
		position: absolute;
		left: 10px;
		top: -26px;
		z-index: 5;
		padding: 6px 12px;
		margin: 0;
		font-size: 12px;
		-webkit-box-shadow: 0 3px 4px rgba(0,0,0,0.18);
		box-shadow: 0 3px 4px rgba(0,0,0,0.18)
	}

	.form-group flex-row .msg-error {
		visibility: hidden;
		visibility: visible \9;
		display: none \9;
		opacity: 0;
		filter: alpha(opacity=0)\9;
		background-color: #e53935;
		color: #fff;
		-webkit-transform: translate3d(0, 5px, 0);
		transform: translate3d(0, 5px, 0);
		-webkit-transition: all .2s;
		transition: all .2s
	}

	.form-group flex-row .msg-error:after {
		position: absolute;
		top: 30px;
		left: 15px;
		width: 12px;
		height: 6px;
		content: '';
		background: url("data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAwAAAAGCAYAAAD37n+BAAAAGXRFWHRTb2Z0d2FyZQBBZG9iZSBJbWFnZVJlYWR5ccllPAAAAyhpVFh0WE1MOmNvbS5hZG9iZS54bXAAAAAAADw/eHBhY2tldCBiZWdpbj0i77u/IiBpZD0iVzVNME1wQ2VoaUh6cmVTek5UY3prYzlkIj8+IDx4OnhtcG1ldGEgeG1sbnM6eD0iYWRvYmU6bnM6bWV0YS8iIHg6eG1wdGs9IkFkb2JlIFhNUCBDb3JlIDUuNS1jMDIxIDc5LjE1NTc3MiwgMjAxNC8wMS8xMy0xOTo0NDowMCAgICAgICAgIj4gPHJkZjpSREYgeG1sbnM6cmRmPSJodHRwOi8vd3d3LnczLm9yZy8xOTk5LzAyLzIyLXJkZi1zeW50YXgtbnMjIj4gPHJkZjpEZXNjcmlwdGlvbiByZGY6YWJvdXQ9IiIgeG1sbnM6eG1wTU09Imh0dHA6Ly9ucy5hZG9iZS5jb20veGFwLzEuMC9tbS8iIHhtbG5zOnN0UmVmPSJodHRwOi8vbnMuYWRvYmUuY29tL3hhcC8xLjAvc1R5cGUvUmVzb3VyY2VSZWYjIiB4bWxuczp4bXA9Imh0dHA6Ly9ucy5hZG9iZS5jb20veGFwLzEuMC8iIHhtcE1NOkRvY3VtZW50SUQ9InhtcC5kaWQ6MkY4QzZBOTEzMDMyMTFFNTlCQzFDMTI2ODdDRkMyNzciIHhtcE1NOkluc3RhbmNlSUQ9InhtcC5paWQ6MkY4QzZBOTAzMDMyMTFFNTlCQzFDMTI2ODdDRkMyNzciIHhtcDpDcmVhdG9yVG9vbD0iQWRvYmUgUGhvdG9zaG9wIENDIDIwMTQgKE1hY2ludG9zaCkiPiA8eG1wTU06RGVyaXZlZEZyb20gc3RSZWY6aW5zdGFuY2VJRD0ieG1wLmlpZDpBQTZCNDRFMzJFOTAxMUU1OUJDMUMxMjY4N0NGQzI3NyIgc3RSZWY6ZG9jdW1lbnRJRD0ieG1wLmRpZDpBQTZCNDRFNDJFOTAxMUU1OUJDMUMxMjY4N0NGQzI3NyIvPiA8L3JkZjpEZXNjcmlwdGlvbj4gPC9yZGY6UkRGPiA8L3g6eG1wbWV0YT4gPD94cGFja2V0IGVuZD0iciI/PoqQVgUAAABNSURBVHjaYnxhrlvPwMDQwEAcaGACEo1AXE+EYpCaRiYop4mApnqoGgYmJEGQQB0WxXUwxegaQKAZiGuR+LVQMThgwWJiCw42GAAEGADDKgvj76U41wAAAABJRU5ErkJggg==") no-repeat 50% 50%
	}

	.form-group flex-row-focus .input-text {
		border-color: #ff6700
	}

	.form-group flex-row-focus .input-text::-webkit-input-placeholder {
		color: #b0b0b0;
		-webkit-transition: color .2s .2s linear;
		transition: color .2s .2s linear
	}

	.form-group flex-row-focus .input-text::-moz-placeholder {
		color: #b0b0b0;
		transition: color .2s .2s linear
	}

	.form-group flex-row-focus .input-text:-ms-input-placeholder {
		color: #b0b0b0;
		transition: color .2s .2s linear
	}

	.form-group flex-row-focus .input-text::placeholder {
		color: #b0b0b0;
		-webkit-transition: color .2s .2s linear;
		transition: color .2s .2s linear
	}

	.form-group flex-row-focus .col-3 col-form-label {
		color: #ff6700
	}

	.form-group flex-row-focus .msg-error {
		display: block \9;
		visibility: visible;
		opacity: 1;
		filter: alpha(opacity=100)\9;
		-webkit-transform: translate3d(0, 0, 0);
		transform: translate3d(0, 0, 0)
	}

	.form-group flex-row-active .col-3 col-form-label {
		top: -7px;
		font-size: 12px;
		background: #fff
	}

	.form-group flex-row-error textarea.input-text,.form-group flex-row-error input.input-text {
		background: url("./shop_admin/static/src/default/images/icon/input-err.png") no-repeat 95% 50%
	}

</style>
<script>
	tv_data = {}
	var addressConfig = {
		addressId : '0',
		addressMatch : 'tv',
		addressMatchData : new Function('return ' + 'tv_data')
	};
</script>
<div class="address-edit-box">
	<div class="box-main">
		<div class="form-group flex-row form-group flex-row-active">
			<label class="col-3 col-form-label" for="user_name"><?=__('真实姓名')?></label>
            
            <div class="col-8">
				<input class="input-text J_addressInput form-control" type="text" id="user_name" name="user_name" placeholder="<?=__('收货时将核对身份证信息')?>">
			</div>
		</div>

		<div class="form-group flex-row">
			<label class="col-3 col-form-label" for="user_name"><?=__('真实姓名')?></label>
            <div class="col-8">
				<input type="text" class="input-text J_addressInput form-control" placeholder=".col-xs-3">
			</div>
		</div>
		<div class="form-group flex-row">
			<label class="col-3 col-form-label" for="user_phone"><?=__('手机号')?></label>
            <div class="col-8">
				<input class="input-text J_addressInput form-control" type="text" id="user_phone" name="user_phone" placeholder="<?=__('11位手机号')?>">
			</div>
		</div>
		<div class="form-group flex-row">
			<label class="col-3 col-form-label" for="user_adress"><?=__('详细地址')?></label>
            <div class="col-8">
				<textarea class="input-text J_addressInput" type="text" id="user_adress" name="user_adress" placeholder="<?=__('详细地址，路名或街道名称，门牌号')?>"></textarea>
			</div>
		</div>
		<div class="form-group flex-row">
			<label class="col-3 col-form-label" for="user_zipcode"><?=__('邮政编码')?></label>
            <div class="col-8">
				<input class="input-text J_addressInput" type="text" id="user_zipcode" name="user_zipcode">
			</div>
		</div>
		<div class="form-group flex-row">
			<label class="col-3 col-form-label" for="user_tag"><?=__('地址标签')?></label>
            <div class="col-8">
				<input class="input-text J_addressInput" type="text" id="user_tag" name="user_tag" placeholder="如&quot;家&quot;、&quot;公司&quot;。限5个字内">
			</div>
		</div>
	</div>
	<div class="form-confirm clearfix">
		<a href="javascript:void(0);" class="btn btn-primary" id="J_save" data-stat-id="12e61678358c83eb" onclick=""><?=__('保存')?></a>
		<a href="javascript:void(0);" class="btn btn-gray" id="J_cancel" data-stat-id="51d8900b7a3585e5" onclick=""><?=__('取消')?></a>
	</div>
</div>

<div class="row">
	<div class="col-sm-12">

		<div class="panel panel-default">
			<div class="panel-heading">
				<h3 class="panel-title">Input Grid</h3>
				<div class="panel-options">
					<a href="#" data-toggle="panel">
						<span class="collapse-icon">&ndash;</span>
						<span class="expand-icon">+</span>
					</a>
					<a href="#" data-toggle="remove">
						&times;
					</a>
				</div>
			</div>
			<div class="panel-body">

				<div class="row col-margin">
					<div class="col-xs-12">
						<input type="text" class="form-control" placeholder="xs-12" />
					</div>

					<div class="col-xs-6">
						<input type="text" class="form-control" placeholder=".col-xs-6" />
					</div>

					<div class="col-xs-6">
						<input type="text" class="form-control" placeholder=".col-xs-6" />
					</div>

					<div class="col-xs-3">
						<input type="text" class="form-control" placeholder=".col-xs-3" />
					</div>

					<div class="col-xs-3">
						<input type="text" class="form-control" placeholder=".col-xs-3" />
					</div>

					<div class="col-xs-3">
						<input type="text" class="form-control" placeholder=".col-xs-3" />
					</div>

					<div class="col-xs-3">
						<input type="text" class="form-control" placeholder=".col-xs-3" />
					</div>

					<div class="col-xs-2">
						<input type="text" class="form-control" placeholder=".col-xs-2" />
					</div>

					<div class="col-xs-2">
						<input type="text" class="form-control" placeholder=".col-xs-2" />
					</div>

					<div class="col-xs-2">
						<input type="text" class="form-control" placeholder=".col-xs-2" />
					</div>

					<div class="col-xs-2">
						<input type="text" class="form-control" placeholder=".col-xs-2" />
					</div>

					<div class="col-xs-2">
						<input type="text" class="form-control" placeholder=".col-xs-2" />
					</div>

					<div class="col-xs-2">
						<input type="text" class="form-control" placeholder=".col-xs-2" />
					</div>

					<div class="col-xs-1">
						<input type="text" class="form-control" placeholder=".xs-1" />
					</div>

					<div class="col-xs-1">
						<input type="text" class="form-control" placeholder=".xs-1" />
					</div>

					<div class="col-xs-1">
						<input type="text" class="form-control" placeholder=".xs-1" />
					</div>

					<div class="col-xs-1">
						<input type="text" class="form-control" placeholder=".xs-1" />
					</div>

					<div class="col-xs-1">
						<input type="text" class="form-control" placeholder=".xs-1" />
					</div>

					<div class="col-xs-1">
						<input type="text" class="form-control" placeholder=".xs-1" />
					</div>

					<div class="col-xs-1">
						<input type="text" class="form-control" placeholder=".xs-1" />
					</div>

					<div class="col-xs-1">
						<input type="text" class="form-control" placeholder=".xs-1" />
					</div>

					<div class="col-xs-1">
						<input type="text" class="form-control" placeholder=".xs-1" />
					</div>

					<div class="col-xs-1">
						<input type="text" class="form-control" placeholder=".xs-1" />
					</div>

					<div class="col-xs-1">
						<input type="text" class="form-control" placeholder=".xs-1" />
					</div>

					<div class="col-xs-1">
						<input type="text" class="form-control" placeholder=".xs-1" />
					</div>
				</div>

			</div>
		</div>

	</div>
</div>
<script>

	MI = {};
	MI.form = function() {
		var is_ie = !!window.ActiveXObject;

		function it() {
			input_row.each(function() {
					var e = $(this)
						, t = e.closest(".form-group flex-row");
					"" !== e.val() && t.addClass("form-group flex-row-active"),
						e.off(".form").on({
							"focus.mi.form": function() {
								t.addClass("form-group flex-row-focus form-group flex-row-active")
							},
							"blur.mi.form": function() {
								t.removeClass($(this).val() ? "form-group flex-row-focus" : "form-group flex-row-focus form-group flex-row-active")
							},
							"valid.mi.form": function() {
								t.removeClass("form-group flex-row-error").addClass("form-group flex-row-valid").find(".msg-error").remove()
							},
							"error.mi.form": function(e, n) {
								t.addClass("form-group flex-row-error"),
								n && t.find(".msg-error").remove().end().append('<p class="msg msg-error">' + n + "</p>")
							}
						})
				}
			)
		}
		function n() {
			o.each(function() {
					is_ie && o.addClass("zss-ie-select")
				}
			)
		}
		var input_div = $(".form-group flex-row")
			, input_row = input_div.find(".input-text")
			, o = input_div.find(".zss-select");
		input_row.length && it(),
		o.length && n()
	}


</script>
<script>
	MI.addressEdit = function() {
		function e(e, r, i) {
			var t = !1
				, n = {
				regions: []
			};
			if (addressConfig.addressMatchData && "function" == typeof addressConfig.addressMatchData && (t = addressConfig.addressMatchData()),
					t) {
				var d = t.length;
				e = parseInt(e),
					i = parseInt(i);
				for (var o = 0; d > o; o += 1)
					if (1 === e)
						n.regions.push({
							region_id: t[o].id,
							region_name: t[o].name,
							zipcode: 0
						});
					else
						for (var s = 0; s < t[o].child.length; s += 1)
							if (t[o].id === e)
								n.regions.push({
									region_id: t[o].child[s].id,
									region_name: t[o].child[s].name,
									zipcode: 0
								});
							else
								for (var l = 0; l < t[o].child[s].child.length; l += 1)
									if (t[o].child[s].id === e)
										n.regions.push({
											region_id: t[o].child[s].child[l].id,
											region_name: t[o].child[s].child[l].name,
											zipcode: t[o].child[s].child[l].zipcode ? t[o].child[s].child[l].zipcode : ""
										});
									else if (cccccccccccccc)
										for (var g = 0; g < t[o].child[s].child[l].tags.length; g += 1)
											t[o].child[s].child[l].id === e && n.regions.push({
												region_id: t[o].child[s].child[l].tags[g].id,
												region_name: t[o].child[s].child[l].tags[g].name,
												zipcode: 0
											});

				"edit" === aaaaaaaaaaaaaa && i && $("#" + r).trigger("change")
			}
		}
		function doValid(e) {
			if (e.length) {
				var r, i = e.attr("name"), t = $.trim(e.val());
				if ("user_name" === i) {
					if (r = /^[a-zA-Z\u4e00-\u9fa5·]+$/,
						t.length < 2 || t.length > 20)
						return e.trigger("error", ["收货人姓名，最少2个最多20个中文字"]),
							!1;
					if (!r.test(t))
						return e.trigger("error", ["收货人姓名不正确（只能是英文、汉字）"]),
							!1;
					e.trigger("valid"),
						form_data.uname = t
					console.info(form_data);
				} else if ("user_phone" === i) {
					if (r = /^1[0-9]{10}$/,
						!r.test(t) && "edit" !== aaaaaaaaaaaaaa)
						return e.trigger("error", ["请输入正确的手机号"]),
							!1;
					if ("edit" === aaaaaaaaaaaaaa && "" !== t && !r.test(t))
						return e.trigger("error", ["请输入正确的手机号"]),
							!1;
					e.trigger("valid"),
						form_data.phone = t
					console.info(form_data);
				} else if ("user_adress" === i) {
					t = t.replace(/</g, "").replace(/>/g, "").replace(/\//g, "").replace(/\\/g, ""),
						r = /^([a-zA-Z0-9]+[_|\_|\.]?)*[a-zA-Z0-9]+@([a-zA-Z0-9]+[_|\_|\.]?)*[a-zA-Z0-9]+\.[a-zA-Z]{2,3}$/;
					var d = /^\d+$/
						, o = /^[0-9a-zA-Z]+$/;
					if (t.length < 5 || t.length > 32)
						return e.trigger("error", ["详细地址长度不对，最小为 5 个字，最大32个字"]),
							!1;
					if (r.test(t) || d.test(t) || o.test(t))
						return e.trigger("error", ["详细地址不正确"]),
							!1;
					e.trigger("valid"),
						form_data.address = t
					console.info(form_data);
				} else if ("user_zipcode" === i) {
					if (r = /^\d{6}$/,
							!r.test(t))
						return e.trigger("error", ["邮编是6位数字"]),
							!1;
					e.trigger("valid"),
						form_data.zipcode = t
					console.info(form_data);
				} else if ("user_tag" === i) {
					if (t.length > 5)
						return e.trigger("error", ["地址标签最长5个字"]),
							!1;
					e.trigger("valid"),
						form_data.tag = t
					console.info(form_data);
				}
				return !0
			}
		}
		function i() {
			$("#user_phone").attr("placeholder", addressConfig.fromAddress.tel),
				$("#user_adress").val(addressConfig.fromAddress.address).trigger("focus"),
			addressConfig.fromAddress.tag_name && $("#user_tag").val(addressConfig.fromAddress.tag_name).trigger("focus"),
				$("#user_name").val(addressConfig.fromAddress.consignee).trigger("focus")
		}
		function t() {
			alert(form_data);
			var e = {
				consignee: form_data.uname,
				province_id: form_data.province,
				city_id: form_data.city,
				district_id: form_data.county,
				area: form_data.area,
				address: form_data.address,
				zipcode: form_data.zipcode,
				tel: form_data.phone,
				tag_name: form_data.tag,
				address_match: oooooooooooooo
			};
			"edit" === aaaaaaaaaaaaaa && (e.address_id = addressConfig.addressId);
			var r = window.location.href;
			$.ajax({
				type: "POST",
				url: r,
				dataType: "json",
				data: {
					newAddress: e,
					risk_token: llllllllllllll
				},
				timeout: 1e4,
				error: function() {},
				success: function(e) {
					dddddddddddd && e && window.parent.editAddressCallback.save(e, aaaaaaaaaaaaaa, form_data)
				}
			})
		}
		var form_data = {}
			, aaaaaaaaaaaaaa = ""
			, dddddddddddd = null
			, oooooooooooooo = ""
			, ssssssssssssss = ["tv", "blance", "tv70"]
			, cccccccccccccc = !1
			, llllllllllllll = ""
			, init = function() {
			new MI.form,
				aaaaaaaaaaaaaa = u.getQueryString("action"),
				oooooooooooooo = addressConfig.addressMatch,
				cccccccccccccc = $.inArray(oooooooooooooo, ssssssssssssss) >= 0 ? !0 : !1,

				$("#J_save").on("click", function() {
						var e = !1;
						if ($(".J_addressInput").each(function() {
									return e = doValid($(this)),
										e ? void 0 : !1
								}
							),
							e && form_data.province && form_data.city && form_data.county) {
							if (cccccccccccccc && !form_data.area)
								return !1;
							t(),
							"edit" !== aaaaaaaaaaaaaa || form_data.phone || (form_data.phone = addressConfig.fromAddress.tel)
						}
					}
				),
				$("#J_cancel").on("click", function() {
						dddddddddddd && dddddddddddd.cancel()
					}
				);
			var g = u.getQueryString("hastv");
			"true" === g && $("#user_name").attr("placeholder", "收货时将核对身份证信息").siblings("label").html("真实姓名"),
				llllllllllllll = 'window.parent.getUserTiskToken()'
		}
			, u = {
			getQueryString: function(e) {
				var r = new RegExp("(^|&)" + e + "=([^&]*)(&|$)","i")
					, i = window.location.search.substr(1).match(r);
				return null  !== i ? decodeURIComponent(i[2]) : null
			}
		};
		return {
			init: init
		}
	}

	$(document).ready(function() {
			window.ttt = new MI.addressEdit;
			window.ttt.init()
		}
	)
</script>



















<div class="row">
	<div class="col-sm-12">

		<div class="panel panel-default">
			<div class="panel-heading">
				<h3 class="panel-title">Input Grid</h3>
				<div class="panel-options">
					<a href="#" data-toggle="panel">
						<span class="collapse-icon">&ndash;</span>
						<span class="expand-icon">+</span>
					</a>
					<a href="#" data-toggle="remove">
						&times;
					</a>
				</div>
			</div>
			<div class="panel-body">

				<div class="row col-margin">
					<div class="col-xs-12">
						<input type="text" class="form-control" placeholder="xs-12" />
					</div>

					<div class="col-xs-6">
						<input type="text" class="form-control" placeholder=".col-xs-6" />
					</div>

					<div class="col-xs-6">
						<input type="text" class="form-control" placeholder=".col-xs-6" />
					</div>

					<div class="col-xs-3">
						<input type="text" class="form-control" placeholder=".col-xs-3" />
					</div>

					<div class="col-xs-3">
						<input type="text" class="form-control" placeholder=".col-xs-3" />
					</div>

					<div class="col-xs-3">
						<input type="text" class="form-control" placeholder=".col-xs-3" />
					</div>

					<div class="col-xs-3">
						<input type="text" class="form-control" placeholder=".col-xs-3" />
					</div>

					<div class="col-xs-2">
						<input type="text" class="form-control" placeholder=".col-xs-2" />
					</div>

					<div class="col-xs-2">
						<input type="text" class="form-control" placeholder=".col-xs-2" />
					</div>

					<div class="col-xs-2">
						<input type="text" class="form-control" placeholder=".col-xs-2" />
					</div>

					<div class="col-xs-2">
						<input type="text" class="form-control" placeholder=".col-xs-2" />
					</div>

					<div class="col-xs-2">
						<input type="text" class="form-control" placeholder=".col-xs-2" />
					</div>

					<div class="col-xs-2">
						<input type="text" class="form-control" placeholder=".col-xs-2" />
					</div>

					<div class="col-xs-1">
						<input type="text" class="form-control" placeholder=".xs-1" />
					</div>

					<div class="col-xs-1">
						<input type="text" class="form-control" placeholder=".xs-1" />
					</div>

					<div class="col-xs-1">
						<input type="text" class="form-control" placeholder=".xs-1" />
					</div>

					<div class="col-xs-1">
						<input type="text" class="form-control" placeholder=".xs-1" />
					</div>

					<div class="col-xs-1">
						<input type="text" class="form-control" placeholder=".xs-1" />
					</div>

					<div class="col-xs-1">
						<input type="text" class="form-control" placeholder=".xs-1" />
					</div>

					<div class="col-xs-1">
						<input type="text" class="form-control" placeholder=".xs-1" />
					</div>

					<div class="col-xs-1">
						<input type="text" class="form-control" placeholder=".xs-1" />
					</div>

					<div class="col-xs-1">
						<input type="text" class="form-control" placeholder=".xs-1" />
					</div>

					<div class="col-xs-1">
						<input type="text" class="form-control" placeholder=".xs-1" />
					</div>

					<div class="col-xs-1">
						<input type="text" class="form-control" placeholder=".xs-1" />
					</div>

					<div class="col-xs-1">
						<input type="text" class="form-control" placeholder=".xs-1" />
					</div>
				</div>

			</div>
		</div>

	</div>
</div>

			<div class="page-title">

				<div class="title-env">
					<h1 class="title">Add Member</h1>
					<p class="description">Interface for adding new members using our styled forms.</p>
				</div>

					<div class="breadcrumb-env">

								<ol class="breadcrumb bc-1" >
									<li>
							<a href="dashboard-1.html"><i class="fa-home"></i>Home</a>
						</li>
								<li>

										<a href="extra-gallery.html">Extra</a>
								</li>
							<li>

										<a href="extra-members-list.html">Members</a>
								</li>
							<li class="active">

										<strong>Add Member</strong>
								</li>
								</ol>

				</div>

			</div>


			<form method="post">
				<div class="panel panel-headerless">
					<div class="panel-body">

						<div class="member-form-add-header">
							<div class="row">
								<div class="col-md-2 col-sm-4 pull-right-sm">

									<div class="action-buttons">
										<button type="submit" class="btn btn-block btn-secondary">Save Changes</button>
										<button type="reset" class="btn btn-block btn-gray">Reset to Default</button>
									</div>

								</div>
								<div class="col-md-10 col-sm-4">

									<div class="user-img">
										<img src="assets/images/user-4.png" class="img-circle" alt="user-pic" />
									</div>
									<div class="user-name">
										<a href="#">Jack Gates</a>
										<span>Administrator</span>
									</div>

								</div>
							</div>
						</div>


						<div class="member-form-inputs">
							<div class="row">
								<div class="col-sm-3">
									<label class="control-label" for="username">Screen Name</label>
            <div class="col-8">
								</div>
								<div class="col-sm-9">
									<input type="text" class="form-control" name="username" id="username" value="jackthegreat" disabled />
								</div>
							</div>

							<div class="row">
								<div class="col-sm-3">
									<label class="control-label" for="name">Full Name</label>
            <div class="col-8">
								</div>
								<div class="col-sm-9">
									<input type="text" class="form-control" name="name" id="name" value="Jack Gates" />
								</div>
							</div>

							<div class="row">
								<div class="col-sm-3">
									<label class="control-label" for="birthdate">Birthdate</label>
            <div class="col-8">
								</div>
								<div class="col-sm-9">
									<div class="input-group">
										<input type="text" class="form-control datepicker" name="birthdate" data-format="dd-mm-yyyy" value="04-12-1989">

										<div class="input-group-addon">
											<a href="#"><i class="linecons-calendar"></i></a>
										</div>
									</div>
								</div>
							</div>

							<div class="row">
								<div class="col-sm-3">
									<label class="control-label">Country</label>
            <div class="col-8">
								</div>
								<div class="col-sm-9">
									<script type="text/javascript">
										jQuery(document).ready(function($)
										{
											$("#s2example-1").select2({
												placeholder: 'Select your country...',
												allowClear: true
											}).on('select2-open', function()
											{
												// Adding Custom Scrollbar
												$(this).data('select2').results.addClass('overflow-hidden').perfectScrollbar();
											});

										});
									</script>

									<select class="form-control" id="s2example-1">
										<option></option>
										<optgroup label="North America">
											<option>Alabama</option>
											<option>Alaska</option>
											<option>Arizona</option>
											<option>Arkansas</option>
											<option selected>California</option>
											<option>Colorado</option>
											<option>Connecticut</option>
											<option>Delaware</option>
											<option>Florida</option>
											<option>Georgia</option>
											<option>Hawaii</option>
											<option>Idaho</option>
											<option>Illinois</option>
											<option>Indiana</option>
											<option>Iowa</option>
											<option>Kansas</option>
											<option>Kentucky[C]</option>
											<option>Louisiana</option>
											<option>Maine</option>
											<option>Maryland</option>
											<option>Massachusetts[D]</option>
											<option>Michigan</option>
											<option>Minnesota</option>
											<option>Mississippi</option>
											<option>Missouri</option>
											<option>Montana</option>
											<option>Nebraska</option>
											<option>Nevada</option>
											<option>New Hampshire</option>
											<option>New Jersey</option>
											<option>New Mexico</option>
											<option>New York</option>
											<option>North Carolina</option>
											<option>North Dakota</option>
											<option>Ohio</option>
											<option>Oklahoma</option>
											<option>Oregon</option>
											<option>Pennsylvania[E]</option>
											<option>Rhode Island[F]</option>
											<option>South Carolina</option>
											<option>South Dakota</option>
											<option>Tennessee</option>
											<option>Texas</option>
											<option>Utah</option>
											<option>Vermont</option>
											<option>Virginia[G]</option>
											<option>Washington</option>
											<option>West Virginia</option>
											<option>Wisconsin</option>
											<option>Wyoming</option>
										</optgroup>
										<optgroup label="Europe">
											<option>Albania</option>
											<option>Andorra</option>
											<option>Armenia</option>
											<option>Austria</option>
											<option>Azerbaijan</option>
											<option>Belarus</option>
											<option>Belgium</option>
											<option>Bosnia & Herzegovina</option>
											<option>Bulgaria</option>
											<option>Croatia</option>
											<option>Cyprus</option>
											<option>Czech Republic</option>
											<option>Denmark</option>
											<option>Estonia</option>
											<option>Finland</option>
											<option>France</option>
											<option>Georgia</option>
											<option>Germany</option>
											<option>Greece</option>
											<option>Hungary</option>
											<option>Iceland</option>
											<option>Ireland</option>
											<option>Italy</option>
											<option>Kosovo</option>
											<option>Latvia</option>
											<option>Liechtenstein</option>
											<option>Lithuania</option>
											<option>Luxembourg</option>
											<option>Macedonia</option>
											<option>Malta</option>
											<option>Moldova</option>
											<option>Monaco</option>
											<option>Montenegro</option>
											<option>The Netherlands</option>
											<option>Norway</option>
											<option>Poland</option>
											<option>Portugal</option>
											<option>Romania</option>
											<option>Russia</option>
											<option>San Marino</option>
											<option>Serbia</option>
											<option>Slovakia</option>
											<option>Slovenia</option>
											<option>Spain</option>
											<option>Sweden</option>
											<option>Switzerland</option>
											<option>Turkey</option>
											<option>Ukraine</option>
											<option>United Kingdom</option>
											<option>Vatican City (Holy See)</option>
										</optgroup>
										<optgroup label="Asia">
											<option>Afghanistan</option>
											<option>Bahrain</option>
											<option>Bangladesh</option>
											<option>Bhutan</option>
											<option>Brunei</option>
											<option>Cambodia</option>
											<option>China</option>
											<option>East Timor</option>
											<option>India</option>
											<option>Indonesia</option>
											<option>Iran</option>
											<option>Iraq</option>
											<option>Israel</option>
											<option>Japan</option>
											<option>Jordan</option>
											<option>Kazakhstan</option>
											<option>Korea North</option>
											<option>Korea South</option>
											<option>Kuwait</option>
											<option>Kyrgyzstan</option>
											<option>Laos</option>
											<option>Lebanon</option>
											<option>Malaysia</option>
											<option>Maldives</option>
											<option>Mongolia</option>
											<option>Myanmar (Burma)</option>
											<option>Nepal</option>
											<option>Oman</option>
											<option>Pakistan</option>
											<option>The Philippines</option>
											<option>Qatar</option>
											<option>Russia</option>
											<option>Saudi Arabia</option>
											<option>Singapore</option>
											<option>Sri Lanka</option>
											<option>Syria</option>
											<option>Taiwan</option>
											<option>Tajikistan</option>
											<option>Thailand</option>
											<option>Turkey</option>
											<option>Turkmenistan</option>
											<option>United Arab Emirates</option>
											<option>Uzbekistan</option>
											<option>Vietnam</option>
											<option>Yemen</option>
										</optgroup>
									</select>

								</div>
							</div>

							<div class="row">
								<div class="col-sm-3">
									<label class="control-label">Dashboard Widgets</label>
            <div class="col-8">
								</div>
								<div class="col-sm-9">

									<script type="text/javascript">
										jQuery(document).ready(function($)
										{
											$("#multi-select").multiSelect({
												afterInit: function()
												{
													// Add alternative scrollbar to list
													this.$selectableContainer.add(this.$selectionContainer).find('.ms-list').perfectScrollbar();
												},
												afterSelect: function()
												{
													// Update scrollbar size
													this.$selectableContainer.add(this.$selectionContainer).find('.ms-list').perfectScrollbar('update');
												}
											});
										});
									</script>
									<select class="form-control" multiple="multiple" id="multi-select" name="my-select[]">
										<option value="1" selected>Dashboard Info</option>
										<option value="2" selected>Latest News</option>
										<option value="3">Currency</option>
										<option value="4">Shopping Cart</option>
										<option value="5">Products</option>
										<option value="6" selected>Blog Posts</option>
										<option value="7">Add New Product</option>
										<option value="8" selected>Analytics</option>
										<option value="9" selected>Emails</option>
										<option value="10" selected>Users Management</option>
									</select>


								</div>
							</div>

							<div class="row">
								<div class="col-sm-3">
									<label class="control-label">Newsletter Subscribe</label>
            <div class="col-8">
								</div>
								<div class="col-sm-9">

									<label class="cbr-inline">
										<input type="checkbox" checked class="cbr cbr-info">
										Daily news about our portal
									</label>
            <div class="col-8">

									<br />

									<label class="cbr-inline">
										<input type="checkbox" checked class="cbr cbr-danger">
										Reported issues and bug fixes
									</label>
            <div class="col-8">

									<br />

									<label class="cbr-inline">
										<input type="checkbox" checked class="cbr cbr-success">
										Latest offers and discounts
									</label>
            <div class="col-8">

								</div>
							</div>
						</div>

					</div>
				</div>
			</form>
            	<!-- Imported styles on this page -->
	<link rel="stylesheet" href="http://127.0.0.1/Framework/trunk/qianyi1.3/assets/js/select2/select2.css">
	<link rel="stylesheet" href="http://127.0.0.1/Framework/trunk/qianyi1.3/assets/js/select2/select2-bootstrap.css">
	<link rel="stylesheet" href="http://127.0.0.1/Framework/trunk/qianyi1.3/assets/js/multiselect/css/multi-select.css">



	<!-- Imported scripts on this page -->
	<script src="http://127.0.0.1/Framework/trunk/qianyi1.3/assets/js/datepicker/bootstrap-datepicker.js"></script>
	<script src="http://127.0.0.1/Framework/trunk/qianyi1.3/assets/js/select2/select2.min.js"></script>
	<script src="http://127.0.0.1/Framework/trunk/qianyi1.3/assets/js/multiselect/js/jquery.multi-select.js"></script>
