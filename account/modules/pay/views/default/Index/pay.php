

<style type="text/css">

.boxed-container {
  
    width: 100%;
    height: 100%;
    overflow: hidden;
}
.section {
   
    
    color: #424242;
    
}


.section-order {
       padding-left: 0px;
    position: relative;
    position: absolute;
    top: 40%;
    width: 100%;
}

.order-info {
  display: block;
    float: left;
    padding-left: 15px;
}

.order-info .fl {
    float: left;
}

.order-info .title {
   margin-bottom: 10px;
    font-size: 24px;
    font-weight: 400;
    line-height: 36px;
    margin-top: 0px;
}

.order-info .order-time {
    color: #616161;
    margin-bottom: 5px;
    line-height: 2;
}


.order-info .order-time {
    color: #616161;
    margin-bottom: 5px;
    line-height: 2;
}

.order-info .post-info {
    color: #616161;
    -webkit-transition: height .3s ease;
    transition: height .3s ease;
}

.section-order .icon-right {
	display:inline-block;
  width: 80px;
    height: 80px;
    line-height: 80px;
    position:relative;
    font-size: 40px;
    color: #83c44e;
    text-align: center;
    border: 2px solid #83c44e;
    border-radius: 42px;
}

.tips-item{  margin: auto;
    position: relative;
    width: 400px;
    height: 200px;
    background-color: #fff;
     }

.lefimg{width: 80px;
    height: 80px;
    position: relative;
    display: block;
    float: left;

}

.tips-item .goods-content {
    margin: 30px 0px;
    width: 100%;
}
.text-center {
    text-align: center;
}

.tips-item .actions {
    margin: 0 auto;
    position: absolute;
    bottom: 30px;
}

.btn {
    display: inline-block;
    margin-bottom: 0;
    font-weight: 400;
    text-align: center;
    touch-action: manipulation;
    cursor: pointer;
    border: 1px solid transparent;
    white-space: nowrap;
    padding: 6px 12px;
    font-size: 14px;
    line-height: 1.42857;
    border-radius: 0;
    -webkit-user-select: none;
    -moz-user-select: none;
    -ms-user-select: none;
    user-select: none;
}

.btn-primary {
    color: #fff;
    background-color: #ff6700;
    border-color: #e65d00;
}
.tips-item .actions .btn {
    width: 180px;
    margin-left: 12px;
    margin-top: 5px;
}







@media screen and  (max-width:800px){
   
	.tips-item {
	    margin: auto;
	    position: relative;
	    width: 295px;
	    height: 200px;
	    background-color: #fff;
	}



}


</style>





<div class="section section-order">

	            <div  class="tips-item ">

	            	<!-----
	            	<div  class="lefimg"><i class="iconfont icon-right">√</i></div>
	                <div class="order-info clearfix">
	                    <div class="tip-main">
	                        <h2 class="title"><?php echo $this->msg; ?></h2>
	                        <p class="post-info"  ><a href="javascript:void(0);"  id="goBack">点击查看</a></p>
	                    </div>
	                </div>
	                ------------>



	                <div class="goods-content  col-xs-12" id="J_goodsBox"> 
	                 <div class="text-center"> <span class="name h3"> <?php echo $this->msg; ?>  </span>     </div>
	                </div>

	                <div class="actions J_actBox  col-xs-12  text-center">
	                	<p class="hide J_notic"></p>
	                	<a href="javascript:void(0);" class="btn btn-primary fancybox-item "  id="goBack" >确定</a>
	                </div>




                
                </div>
               
 </div>

 

 <script>
  


  var jump_url = "<?=$data['jump_url']?>"   ;
    

   function  successPay(){

        //
	    if(window.opener)
	    {
	        window.opener.location.href = window.opener.SYS.URL.user.order_index.replace('json', 'e');
            window.close();
	    }
	    else
	    {
	       //  history.go(-1);
	     
	        window.location.href = jump_url ;
	    }
   }


    setTimeout(function(){

           successPay();

    },3000);


     
     $("#goBack").click(function(){
           successPay();
     });


</script>
