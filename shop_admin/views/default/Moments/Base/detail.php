<?php if (!defined('ROOT_PATH')) {exit('No Permission');}?>
<style type="text/css">
  .card {
    padding: 0 20px;
  }
  .card-wrapper {

  }

  .avator {
    width: 50px;
    height: 50px;
    float: left;
    display: inline;
  }
  .avator img {
    width: 100%;
    height: 100%;
    border-radius: 50%;
  }
  .content {
    display: block;
    margin-left: 60px;
  }

  .content .user {

  }

  .content .info {
    
  }

  .content .media {
    
  }
  
  .content .media ul {
    display: flex;
    flex-wrap: wrap;
    padding: 0;
  }
  .content .media ul li {
    padding: 5px;
  }
  .content .media ul li img {
    max-width: 100%;
  }
  .content .media .c1 li {
    width: 100%;
  }

  .content .media .c2 li {
    width: 50%;
  }
  
  .content .media .c3 li {
    width: 33.33%;
  }
  
  .content .time {
    color: #999;
    font-size: 14px;
    padding: 0px 0 20px;
  }

  .action {
    border-top: 1px solid #f2f2f5;
  }
  .action ul {
    display: flex;
    padding: 0;
  }
  .action ul li {
    width: 33.33%;
    text-align: center;
    height: 35px;
    line-height: 35px;
  }
  .action ul li a {
    display: inline-block;
    width:100%;
    height: 27px;
    margin: 4px auto;
    border-right: 1px solid #d9d9d9;
  }
  .action ul li:last-child a {
    border-right: 0;
  }
</style>
<div class="page-container">
    <div class="main-content"style="background-color:#fff;">
        <div class="card" id="app">
          <div class="card-wrapper">
              <div class="avator">
                  <a href="javascript:;">
                    <img :src="rowData.user_avatar" style="width:100%">
                  </a>
              </div>

              <div class="content">
                <div class="user">{{rowData.moments_user_account}}</div>
                <div class="info">{{rowData.moments_content}}</div>
                <div class="media">

                  <ul :class=" rowData.moments_image.length > 2 ? 'c3' : 'c' + rowData.moments_image.length ">
                        <li v-for="(img,index) in rowData.moments_image">
                          <img :src="img">
                        </li>
                  </ul>
                </div>
                <div class="time">{{rowData.moments_time}}</div>
              </div>

              <div class="action">
               <ul>
                  <li>
                    <a href="javascript:void(0);"> <?=__('点赞')?> {{rowData.moments_like_count}}</a></li>
                  <li>
                    <a href="javascript:void(0);" ><?=__('评论')?> {{rowData.moments_comment_count}}</a></li>
                  <li>
                    <a href="javascript:void(0);" ><?=__('收藏')?> {{rowData.moments_collection_count}}</a></li>
                </ul>
              </div>
          </div>

        </div>
    </div>
</div>

 <script type="text/javascript" src="<?= $this->js('vue.min', true) ?>"></script>

 <script type="text/javascript">
    var $api = frameElement.api, oper = $api.data.oper, rowData = $api.data.rowData || {};
    var vm = new Vue({
        el: '#app',
        data: rowData,
        created(){
          
        }
    });
 </script>