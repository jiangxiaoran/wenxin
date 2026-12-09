<template>
	<view class="container">
		<!-- #ifndef MP-WEIXIN -->
		<uni-nav-bar title="申报详情" />
		<!-- #endif -->
		<view class="main">
			<view class="item"><text>申报项目</text><input type="text" placeholder="申报商全称" disabled="true" v-model="project_name"></view>
			<view class="item"><text>申报平台</text><input type="text" placeholder="申报商全称" v-model="platform_name"></view>
			<view class="item"><text>申报商全称</text><input type="text" placeholder="申报商全称" disabled="true" v-model="title"></view>
			<view class="item"><text>申报人</text><input type="text" placeholder="申报人" disabled="true" v-model="user_name"></view>
			<view class="item"><text>报备人电话</text><input type="text" placeholder="报备人电话" disabled="true" v-model="phone" maxlength="11"></view>
			<view class="item"><text>下单时间</text><input type="text" placeholder="下单时间" disabled="true" v-model="expected_date" maxlength="11"></view>
			<view class="item"><text>所在地区</text><input type="text" placeholder="所在地区" disabled="true" v-model="location" maxlength="11"></view>
			<view class="item"><text>详情地址</text><input type="text" placeholder="详情地址" disabled="true" v-model="address_info" maxlength="11"></view>
			<view class="item" v-if="status==2">审核未通过原因：{{reason}}</view>
			
			<view>
				<table style="width: 100%;">
					<tr style="width: 90%;">
						<td style="width: 50%;">商品名称</td>
						<td style="width: 10%;margin-left: 20px;">数量</td>
					</tr>
					<tr style="width: 90%;" v-if="productList.length>0" v-for="(item,index) in productList">
						<td style="width: 60%;">{{item.product_name}}</td>
						<td style="width: 10%;">
							{{item.num}}
						</td>
					</tr>
				</table>
				
			</view>
			
		</view>
		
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
				imageIndex: 0,
				reason:'',
				status:''
				// selectMultiple: {
				// 	show: false,
				// 	index: [],
				// 	columns: [

				// 		],
				// },
			};
		},
		methods: {

			getProductDetail(id){
				this.$post('index.php?ctl=User_Declare&met=declareList&typ=json', {
					declare_id:id
				}).then(res => {
					if (res.status == 200) {
						var param = res.data.declare
						this.project_name = param.project_name
						this.platform_name = param.platform_name
						this.title = param.title
						this.user_name = param.user_name
						this.phone = param.phone
						this.expected_date = param.expected_date
						this.location = param.province_name+'/'+param.city_name+'/'+param.county_name
						this.address_info = param.address
						this.productList  = res.data.declare_product
						this.reason = param.reason
						this.status = param.status
						console.log(this.productList)
					} else {
						this.toast(res.msg)
					}
				})
			}
		


			
			
		},
		onLoad(e) {
			if (this.$state.hasLogin) {
				if(e.id){
					this.getProductDetail(e.id)	
				}
				
				
				
			
			} else {
				this.jump('/index/login')
			}
		}
	}
</script>

<style lang="scss" scoped>
	::v-deep  uni-checkbox .uni-checkbox-input {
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
				border-bottom: 1upx solid #d8d8d8;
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
			

			// .center {
			//     border:1px solid red;

			//     image {
			//         text-align: left;
			//         width: 32upx;
			//         height: 32upx;
			//         position: absolute;
			//         left: 24upx;
			//         top: 50%;
			//         transform: translate(0, -50%);
			//     }

			//     input {
			//         height: 52upx;
			//         background-color: #fff;
			//         border-radius: 34upx;
			//         padding: 0 0 0 60upx;
			//         font-size: 24upx;
			//         color: #999;
			//     }

			//     .voiceIcon {
			//         position: absolute;
			//         right: 24upx;
			//         top: 20%;
			//     }
			// }
			.center {
				flex: 1;
				margin: 0 0 0 30upx;
				position: relative;
				background-color: #F8F8F8;
				display: flex;
				align-items: center;
				border-radius: 34upx;
				height: 64upx;

				image {
					height: 32upx;
					width: 32upx;
					padding: 0 20upx;
				}

				input {
					// flex:1;
					// font-size: 24upx;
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