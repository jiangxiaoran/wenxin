<style>
.image_list .image_item{
	height: 50px;
    width: auto;
    margin: auto;
    display: block;
}
.shop_name {
    display: block;
    margin-bottom: 6px;
    font-size: 12px;
    color: #999;
    padding: 0 3px;
    line-height: 20px;
}
    .input-serach{
        border: 1px solid #e13c41;
        width: 450px;
        height: 45px;
        margin-left: 30%;
        padding-left: 15px;
        display: inline-block;
        float: left
    }
.btn-search {
    display: inline-block;
    width: 50px;

    height: 45px;
    background-color: #e13c41;
    float: left;
    background-image: url(<?=($this->img( 'header_search.png'));?>);
    background-position: center center;
    background-size: 50%;
    background-repeat: no-repeat;
    border-top-right-radius: 5px;
    border-bottom-right-radius: 5px;
}
</style>



	<div class="lists wrap clearfix">

        <div s>
            <input type="text" class="input-serach" name="keywords" value="手机" style="border-right: none" placeholder="手机">
            <button type="submit" class="btn-search"></button>
        </div>
		<div class="right_goods" style="width: 100%;">


			<div class="center_column clearfix" id="center_column">
				<?php if ($data['items']):?>
				<div id="view-product-list" class="view-product-list clearfix">
					<ul class="goods_list">
						<?php foreach ($data['items'] as $item): ?>
						<li class="goods_item">
							<div class="goods_wrap">
								<div class="p-img">

									<a  class="item_link"  href="<?= url('Product', 'detail', '',
											'item_id=' . $item['item_id']) ?>">
										<img class="img-responsive" data-original="<?=img($item['product_image'], 268, 268)?>"/>
									</a>
								</div>
								<div class="p-name">
									<?= @$item['product_name'] ?>
								</div>
                                <div class="store-item">
                                    <?=@$item['store_name'] ?>
                                </div>

								<div class="p-price">
									<span class="now_price"><i>¥</i><span><?=@$item['product_unit_price'] ?></span></span>
									<span class="cart add-to-cart"><a title="<?=__('选择')?>" href="#add" data-item_id="<?=$item['item_id']?>"><?=__('加入购物车')?></a></span>
								</div>


							</div>
						</li>

						<?php endforeach; ?>
					</ul>
				</div>

				<div class="sortPagiBar">
					<div class="bottom-pagination">
						<nav>
							<?php
							$tmp = $_GET;
							$item=$_POST;
							if($item['keywords'])
                            {
                                $tmp['keywords']=$item['keywords'];
                            }
//echo "<pre>";print_r($tmp);die;
							unset($tmp['page']);
							echo Zero_Page::multipage($data['total'], $data['page'], $tmp);
							?>
						</nav>
					</div>
				</div>
				<?php else:?>
					<div class="no_content"><p><?=__('对不起，对应商品分类或筛选组合下没有商品!')?></p></div>
				<?php endif;?>
			</div>
		</div>
	</div>


<?php $this->lazyJs('jquery-ui.min', true) ?>
<?php //$this->lazyJs('list') ?>

<script>
    $(function(){
        productList('',1);

        var page = 1;
        var keywords = '';
        function productList(keywords,page) {
            var data = {keywords: keywords,page:page};
            $.ajax({
                type: "POST",
                url: SYS.CONFIG.index_url + '?ctl=User_Declare&met=productLists&typ=json',
                data: data,
                dataType: 'json',
                async: true,
                timeout: 1e4,
                error: function () {
                    alert("failure");
                },

                success: function (data) {
                    if (data.status == 200) {
                        console.log(data)

                    }

                }
            });
        }
    })
</script>
