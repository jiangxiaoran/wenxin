<template>
	<view class="container">
		<!-- #ifndef MP-WEIXIN -->
		<uni-nav-bar title="问卷调查" backgroundColor="#1358FF" color="#fff" />
		<!-- #endif -->
		<view class="main" v-if="show==1">
			<view class="count" v-for="(item, index) in itemList" :key="index">
				<view class="titleBox">
					<view class="boxLeft">
						<view class="num">{{index+1}}</view>
						<text class="headline">{{item.exam_title}}</text>
					</view>
					<text class="boxRight">{{item.exam_type==1?'单选':item.exam_type==2?'多选':'问答'}}</text>
				</view>
				<radio-group @change="radioChange($event,item.exam_id,item.options,index)" v-if="item.exam_type==1">
					<label class="rideoList" v-for="(items, indexs) in item.options" :key="items.item_id">
						<view>
							<radio :value="items.item_id+''" color="#237EFF" :checked="indexs === current" />
						</view>
						<view>{{items.item_name}}</view>
					</label>
				</radio-group>
				<view class="checkBox" v-if="item.exam_type==2" v-for="(items, indexs) in item.options" :key="indexs">
					<image src="../../static/icon/select_after4.png" mode="aspectFill"
						v-if="question.includes(item.exam_id)&&questionNum[item.exam_id].includes(items.item_id)"
						@click="removeQuestionNum(item.exam_id,items.item_id)" />
					<image src="../../static/icon/select_before4.png" mode="aspectFill" v-else
						@click="pushQuestionNum(item.exam_id,items.item_id)" />
					<view class="checkTitle">{{items.item_name}}</view>
				</view>
				<!-- <checkbox-group @change="checkboxChange(item.exam_id,index)" v-if="item.exam_type==2">
					<label class="rideoList" v-for="(items, indexs) in item.options" :key="item.value">
						<view>
							<radio :value="item.value" color="#237EFF" :checked="item.checked" />
						</view>
						<view>{{items.item_name}}</view>
					</label>
				</checkbox-group> -->
				<view class="textarea" v-if="item.exam_type==3">
					<textarea v-model="feedback" placeholder="请输入... 200字以内"
						placeholder-style="color:#999;font-size:20upx" maxlength="200"
						@input="input($event,item.exam_id)" />
					<view class="num">{{number}}/200</view>
				</view>
			</view>
			<view class="button" @click="submit" :class="{active:number>0}">提交</view>
		</view>
		<view class="main2" v-if="show==2">
			<uni-icons type="checkbox-filled" size="38" color="#237EFF" />
			<view class="title">问卷已提交</view>
			<view>平台会查看您的问卷, 感谢您的支持</view>
		</view>
	</view>
</template>

<script>
	export default {
		data() {
			return {
				feedback: '',
				number: 0,
				show: 1,
				mainColor: '',
				current: -1,
				itemList: [],
				question: [],
				questionNum: []
			}
		},
		methods: {
			pushQuestionNum(id, item_id) {
				if (!this.question.includes(id)) {
					this.question.push(id)
					this.questionNum[id] = []
					this.questionNum[id].push(
						item_id
					)
				} else if (this.question.includes(id) && !this.questionNum[id].includes(item_id)) {
					this.questionNum[id].push(item_id)
				}
				this.questionNum.splice(0, 0)
				console.log(this.question)
				console.log(this.questionNum)
			},
			removeQuestionNum(id, item_id) {
				console.log(id, item_id)
				let index = this.questionNum[id].indexOf(item_id)
				if (index > -1) {
					this.questionNum[id].splice(index, 1);
				}
				this.questionNum.splice(0, 0)
				console.log(this.question)
				console.log(this.questionNum)
			},

			radioChange(e, id, items, index) {
				var item_id = items[e.detail.value].item_id
				console.log(item_id)
				if (!this.question.includes(id)) {
					this.question.push(id)
					this.questionNum[id] = []
					this.questionNum[id].push(
						item_id
					)
				} else if (this.question.includes(id)) {
					this.questionNum[id] = []
					this.questionNum[id].push(item_id)
				}
				console.log(this.question)
				console.log(this.questionNum)
			},
			input(e, id) {
				this.number = e.detail.cursor
				if (!this.question.includes(id)) {
					this.question.push(id)
				}
				this.questionNum[id] = []
				this.questionNum[id].push(this.feedback)
			},
			getCount() {
				this.$get('index.php?ctl=Exam_Base&met=lists&typ=json').then(res => {
					this.itemList = res.data.items
				})
			},
			submit() {
				if (this.question.length < this.itemList.length) {
					this.toast('所有问题必须回答完毕')
				} else {
					this.$post('index.php?ctl=Exam_Base&met=addAnswer&typ=json', {
						question: JSON.stringify(this.question),
						question_item: JSON.stringify(this.questionNum)
					}).then(res => {
						if (res.status == 200) {
							this.show = 2
						} else {
							this.toast(res.msg)
						}
					})
				}

			}
		},
		onLoad() {
			this.mainColor = this.$mainColor
			if (!this.$state.hasLogin) {
				this.jump('/index/login')
			} else {
				this.getCount()
				// #ifdef H5
				this.wechatShare()
				// #endif
			}
		}
	}
</script>

<style lang="scss">
	page {
		background-color: #F8F8F8;
	}

	.container {
		padding: 0 0 200upx;

		.main {
			.count {
				margin: 28upx 20upx 0;
				background-color: #fff;
				padding: 32upx 26upx;
				border-radius: 16upx;

				.titleBox {
					display: flex;
					justify-content: space-between;
					align-items: flex-start;
					font-size: 28upx;

					.boxLeft {
						display: flex;
						align-items: flex-start;
						width: 80%;

						.num {
							background-color: #1358FF;
							color: #fff;
							width: 48upx;
							height: 48upx;
							text-align: center;
							line-height: 48upx;
							border-radius: 10upx;
						}

						.headline {
							flex: 1;
							color: #333;
							margin-left: 16upx;
						}


					}

					.boxRight {
						color: #237EFF;
					}

				}

				checkbox-group,
				radio-group {
					display: flex;
					flex-direction: column;
					justify-content: space-between;
					margin-top: 34upx;

					.rideoList {
						display: flex;
						align-items: center;
						font-size: 20upx;

						radio {
							transform: scale(.5);
						}
					}
				}

				.checkBox {
					display: flex;
					align-items: center;
					font-size: 20upx;

					image {
						width: 48upx;
						height: 48upx;
						// margin: 0 20upx;
						transform: scale(.55);
						border-radius: 50%;
					}

					.checkTitle {
						flex: 1;
						line-height: 58upx;
					}
				}

				.textarea {
					position: relative;
					width: 656upx;
					height: 240upx;
					margin-top: 34upx;
					background-color: #F1F1F1;
					border-radius: 16upx;
					padding: 28upx;
					box-sizing: border-box;

					textarea {
						font-size: 24upx;
						width: 656upx;
						height: 240upx;
					}

					.num {
						color: #999;
						font-size: 20upx;
						position: absolute;
						bottom: 20upx;
						right: 20upx;
					}
				}
			}

			.button {
				margin: 28upx auto;
				height: 84upx;
				border-radius: 43upx;
				font-size: 32upx;
				width: 350upx;
				background: linear-gradient(270deg, #2F3AFE 0%, #177FFC 100%);
				box-shadow: 0upx 10upx 20upx 0upx rgba(84, 135, 255, 0.5);
				border-radius: 46upx;
				color: #fff;
				text-align: center;
				line-height: 84upx;
				position: fixed;
				bottom: 92upx;
				left: 0;
				right: 0;
			}
		}

		.main2 {
			text-align: center;
			padding: 40% 0 0;
			font-size: 30upx;

			.title {
				font-size: 36upx;
				font-weight: bold;
				margin: 30upx 0 20upx;
			}
		}
	}
</style>
