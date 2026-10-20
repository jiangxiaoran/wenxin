<template>
	<view class="text-view">
		<block v-for="(item,index) in getList" :key="index">
			<text @click.stop="onClick($event,item)" :style="[getStyle]" :class="[item.href?'link':'con']">{{item.text}}</text>
		</block>
	</view>
</template>

<script>
	export default {
		props: {
			nodes: {
				type: Array,
				default:()=>[]
			},
			size: {
				type: Number,
				default: 32
			},
			lineHeight: {
				type: Number,
				default: 44
			}
		},
		computed:{
			getStyle() {
				let style = {};
				style['fontSize'] = this.size + 'rpx';
				style['lineHeight'] = this.lineHeight + 'rpx';
				// style['color'] = '#FFFFFF';
				return style;
			},
			getList() {
				let arr = this.nodes;
				let list = [];
				
				for(let i=0; i < arr.length ; i++) {
					let item = arr[i];
				    if(item.children) {
						if (item.name == 'a'&&item.attrs) {
							item.children[0]['href'] = item.attrs.href;
						}
				      arr = arr.slice(0,i+1).concat(item.children,arr.slice(i+1))
				      delete item.children;
				    }
					
					if (item.text) {
						let text = item.text.replace(/&nbsp;/g,  " ").replace(/\n/g,  " ");
						for (let t of text) {
							let obj = {
								text: t
							};
							if (item.href) {
								item.href = item.href.replace(/&amp;/g,  "&");
								obj['href']=item.href;
							}
							list.push(obj);
						}
					}
				}
				return list;
			}
		},
		data() {
			return {
				
			}
		},
		methods: {
			onClick($event,{href}) {
				if (href) {
					$event&&$event.stopPropagation();
					this.$emit('navigate',href);
				}
				else {
					this.$emit('click');
				}
			}
		}
	}
</script>

<style scoped>
.text-view {
	/* #ifndef APP-NVUE */
	display: inline-flex;
	/* #endif */
	flex-direction: row;
	flex-wrap: wrap;
}
.link {
	color: #ffaa00 !important;
	font-weight: 900 !important;
}
.con{
	color: #FFFFFF;
	font-weight: bold;
}
</style>
