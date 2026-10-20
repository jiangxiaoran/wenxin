<template>
	<view class="container">
		<!-- #ifdef APP-PLUS -->
		<uni-status-bar/>
		<!-- #endif -->
		<xzw-topSearch word="搜索分站名称" @input="onInput" @clear="clear" outColor="#fff" inColor="#f8f8f8" @toSearch="onInput"/>
		<scroll-view class="scrollBox" scroll-y :scroll-into-view="scrollIntoId">
			<view v-if="showPage" id="hot">
				<!-- 定位模块 -->
				<view class="topBox">
					<view class="title">当前定位</view>
					<view class="itemBox">
						<view class="item choose">{{location}}</view>
						<view class="position" @click="reload()">
							<image src="/static/icon/location3.png" />
							<text>{{tip}}</text>
						</view>
					</view>
				</view>
				<!-- 全国分站 -->
				<view class="topBox">
					<view class="title">全国分站</view>
					<view class="itemBox">
						<view class="item"  @click="choose(1)">全国</view>
					</view>
				</view>
				<!-- 热门城市 -->
				<view class="topBox" v-if="hotList.length>0">
					<view class="title">热门城市</view>
					<view class="itemBox itemBox2">
						<view class="item" v-for="(item,index) in hotList" :key="index"  @click="choose(item)">
							{{item.subsite_name}}
						</view>
					</view>
				</view>
			</view>
			<!-- 城市列表 -->
			<view v-if="searchValue == ''" v-for="(item, index) in cityList" :id="getId(index)" :key="index" class="cityBox">
				<view class="letterHeader">{{ getId(index) }}</view>
				<view class="cityList" v-for="(item2, index2) in item" :key="index2" @click="choose(item2)">
					<text class="city">{{ item2.subsite_name }}</text>
				</view>
			</view>
			<!-- 搜索结果 -->
			<view class="cityList" v-for="(item, index) in searchList" @click="choose(item)" :key="index">
				<text class="city">{{ item.subsite_name}}</text>
			</view>
		</scroll-view>
		<!-- 右侧字母 -->
		<view class="letterBox" v-if="searchValue == ''">
			<view :class="scrollIntoId=='hot'?'letter active':'letter'" @click="scrollTo('hot')">#</view>
			<view :class="scrollIntoId==item?'letter active':'letter'" v-for="item in letter" :key="item" @click="scrollTo(item)">{{item}}</view>
		</view>
		<view class="mask" v-if="showMask">
			<view class="maskText">{{selectLetter}}</view>
		</view>
		<!-- #ifdef H5 -->
		<iframe :src="gps" width=0 height=0 frameborder=0></iframe>
		<!-- #endif -->
	</view>
</template>

<script>
	// #ifdef MP-WEIXIN
	var QQMapWX = require('../../public/qqmap-wx-jssdk.js');
	// #endif
	export default {
		data() {
			return {
				letter: [],
				selectLetter: '',
				searchValue: '',
				scrollIntoId: '',
				searchList: [],
				showMask: false,
				Visit: [], //最近访问
				seconds: 3,
				tip: '',
				longitude: '',
				latitude: '', 
				location:'全国',//选中城市
				location2:'',//定位城市
				cityList:[],
				subList:[],
				hotList:[],//热门城市
				gps:'',//请求地图的地址
				showPage: true
			}
		},
		methods: {
			reload(){
				// #ifdef H5
				this.getPosition()
				// #endif
				// #ifdef APP-PLUS
				this.getPosition2()
				// #endif
				// #ifdef MP-WEIXIN
				this.getPosition3()
				// #endif
			},
			clear(){
				this.searchValue=''
				this.showPage=true
			},
			getId(index) {
				return index
			},
			scrollTo(letter) {
				this.showMask = true
				this.selectLetter = letter == 'hot' ? '#' : letter
				setTimeout(() => {
					this.showMask = false
				}, 300);
				this.scrollIntoId = letter;
			},
			onInput(value) {
				this.searchValue=value
				if (value !== '' && this.subList && this.subList.length > 0) {
					const queryData = this.query(this.subList, String(value).trim());
					this.searchList = queryData;
					this.showPage = false
				} else {
					this.searchList = [];
					this.showPage = true
				}
			},
			query(source, text) {
				let res = [];
				var self = this;
				res = source.filter(item => {
					const arr = [];
					let isHave = false;
					Object.keys(item).forEach(prop => {
						const itemStr = item[prop];
						self.isString(itemStr) &&
						itemStr.split(',').forEach(val => {
							arr.push(val);
						});
					});
					arr.some(val => {
						isHave = new RegExp('^' + text).test(val);
						return isHave;
					});
					return isHave;
				});
				return res;
			},
			isString(obj) {
				return typeof obj === 'string';
			},
			choose(item) {
				if(item==1){
					item={
						subsite_id: 0,
						subsite_name: '全国'
					}
				}else{
					//unshift 把数据插入到首位，与push相反
					this.Visit.unshift(item)
					this.searchValue = "";
					this.showPage = true
					var arr = this.Visit
					//数组去重
					function distinct(arr) {
						let newArr = []
						for (let i = 0; i < arr.length; i++) {
							if (newArr.indexOf(arr[i]) < 0) {
								newArr.push(arr[i])
							}
						}
						return newArr
					}
					this.Visit = distinct(arr)
					uni.setStorage({
						key: 'Visit_city',
						data: this.Visit
					});
				}
				uni.setStorage({
					key: 'selectCity',
					data: item
				});
				this.reLaunch('/index/index')
			},
			// #ifdef H5
			getPosition() {
				var that=this
				var script = document.createElement('script');
				script.src = "https://apis.map.qq.com/tools/geolocation/min?key="+this.mapKey+"&referer=myapp";
				document.body.appendChild(script);
				this.gps="https://apis.map.qq.com/tools/geolocation?key="+this.mapKey+"&referer=myapp"
				window.addEventListener('message', function(event) {
					that.location2 = event.data;
				}, false);
				that.tip = '定位中...'
				let countdown = setInterval(() => {
					that.seconds--;
					uni.getLocation({
						type: 'gcj02',
						geocode: true,
					    success: function (res) {
							that.longitude = res.longitude
							that.latitude = res.latitude
					    }
					});
					if (that.seconds <= 0) {
						that.seconds = 3
						that.tip = that.location2.city||'重新定位'
						clearInterval(countdown);
						uni.setStorage({
							key: that.$md5("my_city"),
							data: {
								value: that.tip,
								endTime: that.newDate() + that.cacheTime
							}
						})
					}
				}, 1000);
			},
			// #endif
			// #ifdef APP-PLUS
			getPosition2(){
				var that=this
				that.tip = '定位中...'
				uni.getLocation({
					type: 'gcj02',
					geocode: true,
				    success: function (res) {
						that.tip = res.address.city||'重新定位'
						uni.setStorage({
							key: that.$md5("my_city"),
							data: {
								value: that.tip,
								endTime: that.newDate() + that.cacheTime
							}
						})
				    }
				})
			},
			// #endif
			// #ifdef MP-WEIXIN
			getPosition3(){
				var that = this;
				that.tip = '定位中...'
				let qqmapsdk = new QQMapWX({
					key: that.mapKey
				});
				uni.getLocation({
					type: 'gcj02',
					geocode: true,
				    success: function (res) {
						that.longitude = res.longitude
						that.latitude = res.latitude
				    }
				});
				setTimeout(()=>{
					qqmapsdk.reverseGeocoder({
						location: {
							longitude: that.longitude,
							latitude: that.latitude
						},
						success(res) {
							if (res.status == 0 && res.message == "query ok") {
								that.tip = res.result.address_component.city;
								uni.setStorage({
									key: that.$md5("my_city"),
									data: {
										value: that.tip,
										endTime: that.newDate() + that.cacheTime
									}
								})
							}
						}
					})
				},2000)
			},
			// #endif
			getList() {
				this.$get('index.php?ctl=Subsite&met=lists&typ=json')
				.then(res => {
					this.cityList=res.data.items
					if(res.data!==''){
						for(var i in this.cityList){
							for(var j in this.cityList[i]){
								this.subList.push(this.cityList[i][j])
							}
						}
					}
				})
			},
			getHot() {
				this.$get('index.php?ctl=Subsite&met=tracks&typ=json')
				.then(res => {
					this.hotList=res.data.hot_lists
				})
			}
		},
		onLoad() {
			// #ifdef H5
			this.wechatShare()
			// #endif
			var that=this
			this.getList()
			this.getHot()
			this.letter= ['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H', 'j', 'K', 'L', 'M', 'N', 'P', 'Q', 'R', 'S', 'T', 'W', 'X', 'Y','Z']
			uni.getStorage({
				key: 'selectCity',
				success: function(res) {
					that.location = res.data.subsite_name
				}
			});
			uni.getStorage({
				key: 'Visit_city',
				success: function(res) {
					that.Visit = res.data
				}
			});
			uni.getStorage({
				key: that.$md5("my_city"),
				success: function(res) {
					if (that.newDate() > res.data.endTime) {
						uni.removeStorage({
							key: that.$md5("my_city")
						})
						// #ifdef H5
						that.getPosition()
						// #endif
						// #ifdef APP-PLUS
						that.getPosition2()
						// #endif
						// #ifdef MP-WEIXIN
						that.getPosition3()
						// #endif
					}else{
						that.tip=res.data.value
					}
				},
				fail: function(res) {
					// #ifdef H5
					that.getPosition()
					// #endif
					// #ifdef APP-PLUS
					that.getPosition2()
					// #endif
					// #ifdef MP-WEIXIN
					that.getPosition3()
					// #endif
				}
			})
		}
	}
</script>

<style lang="scss" scoped>
	page {
		background-color: #fff;
	}
	.container {
		padding: 0 0 20upx 0;
		.scrollBox {
			background-color: #fff;
			position: absolute;
			top: 100upx;
			/* #ifndef MP-WEIXIN */
			margin-top:var(--status-bar-height);
			/* #endif */
			bottom: 0;
			width: 100%;
			.topBox {
				width: 100%;
				padding-top: 25upx;
				box-sizing: border-box;
				.title {
					margin:0 0 10upx 24upx;
					font-size: 24upx;
					color: #999999;
				}
			
				.itemBox {
					width: 100%;
					padding: 0 40upx 0 20upx;
					box-sizing: border-box;
					display: flex;
					justify-content: space-between;
					align-items: center;
			
					.item {
						padding: 0 10upx;
						min-width: 180upx;
						height: 80upx;
						box-shadow:0 0 26upx 0 rgba(230,230,230,0.61);
						border-radius: 10upx;
						font-size: 28upx;
						display: flex;
						justify-content: center;
						align-items: center;
						margin: 0 20upx 0 0;
					}
					.choose{
						background-color: $mainColor;
						color: #fff;
					}
					.position {
						height: 30upx;
						line-height: 30upx;
						margin: 0 20upx 0 0;
						display: flex;					
						font-size: 26upx;
						image {
							margin:0 8upx 0 0;
							width: 26upx;
							height: 30upx;
						}
					}
				}
				.itemBox2{
					display: flex;
					justify-content: flex-start;
					flex-wrap: wrap;
					.item{
						margin: 0 20upx 20upx 0;
					}
				}
				.itemBox3 {
					display: flex;
					justify-content: flex-start;
				}
			}
			.cityBox{
				margin: 10upx 0 0 0;
			}
			.letterHeader {
				height: 45upx;
				font-size: 26upx;
				color: #999999;
				padding-left: 24upx;
				box-sizing: border-box;
				display: flex;
				align-items: center;
			
			}
			.cityList {
				margin: 0 0 0 24upx;
				height: 98upx;
				border-bottom:1upx solid #ebedef;
				display: flex;
				align-items: center;
				margin-right: 35upx;
				.city {
					font-size: 32upx;
				}
			}
		}
		.letterBox {
			position: absolute;
			right: 10upx;
			bottom: 0px;
			width: 60upx;
			top: 260upx;
			text-align: center;
			font-size: 24upx;
			.letter {
				margin-bottom: 5upx;
			}
			.active{
				color: red;
				font-weight: bold;
			}
		}
		.mask {
			position: absolute;
			bottom: 0upx;
			top: 83upx;
			left: 0upx;
			right: 0upx;
			width: 750upx;
			display: flex;
			justify-content: center;
			align-items: center;
			background: rgba(0, 0, 0, 0);
			.maskText {
				height: 120upx;
				width: 120upx;
				border-radius: 60upx;
				display: flex;
				background: rgba(0, 0, 0, 0.5);
				justify-content: center;
				align-items: center;
				font-size: 40upx;
				color: #FFFFFF;
			}
		}
	}
</style>
