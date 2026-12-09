<template>
	<view class="container">
		<!-- #ifdef APP-PLUS -->
		<uni-status-bar />
		<!-- #endif -->
		<view :class="swiperShow?'topBox':'topBox topBox2'">
			<view :class="scrollTop<300?'header':'header after'" v-if="headerShow">
				<view class="left" @click="jump('/address/location')" v-if="cityShow">
					<image src="/static/icon/location4.png" mode="aspectFit" />
					<text>{{location}}</text>
					<uni-icons type="arrowdown" size="10" color="#fff" />
				</view>
				<view class="leftLogo" v-if="!cityShow&&wap_site_logo!==''">
					<image :src="wap_site_logo" mode="aspectFit" />
				</view>
				<view :class="!cityShow?'center':location.length<3?'center center2':'center center3'">
					<image src="/static/icon/search.png" />
					<input type="text" :placeholder="default_search_words" maxlength="30" @click="jump('/goods/search')"
						disabled>
					<!-- #ifdef APP-PLUS -->
					<uni-icons type="mic-filled" color="#999" class="voiceIcon" @click="$refs.voice.open()" />
					<!-- #endif -->
				</view>
				<!-- 家乡模块入口：App 底栏与原商城一致，家乡只从商城首页这里进入 -->
				<view class="shopEntry" @click="jump('/index/hometown')">
					<uni-icons type="home-filled" size="22" color="#fff" />
					<text>家乡</text>
				</view>
				<view class="right">
					<image src="/static/icon/message2.png" @click="navTo('/user/message')" class="message" />
					<text v-if="number>0" :class="{num:number<10}">{{number}}</text>
				</view>
			</view>
			<!-- <view class="topTab">
				
				<view v-for="(item,index) in itemsTab" :key="index" @click="change(index,item.jump_url)"
					:class="{active:current==index}">
					<text v-if="index==0">{{item}}</text>
					<text>{{item.category_name}}</text>
					
					<text class="line" v-if="current==index"></text>
				</view>
				
			</view> -->
			<swiper class="swiperBox" :indicator-dots="false" autoplay interval="6000" duration="1000" circular
				v-if="swiperList.length>0">
				<swiper-item v-for="(item ,index) in swiperList" :key="index" @click="goIcon(item.data,item.type)">
					<view class="swiperCont" :style="{backgroundImage:'url(' + toImgSize(item.image,500,280) + ')'}">
					</view>
				</swiper-item>
			</swiper>
		</view>

		<view class="iconBox" v-if="iconShow==1">
			<view class="icon" @click="goIcon(item.data,item.type)" v-for="(item,index) in iconList" :key="index"
				:style="{width:100/(group/2)+'%'}">
				<image :src="item.image" mode="aspectFit" />
				<view>{{item.name}}</view>
			</view>
		</view>
		<swiper :indicator-dots="true" :autoplay="false" :indicator-active-color="mainColor" indicator-color="#d8d8d8"
			circular v-if="iconShow==2" class="iconBoxOut">
			<swiper-item class="iconBox" v-for="(item,index) in iconList" :key="index">
				<view class="icon" v-for="(item2,index2) in item" :key="index2" @click="goIcon(item2.data,item2.type)"
					:style="{width:100/(group/2)+'%'}">
					<image :src="item2.image" mode="aspectFit" />
					<view>{{item2.name}}</view>
				</view>
			</swiper-item>
		</swiper>

		<!-- 第三行：到家服务（风格同产品分类 icon） -->
		<view class="iconBox serviceIconRow" v-if="serviceIconList.length">
			<view class="icon" v-for="(item,index) in serviceIconList" :key="index"
				style="width:20%" @click="goServiceIcon(item)">
				<image v-if="item.image" :src="item.image" mode="aspectFit" />
				<view v-else class="svc-emoji">{{ item.emoji }}</view>
				<view>{{ item.name }}</view>
			</view>
		</view>

		<!-- 家乡模块入口卡片（与顶部「家乡」图标同一入口） -->
		<view class="hxEntry" @click="jump('/index/hometown')">
			<image class="hxEntryIcon" src="/static/hometown/st-village.png" mode="aspectFit" />
			<view class="hxEntryText">
				<view class="hxEntryTitle">我的家乡</view>
				<view class="hxEntryDesc">家乡风貌 · 村史村志 · 名人名企 · 好物直达</view>
			</view>
			<view class="hxEntryGo">进入</view>
		</view>

		<view class="tipBox" v-if="notice.length>0">
			<view class="left">公告</view>
			<swiper class="noticeSwiper" vertical :autoplay="true" :interval="4000" :duration="500" :circular="true"
				disable-touch>
				<swiper-item v-for="(item, index) in notice" :key="index">
					<view @click="jump('/index/helpDetail?article_id='+item.notice_id+'&title='+item.notice_name)">
						{{item.article_title}}
					</view>
				</swiper-item>
			</swiper>
			<view class="right">
				<view @click="jump('/index/helpList')">更多</view>
			</view>
		</view>
		
		<view class="lunboBox" v-if="storeVideoList.length>0">
		    <video 
		        :src="(storeVideoList[videoIndex] && storeVideoList[videoIndex].store_video) || ''"
		        v-if="isPlay" 
		        ref="video"  
		        object-fit="cover"  
		        @ended="handleVideoEnd"  
		        @pause="isPlay=false"
		        :autoplay="true"
		        class="video-box"
		    />
		    <swiper 
		        class="swiper-box"
		        circular
		        :current="videoIndex"
		        @change="swiperChange"
		        :style="{opacity: isPlay ? 0 : 1, pointerEvents: isPlay ? 'none' : 'auto'}"
		    >
		        <swiper-item v-for="(item ,index) in storeVideoList" :key="index" class="swiperOut">
		            <view class="swiperIn" :style="{backgroundImage:'url('+toImgSize(item.store_video_cover,400)+')'}">
		                <image 
		                    src="/static/icon/play.png" 
		                    class="playButton" 
		                    v-if="index === videoIndex" 
		                    @click="playVideo()"
		                />
		            </view>
		        </swiper-item>
		    </swiper>
		</view>




		
		

		<view v-for="(item,index) in indexArr" :key="index">
			<swiper class="swiperBlock" :indicator-dots="false" autoplay="true" interval="6000" duration="1000" circular
				v-if="item.block=='swipe_list'">
				<swiper-item v-for="(item2 ,index2) in item.swipe_list.item" :key="index2">
					<image :src="toImgSize(item2.image,710,288)" mode="aspectFill"
						@click="goIcon(item2.data,item2.type)" />
				</swiper-item>
			</swiper>
			<view class="block1" v-if="item.block=='home1'">
				<view class="title" v-if="item.home1.title!==''"><text></text>{{item.home1.title}}</view>
				<image :src="item.home1.image" mode="widthFix" @click="goIcon(item.home1.data,item.home1.type)" />
			</view>
			<view class="block2" v-if="item.block=='home2'">
				<view class="title" v-if="item.home2.title!==''"><text></text>{{item.home2.title}}</view>
				<view class="img">
					<view class='left'>
						<image :src="toImgSize(item.home2.square_image,350,320)" mode="aspectFill"
							@click="goIcon(item.home2.square_data,item.home2.square_type)" />
					</view>
					<view class='right'>
						<image :src="toImgSize(item.home2.rectangle1_image,350,157)" mode="aspectFill"
							@click="goIcon(item.home2.rectangle1_data,item.home2.rectangle1_type)" />
						<image :src="toImgSize(item.home2.rectangle2_image,350,157)" mode="aspectFill"
							@click="goIcon(item.home2.rectangle2_data,item.home2.rectangle2_type)" />
					</view>
				</view>
			</view>
			<view class="block2" v-if="item.block=='home4'">
				<view class="title" v-if="item.home4.title!==''"><text></text>{{item.home4.title}}</view>
				<view class="img">
					<view class='right'>
						<image :src="toImgSize(item.home4.rectangle1_image,350,157)" mode="aspectFill"
							@click="goIcon(item.home4.rectangle1_data,item.home4.rectangle1_type)" />
						<image :src="toImgSize(item.home4.rectangle2_image,350,157)" mode="aspectFill"
							@click="goIcon(item.home4.rectangle2_data,item.home4.rectangle2_type)" />
					</view>
					<view class='left'>
						<image :src="toImgSize(item.home4.square_image,350,320)" mode="aspectFill"
							@click="goIcon(item.home4.square_data,item.home4.square_type)" />
					</view>
				</view>
			</view>
			<view class="block3" v-if="item.block=='home3'">
				<view class="title" v-if="item.home3.title!==''"><text></text>{{item.home3.title}}</view>
				<view class="img">
					<image :src="item2.image" mode="widthFix" @click="goIcon(item2.data,item2.type)"
						v-for="(item2,index2) in item.home3.item" :key="index2" />
				</view>
			</view>
		</view>
		<!-- #ifndef MP-WEIXIN -->
		<view class="killBox">
			<view class="leftBox" v-if="killList.length>0">
				<view class="title"><text></text>在线秒杀</view>
				<view class="content">
					<view class="item" v-if="index<2" v-for="(item,index) in killList" :key="index"
						@click="jump('/goods/detail?product_id='+item.product_id)">
						<image :src="toImgSize(item.product_image,200)" mode="aspectFill" />
						<view class="salePrice"><text>¥</text>{{item.product_unit_price}}</view>
						<view class="originalPrice"><text>¥</text>{{item.product_market_price}}</view>
					</view>
				</view>
			</view>
			<view class="rightBox" v-if="videoList.length>0&&videoListShow&&appShow==1">
				<view class="title"><text></text>在线直播
					<view class="gifBox">
						<view class="videoGif"></view>
					</view>
				</view>
				<view class="content">
					<view class="item" v-for="(item,index) in videoList" :key="index"
						v-if="baseUrl.indexOf('xunyou')!=-1">
						<image
							:src="toImgSize('https://www.xunyoutest.com/image.php/shop/data/upload/media/plantform/image/20200723/1595486313577558.png',200)"
							mode="aspectFill" @click="jump('/video/video')" v-if="index==0" />
						<image
							:src="toImgSize('https://www.xunyoutest.com/image.php/shop/data/upload/media/store/13/image/20200723/1595483935737914.jpg',200)"
							mode="aspectFill" @click="jump('/video/video')" v-if="index==1" />
					</view>
					<view class="item" v-for="(item,index) in videoList" :key="index"
						v-if="baseUrl.indexOf('xunyou')==-1">
						<image :src="toImgSize(item.cover,200)" mode="aspectFill" @click="jump('/video/video')" />
					</view>
				</view>
			</view>
		</view>
		<!-- #endif -->
		<!-- #ifdef MP-WEIXIN -->
		<view class="limitBox" v-if="killList.length>0">
			<view class="top">
				<view class="left">
					<text></text>
					<view>在线秒杀</view>
				</view>
				<view class="right" @click="jump('/activity/killIndex')">查看全部</view>
			</view>
			<view class="bottom">
				<view class="goods" v-for="(item,index) in killList" :key="index"
					@click="jump('/goods/detail?product_id='+item.product_id)">
					<image :src="toImgSize(item.product_image,200,200)" mode="aspectFill" />
					<view class="goodsName">{{item.product_name}}</view>
					<view class="price">
						<view class="salePrice"><text>¥</text>{{item.product_unit_price}}</view>
						<view class="originalPrice"><text>¥</text>{{item.product_market_price}}</view>
					</view>
				</view>
			</view>
		</view>
		<!-- #endif -->
		<view class="limitBox" v-if="limitList.length>0">
			<view class="top">
				<view class="left">
					<text></text>
					<view>限时折扣</view>
				</view>
				<view class="right" @click="jump('/activity/limitIndex')">查看全部</view>
			</view>
			<view class="bottom">
				<view class="goods" v-for="(item,index) in limitList" :key="index"
					@click="jump('/goods/detail?product_id='+item.product_id)">
					<image :src="toImgSize(item.product_image,200,200)" mode="aspectFill" />
					<view class="goodsName">{{item.product_name}}</view>
					<view class="price">
						<view class="salePrice"><text>¥</text>{{item.product_unit_price}}</view>
						<view class="originalPrice"><text>¥</text>{{item.product_market_price}}</view>
					</view>
				</view>
			</view>
		</view>
		<view class="limitBox" v-if="togetherList.length>0">
			<view class="top">
				<view class="left">
					<text></text>
					<view>拼团</view>
				</view>
				<view class="right" @click="jump('/together/together')">查看全部</view>
			</view>
			<view class="bottom">
				<view class="goods" v-for="(item,index) in togetherList" :key="index"
					@click="jump('/goods/detail?product_id='+item.product_id)">
					<image :src="toImgSize(item.product_image,200)" mode="aspectFill" />
					<view class="goodsName">{{item.product_name}}</view>
					<view class="price">
						<view class="salePrice"><text>¥</text>{{item.product_unit_price}}</view>
						<view class="originalPrice"><text>¥</text>{{item.product_market_price}}</view>
					</view>
				</view>
			</view>
		</view>

		<view class="cateBox" v-if="items.length>0">
			<!-- <view class="kong"></view> -->
			<xzw-tab v-model="type" :tabs="items" @change="changeItem" :scroll="isScroll" :lineScale="lineScale"
				bgColor="#f8f8f8" />
			<view class="goodsBox">
				<view class="goods" v-for="(item,index) in activeList" :key="index"
					@click="goGood(item.product_id,item.item_id)">
					<image :src="toImgSize(item.product_image,300)" mode="aspectFill" lazy-load />
					<view class="goodsName">{{item.product_name}}</view>
					<view class="price">
						<view class="salePrice"><text>¥</text>{{item.product_unit_price}}</view>
						<view class="originalPrice"><text>¥</text>{{item.product_market_price}}</view>
					</view>
				</view>
			</view>
		</view>
		<dz-voice ref="voice" @returnVoice="returnVoice" />
		<uni-popup type="center" ref="newPerson">
			<view class="newPerson">
				<view @click="goUrl(1)" v-if="popupType==1" class="newImg">
					<image :src="newImg" mode="aspectFit" />
				</view>
				<view @click="goUrl(2,indexRes.welcome.url)" v-if="popupType==2" class="newImg2">
					<image :src="indexRes.welcome.pic" mode="aspectFit" />
				</view>
				<view @click="$refs.newPerson.close()">
					<image src="/static/icon/close4.png" class="close" />
				</view>
			</view>
		</uni-popup>
		<!-- 红包弹窗 -->
		<!-- <uni-popup type="center" ref="redRain" class="radBox" :mask-click="false">
			<view class="endBox">
				<image src="/static/icon/redHint.png" mode="aspectFill" />
				<view class="hintMsg">
					<view class="hint">
						<text v-if="componNum == 0">很遗憾，这次没有红包</text>
						<text v-if="componNum > 0">恭喜你！获得红包</text>
						<view v-if="componNum > 0" class="bgimg">
							<view>￥<text>{{componNum}}</text></view>
							<text>满{{payCon}}可使用</text>
						</view>
					</view>
					<view class="btn" v-if="componNum == 0" @click="close()">我知道了</view>
					<view class="btn" v-if="componNum > 0" @click="goUrl(1)">去查看</view>
				</view>
			</view>
		</uni-popup> -->
		
		
		
		<!-- 加入购物车弹窗 -->
		<uni-popup ref="addPopup" class="addPopup" type="center"> 
			<!-- 二维码，海报展示 -->
			<view class="codeBox">
				<image :src="getStaticImgPath('/static/icon/qiyekefu.jpg')" :show-menu-by-longpress="true" mode="widthFix"></image>
			</view>
		</uni-popup>
		<!-- 拼团弹窗 -->
	
	</view>
</template>

<script>
	import { captureChannelFromOptions, bootstrapPropertyEntry, shouldSilentJump } from '@/common/propertyChannel.js'
	export default {
		data() {
			return {
				isPlay:false,
				mainColor: '',
				location: '全国',
				subsite_id: 0, //分站id
				channel_code:'',//渠道编码
				latitude: '',
				longitude: '',
				swiperList: [], //轮播图
				storeVideoList:[],//店铺视频
				currentVideo:'',
				currentVideoCover:'',
				videoIndex:0,
				type: 0,
				scrollTop: 0,
				killList: [], //秒杀
				videoList: [], //秒杀
				limitList: [], //限时
				togetherList: [], //拼团
				notice: [], //公告
				cateList: [], //底部分类
				activeList: [], //选中的分类
				indexRes: [], //首页数据
				indexArr: [], //首页数组
				group: 10,
				items: [],
				swiperShow: true,
				iconShow: 0,
				isScroll: false,
				cityShow: true,
				newImg: '',
				default_search_words: '',
				popupType: 1,
				number: 0,
				wap_site_logo: '',
				headerShow: true,
				videoListShow: false,
				lineScale: 0.4,
				iconList: [],
				serviceIconList: [],
				aa: '',
				iconArr: [{
						name: '店铺街',
						image: '/static/icon/index_dianpu2.png',
						data: '/store/list',
						type: 1
					},
					{
						name: '每日上新',
						image: '/static/icon/index_shangxin2.gif',
						data: '/activity/newIndex',
						type: 1
					},
					// #ifndef MP-WEIXIN
					{
						name: '在线直播',
						image: '/static/icon/index_zhibo2.png',
						data: '/video/video',
						type: 1
					},
					// #endif
					{
						name: '积分商城',
						image: '/static/icon/index_jifen2.png',
						data: '/point/point',
						type: 1
					},
					{
						name: '预售',
						image: '/static/icon/index_presale2.png',
						data: '/activity/presale',
						type: 1
					},
					{
						name: '优惠券',
						image: '/static/icon/index_coupon.png',
						data: '/property/couponCenter',
						type: 2
					},
					// #ifdef MP-WEIXIN
					{
						name: '砍价',
						image: '/static/icon/index_kanjia.png',
						data: '/bargain/index?status=1',
						type: 2
					},
					// #endif
					{
						name: '拼团',
						image: '/static/icon/index_pintuan2.png',
						data: '/together/together',
						type: 1
					},
					{
						name: '秒杀',
						image: '/static/icon/index_kill2.gif',
						data: '/activity/killIndex',
						type: 1
					},
					{
						name: '限时折扣',
						image: '/static/icon/index_zhekou2.png',
						data: '/activity/limitIndex',
						type: 1
					},
					{
						name: '热销排行',
						image: '/static/icon/index_rexiao2.gif',
						data: '/activity/hotIndex',
						type: 1
					}
				],
				componNum: 1, //获取金额
				payCon: 1, //多少可用
				itemsTab: ['全部'],
				current: 0
			}
		},
		methods: {
			// 红包弹窗展示
			// getRed() {
			// 	if (this.$state.hasLogin) {
			// 		setTimeout(() => {
			// 			this.$refs.redRain.open()
			// 		}, 200)
			// 	} else {
			// 		this.toast("分享有礼")
			// 	}

			// },
			// close() {
			// 	this.$refs.redRain.close()
			// },
			swiperChange(e) {
				this.videoIndex = e.target.current
				this.isPlay = false
			},
			playVideo() {
				this.isPlay = true
				this.$nextTick(()=>{
					this.$refs.video && this.$refs.video.play()
				})
			},
			handleVideoEnd() {
				this.isPlay = false
			},
			getTab() {
				this.$get('index.php?ctl=Category&met=indexCategoryList&typ=json').then(res => {
					if (res.status == 200) {
						var newCate = res.data.items
						for (var i in newCate) {
							this.itemsTab.push({category_name:newCate[i].category_name,jump_url:newCate[i].jump_url})
						}
					}
				})
			},
			// #ifdef MP-WEIXIN
			onShareAppMessage(res) {
				if (this.$state.hasLogin) {
					var path = '/pages/index/index?invite=' + this.$state.userInfo.user_id
				} else {
					var path = '/pages/index/index'
				}
				return {
					title: "连接世界，畅享购物",
					path: path,
					imageUrl: this.staticPath + '/static/icon/app_logo_share.png?' + Math.random()
				}
			},
			onShareTimeline(res) {
				if (this.$state.hasLogin) {
					var path = '/pages/index/index?invite=' + this.$state.userInfo.user_id
				} else {
					var path = '/pages/index/index'
				}
				return {
					title: "连接世界，畅享购物",
					path: path,
					imageUrl: this.staticPath + '/static/icon/app_logo_share.png?' + Math.random()
				}
			},
			// #endif
			goGood(product_id, item_id) {
				if (item_id) {
					this.jump('/goods/detail?item_id=' + item_id)
				} else {
					this.jump('/goods/detail?product_id=' + product_id)
				}
			},
			change(e, url) {
				this.current = e
				console.log(url)
				this.jump(url)
			},
			changeItem(e) {
				this.type = e
				this.activeList = this.cateList[e].data
			},
			goUrl(e, url) {
				this.$refs.newPerson.close()
				if (e == 1) {
					this.jump('/property/coupon')
				} else {
					this.goIcon(url)
				}
			},
			goServiceIcon(item) {
				var q = item && item.id ? ('?category_id=' + item.id) : ''
				this.jump('/service/list' + q)
			},
			loadServiceIcons() {
				var TOP_EMOJI = ['🧰', '🧺', '🪣', '🏠', '🪠', '❄️', '🔌', '🧹']
				var NAME_EMOJI = [
					[/空调/, '❄️'], [/洗衣/, '🫧'], [/冰箱/, '🧊'], [/热水/, '🚿'], [/油烟/, '🍳'],
					[/燃气|灶/, '🔥'], [/电视/, '📺'], [/保洁|清洁|清洗/, '🧹'], [/疏通|马桶/, '🚽'],
					[/打孔/, '🛠️'], [/安装/, '🧰'], [/维修/, '🔧'], [/防水|补漏/, '🛡️'], [/门/, '🚪']
				]
				var isUrl = function(s) {
					return !!(s && (/^https?:\/\//.test(s) || String(s).indexOf('/') === 0))
				}
				var mapOne = function(c, idx) {
					var emoji = TOP_EMOJI[idx % TOP_EMOJI.length]
					var name = (c && c.name) || ''
					for (var i = 0; i < NAME_EMOJI.length; i++) {
						if (NAME_EMOJI[i][0].test(name)) {
							emoji = NAME_EMOJI[i][1]
							break
						}
					}
					return {
						id: c.id,
						name: name,
						image: (c.icon && isUrl(c.icon)) ? c.icon : '',
						emoji: emoji
					}
				}
				this.$get('index.php?ctl=Service_Catalog&met=categories&typ=json', {})
					.then((res) => {
						var tree = (res && res.data && res.data.tree) || []
						var tops = tree
						if (!tops.length) {
							var flat = (res && res.data && res.data.items) || []
							tops = flat.filter(function(c) {
								return !c.parent_id || Number(c.parent_id) === 0
							})
						}
						var mapped = tops.slice(0, 5).map(mapOne)
						if (!mapped.length) {
							this.serviceIconList = [{ id: 0, name: '到家服务', image: '', emoji: '🧰' }]
						} else {
							this.serviceIconList = mapped
						}
					})
					.catch(() => {
						this.serviceIconList = [{ id: 0, name: '到家服务', image: '', emoji: '🧰' }]
					})
			},
			getList() {
				var that = this
				this.getNotice()
				this.getIndex(1)
				this.loadServiceIcons()
				
				/* uni.getStorage({
					key: that.$md5("indexRes" + that.subsite_id),
					success: function(res) {
						if (new Date().getTime() > res.data.endTime) {
							uni.removeStorage({
								key: that.$md5("indexRes"),
							})
							that.getIndex(1)
						} else {
							that.indexRes = res.data.value
							that.getInfo()
							that.getIndex(2)
						}
					},
					fail: function(res) {
						that.getIndex(1)
					}
				}) */
			},
			getIndex(e) {
				return this.$get('index.php?ctl=Index&met=mobile2&typ=json', {
					subsite_id: this.subsite_id,
					channel_code:this.channel_code
				}).then(res => {
					this.indexRes = res.data.pages.items
					uni.setStorage({
						key: this.$md5("indexRes" + this.subsite_id),
						data: {
							value: this.indexRes,
							endTime: (new Date()).getTime() + this.cacheTime
						}
					})
					if (e == 1) {
						this.getInfo()
					}
				})
			},
			getInfo() {
				var that = this
				for (var i in this.indexRes) {
					if (this.indexRes[i].title == '在线秒杀') {
						this.killList = this.indexRes[i].data.splice(0, 2)
					}
					if (this.indexRes[i].title == '在线直播') {
						this.videoList = this.indexRes[i].data
						setTimeout(() => {
							this.videoListShow = true
						}, 200)
					}
					if (this.indexRes[i].title == '限时折扣') {
						this.limitList = this.indexRes[i].data.splice(0, 3)
					}
					if (this.indexRes[i].title == '拼团活动') {
						this.togetherList = this.indexRes[i].data.splice(0, 3)
					}
					for (var j in this.indexRes[i]) {
						
						if (j == 'adv_list') {
							this.swiperList = this.indexRes[i][j].item
						}
						if (j == 'entrance') {
							if (this.indexRes[i][j].item.length == 0) {
								this.iconShow = 3
							} else {
								this.solveIcon(this.indexRes[i][j].item)
							}
						}
						if (j == 'home1' || j == 'home2' || j == 'home3' || j == 'home4' || j == 'swipe_list') {
							this.indexRes[i].block = j
							this.indexArr.push(this.indexRes[i])
						}
					}
				}
				if (this.iconShow == 0) {
					this.solveIcon(this.iconArr)
				}
				if (this.indexRes.welcome) {
					if (this.indexRes.welcome.pic !== '' & this.indexRes.welcome.pic !== false) {
						uni.getStorage({
							key: that.$md5("indexPopup"),
							success: function(res) {
								if (new Date().getTime() > res.data.endTime) {
									uni.setStorage({
										key: that.$md5("indexPopup"),
										data: {
											value: 'indexPopup',
											endTime: (new Date()).getTime() + 1000 * 60 * 60 * 24
										}
									})
									that.popupType = 2
									setTimeout(() => {
										that.$refs.newPerson.open()
									}, 1500)
								}
							},
							fail: function(res) {
								uni.setStorage({
									key: that.$md5("indexPopup"),
									data: {
										value: 'indexPopup',
										endTime: (new Date()).getTime() + 1000 * 60 * 60 * 24
									}
								})
								that.popupType = 2
								setTimeout(() => {
									that.$refs.newPerson.open()
								}, 1500)
							}
						})
					}
				}
				if (this.indexRes.wap_title) {
					// #ifndef APP-PLUS
					uni.setNavigationBarTitle({
						title: this.indexRes.wap_title
					});
					// #endif
				}
				this.cateList = this.indexRes['all']
				if (this.cateList.length > 0) {
					this.activeList = this.cateList[0].data
				}
				var length = 0
				for (var i in this.cateList) {
					this.items.push(this.cateList[i].title)
					length += this.cateList[i].title.toString().length
				}
				if (length > 18) {
					this.isScroll = true
				}
				if (length < 10) {
					this.lineScale = 0.2
				}
				if (this.swiperList.length == 0) {
					this.swiperShow = false
				}
				
				this.storeVideoList = this.indexRes['store_video_list']
				if (this.storeVideoList.length == 0) {
					this.storeVideoListShow = false
				}else{
					this.videoIndex = 0;
					this.currentVideo = this.storeVideoList[0].store_video
					this.currentVideoCover = this.storeVideoList[0].store_video_cover
				}
				
			},
			solveIcon(arr) {
				this.iconList = []
				if (arr.length % 8 == 0) {
					this.group = 10
				} else {
					this.group = 10
				}
				if (arr.length > this.group) {
					for (var i = 0; i < arr.length; i += this.group) {
						this.iconList.push(arr.slice(i, i + this.group))
					}
					this.iconShow = 2
				} else {
					this.iconList = arr
					this.iconShow = 1
				}
			},
			
			getMessageNum() {
				this.$get('account.php?mdu=sns&ctl=User_Message&met=getMsgCount&typ=json')
					.then(res => {
						this.number = res.data.num > 99 ? 99 : res.data.num
					})
			},
			getNotice() {
				var that = this
				uni.getStorage({
					key: "notice",
					success: function(res) {
						that.notice = res.data
						that.getNoticeList()
					},
					fail: function(res) {
						that.getNoticeList()
					}
				})
			},
			getNoticeList() {
				this.$get('index.php?mdu=cms&ctl=Article&met=lists&typ=json', {
					rows: 8
				}).then(res => {
					var notice = res.data.items
					if (notice.length > 0) {
						for (var i in notice) {
							notice[i].notice_id = notice[i].article_id
							notice[i].notice_name = notice[i].article_title
						}
						this.notice = notice
					}
					uni.setStorage({
						key: "notice",
						data: this.notice
					})
				})
			},
			getCity() {
				this.$get('index.php?ctl=Subsite&met=enable&typ=json',{channel_code:this.channel_code})
					.then(res => {
						this.cityShow = res.data.subsite_enable == 1 ? true : false
						if (res.data.wap_site_logo && res.data.wap_site_logo !== '') {
							this.wap_site_logo = res.data.wap_site_logo
						}
						this.headerShow = true
					})
			},
			getNew() {
				this.$get('index.php?ctl=Index&met=message&typ=json')
					.then(res => {
						if (res.data.status !== 250) {
							this.popupType = 1
							this.$refs.newPerson.open()
						}
						uni.removeStorage({
							key: this.$md5('newPerson'),
						})
					})
			},
			getWords() {
				var that = this
				uni.getStorage({
					key: that.$md5("suggest_search_words"),
					success: function(res) {
						that.default_search_words = res.data.default_search_label.toString()
					},
					fail: function(res) {
						that.$get('index.php?ctl=Index&met=getSearchInfo&typ=json')
							.then(res => {
								var suggest_search_words = res.data.suggest_search_words
								that.default_search_words = res.data.suggest_search_words
									.default_search_label.toString()
								uni.setStorage({
									key: that.$md5("suggest_search_words"),
									data: suggest_search_words
								})
							})
					}
				})
			},
			getCar() {
				var index = this.carIndex
				if (this.$state.hasLogin) {
					this.$get('index.php?ctl=User_Account&met=getCartNum&typ=json')
						.then(res => {
							if (res.data.cart_count > 0) {
								var text = res.data.cart_count + ''
								uni.setTabBarBadge({
									index: index,
									text: text
								})
							} else {
								uni.removeTabBarBadge({
									index: index
								})
							}
						})
				} else {
					uni.removeTabBarBadge({
						index: index
					})
				}
			}
		},
		onPageScroll(e) {
			this.scrollTop = e.scrollTop
		},
		onShow() {
			uni.showTabBar()
			if (this.$state.hasLogin) {
				this.getMessageNum()
			}
			this.getCar()
			this.current = 0
		},
		onPullDownRefresh() {
		  this.loadServiceIcons()
		  this.getIndex(1).then(res => {
				
		    }).catch(err => {
		      
		    }).finally(() => {
		      uni.stopPullDownRefresh();
		    });
		},
		onLoad(e) {
			var that = this
			this.mainColor = this.$mainColor
			// 物业渠道：支持 query.channel_code 与小程序码 scene=c_{code}；入口 A 带 mobile 则静默登录+bind
			try {
				const code = captureChannelFromOptions(e || {})
				if (code) {
					this.channel_code = code
				}
				// 安全猫五参包走旧第三方登录；勿与物业静默入口并行
				var isAqmaoPack = !!(e && e.channel_code && e.mobile && e.points && e.sign && e.timestamp)
				if (!isAqmaoPack && shouldSilentJump()) {
					var thatVue = this
					bootstrapPropertyEntry(
						function(url, data) {
							return thatVue.$post(url, data || {})
						},
						function(user) {
							if (user) thatVue.$login(user)
						},
						!!(thatVue.$state && thatVue.$state.hasLogin),
						function(msg) {
							if (msg) thatVue.toast ? thatVue.toast(msg) : uni.showToast({ title: String(msg).slice(0, 40), icon: 'none' })
						}
					)
				}
			} catch (err) {}
			// #ifndef APP-PLUS
			/* setTimeout(() => {
				if (this.systemInfo.name) {
					uni.setNavigationBarTitle({
						title: this.systemInfo.name
					})
				}
			}, 1000) */
			// #endif
			if (e.invite > 0) {
				if (!this.$state.hasLogin) {
					uni.setStorage({
						key: "invite",
						data: e.invite,
						success: () => {
							this.jump('/index/login');
						}
					})
				}
			}
			if (e.channel_code) {
				this.channel_code = e.channel_code
				uni.setStorage({
					key: "channel_code",
					data: e.channel_code
				})
			}
			if (e.share) {
				if (!this.$state.hasLogin) {
					uni.setStorage({
						key: "share",
						data: e.share
					})
				}
			}
			uni.getStorage({
				key: that.$md5('newPerson'),
				success: function(res) {
					that.newImg = that.staticPath + '/static/icon/new.png'
					that.getNew()
				}
			})
			
			uni.getStorage({
				key: 'channel_code',
				success: function(res) {
					that.channel_code = res.data
					that.getList()
				},
				fail: function(res) {
					that.getList()
				}
			})
			
			/* uni.getStorage({
				key: 'selectCity',
				success: function(res) {
					that.subsite_id = res.data.subsite_id
					that.location = res.data.subsite_name.slice(0, 3)
					that.getList()
				},
				fail: function(res) {
					that.getList()
				}
			}) */
			
			if(e.channel_code && e.mobile && e.points && e.sign && e.timestamp){
				console.log('收到参数了哦');
				const channel_code = e.channel_code
				const mobile = e.mobile
				const points = e.points
				const sign = e.sign
				const timestamp = e.timestamp
				let data = {}
				data.channel_code   = channel_code;
				data.mobile 		= mobile;
				data.points         = points;
				data.sign           = sign;
				data.timestamp      = timestamp;
				
				this.$post('account.php?ctl=Login&met=thirdMobileLoginOrRegister&typ=json',data)
				.then(res => {
					if (res.status == 200) {
						var user=res.data
						this.$post('account.php?ctl=Connect_Weixin&met=getOpendidByCode&typ=json&flag=app',{
							code:this.code
						}).then(success => {
							this.$login(user)
						})
					}
				})
				
			}
			
			this.getCity()
			this.getWords()
			this.getTab()
			// this.getRed()
			// #ifdef H5			
			this.wechatShare()
			// #endif
		}
	}
</script>
<style lang="scss">
	page {
		// background-color: #fff;
	}

	.container {
		padding: 0 0 20upx 0;

		.topBox {
			height: 420upx;
			position: relative;

			.swiperBox {
				height: 420upx;

				.swiperCont {
					height: 420upx;
					width: 100%;
					background-size: 100% 100%;
				}
			}

			.topTab {
				position: absolute;
				top: 80upx;
				z-index: 99;
				height: 64upx;
				width: 720upx;
				display: flex;
				display: -webkit-box;
				overflow-x: scroll;
				box-sizing: border-box;
				padding: 0 20upx;

				// view {
				// 	width: 680upx;
				// 	display: flex;
				// 	display: -webkit-box; 
				// 	overflow-x: scroll;
				// 	padding: 0 120upx 0 0;
				// 	box-sizing: border-box;
				view {
					margin: 0 20upx;
					font-size: 24upx;
					color: #fff;
					display: flex;
					flex-direction: column;
					align-items: center;
				}

				// image{
				// 	width: 37upx;
				// 	height: 13upx;
				// 	margin: 5upx 0 0;
				// }
				.line {
					width: 50upx;
					height: 4upx;
					background-color: #fff;
					margin: 8upx 0 0;
				}

				.active {
					font-weight: 550;
				}

				// }

				// .right {
				// 	flex: 1;
				// 	position: absolute;
				// 	right: 0;
				// 	z-index: 100;
				// 	display: flex;
				// 	justify-content: center;
				// 	align-items: center;
				// 	width: 120upx;
				// 	color: #fff;
				// 	font-size: 24upx;
				// }
			}

			.header {
				position: absolute;
				z-index: 100;
				width: 100%;
				top: 0;
				height: 80upx;
				padding: 0 20upx;
				box-sizing: border-box;
				display: flex;
				align-items: center;
				justify-content: space-between;

				.left {
					height: 30upx;
					color: #fff;
					font-size: 24upx;
					display: flex;
					line-height: 32upx;
					display: flex;
					vertical-align: middle;

					image {
						width: 30upx;
						height: 30upx;
						margin: 3upx 0 0 0;
					}

					text {
						margin: 0 4upx 0 4upx;
					}

					.uni-icons {
						height: 32upx;
						margin: 2upx 0 0 3upx;
					}
				}

				.leftLogo {
					height: 50upx;
					width: 100upx;
					margin: 0 10upx 0 0;

					image {
						margin: auto;
						width: 100upx;
						height: 50upx;
					}
				}

				.center {
					margin: 0 20upx 0 0;
					position: relative;
					flex: 1;

					image {
						width: 32upx;
						height: 32upx;
						position: absolute;
						left: 24upx;
						top: 50%;
						transform: translate(0, -50%);
					}

					input {
						height: 52upx;
						background-color: #fff;
						border-radius: 34upx;
						padding: 0 0 0 60upx;
						font-size: 24upx;
						color: #999;
					}

					.voiceIcon {
						position: absolute;
						right: 24upx;
						top: 20%;
					}
				}

				.shopEntry {
					display: flex;
					flex-direction: column;
					align-items: center;
					margin: 0 18upx 0 0;
					color: #fff;
					font-size: 22upx;
					line-height: 26upx;
				}

				.center2 {
					/* 家乡模块：顶部加了家乡入口，搜索框改为自适应宽度 */
					width: auto;
					min-width: 0;
				}

				.center3 {
					width: auto;
					min-width: 0;
				}

				.right {
					height: 40upx;
					position: relative;

					.message {
						width: 40upx;
						height: 40upx;
					}

					text {
						position: absolute;
						text-align: center;
						line-height: 30upx;
						border-radius: 50%;
						height: 30upx;
						padding: 0 4upx;
						font-size: 16upx;
						background: #fff;
						color: $mainColor;
						top: -15upx;
						right: -16upx;
					}

					.num {
						width: 30upx;
						padding: 0;
					}
				}
			}

			.after {
				/* #ifndef MP-WEIXIN */
				max-width: 750upx;
				position: fixed;
				max-width: 750upx;
				top: var(--status-bar-height);
				background-color: $mainColor;
				/* #endif */
				animation: change 0.6s;

				@keyframes change {
					0% {
						opacity: 0;
					}

					100% {
						opacity: 1;
					}
				}
			}
		}

		.topBox2 {
			height: 92upx;

			.header {
				background-color: $mainColor;
			}
		}

		.iconBox {
			display: flex;
			flex-wrap: wrap;
			/* padding:10upx 0 20upx; */
			font-family: "Microsoft YaHei";
			gap:0;
			/* margin-bottom: 10upx; */
			
			.icon {
				display:flex;
				align-items: center;
				flex-direction: column;
				width: 20%;
				text-align: center;
				font-size: 26upx;
				box-sizing: border-box;
				font-weight: bold;
				font-family: "Microsoft YaHei";
				color: #484848;
				padding:14upx 0 0 0;

				image {
					display: block;
					height: 120upx;
					width: 120upx;
					border-radius: 50%;
					background-color:#EDF7F4;
				}

				.svc-emoji {
					display: flex;
					align-items: center;
					justify-content: center;
					height: 120upx;
					width: 120upx;
					border-radius: 50%;
					background-color: #EDF7F4;
					font-size: 52upx;
					line-height: 1;
				}
			}
		}

		.serviceIconRow {
			padding-bottom: 16upx;
		}

		.iconBoxOut {
			padding-bottom: 16upx;
			height:380upx;
			
			::v-deep .uni-swiper-dot {
				width: 12upx;
				height: 10upx;
				transition: width 0.2s;
				margin: 0 6upx;
				border-radius: 4upx;
			}

			::v-deep .uni-swiper-dot-active {
				width: 26upx;
				height: 10upx;
				transition: width 0.2s;
			}

			::v-deep .uni-swiper-dots-horizontal {
				bottom: 0
			}
		}

		.tipBox {
			font-size: 24upx;
			height: 64upx;
			margin: 0 20upx 20upx;
			background-color: #fff;
			display: flex;
			align-items: center;
			justify-content: space-between;
			border-radius: 10upx;

			.left {
				display: flex;
				align-items: center;
				justify-content: center;
				width: 100upx;
				height: 38upx;
				background: linear-gradient(270deg, $lightColor 0%, $mainColor 100%);
				border-radius: 19px;
				color: #fff;
				margin: 0 18upx;
			}

			.noticeSwiper {
				flex: 1;
				height: 38upx;
				line-height: 38upx;
				display: flex;
				align-items: center;
			}

			.right {
				display: flex;
				align-items: center;
				justify-content: center;
				height: 38upx;
				margin: 0 10upx 0 10upx;
				font-size: 24upx;
			}
		}

		.lunboBox {
		  box-sizing:border-box;
		  height: 400upx;
		  position: relative;
		  overflow: hidden;
		  margin: 20upx 20upx;
		  /* 新增外层圆角 */
		  border-radius: 12upx;
		
		  .video-box, .swiper-box {
		    position: absolute;
		    top: 0;
		    left: 0;
		    width: 100%;
		    height: 100%;
		    /* 继承外层圆角，防止内部内容直角溢出 */
		    border-radius: inherit;
		  }
		
		  .swiperOut {
		    width: 100%;
		    height: 100%;
		
		    .swiperIn {
		      width: 100%;
		      height: 100%;
		      background-repeat: no-repeat;
		      background-size: cover;
		      background-position: center;
		
		      .playButton {
		        width: 80upx;
		        height: 80upx;
		        position: absolute;
		        top: 50%;
		        left: 50%;
		        transform: translate(-50%, -50%);
		        /* 播放按钮圆形，不需要可删除此行 */
		        border-radius: 50%;
		      }
		    }
		  }
		}


		.swiperBlock {
			margin: 0 20upx 20upx;

			image {
				border-radius: 10upx;
				height: 288upx;
				width: 100%;
			}
		}

		.block1 {
			margin: 0 20upx 20upx;

			.title {
				display: flex;
				align-items: center;
				font-size: 30upx;
				font-weight: bold;
				margin: 0 0 20upx;

				text {
					height: 30upx;
					width: 8upx;
					border-radius: 10upx;
					background-color: $mainColor;
					margin: 0 15upx 0 0;
				}
			}

			image {
				width: 100%;
				height: 288upx;
				border-radius: 10upx;
			}
		}

		.block2 {
			margin: 0 20upx 20upx;

			.title {
				display: flex;
				align-items: center;
				font-size: 30upx;
				font-weight: bold;

				text {
					height: 30upx;
					width: 8upx;
					border-radius: 10upx;
					background-color: $mainColor;
					margin: 0 15upx 0 0;
				}
			}

			.img {
				margin: 20upx 0 0 0;
				display: flex;
				justify-content: space-between;

				.left {
					height: 320upx;
					width: 350upx;

					image {
						width: 350upx;
						height: 320upx;
						border-radius: 10upx;
					}
				}

				.right {
					height: 320upx;
					display: flex;
					flex-direction: column;
					justify-content: space-between;
					width: 350upx;

					image {
						display: block;
						width: 350upx;
						height: 157upx;
						border-radius: 10upx;
					}
				}
			}
		}

		.block3 {
			margin: 0 20upx 20upx;

			.title {
				display: flex;
				align-items: center;
				font-size: 30upx;
				font-weight: bold;

				text {
					height: 30upx;
					width: 8upx;
					border-radius: 10upx;
					background-color: $mainColor;
					margin: 0 15upx 0 0;
				}
			}

			.img {
				display: flex;
				flex-wrap: wrap;
				justify-content: space-between;

				image {
					margin: 20upx 0 0 0;
					width: 350upx;
					height: 157upx;
					border-radius: 10upx;
				}
			}
		}

		.killBox {
			display: flex;
			margin: 0 20upx 20upx;

			.leftBox {
				width: 50%;

				.title {
					font-size: 32upx;
					font-weight: bold;
					margin: 10upx 0 10upx 10upx;
					display: flex;
					align-items: center;
					height: 60upx;

					text {
						display: inline-block;
						height: 30upx;
						width: 8upx;
						border-radius: 10upx;
						background-color: $mainColor;
						margin: 0 15upx 0 0;
					}
				}

				.content {
					display: flex;

					.item {
						border-radius: 10upx;
						margin: 0 0 0 10upx;
						background-color: #fcf0f0;
						width: 160upx;
						height: 250upx;
						text-align: center;

						image {
							margin: 10upx 0 0 0;
							width: 140upx;
							height: 140upx;
						}

						.salePrice {
							font-size: 32upx;
							color: $redColor;
							font-weight: bold;

							text {
								font-size: 20upx;
							}
						}

						.originalPrice {
							font-size: 24upx;
							color: #999;
							text-decoration: line-through;
						}
					}
				}
			}

			.rightBox {
				width: 50%;

				.title {
					font-size: 32upx;
					font-weight: bold;
					margin: 10upx 0 10upx 10upx;
					display: flex;
					align-items: center;
					height: 60upx;

					text {
						display: inline-block;
						height: 30upx;
						width: 8upx;
						border-radius: 10upx;
						background-color: $mainColor;
						margin: 0 15upx 0 0;
					}

					.gifBox {
						width: 50upx;
						height: 50upx;
						display: flex;
						align-items: center;
						justify-content: center;

						.videoGif {
							width: 10%;
							height: 50%;
							position: relative;
							color: $mainColor;
							background-color: $mainColor;
							transform-origin: bottom;
							animation: videoGif 0.6s 0.2s infinite ease-in-out;
						}

						.videoGif::after {
							right: 200%;
							animation: videoGif 0.6s 0.4s infinite ease-in-out;
						}

						.videoGif::before {
							left: 200%;
							animation: videoGif 0.6s 0s infinite ease-in-out;
						}

						.videoGif::after,
						.videoGif::before {
							width: 100%;
							height: 100%;
							content: '';
							position: absolute;
							bottom: 0;
							background-color: $mainColor;
							transform-origin: bottom;
						}

						@keyframes videoGif {

							0%,
							100% {
								transform: scaleY(1);
							}

							50% {
								transform: scaleY(0.6);
							}
						}
					}
				}

				.content {
					display: flex;
					height: 250upx;

					.item {
						padding: 0upx 0 0 10upx;

						image {
							border-radius: 10upx;
							width: 160upx;
							height: 250upx;
						}
					}
				}
			}
		}

		.limitBox {
			margin: 0 20upx 20upx;
			border-radius: 10upx;

			.top {
				padding: 10upx 20upx 10upx 0;
				display: flex;
				align-items: center;
				justify-content: space-between;

				.left {
					font-size: 32upx;
					font-weight: bold;
					display: flex;
					align-items: center;

					text {
						display: inline-block;
						height: 30upx;
						width: 8upx;
						border-radius: 10upx;
						background-color: $mainColor;
						margin: 0 15upx 0 0;
					}
				}

				.right {
					font-size: 24upx;
					color: #999;
				}
			}

			.bottom {
				display: flex;

				.goods {
					margin: 0 12upx 0 0;
					text-align: center;
					// border: 1upx solid #f2f2f2;
					box-sizing: border-box;
					border-radius: 10upx;
					width: 230upx;
					background-color: #fff;

					image {
						height: 226upx;
						width: 226upx;
						border-radius: 10upx;
					}

					.goodsName {
						margin: 0 16upx;
						font-size: 24upx;
						text-align: left;
						overflow: hidden;
						display: -webkit-box;
						-webkit-line-clamp: 2;
						-webkit-box-orient: vertical;
					}

					.price {
						padding: 5upx 16upx 15upx 16upx;
						color: $redColor;
						font-size: 24upx;
						display: flex;
						align-items: center;
						justify-content: space-between;

						text {
							font-family: none;
						}

						.salePrice {
							font-weight: bold;
						}

						.originalPrice {
							color: #999999;
							font-size: 20upx;
							text-decoration: line-through;
						}

						.number {
							color: #999999;
							font-size: 18upx;
						}
					}
				}
			}
		}

		.cateBox {
			margin-top: -20upx;

			.kong {
				height: 20upx;
				background-color: #F8F8F8;
			}

			.tabLine {
				padding: 0 0 10upx 0;
				position: sticky;
				position: -webkit-sticky;
				z-index: 100;
				/* #ifdef MP-WEIXIN */
				top: 0;
				/* #endif */
				/* #ifndef MP-WEIXIN */
				top: calc(var(--status-bar-height) + 80upx);
				/* #endif */
			}

			.goodsBox {
				padding: 0 20upx;
				display: flex;
				flex-wrap: wrap;
				justify-content: space-between;

				.goods {
					// border: 1upx solid #f2f2f2;
					background-color: #fff;
					box-sizing: border-box;
					width: 346upx;
					margin: 0 0 22upx 0;
					border-radius: 16upx;
					overflow: hidden;

					image {
						width: 343upx;
						height: 343upx;
						border-radius: 16upx;
					}

					.goodsName {
						margin: 0 16upx;
						font-size: 26upx;
						overflow: hidden;
						text-overflow: hidden;
						display: -webkit-box;
						-webkit-line-clamp: 2;
						-webkit-box-orient: vertical;
					}

					.price {
						padding: 0 16upx 10upx 16upx;
						color: $redColor;
						font-size: 30upx;
						display: flex;
						align-items: center;
						justify-content: space-between;

						.salePrice {
							font-weight: bold;
						}

						.originalPrice {
							color: #999999;
							font-size: 22upx;
							text-decoration: line-through;
						}
					}
				}
			}
		}

		.newPerson {
			text-align: center;

			.newImg {
				margin: -50upx 0 0 0;
				width: 650upx;
			}

			.newImg2 {
				width: 600upx;

				image {
					width: 600upx;
				}
			}

			.close {
				width: 60upx;
				height: 60upx;
			}
		}

		// 红包

		.radBox {
			z-index: 999;

			.redBox {
				display: flex;
				flex-direction: column;

				image {
					width: 692upx;
					height: 744upx;
				}

				.img {
					display: flex;
					justify-content: flex-end;

					image {
						width: 56upx;
						height: 56upx;
						margin-right: 10upx;
					}
				}

				text-align: center;
				margin: auto;
			}

			.endBox {
				position: relative;
				width: 576upx;
				height: 792upx;

				image {
					width: 100%;
					height: 100%;
					position: absolute;
				}

				.hintMsg {
					position: absolute;
					top: 45%;
					width: 576upx;
					display: flex;
					flex-direction: column;
					align-items: center;

					.hint {
						height: 280upx;
						display: flex;
						flex-direction: column;
						justify-content: center;
						align-items: center;

						text:first-child {
							font-size: 31upx;
							font-weight: 400;
							color: #FFFFFF;

						}

						.bgimg {
							width: 348upx;
							height: 134upx;
							background: url(../../static/icon/getRed.png) no-repeat;
							background-size: 100% 100%;
							margin-top: 32upx;
							display: flex;
							flex-direction: column;
							justify-content: center;

							padding-left: 22upx;
							box-sizing: border-box;

							text {
								font-size: 24upx;
								color: #F63245;
								font-weight: 550;
							}

							view {
								font-size: 38upx;
								line-height: 56upx;
								color: #F63245;

								text {
									font-size: 78upx;
									line-height: 56upx;
									color: #F63245;
									font-size: 400;
								}
							}
						}
					}

					.btn {
						margin-top: 10upx;
						font-size: 39upx;
						font-weight: 550;
						color: #CB0101;
						line-height: 58upx;
					}



				}
			}
		}
	}
	.addPopup {
		background-color: #fff;
		border-radius: 20upx 20upx 0 0;
		height: 500upx;
		padding: 36upx 24upx 12upx;
		box-sizing: border-box;
		width: 600upx;
		margin: 0 auto;
		z-index:999;
		
		.codeBox{
			position: relative;
			border-radius: 16upx;
			overflow: hidden;
			display: flex;
			justify-content: center;
			image{
				    width: 600upx;
					height: 400upx;
				    min-height: 400upx;
			}
		}
	}
	
	
	.floating-button {
	  /* 固定定位 */
	  position: fixed;
	  z-index:999;
	  bottom: 200upx;
	  /* 距离右侧 50px */
	  right: 40upx;
	  /* 设置按钮宽度和高度，约 40 像素 */
	  width: 60upx;
	  height: 60upx;
	  /* 设置圆形按钮，通过 border-radius 实现 */
	  border-radius: 50%;
	  /* 设置背景图片，需要替换为实际图片路径 */
	  background-image: url('@/static/icon/kefu.png'); 
	  background-size: 80%;
	  background-repeat: no-repeat;
	  //background-size: cover;
	  background-position: center;
	  background-color:#fff;
	  padding:8upx;
	}
	.hxEntry {
		display: flex;
		align-items: center;
		margin: 20upx 24upx 0;
		padding: 24upx 28upx;
		border-radius: 20upx;
		background: linear-gradient(100deg, #E9F5EC 0%, #F6FBF7 100%);
		box-shadow: 0 4upx 16upx rgba(46, 163, 83, .10);
	}

	.hxEntryIcon {
		width: 84upx;
		height: 84upx;
		padding: 14upx;
		box-sizing: border-box;
		border-radius: 50%;
		background: $mainColor;
		flex-shrink: 0;
		margin-right: 20upx;
	}

	.hxEntryText {
		flex: 1;
		min-width: 0;
	}

	.hxEntryTitle {
		font-size: 32upx;
		font-weight: bold;
		color: #1F3A27;
	}

	.hxEntryDesc {
		margin-top: 6upx;
		font-size: 24upx;
		color: #6B7A6F;
		white-space: nowrap;
		overflow: hidden;
		text-overflow: ellipsis;
	}

	.hxEntryGo {
		flex-shrink: 0;
		margin-left: 16upx;
		padding: 10upx 28upx;
		border-radius: 32upx;
		background: $mainColor;
		color: #fff;
		font-size: 26upx;
	}
</style>
