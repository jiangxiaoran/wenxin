<template>
  <image
    class="img-cache"
    :src="resource"
    :mode="mode"
    :lazy-load="lazyLoad"
    :fade-show="fadeShow"
    :webp="webp"
    :show-menu-by-longpress="showMenuByLongpress"
    :style="style"
    @tap="fnEvent('click', $event)"
    @error="fnEvent('error', $event)"
    @load="fnEvent('load', $event)"
  >
  </image>
</template>

<script>
// #ifdef APP-PLUS
import storage from './storage';
import download from './download';
import { resolveFile } from './index';
// #endif

export default {
  name: 'ImgCache',
  props: {
    src: {
      type: String
    },
    mode: {
      type: String,
      default: 'scaleToFill'
    },
    lazyLoad: {
      type: Boolean,
      default: true
    },
    fadeShow: {
      type: Boolean,
      default: true
    },
    webp: {
      type: Boolean,
      default: false
    },
    showMenuByLongpress: {
      type: Boolean,
      default: false
    },
    dir: {
      type: String,
      default: 'xzwimgcache'
    },
    width: {
      type: [String, Number]
    },
    height: {
      type: [String, Number]
    },
    customStyle: {
      type: Object,
      default: () => ({})
    }
  },
  data() {
    return {
      resource: ''
    };
  },
  computed: {
    style() {
      return {
        width: this.addUnit(this.width),
        height: this.addUnit(this.height),
        ...this.customStyle
      };
    }
  },
  watch: {
    src: {
      handler: 'init',
      immediate: true
    }
  },
  methods: {
    // 初始化
    init() {
      // #ifdef APP-PLUS
      this.fnCache();
      // #endif

      // #ifndef APP-PLUS
      this.setSrc();
      // #endif
    },
    // 获取缓存
    async fnCache() {
      const url = this.src; // 赋值到新变量，避免下载时 src 更改，从而网络地址和本地地址图片不一致

      if (!/^https?:\/\//.test(url)) return this.setSrc(); // 判断是否网络地址

      const [select] = storage.select({ url }); // 查询缓存是否存在

      if (select) {
        const path = select.local;
        if (await resolveFile(path)) return this.setSrc(path); // 判断本地文件是否存在 如果存在则显示本地文件
        storage.delete(select); // 如果本地文件不存在则删除缓存数据
      }
      this.setSrc();

      const local = await download(url, this.dir); // 下载文件
      if (local) storage.insert({ url, local }); // 缓存数据
    },
    // 发送事件
    fnEvent(emit, event) {
      this.$emit(emit, event);
    },
    // 设置图片资源地址
    setSrc(src) {
      this.resource = src || this.src;
    },
    // 添加单位，如果为数值则为rpx单位，否则直接返回
    addUnit(value) {
      value = String(value ?? '');
      return /^(?:-?\d+|-?\d{1,3}(?:,\d{3})+)?(?:\.\d+)?$/.test(value) ? `${value}rpx` : value;
    }
  }
};
</script>

<style scoped>
.img-cache {
  will-change: transform;
}
</style>
