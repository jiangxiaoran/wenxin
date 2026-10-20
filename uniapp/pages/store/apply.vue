<template>
	<view class="container">
		<!-- #ifndef MP-WEIXIN -->
		<uni-nav-bar title="商家入驻" v-if="type==1&document==0" backgroundColor="transparent"/>
		<uni-nav-bar title="入驻协议" v-if="type==2&document==0" :default="false" @clickLeft="type=1"/>
		<uni-nav-bar title="填写资料" v-if="type==3&document==0" :default="false" @clickLeft="type=2"/>
		<uni-nav-bar title="申请状态" v-if="type==4&document==0" :default="false" @clickLeft="reLaunch('/user/user')"/>
		<uni-nav-bar :title="title" v-if="type==1&document>0" :default="false" @clickLeft="document=0"/>
		<!-- #endif -->
		<view class="article" v-if="document>0">
			<view class="helpContent" v-html="joinin_investment_direction" v-if="document==1"></view>
			<view class="helpContent" v-html="joinin_standard" v-if="document==2"></view>
			<view class="helpContent" v-html="joinin_condition" v-if="document==3"></view>
			<view class="helpContent" v-html="joinin_cooperation_details" v-if="document==4"></view>
			<view class="helpContent" v-html="joinin_expenses_details" v-if="document==5"></view>
		</view>
		<view class="background" v-if="type==1&!document">
			<xzw-imgcache :src="background9" class="background"/>
		</view>
		<view :class="type>1?'select':'select select2'" v-if="!document&show">
			<!-- 进度条 -->
			<view class="progressBox">
				<view class="progress">
					<view class="circle"><view></view></view>
					<view class="text">选择类型</view>
				</view>
				<view :class="type>1?'line':'line before'"></view>
				<view :class="type>1?'progress':'progress before'">
					<view class="circle"><view></view></view>
					<view class="text">入驻协议</view>
				</view>
				<view :class="type>2?'line':'line before'"></view>
				<view :class="type>2?'progress':'progress before'">
					<view class="circle"><view></view></view>
					<view class="text">填写信息</view>
				</view>
				<view :class="type>3?'line':'line before'"></view>
				<view :class="type>3?'progress':'progress before'">
					<view class="circle"><view></view></view>
					<view class="text">等待审核</view>
				</view>
			</view>
			<!-- 第一步店铺类型 -->
			<view class="top" v-if="type==1">
				<view class="option">
					<image src="/static/icon/person2.png" @click="chooseStoreType(1)"/>
					<view class="text">普通商家</view>
				</view>
				<view class="option">
					<image src="/static/icon/company4.png" @click="chooseStoreType(2)"/>
					<view class="text">供应商</view>
				</view>
			</view>
			<view class="explainBox" v-if="type==1">
				<view @click="read('招商方向',1)">招商方向 <uni-icons type="arrowthinright" size="20"/></view>
				<view @click="read('入驻标准',2)">入驻标准 <uni-icons type="arrowthinright" size="20"/></view>
				<view @click="read('入驻资质',3)">入驻资质 <uni-icons type="arrowthinright" size="20"/></view>
				<view @click="read('合作细则',4)">合作细则 <uni-icons type="arrowthinright" size="20"/></view>
				<view @click="read('资费标准',5)">资费标准 <uni-icons type="arrowthinright" size="20"/></view>
			</view>
		</view>
		<!-- 第二步入驻协议 -->
		<view class="document" v-if="type==2&!document">
			<view v-html="open_store_description" class="helpContent"></view>
			<view class="agree">
				<image src="/static/icon/select_before.png" v-if="agree==0" @click="agree=1"/>
				<image src="/static/icon/select_after.png" v-if="agree==1" @click="agree=0"/>
				<view>我已阅读并同意以上协议</view>
			</view>
			<view class="button" @click="toWrite()">下一步，填写资料</view>
		</view>
		<!-- 第三步填写信息 -->
		<view class="company" v-if="type==3&!document">
			<view class="tipBox">信息提交过后无法修改, 请慎重填写!</view>
			<view class="title"><text></text><view>公司信息</view></view>
			<view class="form">
				<view class="content"><view><text>*</text>公司全称</view><input type="text" placeholder="公司全称" maxlength="20" v-model="company_name"></view>
				<view class="content" @click="$refs.selectAddress.show()"><view><text>*</text>公司所在地</view><input type="text" placeholder="公司所在地" v-model="location" disabled></view>
				<view class="content"><view><text>*</text>地址</view><input type="text" placeholder="请输入公司详细地址" maxlength="50" v-model="company_address"></view>
				<view class="content"><view><text></text>公司电话</view><input type="number" placeholder="请输入公司电话" maxlength="12" v-model="company_phone"></view>
				<view class="content"><view><text>*</text>联系人</view><input type="text" placeholder="联系人" maxlength="8" v-model="contacts_name"></view>
				<view class="content"><view><text>*</text>联系人手机</view><input type="text" placeholder="联系人手机" maxlength="11"  v-model="contacts_phone"></view>
				<view class="content"><view><text></text>联系人邮箱</view><input type="text" placeholder="联系人邮箱" maxlength="30" v-model="contacts_email"></view>
				<view class="content"><view><text></text>纳税人识别号</view><input type="text" placeholder="纳税人识别号" maxlength="20"  v-model="company_taxnum"></view>
				<view class="content"><view><text></text>发票抬头</view><input type="text" placeholder="发票抬头" maxlength="20" v-model="company_invoice"></view>
				<view class="last"><view><text>*</text>营业执照</view>
					<view class="photoBox" v-if="business_license_electronic===''">
						<view class="box" @click="upLoad()">
							<image src="/static/icon/photo.png"/>
						</view>
						<view class="tip">图片大小不超过1M</view>
					</view>
					<view class="picture" v-if="business_license_electronic!=''">
						<image src="/static/icon/close3.png" class="close" @click="business_license_electronic=''"/>
						<image :src="business_license_electronic" mode="aspectFill"  class="img" @click="previewImage()">
					</view>
				</view>
			</view>
			<view class="title"><text></text><view>店铺信息</view></view>
			<view class="form">
				<view class="content"><view><text>*</text>店铺名称</view><input type="text" placeholder="店铺名称" v-model="store_name" maxlength="20"></view>
				<view class="content" @click="openPopup(1)"><view><text>*</text>店铺等级</view><input type="text" placeholder="店铺等级" v-model="levelName" disabled></view>
				<view class="content" @click="openPopup(2)"><view><text>*</text>店铺分类</view><input type="text" placeholder="店铺分类" v-model="storeCateName" disabled></view>
				<view class="content" @click="openPopup(3)"><view><text>*</text>经营类目</view><input type="text" placeholder="经营类目" v-model="cateName" disabled></view>
			</view>
			<view class="button" @click="submit()">提交申请</view>
		</view>
		<!-- 第四步申请状态 -->
		<view class="finish" v-if="type==4&result.store_state_id==3210">
			<image src='/static/icon/company3.png'/>
			<view>您的申请未通过</view>
			<view v-if="result.store_check_results!==''">原因:{{result.store_check_results}}</view>
			<view @click="type=1" class="button">重新申请</view>
		</view>
		<view class="finish" v-if="type==4&result.store_state_id==3220">
			<image src='/static/icon/company2.png'/>
			<view>您的申请已提交</view>
			<view>请等待平台审核</view>
		</view>
		<view class="finish" v-if="type==4&result.store_state_id==3230">
			<image src='/static/icon/company3.png'/>
			<view>您的申请未通过</view>
			<view v-if="result.store_check_results!==''">原因:{{result.store_check_results}}</view>
			<view @click="type=1" class="button">重新申请</view>
		</view>
		<view class="finish" v-if="type==4&result.store_state_id==3240">
			<image src='/static/icon/company2.png'/>
			<view>审核通过</view>
		</view>
		
		<uni-popup ref="centerPopup" type="center">
			<view class="centerPopup">
				<view class="topClose"><image src="/static/icon/close3.png" @click="$refs.centerPopup.close()"/></view>
				<scroll-view scroll-y>
					<view class="inbox">
						<view v-for="(item,index) in storeLevel" :key="index" class="content" @click="chooseLevel(item.store_grade_id,item.store_grade_name)" v-if="openType==1">
							<view class="left">
								<image src="/static/icon/select_after.png" v-if="store_grade_id==item.store_grade_id"/>
								<image src="/static/icon/select_before.png" v-if="store_grade_id!==item.store_grade_id"/>
							</view>
							<view>{{item.store_grade_name}}(费用{{item.store_grade_fee}}元)</view>
						</view>
						<view v-for="(item,index) in storeCate" :key="index" class="content" @click="chooseStoreCate(item.store_category_id,item.store_category_name)" v-if="openType==2">
							<view class="left">
								<image src="/static/icon/select_after.png" v-if="store_category_id==item.store_category_id"/>
								<image src="/static/icon/select_before.png" v-if="store_category_id!==item.store_category_id"/>
							</view>
							<view>{{item.store_category_name}}</view>
						</view>
						<view v-for="(item,index) in goodCate" :key="index" class="content2"  v-if="openType==3">
							<view class="line" @click="chooseGoodCate(item.name,item.category_id,item.nodes,1)">
								<view class="left">
									<image src="/static/icon/select_after.png" v-if="!item.nodes&product_category_ids.indexOf(item.category_id)>-1"/>
									<image src="/static/icon/select_before.png" v-if="!item.nodes&product_category_ids.indexOf(item.category_id)==-1"/>
									<uni-icons type="forward" size="14" color="#999" v-if="item.nodes&&first!==item.category_id"/>
									<uni-icons type="arrowdown" size="14" color="#999" v-if="item.nodes&&first==item.category_id"/>
								</view>
								<view> {{item.name}}</view>
							</view>
							<view v-for="(item2,index2) in item.nodes" :key="index2" class="line2" v-if="first==item.category_id">
								<view  class="line" @click="chooseGoodCate(item2.name,item2.category_id,item2.nodes,2)">
									<view class="left">
										<image src="/static/icon/select_after.png" v-if="!item2.nodes&product_category_ids.indexOf(item2.category_id)>-1"/>
										<image src="/static/icon/select_before.png" v-if="!item2.nodes&product_category_ids.indexOf(item2.category_id)==-1"/>
										<uni-icons type="forward" size="14" color="#999" v-if="item2.nodes&&second!==item2.category_id"/>
										<uni-icons type="arrowdown" size="14" color="#999" v-if="item2.nodes&&second==item2.category_id"/>
									</view>
									<view> {{item2.name}}</view>
								</view>
								<view v-for="(item3,index3) in item2.nodes" :key="index3" class="line line2" @click="chooseGoodCate(item3.name,item3.category_id)" v-if="second==item2.category_id">
									<view class="left">
										<image src="/static/icon/select_after.png" v-if="product_category_ids.indexOf(item3.category_id)>-1"/>
										<image src="/static/icon/select_before.png" v-if="product_category_ids.indexOf(item3.category_id)==-1"/>
									</view>
									<view> {{item3.name}}</view>
								</view>
							</view>
						</view>
					</view>
				</scroll-view>
			</view>
		</uni-popup>
		<xzw-selectAddress ref='selectAddress' @selectAddress="selectAddress" class="selectAddress"/>
		<xzw-compress ref='wCompress'/>
	</view>
</template>

<script>
	export default {
		data() {
			return {
				list:[],
				type:'',//进度
				agree:0,//0不同意1同意
				result:[],
				openType:0,//中心弹窗类型
				document:0,
				title:'商家入驻',
				location:'',
				storeCate:[],//店铺分类
				goodCate:[],//经营类目
				storeLevel:[],//店铺等级
				store_type:1001,//1001普通店铺,1002供应商
				company_name:'',//公司名称
				company_area:'',//公司所在地
				district_ids:'',//公司所在地编码
				company_address:'',//公司地址
				company_zipcode:'',//邮编
				company_phone:'',//公司电话
				company_website:'',//公司网址
				company_description:'',//公司简介
				contacts_name:'',//联系人
				contacts_position:'',//联系人职务
				contacts_phone:'',//联系人电话
				contacts_email:'',//联系人邮箱
				company_registered_capital:'',//注册资金
				company_employee_count:'',//员工总数
				company_taxnum:'',//纳税人识别号
				company_invoice:'',//发票抬头
				business_license_electronic:'',//营业执照
				store_name:'',//店铺名称
				store_grade_id:'',//店铺等级
				levelName:'',//店铺等级名称
				store_category_id:'',//店铺分类id
				storeCateName:'',//店铺分类名称
				product_category_ids:[],//经营类目id
				cateName:'',
				cateNameArr:[],
				joinin_investment_direction:'',//招商方向
				joinin_standard:'',//入驻标准
				joinin_condition:'',//入驻资质
				joinin_cooperation_details:'',//合作细则
				joinin_expenses_details:'',//资费标准
				open_store_description:'',//入驻协议
				first:'',//一级分类id
				second:'',//二级分类id
				background9:'',//背景图
				show:false//载入
			};
		},
		methods: {
			openPopup(e){
				this.openType=e
				this.$refs.centerPopup.open()
			},
			chooseLevel(id,name){
				this.store_grade_id=id
				this.levelName=name
				setTimeout(()=>{
					this.$refs.centerPopup.close()
				},400)
			},
			chooseStoreCate(id,name){
				this.store_category_id=id
				this.storeCateName=name
				setTimeout(()=>{
					this.$refs.centerPopup.close()
				},400)
			},
			chooseGoodCate(name,id,leng,level){
				if(level==1){
					if(this.first==id){
						this.first=0
					}else{
						this.first=id
					}
				}
				if(level==2){
					if(this.second==id){
						this.second=0
					}else{
						this.second=id
					}
				}
				if(!leng){
					var index = this.product_category_ids.indexOf(id);
					var cateName=[]
					if (index > -1) { 
						this.product_category_ids.splice(index, 1); 
						this.cateNameArr.splice(index, 1).toString()
					} else{
						this.product_category_ids.push(id)
						this.cateNameArr.push(name).toString()
					}
					this.cateName=this.cateNameArr.toString()
				}
			},
			previewImage(){
				var img=[]
				img.push(this.business_license_electronic)
				uni.previewImage({
					urls: img,
					indicator:"default"
				})
			},
			upLoad() {
				uni.chooseImage({
					count: 1,
					sizeType: ['compressed'],
					sourceType: ['album','camera'],
					success: res => {
						uni.showLoading({
						   title: '上传中...',
						  });
						  if(res.tempFiles[0].size<100000){
						  	this.uploadFile(res.tempFilePaths[0])
						  }else{
						  	this.$refs.wCompress.start(res.tempFilePaths[0], {
						  		pixels: 200000,
						  		quality: 0.9, 
						  		type: 'png', 
						  		base64: false, 
						  	}).then((compress)=>{
						  		this.uploadFile(compress)
						  	})
						  }
					}
				})
			},
			uploadFile(path){
				uni.uploadFile({
					url: this.baseUrl + '/index.php?ctl=Media&met=uploadImage&typ=json',
					filePath: path,
					name: 'upfile',
					success: (res) => {
						uni.hideLoading();
						this.business_license_electronic = JSON.parse(res.data).data.url
					}
				})
			},
			selectAddress(e,d){
				this.location=e[0]+e[1]+e[2]
				this.company_area=e[0]+'/'+e[1]+'/'+e[2]
				this.district_ids=d[0]+'/'+d[1]+'/'+d[2]
			},
			read(text,id){
				this.title=text
				this.document=id
			},
			chooseStoreType(e){
				this.store_type=e+1000
				this.type=2
			},
			toWrite(){
				if(this.agree==0){
					this.toast('请阅读并同意以上协议')
				}else{
					this.type=3
				}
			},
			submit(){
				if(this.company_name.length<2){
					this.toast('公司名称至少两个字')
				}else if(this.company_area==''){
					this.toast('请选择公司所在地')
				}else if(this.company_address==''){
					this.toast('请填写公司地址')
				}else if(this.contacts_name.length<2){
					this.toast('请填写联系人')
				}else if(!(/^[1][3-9][0-9]{9}$/).test(this.contacts_phone)){
					this.toast('请填写联系人手机号')
				}else if((!(/^([0-9A-Za-z\-_\.]+)@([0-9a-z]+\.[a-z]{2,3}(\.[a-z]{2})?)$/g).test(this.contacts_email))&this.contacts_email!==''){
					this.toast('联系人邮箱不正确')
				}else if(this.business_license_electronic==''){
					this.toast('请上传营业执照')
				}else if(this.store_name==''){
					this.toast('请填写店铺名称')
				}else if(this.store_grade_id==''){
					this.toast('请选择店铺等级')
				}else if(this.store_category_id==''){
					this.toast('请选择店铺分类')
				}else if(this.product_category_ids==''){
					this.toast('请选择经营类目')
				}else{
					this.$post('index.php?ctl=Store&met=add&typ=json',{
						store_type:this.store_type,//店铺类型
						company_name:this.company_name,//公司名称
						company_area:this.company_area,//公司所在地
						district_ids:this.district_ids,//公司所在地编码
						company_address:this.company_address,//公司地址
						company_zipcode:this.company_zipcode,//邮编
						company_phone:this.company_phone,//公司电话
						company_website:this.company_website,//公司网址
						company_description:this.company_description,//公司简介
						contacts_name:this.contacts_name,//联系人
						contacts_position:this.contacts_position,//联系人职务
						contacts_phone:this.contacts_phone,//联系人电话
						contacts_email:this.contacts_email,//联系人邮箱
						company_registered_capital:this.company_registered_capital,//注册资金
						company_employee_count:this.company_employee_count,//员工总数
						company_taxnum:this.company_taxnum,//纳税人识别号
						company_invoice:this.company_invoice,//发票抬头
						business_license_electronic:this.business_license_electronic,//营业执照
						store_name:this.store_name,//店铺名称
						store_grade_id:this.store_grade_id,//店铺等级
						store_category_id:this.store_category_id,//店铺分类id
						product_category_ids:this.product_category_ids//经营类目id
					}).then(res => {
						if(res.status==200){
							this.getResult()
							this.toast('提交成功')
							this.type=4
						}else{
							this.toast(res.msg)
						}
					})
				}
			},
			// 店铺等级
			getStoreLevel(){
				this.$get('index.php?ctl=Store&met=listsStoreGrade&typ=json')
				.then(res => {
					this.storeLevel=res.data.items
				})
			},
			// 店铺分类
			getStoreCates(){
				this.$get('index.php?ctl=Join&met=step&typ=json')
				.then(res => {
					this.storeCate=res.data.store_category_rows
				})
			},
			//经营类目
			getGoodCates(){
				this.$get('index.php?ctl=Product&met=treeview&typ=json')
				.then(res => {
					this.goodCate=res.data.items
				})
			},
			// 入驻说明
			getArticle(){
				this.$get('index.php?ctl=Index&met=join_info&typ=json')
				.then(res => {
					this.joinin_investment_direction=res.data.joinin_investment_direction
					this.joinin_standard=res.data.joinin_standard
					this.joinin_condition=res.data.joinin_condition
					this.joinin_cooperation_details=res.data.joinin_cooperation_details
					this.joinin_expenses_details=res.data.joinin_expenses_details
				})
			},
			// 入驻协议
			getArticle2(){
				this.$get('index.php?ctl=Index&met=reg_info&typ=json')
				.then(res => {
					this.open_store_description=res.data.open_store_description
				})
			},
			// 申请结果
			getResult(){
				this.$get('index.php?ctl=Index&met=store_info&typ=json')
				.then(res => {
					this.result=res.data
					if(!res.data.store_state_id){
						this.type=1
					}else{
						this.type=4
					}
					this.show=true
					if(res.data.store_state_id!==3240){
						this.getStoreLevel()
						this.getStoreCates()
						this.getGoodCates()
						this.getArticle()
						this.getArticle2()
					}
				})
			}
		},
		onLoad() {
			if(this.$state.hasLogin){
				this.background9=this.staticPath+'/static/icon/background9.png'
				this.getResult()
				// #ifdef H5
				this.wechatShare()
				// #endif
			}else{
				this.jump('/index/login')
			}
		}
	}
</script>

<style lang="scss">
	page{
		background-color: #fff;
	}
	.container{
		padding: 10upx 0 40upx 0;
		.background{
			position: absolute;
			top:0;
			height: 100%;
			width: 100%;
			image{
				height: 100%;
				width: 100%;
			}
		}
		.article{
			margin: 0 20upx;
			.title{
				font-size: 32upx;
				font-weight: bold;
				margin:0 0 40upx 0;
			}
			.content{
				font-size: 28upx;
			}
		}
		.progressBox{
			display: flex;
			justify-content: center;
			padding: 120upx 0 70upx 0;
			.progress{
				text-align: center;
				width: 100upx;
				.circle{
					margin:0 auto;
					height: 53upx;
					width: 53upx;
					border-radius: 50%;
					border: 1upx solid #FFA700;
					box-sizing: border-box;
					display: flex;
					align-items: center;
					justify-content: center;
					view{
						border-radius: 50%;
						width:33upx;
						height:33upx;
						background:linear-gradient(270deg,rgba(255,167,0,1) 0%,rgba(255,110,0,1) 100%);
					}
				}
				.text{
					margin:20upx 0 0 0;
					font-size: 24upx;
					color: #FF6E00;
				}
			}
			.before{
				opacity:0.39;
			}
			.line{
				margin: 27upx -10upx;
				width: 58upx;
				height: 0;
				border-top: 1upx dashed #FFA700;
			}
		}
		.select{
			width: 634upx;	
			border-radius: 20upx;
			margin: 0 58upx;
			background:rgba(255,255,255,0.74);
			.top{
				
				display: flex;
				padding: 0 100upx;
				box-sizing: border-box;
				justify-content: space-between;
				.option{
					
					text-align: center;
					image{
						width: 168upx;
						height: 168upx;
					}
					.text{
						margin: 20upx 0 80upx;
						font-size: 30upx;
					}
				}
			}
			.explainBox{
				padding: 0 0 50upx 0;
				view{
					display: flex;
					align-items: center;
					justify-content: space-between;
					width: 552upx;
					height: 66upx;
					background:rgba(216,216,216,.26);
					border-radius: 33upx;
					margin: 0 auto 42upx;
					font-size: 26upx;
					padding: 0 30upx;
					box-sizing: border-box;
				}
			}
		}
		.select2{
			position: absolute;
		}
		.document{
			margin: 0 20upx;
			.agree{
				display: flex;
				align-items: center;
				font-size: 28upx;
				margin: 30upx 0 0 0;
				image{
					width: 44upx;
					height: 44upx;
					margin: 0 20upx 0 0;
				}
			}
			.button{
				width:710upx;
				height:76upx;
				background-color: $mainColor;
				border-radius:10upx;
				font-size: 32upx;
				color: #fff;
				text-align: center;
				line-height: 76upx;
				margin: 54upx auto 30upx;
			}
		}
		.company{
			.tipBox{
				border: 1upx solid #FBF2D8;
				background-color: #FCF8E3;
				height: 50upx;
				font-size: 28upx;
				text-align: center;
				margin: 0 60upx 30upx;
				border-radius: 10upx;
				display: flex;
				align-items: center;
				justify-content: center;
				color: rgba(0,0,0,0.5);
			}
			.title{
				display: flex;
				align-items: center;
				border-bottom: 1upx solid #eee;
				padding: 0 0 30upx 0;
				text{
					height: 26upx;
					margin: 0 22upx 0 20upx;
					width: 6upx;
					border-radius: 3upx;
					background-color: $redColor;
				}
				view{
					font-weight: bold;
					font-size: 32upx;
				}
			}
			.form{
				margin: 0 20upx;
				.content{
					height: 80upx;
					display: flex;
					align-items: center;
					justify-content: space-between;
					font-size: 28upx;
					view:first-child{
						display: flex;
						align-items: center;
						text{
							padding: 10upx 0 0 0;
							box-sizing: border-box;
							width: 20upx;
							display: inline-block;
							color:#FE2220;
							font-size: 32upx;
						}
					}

					input{
						width: 500upx;
						font-size: 28upx;
						text-align: right;
					}
					.selectBox {
						border: 0;
						appearance: none;
						-moz-appearance: none;
						-webkit-appearance: none;
						width: auto;
						font-size: 28upx;
						color: #999999;
					}

				}
				.last{
					margin:10upx 0 0 0;
					height: 220upx;
					display: flex;
					justify-content: space-between;
					font-size: 28upx;
					text{
						color:#FE2220;
						margin:0 10upx 0 0;
					}
					.photoBox{
						.box{
							margin:10upx auto 10upx;
							height: 140upx;
							width: 140upx;
							border: 2upx dashed #999999;
							box-sizing: border-box;
							image{
								margin: 50%;
								transform: translate(-50%,-50%);
								width: 42upx;
								height: 42upx;
							}
						}
						.tip{
							font-size: 20upx;
							color: #999999;
						}
					}
					.picture{
						margin:10upx 0 0 0;
						position: relative;
						.img{
							width: 140upx;
							height: 140upx;
						}
						.close{
							z-index: 10;
							width: 40upx;
							height: 40upx;
							position: absolute;
							right: -10upx;
							top:-10upx;
						}
					}
				}
			}
			.button{
				width:710upx;
				height:76upx;
				background-color: $mainColor;
				border-radius:6upx;
				font-size: 32upx;
				color: #fff;
				text-align: center;
				line-height: 76upx;
				margin: 50upx auto 30upx;
			}
		}
		.finish{
			text-align: center;
			font-size: 28upx;
			color: #999;
			image{
				margin: 120upx 0 30upx;
				width: 104upx;
				height: 104upx;
			}
			.button{
				margin: 10upx auto;
				font-size: 26upx;
				color: #fff;
				width:194upx;
				height:50upx;
				line-height: 50upx;
				background-color: $mainColor;
				border-radius:25upx;
			}
		}
		.centerPopup{
			padding: 30upx 20upx;
			width: 500upx;
			background-color: #fff;
			border-radius: 20upx;
			.topClose{
				text-align: right;
				image{
					height: 36upx;
					width: 36upx;
					margin: 0 10upx 0 0;
				}
			}
			.inbox{
				max-height: 800upx;
				.content{
					height: 60upx;
					display: flex;
					align-items: center;
					font-size: 32upx;
					.left{
						height: 60upx;
						width: 50upx;
						image{
							margin: 10upx 0;
							width: 40upx;
							height: 40upx;
						}
					}
				}
				.content2{
					.line{
						height: 60upx;
						display: flex;
						align-items: center;
						font-size: 32upx;
						.left{
							height: 60upx;
							width: 50upx;
							.uni-icons{
								line-height: 60upx;
								margin: 0 0 0 10upx;
							}
							image{
								margin: 14upx 0 0 0;
								width: 32upx;
								height: 32upx;
							}
						}
					}
					.line2{
						margin: 0 0 0 30upx;
						image{
							margin: 14upx 0 0 0;
							width: 32upx;
							height: 32upx;
						}
					}
				}

			}
		}
	}
</style>