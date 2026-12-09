import Vue from 'vue'
import App from './App'
import http from './public/http.js'
import store from './public/store.js'

// #ifdef H5
import share from './public/share.js'
Vue.mixin(share)
import vueJsonp from 'vue-jsonp'
Vue.use(vueJsonp)
// #endif

function jump(url) {
	// tabBar 页面（沿用商城 5 个 Tab，仅「首页」换成「家乡」；商城首页 /index/index 改为普通页）
	var arr=['/index/hometown','/goods/cate','/find/find','/goods/car','/user/user']
	url = String(url)
	var path = url.split('?')[0]
	if(arr.indexOf(path)>-1){
		uni.reLaunch({
			url: '/pages' + url
		})
	}else{
		uni.navigateTo({
			url: '/pages' + url
		})
	}
}
// 「返回首页」统一回到家乡首页（首页 Tab 已换成家乡）；要进商城首页请用 jump('/index/index')
function reLaunch(url) {
	url = String(url)
	if (url === '/index/index') url = '/index/hometown'
	uni.reLaunch({
		url: '/pages' + url
	})
}

function navTo(url) {
	if (!this.$state.hasLogin) {
		url = '/index/login?type=1';
	}
	this.jump(url)
}

function goIcon(data,type){
	
	if(type==2){
		this.navTo(data)
	}else if(type=='special'){
		this.jump('/index/special?id='+data)
	}else{
		console.log(data);
		if(data.toString().indexOf('http')>-1){
			if(data.toString().indexOf('pages')>-1){
				var str = data.match(/pages(\S*)/)[1];
				
				this.jump(str)
			}else{
				// #ifdef H5
				this.href(data)
				// #endif
				// #ifndef H5
				this.jump('/index/url?url='+data)
				// #endif
			}
		}else{
			this.jump(data)
		}
	}
}

function href(url){
	// #ifdef APP-PLUS
	 plus.runtime.openURL(url)
	 // #endif
	 // #ifdef H5
	 window.location.href=url
	 // #endif
}
function goback(num) {
	if(num>1){
		if(getCurrentPages().length>1){
			uni.navigateBack({
				delta: num||1
			})
		}else{
			jump('/index/index')
		}
	}else{
		// #ifdef H5
		this.$router.go(-1)
		// #endif
		// #ifndef H5
		uni.navigateBack()
		// #endif
	}
}

function toImgSize(url,w,h){
	if(w==undefined){
		w=100
	}
	if(h==undefined){
		h=w
	}
	if(url!==undefined&url!==null){
		url=url.toString()
		if(url.indexOf('thirdwx.qlogo.cn')>-1){
			return url
		}else{
			var res=url+'!'+w+'x'+h+'.png'
			return res
		}
	}else{
		var res=url+'!'+w+'x'+h+'.png'
		return res
	}
}
function blurBack(){
	uni.pageScrollTo({
		scrollTop: 0,
		duration: 0
	});
}

function checkPhone(phone){
	return (/^[1][3-9][0-9]{9}$/).test(phone)
}

function checkCard(card){
	return (/^[1-9]\d{5}(18|19|20|(3\d))\d{2}((0[1-9])|(1[0-2]))(([0-2][1-9])|10|20|30|31)\d{3}[0-9Xx]$/).test(card)
}

function toast(content,time,type,boolean) {
	if(time==true){
		boolean=true
		time=2000
	}
	if(time=='success'){
		type='success'
		time=2000
	}
	uni.showToast({
		title: content,
		duration: time||2000,
		icon: type||'none',
		mask:boolean||false
	})
}

function previewImg(img,index){
	var arr=[]
	if(typeof(img)=='string'){
		arr.push(img)
	}else{
		arr=img
	}
	uni.previewImage({
		urls:arr,
		current:index
	})
}

function copy(content) {
	var that=this
	// #ifndef H5
	uni.setClipboardData({
		data: content,
		success: function() {
			that.toast('复制成功')
		}
	})
	// #endif
	// #ifdef H5
	  if (!document.queryCommandSupported('copy')) {
		var result =false
	  }else{
		  let textarea = document.createElement("textarea")
		  textarea.value = content
		  textarea.readOnly = "readOnly"
		  document.body.appendChild(textarea)
		  textarea.select()
		  textarea.setSelectionRange(0, content.length) 
		  var result = document.execCommand("copy")
		  textarea.remove()
	  }
	  if (result) {
	  	this.toast('复制成功')
	  } else {
	  	this.toast('不支持')
	  }
	  // #endif
}
function computeTime(t1,t2,type){
	if(typeof(t1)=='string'){
		t1=t1.replace(/-/g,'/');
	}
	if(typeof(t2)=='string'){
		t2=t2.replace(/-/g,'/');
	}
	if(type==1){
		var rest=new Date(t2).getTime()-new Date(t1).getTime()
	}else{
		var rest=t2-t1
	}
	let res={}
	if(rest>0){
		res.ing=true
	}else{
		res.ing=false
	}
	res.d=Math.floor(rest/1000/60/60/24)
	res.h=Math.floor(rest/1000/60/60)
	res.h2=Math.floor(rest/1000/60/60%24)
	res.m=Math.floor(rest/1000/60%60)
	res.m2=Math.floor(rest/1000/60%60)
	res.s=Math.floor(rest/1000%60)
	res.s2=Math.floor(rest/1000%60)
	res.h=res.h>9?res.h:'0'+res.h
	res.m=res.m>9?res.m:'0'+res.m
	res.s=res.s>9?res.s:'0'+res.s
	if(res.d>0){
		res.time=res.d+'天'+res.h2+':'+res.m+':'+res.s
	}else{
		res.time=res.h+':'+res.m+':'+res.s
	}
	return res
}
function changeTime(t){
	if(t==undefined){
		t=new Date().getTime()
	}
	var res={}
	res.year=new Date(t).getFullYear()
	res.month=new Date(t).getMonth()+1
	res.month=res.month>9?res.month:'0'+res.month,
	res.day=new Date(t).getDate()
	res.day=res.day>9?res.day:'0'+res.day,
	res.hour=new Date(t).getHours()
	res.hour=res.hour>9?res.hour:'0'+res.hour,
	res.minute=new Date(t).getMinutes()
	res.minute=res.minute>9?res.minute:'0'+res.minute,
	res.second=new Date(t).getSeconds()
	res.second=res.second>9?res.second:'0'+res.second,
	res.time=res.year+'-'+res.month+'-'+res.day+' '+res.hour+':'+res.minute+':'+res.second
	return res
}

function newDate(time,type=1){
	if(type==1){
		if(time){
			var res=new Date(time.replace(/-/g,'/')).getTime()
		}else{
			var res=new Date().getTime()
		}
	}
	return res
}

function ifParam(e){
	if(JSON.stringify(e) == "{}"){
		this.toast('参数错误')
		setTimeout(()=>{
			this.reLaunch('/index/index')
		},1000)
	}
}

function appCheck(){
	// #ifdef APP-PLUS
	this.$post('index.php?ctl=Index&met=is_config&typ=json&key=third_login')
	.then(res => {
		if(res.data[0]){
			var appShow=res.data[0]?1:2
			Vue.prototype.appShow =  appShow
			// 家乡模块：「发现」已不在 tabBar（下标 2 现为购物车），不再把下标 2 替换成「消息」
		}else{
			Vue.prototype.appShow = 1
		}
	})
	// #endif
	// #ifndef APP-PLUS
	Vue.prototype.appShow = 1
	// #endif
	this.$get('index.php?ctl=Index&met=info&typ=json')
	.then(res => {
		Vue.prototype.systemInfo=res.data
	})
}

function md5(code){
	var password=String.fromCharCode(code.charCodeAt(0)+code.length)
	for(var i=1;i<code.length;i++){      
		password+=String.fromCharCode(code.charCodeAt(i)+code.charCodeAt(i-1))
	}
	return password
}

function logout(url){
	if(url==undefined){
		var data='/index/login?type=1'
	}else{
		var data=url
	}
	store._mutations.logout[0]()
	this.$post('account.php?ctl=Login&met=logout&typ=json')
	.then(res => {
		this.jump(data)
	})
}

function getStaticImgPath(url) {
	let i = url.indexOf("static")
	let newUrl = ""
	newUrl = this.baseUrl + '/wap/file/' + url.slice(i);
	return newUrl;
}

// console.log = () => {}

if(http.baseUrl.indexOf("shop.xunyoutest")==-1){
	Vue.prototype.staticPath = http.baseUrl+'/wap/file'
	Vue.prototype.localUrl = http.baseUrl+'/wap/#'
}else{
	Vue.prototype.staticPath = http.baseUrl+'/h5/file'
	Vue.prototype.localUrl = http.baseUrl+'/h5/#'
}
Vue.prototype.$safePwd = false
Vue.prototype.mapKey ='3PPBZ-KXUY4-4RSUD-DJPN6-VRCEQ-Z3BIS'
Vue.prototype.otherAppid = 'wx82494270291f8f9c'
Vue.prototype.cacheTime = 1000 * 60 * 60 * 3
Vue.prototype.baseUrl = http.baseUrl
Vue.prototype.baseName ='未来生活'
Vue.prototype.baseDesc ='未来生活'
Vue.prototype.baseWs ='wss://shop.xunyoutest.com:7272'
// 主题色（家乡模块 P0 全站改绿，与 uni.scss 保持一致）
Vue.prototype.$mainColor ='#2EA353'
Vue.prototype.$lightColor ='#5CBF78'
Vue.prototype.$lowColor ='#E2EDE3'
Vue.prototype.$redColor ='#16913F'
Vue.prototype.$foodMain ='#FF6400'
Vue.prototype.$foodLight ='#ffa200'
// 购物车在 tabBar 中的下标（家乡 0 / 商城 1 / 购物车 2 / 我的 3）
Vue.prototype.carIndex =2

Vue.prototype.$state = store.state
Vue.prototype.$login = store._mutations.login[0]
Vue.prototype.$logout = logout
Vue.prototype.$md5 = md5
Vue.prototype.navTo = navTo
Vue.prototype.jump = jump
Vue.prototype.goIcon = goIcon
Vue.prototype.reLaunch = reLaunch
Vue.prototype.href = href
Vue.prototype.goback = goback
Vue.prototype.toast = toast
Vue.prototype.$copy = copy
Vue.prototype.computeTime = computeTime
Vue.prototype.changeTime = changeTime
Vue.prototype.ifParam = ifParam
Vue.prototype.toImgSize = toImgSize
Vue.prototype.appCheck = appCheck
Vue.prototype.blurBack = blurBack
Vue.prototype.$get = http.get
Vue.prototype.$post = http.post
Vue.prototype.$authFields = http.authFields
Vue.prototype.$withAuthQuery = http.withAuthQuery
Vue.prototype.previewImg=previewImg
Vue.prototype.newDate=newDate
Vue.prototype.checkPhone=checkPhone
Vue.prototype.checkCard=checkCard
Vue.prototype.getStaticImgPath=getStaticImgPath

Vue.config.productionTip = false
App.mpType = 'app'
const app = new Vue({
	...App
})
app.$mount()
export default app
