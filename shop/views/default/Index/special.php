<link rel="stylesheet" href="<?=$this->css('index')?>">
<?php if (isset($data['floor'][1000]) && $pm_row = $data['floor'][1000]):?>
<?php
    $pm_json = $pm_row['pm_json'];
?>
	<div class="slide_banner full-width-homeslider-box">
        <div class="section-slide">
            <div class="owl-carousel bd" data-margin="0" data-items="1" data-nav="false" data-autoplay="true" data-loop="true">
				<?php foreach ($pm_json['items'] as $i=>$row):?>
                <a href="<?=empty($row['url'])?'#':$row['url']?>"><li style="background:url(<?=img($row['picimg'], 1920, 500)?>) center center no-repeat;"></li></a>
				<?php endforeach;?>
            </div>
		</div>
	</div>
<?php endif; ?>
	<div class="content-page" style="background-color:#f7f7f7;margin-top:0px;">
		<div class="container new-content">
			<?php foreach ($data['floor'][1001] as $floor_id=>$pm_row):?>
				<?php
					$module_id = $pm_row['module_id'];
					$pm_id = $pm_row['pm_id'];
					$pm_json = $pm_row['pm_json'];
				?>
				<?php if (1105 == $module_id):?>
					<!---  三个banner图  ---->
					<div class="wrap act_con clearfix">
						<?php foreach($pm_json as $k=>$v){ ?>
						<div class="act_item <?php if($k == 'banner3') echo 'last_item';?>">
							<div class="">
								<a href="<?=empty($v['url'])?'#':$v['url']?>"><img alt="<?=$v['name']?>" src="<?=$v['picimg']?>" /></a>
							</div>
						</div>
						<?php } ?>			
					</div>
				<?php elseif (1101 == $module_id):?>
					<div class="wrap floor_blank_2 clearfix">
						<a href="<?=$pm_json['banner1']['url']?>"><img data-original="<?=$pm_json['banner1']['picimg']?>" alt="<?=$pm_json['banner1']['name']?>" /></a>
					</div>
				<?php elseif (1108 == $module_id):?>
					<div class="wrap floor_style_first clearfix">
						<div class="mt fn-clear">
							<div class="floor_title">
								<a href="<?=$pm_json['floor']['url']?>"><?=$pm_json['floor']['name']?></a>
							</div>
							<div class="floor_hotcat">
								<?php foreach ($pm_json['nav_links'] as $links):?>
									<?php if($links['link'] || $links['name']):?>
									<a href="<?=$links['link']?>"><?=$links['name']?></a>
									<?php endif;?>
								<?php endforeach;?>
							</div>
						</div>
						<div class="mc fn-clear">
							<div class="floor_content">
								<div class="floor_banner">
									<a href="<?=$pm_json['banner1']['url']?>"><img data-original="<?=$pm_json['banner1']['picimg']?>" alt="<?=$pm_json['banner1']['name']?>" /></a>
								</div>
								<div class="floor_goods">
									<div class="block">
										<a href="<?=$pm_json['banner2']['url']?>"><img data-original="<?=$pm_json['banner2']['picimg']?>" alt="<?=$pm_json['banner2']['name']?>" /></a>
									</div>
									<div class="block">
										<a href="<?=$pm_json['banner3']['url']?>"><img data-original="<?=$pm_json['banner3']['picimg']?>" alt="<?=$pm_json['banner3']['name']?>" /></a>
									</div>
									<div class="block">
										<a href="<?=$pm_json['banner4']['url']?>"><img data-original="<?=$pm_json['banner4']['picimg']?>" alt="<?=$pm_json['banner4']['name']?>" /></a>
									</div>
									<div class="block">
										<a href="<?=$pm_json['banner5']['url']?>"><img data-original="<?=$pm_json['banner5']['picimg']?>" alt="<?=$pm_json['banner5']['name']?>" /></a>
									</div>
								</div>
								<div class="floor_cat">
									<div class="block">
										<a href="<?=$pm_json['banner6']['url']?>"><img data-original="<?=$pm_json['banner6']['picimg']?>" alt="<?=$pm_json['banner6']['name']?>" /></a>
									</div>
									<div class="block">
										<a href="<?=$pm_json['banner7']['url']?>"><img data-original="<?=$pm_json['banner7']['picimg']?>" alt="<?=$pm_json['banner7']['name']?>" /></a>
									</div>
									<div class="block">
										<a href="<?=$pm_json['banner8']['url']?>"><img data-original="<?=$pm_json['banner8']['picimg']?>" alt="<?=$pm_json['banner8']['name']?>" /></a>
									</div>
									<div class="block">
										<a href="<?=$pm_json['banner9']['url']?>"><img data-original="<?=$pm_json['banner9']['picimg']?>" alt="<?=$pm_json['banner9']['name']?>" /></a>
									</div>
								</div>
							</div>
						</div>
					</div>
				<?php elseif (1110 == $module_id):?>
						<div class="wrap floor_style_second clearfix">
							<h4 class="floor_title"><a href="<?=$pm_json['floor']['url']?>"><?=$pm_json['floor']['name']?></a></h4>
							<div class="floor_hotcat">
								<?php foreach ($pm_json['nav_links'] as $links):?>
									<?php if($links['link'] || $links['name']):?>
									<a href="<?=$links['link']?>"><?=$links['name']?></a>
									<?php endif;?>
								<?php endforeach;?>
							</div>
							<div class="floor_content">
								<div class="floor_banner_second"><a href="<?=$pm_json['banner1']['url']?>"><img data-original="<?=$pm_json['banner1']['picimg']?>" alt="<?=$pm_json['banner1']['name']?>" /></a></div>
								<div class="floor_goods">
									<a href="<?=$pm_json['banner2']['url']?>"><img data-original="<?=$pm_json['banner2']['picimg']?>" alt="<?=$pm_json['banner2']['name']?>" /></a>
									<a href="<?=$pm_json['banner3']['url']?>"><img data-original="<?=$pm_json['banner3']['picimg']?>" alt="<?=$pm_json['banner3']['name']?>" /></a>
									<a href="<?=$pm_json['banner4']['url']?>"><img data-original="<?=$pm_json['banner4']['picimg']?>" alt="<?=$pm_json['banner4']['name']?>" /></a>
									<a class="last_item" href="<?=$pm_json['banner5']['url']?>"><img data-original="<?=$pm_json['banner5']['picimg']?>" alt="<?=$pm_json['banner5']['name']?>" /></a>
									<a href="<?=$pm_json['banner6']['url']?>"><img data-original="<?=$pm_json['banner6']['picimg']?>" alt="<?=$pm_json['banner6']['name']?>" /></a>
									<a class="max_goods" href="<?=$pm_json['banner7']['url']?>"><img data-original="<?=$pm_json['banner7']['picimg']?>" alt="<?=$pm_json['banner7']['name']?>" /></a>
									<a class="last_item" href="<?=$pm_json['banner8']['url']?>"><img data-original="<?=$pm_json['banner8']['picimg']?>" alt="<?=$pm_json['banner8']['name']?>" /></a>
								</div>
							</div>
						</div>
				<?php elseif (1111 == $module_id):?>
					<div class="wrap floor_blank clearfix">
						<div class="block">
							<a href="<?=$pm_json['banner1']['url']?>"><img data-original="<?=$pm_json['banner1']['picimg']?>" alt="<?=$pm_json['banner1']['name']?>" /></a>
						</div>
						<div class="block">
							<a href="<?=$pm_json['banner2']['url']?>"><img data-original="<?=$pm_json['banner2']['picimg']?>" alt="<?=$pm_json['banner2']['name']?>" /></a>
						</div>
						<div class="block">
							<a href="<?=$pm_json['banner3']['url']?>"><img data-original="<?=$pm_json['banner3']['picimg']?>" alt="<?=$pm_json['banner3']['name']?>" /></a>
						</div>					
					</div>
				<?php elseif (1112 == $module_id):?>
					<div class="wrap floor_style_third clearfix">
						<h4 class="floor_title"><a href="<?=$pm_json['floor']['url']?>"><?=$pm_json['floor']['name']?></a></h4>
						<div class="floor_hotcat">
							<?php foreach ($pm_json['nav_links'] as $links):?>
								<?php if($links['link'] || $links['name']):?>
									<a href="<?=$links['link']?>"><?=$links['name']?></a>
								<?php endif;?>
							<?php endforeach;?>
						</div>
						<div class="floor_content">
							<div class="floor_banner_third"><a href="<?=$pm_json['banner1']['url']?>"><img data-original="<?=$pm_json['banner1']['picimg']?>" alt="<?=$pm_json['banner1']['name']?>" /></a></div>
							<div class="floor_goods">
								<a href="<?=$pm_json['banner2']['url']?>"><img data-original="<?=$pm_json['banner2']['picimg']?>" alt="<?=$pm_json['banner2']['name']?>" /></a>
								<a href="<?=$pm_json['banner3']['url']?>"><img data-original="<?=$pm_json['banner3']['picimg']?>" alt="<?=$pm_json['banner3']['name']?>" /></a>
								<a class="last_item" href="<?=$pm_json['banner4']['url']?>"><img data-original="<?=$pm_json['banner4']['picimg']?>" alt="<?=$pm_json['banner4']['name']?>" /></a>
								<a href="<?=$pm_json['banner5']['url']?>"><img data-original="<?=$pm_json['banner5']['picimg']?>" alt="<?=$pm_json['banner5']['name']?>" /></a>
								<a class="last_item max_goods" href="<?=$pm_json['banner6']['url']?>"><img data-original="<?=$pm_json['banner6']['picimg']?>" alt="<?=$pm_json['banner6']['name']?>" /></a>
							</div>
						</div>
					</div>
				<?php elseif (1113 == $module_id):?>
					<div class="wrap floor_style_fourth clearfix">
						<h4 class="floor_title"><a href="<?=$pm_json['floor']['url']?>"><?=$pm_json['floor']['name']?></a></h4>
						<div class="floor_hotcat">
							<?php foreach ($pm_json['nav_links'] as $links):?>
								<?php if($links['link'] || $links['name']):?>
									<a href="<?=$links['link']?>"><?=$links['name']?></a>
								<?php endif;?>
							<?php endforeach;?>
						</div>
						<div class="floor_content">
							<div class="banner1"><a href="<?=$pm_json['banner1']['url']?>"><img data-original="<?=$pm_json['banner1']['picimg']?>" alt="<?=$pm_json['banner1']['name']?>" /></a></div>
							<div class="banner2"><a href="<?=$pm_json['banner2']['url']?>"><img data-original="<?=$pm_json['banner2']['picimg']?>" alt="<?=$pm_json['banner2']['name']?>" /></a></div>
							<div class="floor_goods">
								<a href="<?=$pm_json['banner3']['url']?>"><img data-original="<?=$pm_json['banner3']['picimg']?>" alt="<?=$pm_json['banner3']['name']?>" /></a>
								<a class="last_item" href="<?=$pm_json['banner4']['url']?>"><img data-original="<?=$pm_json['banner4']['picimg']?>" alt="<?=$pm_json['banner4']['name']?>" /></a>
								<a href="<?=$pm_json['banner5']['url']?>"><img data-original="<?=$pm_json['banner5']['picimg']?>" alt="<?=$pm_json['banner5']['name']?>" /></a>
								<a class="last_item" href="<?=$pm_json['banner6']['url']?>"><img data-original="<?=$pm_json['banner6']['picimg']?>" alt="<?=$pm_json['banner6']['name']?>" /></a>
							</div>
						</div>
					</div>
				<?php elseif (1114 == $module_id):?>
					<div class="wrap hot_brand">
						<!---<h4>精选品牌</h4>--->
						<div class="hot_brand_img">
							<a href="<?=$pm_json['banner1']['url']?>"><img data-original="<?=$pm_json['banner1']['picimg']?>" alt="<?=$pm_json['banner1']['name']?>" /></a>
							<a href="<?=$pm_json['banner2']['url']?>"><img data-original="<?=$pm_json['banner2']['picimg']?>" alt="<?=$pm_json['banner2']['name']?>" /></a>
							<a href="<?=$pm_json['banner3']['url']?>"><img data-original="<?=$pm_json['banner3']['picimg']?>" alt="<?=$pm_json['banner3']['name']?>" /></a>
							<a href="<?=$pm_json['banner4']['url']?>"><img data-original="<?=$pm_json['banner4']['picimg']?>" alt="<?=$pm_json['banner4']['name']?>" /></a>
							<a href="<?=$pm_json['banner5']['url']?>"><img data-original="<?=$pm_json['banner5']['picimg']?>" alt="<?=$pm_json['banner5']['name']?>" /></a>
						</div>
					</div>
				<?php elseif (1106 == $module_id):?>
				<!---  skill限时秒杀活动   --->

				<div class="wrap act_skill clearfix box-products">
					<div class="box-product-content clearfix">
                        <div class="left_bar">
							<div class="time" id="timer">

							</div>


                            <script language="javascript" type="text/javascript">
                                function leftTimer(year,month,day,hour,minute,second){
                                    var leftTime = (new Date(year,month-1,day,hour,minute,second)) - (new Date()); //计算剩余的毫秒数
                                    var days = parseInt(leftTime / 1000 / 60 / 60 / 24 , 10); //计算剩余的天数
                                    var hours = parseInt(leftTime / 1000 / 60 / 60 % 24 , 10); //计算剩余的小时
                                    var minutes = parseInt(leftTime / 1000 / 60 % 60, 10);//计算剩余的分钟
                                    var seconds = parseInt(leftTime / 1000 % 60, 10);//计算剩余的秒数
                                    days = checkTime(days);
                                    hours = checkTime(hours);
                                    minutes = checkTime(minutes);
                                    seconds = checkTime(seconds);
                                    setInterval("leftTimer(2018,12,30,23,59,59)",1000);
                                    //document.getElementById("time").innerHTML = days+"天" + hours+"小时" + minutes+"分"+seconds+"秒";
                                    document.getElementById("timer").innerHTML = "<span class='day'>"+days+"天</span><span class='hour'>" + hours+"时</span><span class='mini'>" + minutes+"分</span><span class='sec'>"+seconds+"秒</span>";
                                }
                                function checkTime(i){ //将0-9的数字前面加上0，例1变为01
                                    if(i<10)
                                    {
                                        i = "0" + i;
                                    }
                                    return i;
                                }
                                leftTimer();
                            </script>

						</div>         
                        <div class="box-product-list">
                            <div class="tab-container">
                                <div class="tab-panel active" id="<?=sprintf('tab-%d-%d', $pm_id, 0)?>">
                                    <ul class="act_goods owl-carousel nav-center" data-dots="false" data-loop="false" data-nav = "true" data-margin = "10" data-responsive='{"0":{"items":1},"600":{"items":3},"1000":{"items":4}}'>

                                        <?php foreach($pm_json['tabs'][0]['items'] as $goods):?>
										<?php
											$url = url('Product', 'quick', null, '', array('item_id'=>$goods['item_id']));
											$detail = url('Product', 'detail', null, '', array('item_id'=>$goods['item_id']));
										?>
										<li>
											<a class="goods_item" href="<?=$detail?>">
												<div class="act_pic"><img src="<?=$goods['picimg']?>" /></div>
												<div class="act_name"><?=$goods['name']?></div>
												<div class="act_price"><span class="act_now_price"><i>¥</i><span><?=$goods['item_unit_price']?></span></span><span class="act_old_price"><i>¥</i><span><?=$goods['item_market_price']?></span></span></div>
											</a>
										</li>
										<?php endforeach; ?>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
				</div>
				<?php elseif (1107 == $module_id):?>
				<!---  拼团活动   --->
				<div class="wrap pintuan clearfix">
					<div class="title"><?=__('限时拼团')?>&nbsp;<span><?=__('限时拼团')?></span></div>
					<div class="pintuan_goods">
						<?php foreach($pm_json['tabs'][0]['items'] as $k=>$goods):?>
						<?php
							$url = url('Product', 'quick', null, '', array('item_id'=>$goods['item_id']));
							$detail = url('Product', 'detail', null, '', array('item_id'=>$goods['item_id']));
							
							if($k < 4){
						?>
						<a href="<?=$detail?>" <?php if($k == 3):?>class="last_item"<?php endif; ?>>
							<div class="goods_pic"><img src="<?=$goods['picimg']?>"></div>
							<div class="act_info">
								<p><?=__('距离本场结束')?></p>
								<p>
									<span class="day">89</span><strong> <?=__('天')?></strong>
									<span class="hour">00</span><strong> <?=__('时')?></strong>
									<span class="mini">58</span><strong> <?=__('分')?></strong>
									<span class="sec">21</span><strong> <?=__('秒')?></strong>
								</p>
								<p class="buy_cart"></p>
							</div>
							<div class="pname">
								<p class="name"><?=$goods['name']?></p>
								<p class="price"><i>¥</i><?=$goods['item_unit_price']?></p>
							</div>
							<div class="percentBar">
								<div class="barWrap">
									<b style="width:50%;"></b>
								</div>
								<div>
									<p class="fl"><?=__('限量3000件')?></p>
									<p class="fr"><?=__('剩余')?>50%</p>
								</div>
							</div>
						</a>
						<?php } ?>
						<?php endforeach; ?>
					</div>
				</div>
                <?php endif;?>

			<?php endforeach; ?>
		</div>
	</div>
