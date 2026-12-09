<template>
	<view class="container">
		<!-- #ifndef MP-WEIXIN -->
		<uni-nav-bar title="申报商品" />
		<!-- #endif -->
		<view class="main">

			<picker mode="selector" :value="project_index" :range="declareProjectList" @change="chargeDeclareProject"
				range-key="name">

				<view class="item"><text>申报项目</text><input type="text" placeholder="申报项目" :value="project_name"
						disabled>
				</view>
			</picker>

			<picker mode="selector" :value="platform_index" :range="declarePlatformList" @change="chargeDeclarePlatform"
				range-key="name">

				<view class="item"><text>申报平台</text><input type="text" placeholder="申报平台" :value="platform_name"
						disabled>
				</view>
			</picker>

			<view class="item"><text>申报商全称</text><input type="text" placeholder="申报商全称" v-model="title"></view>
			<view class="item"><text>申报人</text><input type="text" placeholder="申报人" v-model="user_name"></view>
			<view class="item"><text>报备人电话</text><input type="text" placeholder="报备人电话" v-model="phone" maxlength="11">
			</view>
			<picker mode="date" :end="endDate" @change="change">
				<view class="item">
					<text>下单时间</text>
					<input type="text" placeholder="预计下单时间" v-model="expected_date" disabled>
				</view>
			</picker>
			<view @click="$refs.selectAddress.show()" style="border-top:1upx solid #d8d8d8;height:100upx;"><text>所在地区</text>
				<image src="/static/icon/location2.png" class="location" />
				<input type="text" disabled placeholder="省市区县、乡镇等" v-model="location">
			</view>
			<view class="item"><text>详情地址</text><input type="text" placeholder="详情地址" v-model="address_info" maxlength="11">
			</view>
			<view class="item"><text>申报商品</text>
				<button class="selectBtn" @click="declareProduct()" type="default">申报商品</button>
			</view>
			<view class="goodsList">
				<view class="header" style="width: 100%;">
					<view style="width: 50%;">商品名称</view>
					<view style="width: 10%;margin-left: 20px;">数量</view>
					<view style="width: 10%;">操作</view>
				</view>
				<view class="goodsItem" style="width: 100%;" v-if="product_arr.length>0" v-for="(item,index) in product_arr">
					<view style="width: 60%;">{{item.product_name}}</view>
					<view style="width: 10%;">
						<input @input="updateProductNum($event,item)" style="width:50px;box-sizing:border-box;border:1px solid #c3c3c3;padding:0 8upx;" type="number" :value="item.num" :min='1'>
					</view>
					<view style="width:10%;font-size:24upx;" @click="delProduct(item)">删除</view>
				</view>
			</view>
			
			<!-- <multiple-picker
                title="请选择"
                :show="selectMultiple.show"
                :columns="selectMultiple.columns"
                :defaultIndex="selectMultiple.index"
                @confirm="confirmMultiple"
                @cancel="selectMultiple.show = false"
                @change="changeMultiple"
            ></multiple-picker> -->

		</view>
		<view class="bottomBox" @click="save()">保存</view>

		<xzw-selectAddress ref='selectAddress' @selectAddress="selectAddress" />
		<uni-popup ref="addPopup" type="bottom" v-if="show">
			<view class="main1">
				<view class="tanchuang_top">
					
					<view class="close">
						<image src="/static/icon/close2.png" @click="$refs.addPopup.close()" />
					</view>
					<view class="submit" @click="$refs.addPopup.close()">
						确定
					</view>
				</view>

				<view class="center">
					<input type="text" placeholder="输入要搜索的商品" v-model='product_name' @input="blurProduct()">
					<image src="/static/icon/search.png" @click="searchProduct" style="width: 20px;height: 20px;" />
				</view>
				<scroll-view scroll-y class="leftBox" :scroll-into-view="scrollToView" scroll-with-animation="true">
					<view v-for="(item,index) in cateList" :key="index"
						:class="item.id == category_id?'active leftContent':'leftContent'"
						@click="getLocal(item.category_id,index)" :id="'cate'+item.id">
						{{item.name.toString().substr(0,7)}}
					</view>
				</scroll-view>
				<scroll-view scroll-y class="rightBox">

					<view  class="rightContent" >
					
						<view class="infoBox">
							<view  v-if="productList.length > 0" v-for="(item,index) in productList" :key="index"  class="subContent">
								
								<view class="product_name" style="font-size: 12px;text-align: left;">
									<xzw-imgcache :src="item.product_image" lazy-load
										mode="aspectFill" />
									{{item.product_name}}</view>
									<view class="product_select">
									<view class="product_price" style="font-size: 12px;text-align: left;">￥{{item.product_unit_price}}</view>
									<label for="" style="margin-bottom: 10upx;">
										<view class="qingxuanze">请选择<checkbox class="custom-checkbox" style="margin-left:10upx;" :checked="item.checkbox" @click="checkbox(item)"></checkbox> </view>
									</label>
								</view>
								
							</view>
							<view v-if="productList.length==0"style="width:100%;display:flex;text-align:center;display: flex;justify-content: space-around;margin-top:200upx;font-size:26upx;">
								暂无商品
							</view>
							
						</view>
					</view>	
					
				</scroll-view>
			</view>
		</uni-popup>

	</view>
</template>

<script>
	export default {
		data() {
			return {
				show: true,
				address_info:'',//详情地址
				product_arr :[], //选中
				product_ids :[],//选中商品数组
				product_name: '', //商品名称 
				project_name: "请选择", //项目选择
				project_index: 0, //项目选择下标
				declare_project_id: "", // 申报项目id
				declareProjectList: [], //申报项目列表
				platform_index: 0, //申报平台 选择下标
				platform_name: "请选择", //申报平台 选择名称
				declare_platform_id: '', //申报平台id
				declarePlatformList: [], //申报平台id
				title: "",
				user_name: '',
				phone: '',
				location: '',
				productList: [],
				expected_date: '',
				endDate: '',
				product_id: '',
				form: {
					selectValue: '',
					selectIndex: [],
				},
				cateList: [],
				subList: [],
				category_id: '',
				subShow: true,
				scrollToView: '',
				number: 0,
				imageIndex: 0
				// selectMultiple: {
				// 	show: false,
				// 	index: [],
				// 	columns: [

				// 		],
				// },
			};
		},
		methods: {
			//选择预下单事件
			change(e) {
				this.expected_date = e.detail.value
			},
			//项目申报选择
			chargeDeclareProject(e) {
				this.project_index = e.detail.value
				this.declare_project_id = this.declareProjectList[e.detail.value].id
				this.project_name = this.declareProjectList[e.detail.value].name
				
			},
			chargeDeclarePlatform(e) {
				console.log(this.declarePlatformList[e.detail.value])
				this.platform_index = e.detail.value
				this.declare_platform_id = this.declarePlatformList[e.detail.value].id
				this.platform_name = this.declarePlatformList[e.detail.value].name
			},
			productPopup() {
				this.$refs.popup.open();
			},
			//申报商品
			declareProduct(){
				this.product_name = '';
				this.getProductList()
				this.$refs.addPopup.open()
			},
			blurProduct(e){
				console.log(this.product_name)
				this.getProductList()
			},
			
			//搜索商品
			searchProduct() {
				console.log(this.product_name);
				this.getProductList()
			},
				
			//复选框选中
			checkbox(product_item){
				product_item.checkbox = !product_item.checkbox
				let product_arr = {};
				if(product_item.checkbox){
					this.product_ids.push(product_item.item_id)
					product_arr.product_name = product_item.product_name,
					product_arr.item_id = product_item.item_id
					product_arr.num = 1;
					this.product_arr.push(product_arr)
				}else{
					if(this.product_ids.length > 0){
						let index = this.product_ids.indexOf(product_item.item_id)
						if(index > -1){
							this.product_ids.splice(index,1);
						}
					}
					if(this.product_arr.length > 0){
						// this.product_arr.forEach((value,index)=>{
						
						// })
						let index = this.product_arr.findIndex(item=>{
							if(item.item_id == product_item.item_id){
								return true
							}
						})
						this.product_arr.splice(index, 1)
						console.log(this.product_arr);
					}
				}
			},
			delProduct(product_item){
				if(this.product_ids.length > 0){
					let index = this.product_ids.indexOf(product_item.item_id)
					if(index > -1){
						this.product_ids.splice(index,1);
					}
				}
				if(this.product_arr.length > 0){
					// this.product_arr.forEach((value,index)=>{
					
					// })
					let index = this.product_arr.findIndex(item=>{
						if(item.item_id == product_item.item_id){
							return true
						}
					})
					this.product_arr.splice(index, 1)
					console.log(this.product_arr);
				}
			},
			updateProductNum(e,item){
				item.num = e.detail.value
			},
			selectAddress(e, d) {
				this.location = e[0] + '/' + e[1] + '/' + e[2]
			},

			// confirmMultiple(e) {


			// 	let temp = [];
			// 	e.selected.forEach(item => {
			// 		temp.push(item.label);
			// 	})

			// 	this.form.selectValue = temp.toString();

			// 	this.form.selectIndex = e.value;
			// 	this.selectMultiple.show = false;
			// },
			// changeMultiple(e) {
			// 	console.log(e);
			// },


			getMessageNum() {
				this.$get('account.php?mdu=sns&ctl=User_Message&met=getMsgCount&typ=json')
					.then(res => {
						this.number = res.data.num > 99 ? 99 : res.data.num
					})
			},

			getCateList(e) {
				this.$get('index.php?ctl=Product&met=category&typ=json')
					.then(res => {
						console.log(res)
						if (e == 1) {
							this.cateList = res.data.items
							this.category_id = res.data.items[0].category_id
							this.imageIndex = 0
							this.getLocal(this.category_id)
							this.getProductList();
						}
						uni.setStorage({
							key: this.$md5("cateList"),
							data: {
								value: this.cateList,
								endTime: this.newDate() + this.cacheTime
							}
						})
					})
			},
			getLocal(category_id, index) {
				if (index) {
					this.imageIndex = index
				} else {
					this.imageIndex = 0
				}
				console.log(this.imageIndex)
				this.$nextTick(function() {
					this.scrollToView = 'cate' + category_id
				});
				this.category_id = category_id
				var that = this
				uni.getStorage({
					key: that.$md5("category_id_" + category_id),
					success: function(res) {
						
					},
					fail: function(res) {
						that.getSubcate(category_id)
					}
				})
				this.getProductList(category_id)
			},
			getSubcate(category_id) {
				this.$get('index.php?ctl=Product&met=category&typ=json', {
					category_id: category_id,
					recursive: 1
				}).then(res => {
					if (res.data.items.length > 0) {
						this.subList = res.data.items
						this.subShow = true
					} else {
						this.subList = res.data.product_items.items
						this.subShow = false
					}
					uni.setStorage({
						key: this.$md5("category_id_" + category_id),
						data: {
							value: res.data,
							endTime: this.newDate() + this.cacheTime
						}
					})
				})
			},
			getProductList() {
				this.$post('index.php?ctl=User_Declare&met=productLists&typ=json', {
						category_id: this.category_id,
						keywords:this.product_name,
					})
					.then(res => {
						if (res.code == 0) {
							console.log(res);
							this.productList = res.data.items
							this.productList.forEach((value,index)=>{
								
								if(this.product_ids.includes(value.item_id)){
									value.checkbox = true
								}else{
									value.checkbox = false
								}
							})

						}
					})
			},

			//获取平台和项目列表
			getDeclareProjectAndPlatformList() {
				this.$get('index.php?ctl=User_Declare&met=manage&typ=json')
					.then(res => {
						if (res.code == 0) {
							console.log(res)
							this.declarePlatformList = res.data.platform
							this.declareProjectList = res.data.project

						}
					})
			},
			//提交申报参数
			save() {
				if (this.declare_project_id == '') {
					this.toast("请选择申报平台");
				}else if (this.declare_platform_id == '') {
					this.toast("请选择申报项目");
				}else if (this.title == '') {
					this.toast("申报商全称不能为空");
				}else if (this.user_name == '') {
					this.toast("申报人不能为空");
				}else if (this.phone == '') {
					this.toast('报备人电话不能为空')
				} else if (this.expected_date == '') {
					this.toast('预下单事件不能为空')
				} else if (this.location == '') {
					this.toast('请选择所在地区')
				} else if (this.address_info == '') {
					this.toast('详情地址不能为空')
				}else if (this.product_arr.length <= 0) {
					this.toast('申报商品不能为空')
				}  else {
					var data = {
						project_id :this.declare_project_id,
						platform_id:this.declare_platform_id,
						title:this.title,
						
						user_name: this.user_name,
						phone: this.phone,
						
						expected_date:this.expected_date,
						district_info:this.location,
						address_info:this.address_info,
						product_id:JSON.stringify(this.product_arr)
					}
					this.$post('index.php?ctl=User_Declare&met=add&typ=json', data).then(res => {
						if (res.status == 200) {
							let _userInfo = uni.getStorageSync('userInfo');
							_userInfo.user_nickname = this.user_nickname
							_userInfo.user_avator = this.user_avatar
							_userInfo.user_sign = this.user_sign
							_userInfo.user_birthday = this.user_birthday
							uni.setStorageSync('userInfo', _userInfo);
							this.toast('保存成功')
							setTimeout(() => {
								this.reLaunch('/user/declareList')
							}, 500)
						} else {
							this.toast(res.msg)
						}
					})
				}
			}
		},
		onLoad(e) {
			if (this.$state.hasLogin) {
				// this.getUserInfo()
				this.getDeclareProjectAndPlatformList()
				this.getCateList(1)
				// #ifdef H5
				this.wechatShare()
				// #endif
			} else {
				this.jump('/index/login')
			}
		}
	}
</script>

<style lang="scss" scoped>
	::v-deep uni-checkbox .uni-checkbox-input {
    margin-right: 5px;
    -webkit-appearance: none;
    appearance: none;
    outline: 0;
    border: 1px solid #d1d1d1;
    background-color: #fff;
    border-radius: 3px;
    width: 14px;
    height: 14px;
    position: relative;
}
	.container {
		padding: 0 0 30upx;

		.main {
			view {
				display: flex;
				position: relative;
				align-items: center;
				padding: 10upx 20upx;
				margin: 0 20upx;
				font-size: 28upx;

				textarea {
					width: 500upx;
					height: 130upx;
					font-size: 28upx;
				}

				input {
					width: 480upx;
					font-size: 28upx;
					height: 50upx;
				}

				text {
					width: 168upx;
					display: inline-block;
					font-weight: bold;
				}

				image {
					position: absolute;
					top: 50%;
					transform: translateY(-50%);
					right: 20upx;
					width: 22upx;
					height: 26upx;
				}
			}

			background-color: #fff;

			.img {
				text-align: center;

				image {
					width: 204upx;
					height: 204upx;
					border-radius: 50%;
					margin: 70upx 0 16upx;
					box-shadow: 0 8upx 8upx rgba(0, 0, 0, 0.1);
				}

				.xzwBtn_light {
					width: 152upx;
					height: 52upx;
					border-radius: 44upx;
					font-size: 24upx;
					margin: 0 auto 40upx;
				}
			}

			.item {
				height: 80upx;
				border-top: 1upx solid #d8d8d8;
				display: flex;
				align-items: center;
				margin: 0 20upx;
				font-size: 28upx;
				position: relative;

				text {
					width: 168upx;
					display: inline-block;
				}

				input {
					font-size: 28upx;
					width: 520upx;
				}

				.yzm_img {
					width: 174upx;
					height: 64upx;
					border-radius: 6upx;
					position: absolute;
					right: 0upx;
					top: 25upx;
					z-index: 10;
				}
				.selectBtn{
					font-size:26upx;
					display:flex;
					justify-content: flex-end;
					
				}
			}
			
			.goodsList{
				width:100%;
				display:flex;
				flex-direction:column;
				margin: 0 20upx;
				padding: 10upx 20upx;
				
				
				view{
					//padding:10upx 0;
				}
				
				.goodsItem{
					
					view{
						padding:10upx 0;
					}
				}
			}
		}

		.main1 {

			background-color: #fff;
			border-radius: 20upx 20upx 0 0;
			height: 80vh;
			padding: 36upx 24upx 12upx;
			box-sizing: border-box;
			width: 750upx;
			margin: 0 auto;
			.tanchuang_top{
				display: flex;
				top:0;
				justify-content: space-between;
				.submit{
					text-align: right;
					
					display: block;
					float: right;
					width: 80px;
					height: 40px;
				}
				.close {
					text-align: left;
					width: 50px;
					image {
						height: 30upx;
						width: 30upx;
					}
				}
			}
			.center {
				flex: 1;
				width:680upx;
				margin:0 auto;
				padding:0 20upx;
				box-sizing:border-box;
				position: relative;
				background-color: #F8F8F8;
				font-size:24upx;
				
				border-radius: 34upx;
				height: 64upx;
				display:flex;
				justify-content: space-between;
				align-items: center;
				image {
					height: 32upx;
					width: 32upx;
					padding: 0 20upx;
				}
				input {
					font-size: 26upx;
				}
				::placeholder {
				  font-size: 26upx;
				  color: #999; 
				}
			}

			.leftBox {
				width: 224upx;
				position: absolute;
				top: 100px;
				/* #ifdef APP-PLUS */
				margin-top: var(--status-bar-height);
				/* #endif */
				bottom: 0;
				left: 0;
				background-color: #fff;

				.leftContent {
					position: relative;
					height: 100upx;
					display: flex;
					align-items: center;
					justify-content: center;
					color: #999;
					font-size: 28upx;

					&.active {
						font-weight: bold;
						color: #333333;
						background: #f8f8f8;

						&:before {
							content: '';
							position: absolute;
							left: 0;
							top: 50%;
							transform: translateY(-50%);
							height: 44upx;
							width: 6upx;
							background-color: $mainColor;
						}
					}
				}
			}

			.rightBox {
				position: absolute;
				top: 100px;
				bottom: 0;
				width: 498upx;
				left: 238upx;
				/* #ifdef APP-PLUS */
				margin-top: var(--status-bar-height);

				/* #endif */
				.firstBanner {
					border-radius: 20upx;
					background-color: #f5f5f5;
					margin: 0 0 20upx 0;
					overflow: hidden;

					image {
						width: 100%;
						height: 220upx;
					}
				}

				.rightContent {
					border-radius: 10upx;
					background-color: #fff;
					margin: 0 0 20upx 0;
					padding: 0 0 0 0;

					.title {
						display: flex;
						align-items: center;
						justify-content: space-between;
						font-size: 28upx;
						font-weight: bold;
						padding: 20upx;
						border-bottom: 1upx solid #eee;

						.uni-icons {
							font-weight: normal;
						}
					}

					.infoBox {
						padding: 0 0 20upx;
						
						display: flex;
						flex-direction: row;
						flex-wrap: wrap;

						.subContent {
							display: flex;
							flex-direction: column;
							justify-content: space-between;
							align-items: center;
							border:1px solid #c1c1c1;
							margin: 30upx 2px 0 0;
							text-align: center;
							width: 48.3%;
							height: auto;
							image {
								height: 100px;
								width: 100px;
								border-radius: 5upx;
							}
							.product_name{
								display: flex;
								flex-direction: column;
							}
							.product_price{
								margin-top: 5px;
								font-size: 14px;
								color:$mainColor
							}
							.product_select{
								display: flex;
								flex-direction: column;
								 justify-content: flex-end;
								height: 40px;
								width: 100%;
								
							}
						
							.qingxuanze{
								text-align: left;
								font-size: 12px;
							}
							.name {
								font-size: 24upx;
								overflow: hidden;
								text-overflow: hidden;
								display: -webkit-box;
								-webkit-line-clamp: 1;
								-webkit-box-orient: vertical;
							}
						}
					}
				}
			}
		}

		.bottomBox {
			height: 76upx;
			background: $mainColor;
			border-radius: 43upx;
			margin: 40upx 25upx 0;
			color: #fff;
			font-size: 28upx;
			display: flex;
			align-items: center;
			justify-content: center;
		}
	}
</style>