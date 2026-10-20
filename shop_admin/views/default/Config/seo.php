<link rel="stylesheet" href="<?=$this->css('plugins/icheck/skins/all', true)?>">

<div class="page-container">
	<div class="main-content">

	
            	<section class="content-header">
                     <div class="row">
                        <div class="col-sm-8">
                          
                           <ol class="breadcrumb">
							   <li>
							   <a href="javascript:;"><?=__('设置')?></a>
							    </li>
                               <li>
                                   <strong> <?=__('SEO设置')?></strong>
                               </li>
                           </ol>
                       </div>
                       <div class="col-sm-8">
                           <div class="title-action pull-right">
            

                           </div>
                       </div>
                     </div>
					 <p class="description" style = "padding-left: 10px">
                    <?=__('插入的变量必需包括花括号“{}”，当应用范围不支持该变量时，该变量将不会在前台显示(变量后边的分隔符也不会显示)，留空为系统默认设置，SEO自定义支持手写。以下是可用SEO变量:')?><br />
                    <?=__('站点名称 {site_name}，站点关键词 {site_meta_keyword}，站点描述 {site_meta_description}（应用范围：全站）')?><br />
                    <?=__('分类名称 {category_name}，（应用范围：文章分类页, 商品或者商品分类页）')?><br />
                   <?=__('名称 {name}，（应用范围：团购名称、商品名称、品牌名称、文章标题、分类名称, 店铺名称）')?> <br />
                    <?=__('关键词 {keyword}，（应用范围：商品关键词、文章关键词、店铺关键词）')?><br />
                    <?=__('简单描述 {description}，（应用范围：商品描述、文章摘要、店铺关键词，....）')?></p>
              </section>
 

        <div class="row">
			<div class="col-sm-6">
				<div class="panel panel-default">
					<div class="panel-heading">
						<div class="panel-title"><?=__('首页')?></div>
					</div>
					<div class="panel-body">
						<form method="post" enctype="multipart/form-data" id="site-seo-setting-form" name="site-seo-setting-form" class="form-horizontal">
							<input type="hidden" name="config_type[]" value="seo"/>

							<div class="form-group">
								<label class="col-sm-3 control-label" for="site_title">title</label>

								<div class="col-sm-8">
									<input class="form-control" name="seo[site_title]" id="site_title" value="<?= (@$data['site_title']['config_value']) ?>"/>
								</div>
							</div>
							

							<div class="form-group">
								<label class="col-sm-3 control-label" for="site_keywords">keywords</label>

								<div class="col-sm-8">
									<input class="form-control" name="seo[site_keywords]" id="site_keywords" value="<?= (@$data['site_keywords']['config_value']) ?>"/>
								</div>
							</div>
							

							<div class="form-group">
								<label class="col-sm-3 control-label" for="site_description">description</label>

								<div class="col-sm-8">
									<input class="form-control" name="seo[site_description]" id="site_description" value="<?= (@$data['site_description']['config_value']) ?>"/>
								</div>
							</div>

					

							<div class="form-group">
								
								<label class="col-sm-3 control-label"></label>

								<div class="col-sm-8">
									<a href="javascript:;" type="submit" class="btn btn-primary" id="submit-btn"><?=__('确定')?></a>
								</div>

							</div>
						</form>
					</div>
				</div>
			</div>

			<div class="col-sm-6">
				<div class="panel panel-default">
					<div class="panel-heading">
						<div class="panel-title"><?=__('店铺')?></div>
					</div>
					<div class="panel-body">
						<form method="post" enctype="multipart/form-data" id="store-seo-setting-form" name="site-seo-setting-form" class="form-horizontal">
							<input type="hidden" name="config_type[]" value="seo"/>

							<div class="form-group">
								<label class="col-sm-3 control-label" for="store_title">title</label>

								<div class="col-sm-8">
									<input class="form-control" name="seo[store_title]" id="store_title" value="<?= (@$data['store_title']['config_value']) ?>"/>
								</div>
							</div>
							

							<div class="form-group">
								<label class="col-sm-3 control-label" for="store_keywords">keywords</label>

								<div class="col-sm-8">
									<input class="form-control" name="seo[store_keywords]" id="store_keywords" value="<?= (@$data['store_keywords']['config_value']) ?>"/>
								</div>
							</div>
							

							<div class="form-group">
								<label class="col-sm-3 control-label" for="store_description">description</label>

								<div class="col-sm-8">
									<input class="form-control" name="seo[store_description]" id="store_description" value="<?= (@$data['store_description']['config_value']) ?>"/>
								</div>
							</div>

							<div class="form-group">
								<label class="col-sm-3 control-label"></label>

                                <div class="col-sm-4">
                                    <a href="javascript:;" type="submit" class="btn btn-primary" id="submit-btn"><?=__('确定')?></a>
                                </div>
                            </div>

							
						</form>
					</div>
				</div>
			</div>

		</div>


		<div class="row">

			<div class="col-sm-6">
				<div class="panel panel-default">
					<div class="panel-heading">
						<div class="panel-title"><?=__('商品')?></div>
					</div>
					<div class="panel-body">
						<form method="post" enctype="multipart/form-data" id="product-seo-setting-form" name="product-seo-setting-form" class="form-horizontal">
							<input type="hidden" name="config_type[]" value="seo"/>

							<div class="form-group">
								<label class="col-sm-3 control-label" for="product_title">title</label>

								<div class="col-sm-8">
									<input class="form-control" name="seo[product_title]" id="product_title" value="<?= (@$data['product_title']['config_value']) ?>"/>
								</div>
							</div>
							

							<div class="form-group">
								<label class="col-sm-3 control-label" for="product_keywords">keywords</label>

								<div class="col-sm-8">
									<input class="form-control" name="seo[product_keywords]" id="product_keywords" value="<?= (@$data['product_keywords']['config_value']) ?>"/>
								</div>
							</div>
							

							<div class="form-group">
								<label class="col-sm-3 control-label" for="product_description">description</label>

								<div class="col-sm-8">
									<input class="form-control" name="seo[product_description]" id="product_description" value="<?= (@$data['product_description']['config_value']) ?>"/>
								</div>
							</div>

							<div class="form-group">
								<label class="col-sm-3 control-label"></label>

                                <div class="col-sm-4">
                                    <a href="javascript:;" type="submit" class="btn btn-primary" id="submit-btn"><?=__('确定')?></a>
                                </div>
                            </div>
						</form>
					</div>
				</div>
			</div>

			<div class="col-sm-6">
				<div class="panel panel-default">
					<div class="panel-heading">
						<div class="panel-title"><?=__('分类')?></div>
					</div>
					<div class="panel-body">
						<form method="post" enctype="multipart/form-data" id="category-seo-setting-form" name="site-seo-setting-form" class="form-horizontal">
							<input type="hidden" name="config_type[]" value="seo"/>

							<div class="form-group">
								<label class="col-sm-3 control-label" for="category_title">title</label>

								<div class="col-sm-8">
									<input class="form-control" name="seo[category_title]" id="category_title" value="<?= (@$data['category_title']['config_value']) ?>"/>
								</div>
							</div>
							

							<div class="form-group">
								<label class="col-sm-3 control-label" for="category_keywords">keywords</label>

								<div class="col-sm-8">
									<input class="form-control" name="seo[category_keywords]" id="category_keywords" value="<?= (@$data['category_keywords']['config_value']) ?>"/>
								</div>
							</div>
							

							<div class="form-group">
								<label class="col-sm-3 control-label" for="category_description">description</label>

								<div class="col-sm-8">
									<input class="form-control" name="seo[category_description]" id="category_description" value="<?= (@$data['category_description']['config_value']) ?>"/>
								</div>
							</div>

							<div class="form-group">
								<label class="col-sm-3 control-label"></label>

                                <div class="col-sm-4">
                                    <a href="javascript:;" type="submit" class="btn btn-primary" id="submit-btn"><?=__('确定')?></a>
                                </div>
                            </div>
						</form>
					</div>
				</div>
			</div>
		</div>

		<div class="row">

			<div class="col-sm-6">
				<div class="panel panel-default">
					<div class="panel-heading">
						<div class="panel-title"><?=__('品牌')?></div>
					</div>
					<div class="panel-body">
						<form method="post" enctype="multipart/form-data" id="brand-seo-setting-form" name="brand-seo-setting-form" class="form-horizontal">
							<input type="hidden" name="config_type[]" value="seo"/>

							<div class="form-group">
								<label class="col-sm-3 control-label" for="brand_title">title</label>

								<div class="col-sm-8">
									<input class="form-control" name="seo[brand_title]" id="brand_title" value="<?= (@$data['brand_title']['config_value']) ?>"/>
								</div>
							</div>
							

							<div class="form-group">
								<label class="col-sm-3 control-label" for="brand_keywords">keywords</label>

								<div class="col-sm-8">
									<input class="form-control" name="seo[brand_keywords]" id="brand_keywords" value="<?= (@$data['brand_keywords']['config_value']) ?>"/>
								</div>
							</div>
							

							<div class="form-group">
								<label class="col-sm-3 control-label" for="brand_description">description</label>

								<div class="col-sm-8">
									<input class="form-control" name="seo[brand_description]" id="brand_description" value="<?= (@$data['brand_description']['config_value']) ?>"/>
								</div>
							</div>

							<div class="form-group">
								<label class="col-sm-3 control-label"></label>

                                <div class="col-sm-4">
                                    <a href="javascript:;" type="submit" class="btn btn-primary" id="submit-btn"><?=__('确定')?></a>
                                </div>
                            </div>
						</form>
					</div>
				</div>
			</div>


			<div class="col-sm-6">
				<div class="panel panel-default">
					<div class="panel-heading">
						<div class="panel-title">SNS</div>
					</div>
					<div class="panel-body">
						<form method="post" enctype="multipart/form-data" id="sns-seo-setting-form" name="site-seo-setting-form" class="form-horizontal">
							<input type="hidden" name="config_type[]" value="seo"/>
							<div class="form-group">
								<label class="col-sm-3 control-label" for="sns_title">title</label>
								<div class="col-sm-8">
									<input class="form-control" name="seo[sns_title]" id="sns_title" value="<?= (@$data['sns_title']['config_value']) ?>" />
								</div>
							</div>
							

							<div class="form-group">
								<label class="col-sm-3 control-label" for="sns_keywords">keywords</label>
								<div class="col-sm-8">
									<input class="form-control" name="seo[sns_keywords]" id="sns_keywords" value="<?= (@$data['sns_keywords']['config_value']) ?>" />
								</div>
							</div>
							

							<div class="form-group">
								<label class="col-sm-3 control-label" for="sns_description">description</label>
								<div class="col-sm-8">
									<input class="form-control" name="seo[sns_description]" id="sns_description" value="<?= (@$data['sns_description']['config_value']) ?>" />
								</div>
							</div>

							<div class="form-group">
								<label class="col-sm-3 control-label"></label>

                                <div class="col-sm-4">
                                    <a href="javascript:;" type="submit" class="btn btn-primary" id="submit-btn"><?=__('确定')?></a>
                                </div>
                            </div>
						</form>
					</div>
				</div>
			</div>
		</div>

		<div class="row">
			<div class="col-sm-6">
				<div class="panel panel-default">
					<div class="panel-heading">
						<div class="panel-title"><?=__('文章')?></div>
					</div>
					<div class="panel-body">
						<form method="post" enctype="multipart/form-data" id="article-seo-setting-form" name="article-seo-setting-form" class="form-horizontal">
							<input type="hidden" name="config_type[]" value="seo"/>
							<div class="form-group">
								<label class="col-sm-3 control-label" for="article_title">title</label>
								<div class="col-sm-8">
									<input class="form-control" name="seo[article_title]" id="article_title" value="<?= (@$data['article_title']['config_value']) ?>" />
								</div>
							</div>
							

							<div class="form-group">
								<label class="col-sm-3 control-label" for="article_keywords">keywords</label>
								<div class="col-sm-8">
									<input class="form-control" name="seo[article_keywords]" id="article_keywords" value="<?= (@$data['article_keywords']['config_value']) ?>" />
								</div>
							</div>
							

							<div class="form-group">
								<label class="col-sm-3 control-label" for="article_description">description</label>
								<div class="col-sm-8">
									<input class="form-control" name="seo[article_description]" id="article_description" value="<?= (@$data['article_description']['config_value']) ?>" />
								</div>
							</div>
							
							<div class="form-group">
								<label class="col-sm-3 control-label" for="article_content_title"><?=__('文章内容 title')?></label>
								<div class="col-sm-8">
									<input class="form-control" name="seo[article_content_title]" id="article_content_title" value="<?= (@$data['article_content_title']['config_value']) ?>" />
								</div>
							</div>
							

							<div class="form-group">
								<label class="col-sm-3 control-label" for="article_content_keywords"><?=__('文章内容 keywords')?></label>
								<div class="col-sm-8">
									<input class="form-control" name="seo[article_content_keywords]" id="article_content_keywords" value="<?= (@$data['article_content_keywords']['config_value']) ?>" />
								</div>
							</div>
							

							<div class="form-group">
								<label class="col-sm-3 control-label" for="article_content_description"><?=__('文章内容 description')?></label>
								<div class="col-sm-8">
									<input class="form-control" name="seo[article_content_description]" id="article_content_description" value="<?= (@$data['article_content_description']['config_value']) ?>" />
								</div>
							</div>

							<div class="form-group">
								<label class="col-sm-3 control-label"></label>

                                <div class="col-sm-4">
                                    <a href="javascript:;" type="submit" class="btn btn-primary" id="submit-btn"><?=__('确定')?></a>
                                </div>
                            </div>
						</form>
					</div>
				</div>
			</div>

			<div class="col-sm-6">
				<div class="panel panel-default">
					<div class="panel-heading">
						<div class="panel-title"><?=__('团购')?></div>
					</div>
					<div class="panel-body">
						<form method="post" enctype="multipart/form-data" id="gb-seo-setting-form" name="gb-seo-setting-form" class="form-horizontal">
							<input type="hidden" name="config_type[]" value="seo"/>
							<div class="form-group">
								<label class="col-sm-3 control-label" for="gb_title">title</label>
								<div class="col-sm-8">
									<input class="form-control" name="seo[gb_title]" id="gb_title" value="<?= (@$data['gb_title']['config_value']) ?>" />
								</div>
							</div>
							

							<div class="form-group">
								<label class="col-sm-3 control-label" for="gb_keywords">keywords</label>
								<div class="col-sm-8">
									<input class="form-control" name="seo[gb_keywords]" id="gb_keywords" value="<?= (@$data['gb_keywords']['config_value']) ?>" />
								</div>
							</div>
							

							<div class="form-group">
								<label class="col-sm-3 control-label" for="gb_description">description</label>
								<div class="col-sm-8">
									<input class="form-control" name="seo[gb_description]" id="gb_description" value="<?= (@$data['gb_description']['config_value']) ?>" />
								</div>
							</div>

							
							<div class="form-group">
								<label class="col-sm-3 control-label" for="gb_content_title"><?=__('团购内容')?> title</label>
								<div class="col-sm-8">
									<input class="form-control" name="seo[gb_content_title]" id="gb_content_title" value="<?= (@$data['gb_content_title']['config_value']) ?>" />
								</div>
							</div>
							

							<div class="form-group">
								<label class="col-sm-3 control-label" for="gb_content_keywords"><?=__('团购内容')?> keywords</label>
								<div class="col-sm-8">
									<input class="form-control" name="seo[gb_content_keywords]" id="gb_content_keywords" value="<?= (@$data['gb_content_keywords']['config_value']) ?>" />
								</div>
							</div>
							

							<div class="form-group">
								<label class="col-sm-3 control-label" for="gb_content_description"><?=__('团购内容')?> description</label>
								<div class="col-sm-8">
									<input class="form-control" name="seo[gb_content_description]" id="gb_content_description" value="<?= (@$data['gb_content_description']['config_value']) ?>" />
								</div>
							</div>
							<div class="form-group">
								<label class="col-sm-3 control-label"></label>

                                <div class="col-sm-4">
                                    <a href="javascript:;" type="submit" class="btn btn-primary" id="submit-btn"><?=__('确定')?></a>
                                </div>
                            </div>
						</form>
					</div>
				</div>
			</div>
		</div>


		<div class="row">

			<div class="col-sm-6">
				<div class="panel panel-default">
					<div class="panel-heading">
						<div class="panel-title"><?=__('积分')?></div>
					</div>
					<div class="panel-body">
						<form method="post" enctype="multipart/form-data" id="point-seo-setting-form" name="point-seo-setting-form" class="form-horizontal">
							<input type="hidden" name="config_type[]" value="seo"/>

							<div class="form-group">
								<label class="col-sm-3 control-label" for="point_title">title</label>

								<div class="col-sm-8">
									<input class="form-control" name="seo[point_title]" id="point_title" value="<?= (@$data['point_title']['config_value']) ?>"/>
								</div>
							</div>
							

							<div class="form-group">
								<label class="col-sm-3 control-label" for="point_keywords">keywords</label>

								<div class="col-sm-8">
									<input class="form-control" name="seo[point_keywords]" id="point_keywords" value="<?= (@$data['point_keywords']['config_value']) ?>"/>
								</div>
							</div>
							

							<div class="form-group">
								<label class="col-sm-3 control-label" for="point_description">description</label>

								<div class="col-sm-8">
									<input class="form-control" name="seo[point_description]" id="point_description" value="<?= (@$data['point_description']['config_value']) ?>"/>
								</div>
							</div>

							
							<div class="form-group">
								<label class="col-sm-3 control-label" for="point_content_title"><?=__('积分中心商品内容')?> title</label>
								<div class="col-sm-8">
									<input class="form-control" name="seo[point_content_title]" id="point_content_title" value="<?= (@$data['point_content_title']['config_value']) ?>" />
								</div>
							</div>
							

							<div class="form-group">
								<label class="col-sm-3 control-label" for="point_content_keywords"><?=__('积分中心商品内容')?> keywords</label>
								<div class="col-sm-8">
									<input class="form-control" name="seo[point_content_keywords]" id="point_content_keywords" value="<?= (@$data['point_content_keywords']['config_value']) ?>" />
								</div>
							</div>
							

							<div class="form-group">
								<label class="col-sm-3 control-label" for="point_content_description"><?=__('积分中心商品内容')?> description</label>
								<div class="col-sm-8">
									<input class="form-control" name="seo[point_content_description]" id="point_content_description" value="<?= (@$data['point_content_description']['config_value']) ?>" />
								</div>
							</div>

							<div class="form-group">
								<label class="col-sm-3 control-label"></label>

                                <div class="col-sm-4">
                                    <a href="javascript:;" type="submit" class="btn btn-primary" id="submit-btn"><?=__('确定')?></a>
                                </div>
                            </div>

						</form>
					</div>
				</div>
			</div>
			<div class="col-sm-6">
			</div>
		</div>

	</div>
</div>
<script type="text/javascript">

</script>

<script type="text/javascript" src="<?=$this->js('controllers/config')?>" charset="utf-8"></script>
