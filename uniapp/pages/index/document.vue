<template>
	<view class="container">
		<!-- #ifndef MP-WEIXIN -->
		<uni-nav-bar  :title="title"/>
		<!-- #endif -->
		<view class="main">
			<view v-html="document" class="helpContent"/>
		</view>
	</view>
</template>

<script>
	export default {
		data() {
			return {
				document:'',
				type:0,
				title:''
			}
		},
		methods: {
			getArticle(){
				this.$get('index.php?ctl=Index&met=reg_info&typ=json')
				.then(res => {
					if(this.type==0){
						if(res.data.reg_protocols_description){
							var document=res.data.reg_protocols_description
							this.formatText(document)
						}
					}else if(this.type==1){
						if(res.data.distribution_vip){
							var document=res.data.distribution_vip
							this.formatText(document)
						}
					}else if(this.type==2){
						if(res.data.member_upgrade_protocol){
							var document=res.data.member_upgrade_protocol
							this.formatText(document)
						}
					}else{
						if(res.data.presale){
							var document=res.data.presale
							this.formatText(document)
						}
					}
				})
			},
			formatText(document){
				document.replace(/<img [^>]*src=['"]([^'"]+)[^>]*>/gi, function (match, capture) {
				if(capture.indexOf('http')==-1){
					document=document.replace(match,"<img  style='width:100%;height:auto;display:block' src='https:"+capture+"'/>")
				}else{
					document=document.replace(match,"<img  style='width:100%;height:auto;display:block' src='"+capture+"'/>")
				}	
				});
				this.document=document
			}
		},
		onLoad(e){
			if(e.type){
				this.type=e.type
			}
			if(this.type==0){
				this.title='用户协议'
			}else if(this.type==1){
				this.title='VIP说明'
			}else if(this.type==2){
				this.title='会员升级协议'
			}else{
				this.title='定金协议'
			}
			uni.setNavigationBarTitle({
				title:this.title
			});
			this.getArticle()
			// #ifdef H5
			this.wechatShare()
			// #endif
		}
	}
</script>

<style lang="scss">
	page{
		background-color: #FFFFFF;
	}
	.container{
		.main{
			box-sizing: border-box;
			padding: 20upx 30upx 40upx;
		}
	}
</style>
