<link rel="stylesheet" href="<?=$this->css('plugins/icheck/skins/all', true)?>">
<link rel="stylesheet" href="<?=$this->css('plugins/multiselect/css/multi-select', true)?>">
<link rel="stylesheet" href="<?=$this->css('plugins/select2/select2-new', true)?>">
<link rel="stylesheet" href="<?=$this->css('plugins/select2/select2-bootstrap', true)?>">

<div class="page-container">
    <div class="main-content">
        <div class="page-title">
            <div class="title-env">
                <p class="description"><?= __('店铺搜索设置-热搜词与默认词设设置') ?></p>
            </div>
        </div>

		<div class="row">
			<div class="col-sm-6">
				<div class="panel panel-default">
					<div class="panel-heading">
						<div class="panel-title">默认搜索</div>
					</div>
					<div class="panel-body">

						<form method="post" enctype="multipart/form-data" id="default-search-setting-form" name="default-search-setting-form"
							  class="form-horizontal">
							<input type="hidden" name="config_type[]" value="search"/>

							<div class="form-group">
								<div class="grid-wrap">
									<table id="grid"></table>
									<div id="grid-pager"></div>
								</div>
							</div>
							<div class="form-group">
								<a type="submit"
								   class="btn btn-primary btn-single btn-block btn-icon btn-icon-standalone"
								   id="submit-btn">
									<i class="fa-pencil"></i>
									<span>修改</span>
								</a>
							</div>
						</form>
					</div>
				</div>
			</div>

			<div class="col-sm-6">
				<div class="panel panel-default">
					<div class="panel-heading">
						<div class="panel-title">热门搜索</div>
					</div>
					<div class="panel-body">
						<form role="form" method="post" enctype="multipart/form-data" id="hot-search-setting-form" name="hot-search-setting-form"
							  class="form-horizontal">
							<input type="hidden" name="config_type[]" value="search"/>
							<div class="form-group">
								<label class="col-sm-2 control-label" for="search_hot_words">热门搜索默认词</label>
								<div class="col-sm-10">
									<input type="text" class="form-control" id="search_hot_words" name="search[search_hot_words]" data-role="tagsinput" value="<?=implode(',', $data['search_hot_words']['config_value'])?>" />
									<p class="help-block">搜索默认词设置后，将显示在前台搜索框下面，前台点击时直接作为关键词进行搜索，多个关键词间请用半角逗号 "," 隔开
									</p></div>
							</div>

							<div class="form-group-separator"></div>
							<div class="form-group">
								<label class="control-label" for="tagsinput-1">Custom tag color</label>

								<script type="text/javascript">
									jQuery(document).ready(function($)
									{
										var i = -1,
											colors = ['primary', 'secondary', 'red', 'blue', 'warning', 'success', 'purple'];

										colors = shuffleArray(colors);

										$("#tagsinput-2").tagsinput({
											tagClass: function()
											{
												i++;
												return "label label-" + colors[i%colors.length];
											}
										});
									});

									// Just for demo purpose
									function shuffleArray(array)
									{
										for (var i = array.length - 1; i > 0; i--)
										{
											var j = Math.floor(Math.random() * (i + 1));
											var temp = array[i];
											array[i] = array[j];
											array[j] = temp;
										}
										return array;
									}
								</script>
								<input type="text" class="form-control" id="tagsinput-2" value="Sample tag, Another great tag, Awesome!, Every time, Different Color" />
							</div>

							<div class="form-group-separator"></div>

							<div class="form-group">
								<a type="submit"
								   class="btn btn-primary btn-single btn-block btn-icon btn-icon-standalone"
								   id="submit-btn">
									<i class="fa-pencil"></i>
									<span>修改</span>
								</a>
							</div>
						</form>
					</div>
				</div>
			</div>

		</div>

		<div class="form-group">
            <div class="col-md-12">
                <div class="tabs-vertical-env">
                    <div class="tab-content">
                        <div class="tab-pane" id="tab-suggest">
                            <div class="wrapper page">
                            </div>
                        </div>
                        <div class="tab-pane active" id="tab-hot-search">
						</div>
                        

						<div class="tab-pane" id="tab-select2">

							<form role="form">

								<div class="form-group">
									<label class="control-label">Select list</label>

									<script type="text/javascript">
										jQuery(document).ready(function($)
										{
											$("#s2example-1").select2({
												theme: "bootstrap",
												placeholder: 'Select your country...',
												allowClear: true
											}).on('select2-open', function()
											{
												// Adding Custom Scrollbar
												$(this).data('select2').results.addClass('overflow-hidden').perfectScrollbar();
											});

										});
									</script>

									<select class="form-control" id="s2example-1" style="width:100%;">
										<option></option>
										<optgroup label="North America">
											<option>Alabama</option>
											<option>Alaska</option>
											<option>Arizona</option>
											<option>Arkansas</option>
											<option>California</option>
											<option>Colorado</option>
											<option>Connecticut</option>
											<option>Delaware</option>
											<option>Florida</option>
											<option>Georgia</option>
											<option>Hawaii</option>
											<option>Idaho</option>
											<option>Illinois</option>
											<option>Indiana</option>
											<option>Iowa</option>
											<option>Kansas</option>
											<option>Kentucky[C]</option>
											<option>Louisiana</option>
											<option>Maine</option>
											<option>Maryland</option>
											<option>Massachusetts[D]</option>
											<option>Michigan</option>
											<option>Minnesota</option>
											<option>Mississippi</option>
											<option>Missouri</option>
											<option>Montana</option>
											<option>Nebraska</option>
											<option>Nevada</option>
											<option>New Hampshire</option>
											<option>New Jersey</option>
											<option>New Mexico</option>
											<option>New York</option>
											<option>North Carolina</option>
											<option>North Dakota</option>
											<option>Ohio</option>
											<option>Oklahoma</option>
											<option>Oregon</option>
											<option>Pennsylvania[E]</option>
											<option>Rhode Island[F]</option>
											<option>South Carolina</option>
											<option>South Dakota</option>
											<option>Tennessee</option>
											<option>Texas</option>
											<option>Utah</option>
											<option>Vermont</option>
											<option>Virginia[G]</option>
											<option>Washington</option>
											<option>West Virginia</option>
											<option>Wisconsin</option>
											<option>Wyoming</option>
										</optgroup>
										<optgroup label="Europe">
											<option>Albania</option>
											<option>Andorra</option>
											<option>Armenia</option>
											<option>Austria</option>
											<option>Azerbaijan</option>
											<option>Belarus</option>
											<option>Belgium</option>
											<option>Bosnia & Herzegovina</option>
											<option>Bulgaria</option>
											<option>Croatia</option>
											<option>Cyprus</option>
											<option>Czech Republic</option>
											<option>Denmark</option>
											<option>Estonia</option>
											<option>Finland</option>
											<option>France</option>
											<option>Georgia</option>
											<option>Germany</option>
											<option>Greece</option>
											<option>Hungary</option>
											<option>Iceland</option>
											<option>Ireland</option>
											<option>Italy</option>
											<option>Kosovo</option>
											<option>Latvia</option>
											<option>Liechtenstein</option>
											<option>Lithuania</option>
											<option>Luxembourg</option>
											<option>Macedonia</option>
											<option>Malta</option>
											<option>Moldova</option>
											<option>Monaco</option>
											<option>Montenegro</option>
											<option>The Netherlands</option>
											<option>Norway</option>
											<option>Poland</option>
											<option>Portugal</option>
											<option>Romania</option>
											<option>Russia</option>
											<option>San Marino</option>
											<option>Serbia</option>
											<option>Slovakia</option>
											<option>Slovenia</option>
											<option>Spain</option>
											<option>Sweden</option>
											<option>Switzerland</option>
											<option>Turkey</option>
											<option>Ukraine</option>
											<option>United Kingdom</option>
											<option>Vatican City (Holy See)</option>
										</optgroup>
										<optgroup label="Asia">
											<option>Afghanistan</option>
											<option>Bahrain</option>
											<option>Bangladesh</option>
											<option>Bhutan</option>
											<option>Brunei</option>
											<option>Cambodia</option>
											<option>China</option>
											<option>East Timor</option>
											<option>India</option>
											<option>Indonesia</option>
											<option>Iran</option>
											<option>Iraq</option>
											<option>Israel</option>
											<option>Japan</option>
											<option>Jordan</option>
											<option>Kazakhstan</option>
											<option>Korea North</option>
											<option>Korea South</option>
											<option>Kuwait</option>
											<option>Kyrgyzstan</option>
											<option>Laos</option>
											<option>Lebanon</option>
											<option>Malaysia</option>
											<option>Maldives</option>
											<option>Mongolia</option>
											<option>Myanmar (Burma)</option>
											<option>Nepal</option>
											<option>Oman</option>
											<option>Pakistan</option>
											<option>The Philippines</option>
											<option>Qatar</option>
											<option>Russia</option>
											<option>Saudi Arabia</option>
											<option>Singapore</option>
											<option>Sri Lanka</option>
											<option>Syria</option>
											<option>Taiwan</option>
											<option>Tajikistan</option>
											<option>Thailand</option>
											<option>Turkey</option>
											<option>Turkmenistan</option>
											<option>United Arab Emirates</option>
											<option>Uzbekistan</option>
											<option>Vietnam</option>
											<option>Yemen</option>
										</optgroup>
									</select>


								</div>

								<div class="form-group">
									<label class="control-label">Multiple select</label>


									<script type="text/javascript">
										jQuery(document).ready(function($)
										{
											$("#s2example-2").select2({
												placeholder: 'Choose your favorite US Countries',
												allowClear: true
											}).on('select2-open', function()
											{
												// Adding Custom Scrollbar
												$(this).data('select2').results.addClass('overflow-hidden').perfectScrollbar();
											});

										});
									</script>

									<select class="form-control" id="s2example-2" multiple  style="width:100%;">
										<option></option>
										<optgroup label="United States">
											<option>Alabama</option>
											<option>Alaska</option>
											<option>Arizona</option>
											<option>Arkansas</option>
											<option selected>California</option>
											<option>Colorado</option>
											<option>Connecticut</option>
											<option>Delaware</option>
											<option selected>Florida</option>
											<option>Georgia</option>
											<option>Hawaii</option>
											<option>Idaho</option>
											<option>Illinois</option>
											<option>Indiana</option>
											<option>Iowa</option>
											<option>Kansas</option>
											<option>Kentucky[C]</option>
											<option>Louisiana</option>
											<option>Maine</option>
											<option>Maryland</option>
											<option>Massachusetts[D]</option>
											<option>Michigan</option>
											<option>Minnesota</option>
											<option>Mississippi</option>
											<option>Missouri</option>
											<option>Montana</option>
											<option>Nebraska</option>
											<option>Nevada</option>
											<option>New Hampshire</option>
											<option>New Jersey</option>
											<option>New Mexico</option>
											<option>New York</option>
											<option>North Carolina</option>
											<option>North Dakota</option>
											<option>Ohio</option>
											<option>Oklahoma</option>
											<option>Oregon</option>
											<option>Pennsylvania[E]</option>
											<option>Rhode Island[F]</option>
											<option>South Carolina</option>
											<option>South Dakota</option>
											<option>Tennessee</option>
											<option>Texas</option>
											<option>Utah</option>
											<option>Vermont</option>
											<option>Virginia[G]</option>
											<option selected>Washington</option>
											<option>West Virginia</option>
											<option>Wisconsin</option>
											<option>Wyoming</option>
										</optgroup>
									</select>

								</div>

								<div class="form-group">
									<label class="control-label">Templating</label>

									<script type="text/javascript">
										jQuery(document).ready(function($)
										{
											$("#s2example-3").select2({
												placeholder: 'Select country...',
												allowClear: true,
												minimumResultsForSearch: -1, // Hide the search bar
												formatResult: function(state)
												{
													return '<div style="background:url(http://www.geonames.org/flags/x/' + state.id + '.gif) no-repeat center center;background-size:100%;display:inline-block;position:relative;width:20px;height:15px;margin-right: 10px;top:2px;"></div>'
														+ state.text;
												}
											}).on('select2-open', function()
											{
												// Adding Custom Scrollbar
												$(this).data('select2').results.addClass('overflow-hidden').perfectScrollbar();
											});
										});
									</script>

									<select class="form-control" id="s2example-3"  style="width:100%;">
										<option></option>
										<option value="al">Albania</option>
										<option value="au">Australia</option>
										<option value="bd">Bandgladesh</option>
										<option value="br">Brasil</option>
										<option value="ca">Canada</option>
										<option value="cn">China</option>
										<option value="de">Germany</option>
										<option value="fr">France</option>
										<option value="gr">Greece</option>
										<option value="jp">Japan</option>
										<option value="xk">Kosovo</option>
										<option value="nl">Netherlands</option>
										<option value="no">Norway</option>
										<option value="ru">Russia</option>
										<option value="se">Sweden</option>
										<option value="tr">Turkey</option>
										<option value="uk">United Kingdom</option>
										<option value="us">United States</option>
									</select>

								</div>

								<div class="form-group">
									<label class="control-label">Remote Data</label>
									<script type="text/javascript">
										jQuery(document).ready(function($)
										{
											/*
											 data: function(){
											 if(defaultPage.SYSTEM.categoryInfo && defaultPage.SYSTEM.categoryInfo[typeNumber])
											 {
											 return defaultPage.SYSTEM.categoryInfo[typeNumber];
											 }
											 else
											 {
											 return SYS.CONFIG.index_url + '?ctl=Category&met=lists&typ=json&isDelete=2&type_number=' + typeNumber;
											 }
											 }
											* */

											var data = [{ id: 0, text: 'enhancement' }, { id: 1, text: 'bug' }, { id: 2, text: 'duplicate' }, { id: 3, text: 'invalid' }, { id: 4, text: 'wontfix' }];
											$("#s2example-4").select2({
												theme: "bootstrap",
												data: data
											})


											$("#s2example-5").select2({
												minimumInputLength: 1,
												placeholder: 'Search',
												ajax: {
													url: SYS.CONFIG.index_url + '?ctl=Category&met=lists&typ=json&isDelete=2&type_number=date_format',
													dataType: 'json',
													quietMillis: 100,
													data: function(term, page) {
														return {
															limit: -1,
															q: term
														};
													},
													results: function(data, page ) {
														return { results: data.data.items }
													}
												},
												formatResult: function(student) {
													return "<div class='select2-user-result'>" + student.name + "</div>";
												},
												formatSelection: function(student) {
													return  student.name;
												}

											});


											/*
											$("#s2example-6").select2({
												ajax: {
													url: SYS.CONFIG.index_url + '?ctl=Category&met=lists&typ=json&isDelete=2&type_number=date_format',
													dataType: 'json',
													delay: 250,
													data: function (params) {
														return {
															q: params.term, // search term
															page: params.page
														};
													},
													processResults: function (data, params) {
														// parse the results into the format expected by Select2
														// since we are using custom formatting functions we do not need to
														// alter the remote JSON data, except to indicate that infinite
														// scrolling can be used
														params.page = params.page || 1;

														return {
															results: data.data.items,
															pagination: {
																more: (params.page * 30) < data.total_count
															}
														};
													},
													cache: true
												},
												escapeMarkup: function (markup) { return markup; }, // let our custom formatter work
												minimumInputLength: 1,
												//templateResult: formatRepo, // omitted for brevity, see the source of this page
												//templateSelection: formatRepoSelection // omitted for brevity, see the source of this page
											});
											*/
										});

									</script>

									<input type="hidden" class="form-control" name="s2example-4" id="s2example-4" value="1"  style="width:100%;" />
									<input type="hidden" class="form-control" name="s2example-5" id="s2example-5" value="Y-m-d"   style="width:100%;" />

									<select id="s2example-6" class="form-control">
										<option value="Y-m-d" selected="selected">Y-m-d</option>
									</select>



								</div>

							</form>

						</div>


						<div class="tab-pane" id="tab-multiple_select">

							<form role="form" class="form-horizontal">

								<div class="form-group">
									<label class="col-sm-3 control-label" for="tagsinput-1">Multi-select List</label>

									<div class="col-sm-9">

										<script type="text/javascript">
											jQuery(document).ready(function($)
											{
												$("#multi-select").multiSelect({
													afterInit: function()
													{
														// Add alternative scrollbar to list
														this.$selectableContainer.add(this.$selectionContainer).find('.ms-list').perfectScrollbar();
													},
													afterSelect: function()
													{
														// Update scrollbar size
														this.$selectableContainer.add(this.$selectionContainer).find('.ms-list').perfectScrollbar('update');
													}
												});
											});
										</script>
										<select class="form-control" multiple="multiple" id="multi-select" name="my-select[]">
											<option value="1">Silky Door</option>
											<option value="2">The Absent Twilight</option>
											<option value="3">Tales of Flames</option>
											<option value="4">The Princess's Dream</option>
											<option value="5">The Fairy of the Wind</option>
											<option value="6">Children in the Boy</option>
											<option value="7">Frozen Savior</option>
											<option value="8">The Missing Thorns</option>
											<option value="9">Healing of Serpent</option>
											<option value="10">The Voyagers's Girlfriend</option>
											<option value="11">The Nothing of the Gate</option>
											<option value="12">Healing in the Scent</option>
											<option value="13">Final Twins</option>
											<option value="14">The Willing Rose</option>
											<option value="15">Thorn of Emperor</option>
											<option value="16" selected>The Predator's Pirates</option>
											<option value="17">The Lord of the Girl</option>
											<option value="18" selected>Flowers in the Spirit</option>
											<option value="19" selected>Healing in the Silence</option>
											<option value="20">Planet of Bridges</option>
										</select>

									</div>
								</div>

							</form>

						</div>
                    </div>
                    
                    <ul class="nav tabs-vertical">
						<li  class="active"><a href="#tab-hot-search" data-toggle="tab">热门搜索</a></li>
                        <li><a href="#tab-suggest" data-toggle="tab">推荐搜索</a></li>
                        <li><a href="#tab-select2" data-toggle="tab">select2</a></li>
                        <li><a href="#tab-multiple_select" data-toggle="tab">Multiple select</a></li>
                    </ul>
                
                </div>
            </div>
        
        </div>
    </div>
</div>
<script type="text/javascript">
	var  suggest_search_data = <?=encode_json($data['suggest_search_words']['config_value'])?>;
</script>
<script type="text/javascript" src="<?=$this->js('plugins/tagsinput/bootstrap-tagsinput.min', true)?>" charset="utf-8"></script>
<script type="text/javascript" src="<?=$this->js('plugins/multiselect/js/jquery.multi-select', true)?>" charset="utf-8"></script>
<script type="text/javascript" src="<?=$this->js('plugins/select2/js/select2.full', true)?>" charset="utf-8"></script>
<script type="text/javascript" src="<?=$this->js('controllers/config')?>" charset="utf-8"></script>
