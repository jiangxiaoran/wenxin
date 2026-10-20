<link rel="stylesheet" href="<?=$this->css('area')?>">

<style>

    .w {
        border-bottom: 3px solid red;
    }
    .tab {
        width: 1200px;
        margin: 0 auto;
        display: flex;
    }
    .tab li{
        width: 25%;
        display: flex;
        align-items: center;
        justify-content: space-around;
        padding:10px 0;
    }
    .tab li.active{
        background: red;
        color: #fff;

    }
    li .timewrap {
        width: 40%;
        text-align: center;
    }
    li .seckwrap{
        width: 60%;

    }
    .item_link img {
        width:275px;
        height:275px;
        object-fit:cover;
    }
    [v-clock] {
        display:none;
    }
    .seckill_mod_goods_progress {
    display: flex;
    margin: 8px 0;
    align-items:center;
}
.seckill_mod_goods_progress_inner {
    width: 70%;
    height: 8px;
    background: #e6e6e6;
    display: inline-block;
    position: relative;
    overflow: hidden;
    margin-left: 5px;
    -moz-border-radius: 8px;
    border-radius: 8px;
    margin-right: 6px;
}
.seckill_mod_goods_progress_completed {
    background: #df0021;
    width: 0%;
    position: absolute;
    left: 0;
    top: 0;
    height: 8px;
    -moz-border-radius: 8px 0 0 8px;
    border-radius: 8px 0 0 8px;
}
.info-buy {
    border:1px solid red;
    display:flex;
}
.info-buy a:nth-of-type(1){
    width: 50%;
    display: flex;
    align-items: baseline;
    box-sizing: border-box;
    padding-left: 5px;

}
.info-buy a:nth-of-type(2){
    background:red;
    color:#fff;
    width:50%;
    text-align: center;

}
.seckill_mod_goods_price_now {
    font-size: 24px;
    color: #e01222;
    font-family: arial;
    margin-right: 2px;
    line-height: 1;
    min-width: 50px;
    display: flex;
    align-items: baseline;
}
.seckill_mod_goods_price_now em {
    font-size: 14px;
}
.seckill_mod_goods_price_pre {
    font-size: 12px;
    color: #999;
}
.product-list li .right-block {
    padding: 0 15px;
    margin-top: 15px;
}
.product-list .product-container{
    padding-bottom: 15px;
}
</style>
<div class="columns-container">
    <div class="container columns">
        <!-- breadcrumb -->
        <div class="breadcrumb clearfix">
            <a class="home" href="<?=url('Index')?>" data-pjax="#page-container" title="<?=__('返回首页')?>"><?=__('首页')?></a>
            <span class="navigation-pipe">&nbsp;</span>
            <span class="navigation_page"><?=__('限时秒杀')?></span>
        </div>
        <!-- ./breadcrumb -->
    </div>
</div>
<div id="app" v-clock>
  <div class="w">
    <ul class="tab">
      <li v-for="(item,i) in tabData" :key="item" @click="addClass(item.time,i)" :class="{ active:i==current}">
        <div class="timewrap" ></div>
        <div class="seckwrap">
          <div v-text="item.time"></div>
          <div v-text="item.text" ></div>
        </div>
      </li>
    </ul>
  </div>
  <div class="container J_category category-index" style="width: 1200px;height: 1200px;">
    <ul class="row product-list grid" id="content-text">
      <li class="col-xs-6 col-sm-4 col-md-3 product-item" v-for="item in tabContent" :key="item" v-clock>
        <div class="product-container">
          <div class="left-block figure-img">
            <a class="item_link" data-pjax="#page-container" :href=" '/?ctl=Product&amp;met=detail&amp;item_id='+item.item_id" target="_blank">
              <img class="img-responsive" :src="item.product_image" /></a>
            <div class="flags"></div>
          </div>
          <div class="right-block">
            <h5 class="product-name text-center">
              <a data-pjax="#page-container" :href=" '/?ctl=Product&amp;met=detail&amp;item_id='+item.item_id">{{item.product_name}}</a></h5>
            <span class="seckill_mod_goods_progress">
              <i class="seckill_mod_goods_progress_inner">
                <b class="seckill_mod_goods_progress_completed" :style="item.pay_sold1" ></b>
              </i>
              <i class="seckill_mod_goods_progress_txt" style="width: 84px;" >已售{{item.pay_sold}}%</i></span>
            <div class="info-buy">
              <a href="javascript:;">
                <i class="seckill_mod_goods_price_now">
                  <em>¥</em>{{item.item_sale_price}}</i>
                <span class="seckill_mod_goods_price_pre">¥
                  <del>{{item.product_unit_price}}</del></span>
              </a>
              <a :href="'/index.php?ctl=Cart&met=checkout&cart_id='+item.item_id+'|1'" >马上抢</a></div>
          </div>
        </div>
      </li>
    </ul>
  </div>
</div>

  <script src="<?=$this->js('vue.min')?>"></script>
  <script src="https://unpkg.com/axios/dist/axios.min.js"></script>
  <script>
    var vm = new Vue({
        el:"#app",
        data:{
            current:0,
            tabData:[],
            tabContent:[],
            day: 0, hr: 0, min: 0, sec: 0,

        },
        created(){
               var url =  SYS.CONFIG.base_url + "/index.php?ctl=Activity&met=flash_time";
              axios.get(url,{params:{typ:'json'}}).then(res1=>{
                 console.log(res1.data.data);
                
                var data = res1.data.data;
               // this.tabData=res1.data.data;


                this.tabData = data.period ;

                 // this.tabContent=res1.data.data.items;
               
                this.addClass(this.tabData[0].time,0);
                // this.countdown(this.tabData[0].time);
              })


        },
        methods:{
            addClass(activity_starttime,i){
                var url =  SYS.CONFIG.base_url + "/index.php?ctl=Activity&met=flash_time";
                //'//<?= $_SERVER['HTTP_HOST']?>/index.php?ctl=Activity&met=flash_time'
                this.current=i;
                axios.get(url,{params:{time:activity_starttime,typ:'json'}}).then(res=>{
                   this.tabContent=res.data.data.items;
                    })

            },
            // addCart(item_id){
            //     this.$router.push("https://shop.xunyoutest.com/index.php?ctl=Cart&met=checkout&cart_id=504|1");
            // },
            countdown: function (activity_endtime) {
                    const end = Date.parse(new Date(activity_endtime));
                    const now = Date.parse(new Date());
                    const msec = end - now;
                    let day = parseInt(msec / 1000 / 60 / 60 / 24);
                    let hr = parseInt(msec / 1000 / 60 / 60 % 24);
                    let min = parseInt(msec / 1000 / 60 % 60);
                    let sec = parseInt(msec / 1000 % 60);
                    this.day = day;
                    this.hr = hr > 9 ? hr : '0' + hr;
                    this.min = min > 9 ? min : '0' + min;
                    this.sec = sec > 9 ? sec : '0' + sec;
                    const that = this;
                    setTimeout(function () {
                        that.countdown(activity_endtime)
                    }, 1000)
                }


        }
    })
    // window.onload = function () {
    //     if (window.name == "hasLoad") {
    //         location.reload();
    //         window.name = "";
    //     } else {
    //         window.name = "hasLoad";
    //     }
    // }
</script>




