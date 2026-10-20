<template>
	<view class="container">
	<!-- #ifndef MP-WEIXIN -->
	<uni-nav-bar title="在线客服"/>
	<!-- #endif -->
		
    <!-- 网页内容区域 -->
	<view class="main" style="width:100%;height:100%;z-index:-2;">
		<web-view
		  src="https://c-107307.p.easyliao.com/live/chat.do?c=107307&g=10124324&config=10137488" 
		></web-view>
	</view>
    
	
  </view>
</template>

<script>
export default {
  data() {
    return {
      chatUrl: '',
      loading: true,
      error: false,
      errorMsg: ''
    }
  },
  onLoad(options) {
    // 设置聊天页面URL
    this.chatUrl = options.url || 'https://c-107307.p.easyliao.com/live/chat.do?c=107307&g=10124324&config=10137488';
  },
  methods: {
   
    
    // 处理来自聊天页面的消息
    handleMessage(e) {
      console.log('收到聊天页面消息:', e.detail);
      // 可在这里实现与H5聊天页面的通信
    },
    
    // 页面加载成功
    onPageLoad() {
      this.loading = false;
    },
    
    // 页面加载失败
    onPageError(e) {
      this.loading = false;
      this.error = true;
      this.errorMsg = e.detail.errMsg || '聊天页面加载失败';
      uni.showToast({
        title: this.errorMsg,
        icon: 'none'
      });
    }
  }
}
</script>

<style>
.container {
  width: 100%;
  height: 100vh;
  display: flex;
  flex-direction: column;
  padding-top:-44px;
}

web-view {
  width: 100%;
  height: calc(100vh - 40px);
}

.loading-mask {
  position: fixed;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background-color: rgba(255, 255, 255, 0.8);
  display: flex;
  align-items: center;
  justify-content: center;
  z-index: 999;
}

.loading-icon {
  width: 60px;
  height: 60px;
  border-radius: 50%;
  background-color: rgba(0, 0, 0, 0.7);
  color: white;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 24px;
  animation: rotate 1.5s linear infinite;
}

/* @keyframes rotate {
  from { transform: rotate(0deg); }
  to { transform: rotate(360deg); }
} */
</style>