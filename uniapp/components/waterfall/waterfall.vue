<template>
	<view class="waterfall-item" @tap="onTap">
		<image :src="params.url" mode="widthFix" @load="emitHeight" @error="emitHeight" />
		<view class="content">
			<view class="text">{{params.title}}</view>
			<view class="info">
				<view class="left">
					<image :src="item.user_avatar" mode="aspectFill" />
					<view>{{item.user_nickname}}</view>
				</view>
				<image src="/static/icon/heart2.png" @click='like(item.id,index)' v-if="item.is_like==0"
					class="nolike" />
				<image src="/static/icon/heart.png" @click='removeLike(item.is_like,index)' v-if="item.is_like!=0"
					class="like" />
			</view>
		</view>
	</view>
</template>

<script>
	export default {
		name: "helang-waterfall",
		props: {
			params: {
				type: Object,
				default () {
					return {}
				}
			},
			tag: {
				type: String | Number,
				default: ''
			},
			index: {
				type: Number,
				default: -1
			}
		},
		data() {
			return {

			};
		},
		methods: {
			// 发出组件高度信息，在此处可以区分正确和错误的加载，给予错误的提示图片
			emitHeight(e) {
				const query = uni.createSelectorQuery().in(this);
				query.select('.waterfall-item').boundingClientRect(data => {
					let height = Math.floor(data.height);
					this.$emit("height", height, this.$props.tag);
				}).exec();
			},
			onTap() {
				this.$emit("click", this.$props.index, this.$props.tag);
			}
		}
	}
</script>

<style lang="scss" scoped>
	.waterfall-item {
		padding: 16upx;
		background-color: #fff;
		border-radius: 8upx;
		font-size: 28upx;
		color: #666;
		margin-bottom: 20upx;

		image {
			display: block;
			width: 100%;
			// 默认设置一个图片的大约值
			width: 344upx;
			height: 400upx;
		}

		.content {
			margin-top: 16upx;

			.text {
				font-size: 24upx;
				padding: 10upx 18upx 0;
				overflow: hidden;
				text-overflow: hidden;
				display: -webkit-box;
				-webkit-line-clamp: 1;
				-webkit-box-orient: vertical;
			}

			.info {
				width: 344upx;
				padding: 10upx 18upx;
				box-sizing: border-box;
				display: flex;
				align-items: center;
				justify-content: space-between;

				.left {
					display: flex;
					align-items: center;
					justify-content: space-between;
					font-size: 24upx;

					view {
						overflow: hidden;
						display: -webkit-box;
						-webkit-line-clamp: 1;
						-webkit-box-orient: vertical;
						max-width: 190upx;
					}

					image {
						width: 56upx;
						height: 56upx;
						border-radius: 50%;
						margin: 0 10upx 0 0;
					}
				}

				.like,
				.nolike {
					height: 36upx;
					width: 36upx;
				}
			}
		}
	}
</style>
