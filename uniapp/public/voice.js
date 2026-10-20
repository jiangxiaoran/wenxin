import permision from "@/public/permission.js"
var mixvoice = {
	data() {
		return {
			voiceValue: ''
		}
	},
	onUnload() {
		this.voiceValue = ""
	},
	methods: {
		async startRecognize() {
			// #ifdef APP-PLUS
			let status = await this.checkPermission();
			if (status !== 1) {
				return;
			}
			// #endif
			var options = {};
			var that = this;
			options.engine = 'baidu';
			options.punctuation = false; // 是否需要标点符号
			options.timeout = 10 * 1000;//超时时间
			that.voiceValue = "";
			plus.speech.startRecognize(options, function(s) {
				that.voiceValue += s;
			}, function(e) {
				console.log("语音识别失败1：" + e.message);
			});
		},
		// #ifdef APP-PLUS
		async checkPermission() {
			let status = permision.isIOS ? await permision.requestIOS('record') :
				await permision.requestAndroid('android.permission.RECORD_AUDIO');

			if (status === null || status === 1) {
				status = 1;
			} else if (status === 2) {
				uni.showModal({
					content: "系统麦克风已关闭",
					confirmText: "确定",
					showCancel: false,
					success: function(res) {}
				})
			} else {
				uni.showModal({
					content: "需要麦克风权限",
					confirmText: "设置",
					success: function(res) {
						if (res.confirm) {
							permision.gotoAppSetting();
						}
					}
				})
			}
			return status;
		}
		// #endif
	}
}
export default mixvoice
