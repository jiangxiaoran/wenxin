// #ifdef H5
var weixin = document.createElement('script');
weixin.type = 'text/javascript';
weixin.src = 'https://res.wx.qq.com/open/js/jweixin-1.6.0.js';
document.body.appendChild(weixin);
export default {
	methods: {
		wechatShare(info) {
			if (window.navigator.userAgent.toLowerCase().match(/MicroMessenger/i) == 'micromessenger') {
				if (uni.getSystemInfoSync().platform == 'ios') {
					var href = window.location.href.split('#')[0] || window.location.href
				} else {
					var href = window.location.href
				}
				console.log(href)
				this.$get('account.php?ctl=Connect_Weixin&met=wxConfig&typ=e', {
					href: href
				}).then(response => {
					wx.config({
						debug: false,
						appId: response.slice(44, 62),
						timestamp: response.slice(82, 92),
						nonceStr: response.slice(111, 127),
						signature: response.slice(147, 187),
						jsApiList: [
							'updateAppMessageShareData',
							'updateTimelineShareData',
							"scanQRCode"
						]
					})
					wx.ready(() => {
						if(info){
							var title = info.title
							var desc = info.desc
							var imgUrl = info.imgUrl
							if(this.$state.hasLogin){
								if(info.link.indexOf(invite)>-1){
									var link = info.link
								}else{
									var link = info.link+'&invite='+this.$state.userInfo.user_id
								}
							}else{
								var link = info.link
							}
						}else{
							var title = this.baseName
							var desc = this.baseDesc||this.baseName
							if(this.$state.hasLogin){
								var link = this.localUrl+'/pages/index/index?invite='+this.$state.userInfo.user_id
							}else{
								var link = this.localUrl+'/pages/index/index'
							}
							var imgUrl = this.staticPath+'/static/icon/app_logo2.png'
						}
						wx.updateAppMessageShareData({
							title: title,
							desc: desc,
							link: link,
							imgUrl: imgUrl,
							success: function() {},
							cancel: function() {}
						})
						wx.updateTimelineShareData({
							title: title+'-'+desc,
							desc: desc,
							link: link,
							imgUrl: imgUrl,
							success: function() {},
							cancel: function() {}
						})
					})
				}).catch(error => {
					console.log(error)
				})
			}
		}
	}
}
// #endif
