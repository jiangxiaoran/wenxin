<link rel="stylesheet" href="<?=$this->css('plugins/icheck/skins/all', true)?>">
<link rel="stylesheet" href="<?=$this->css('plugins/multiselect/css/multi-select', true)?>">
<link rel="stylesheet" href="<?=$this->css('plugins/select2/select2-new', true)?>">
<link rel="stylesheet" href="<?=$this->css('plugins/select2/select2-bootstrap', true)?>">

<div class="page-container">
    <div class="main-content">
        <div class="page-title">
            
            <div class="title-env">
                <h1 class="title"><?= __('站点设置') ?></h1>
                
                <p class="description"><?= __('站点设置-网站全局内容基本选项设置') ?></p>
            </div>
            
            <div class="breadcrumb-env">
                
                <ol class="breadcrumb bc-1">
                    <li>
                        <a href="dashboard-1.html"><i class="fa-home"></i>Home</a>
                    </li>
                    <li>
                        
                        <a href="dashboard-1.html">Dashboard</a>
                    </li>
                    <li class="active">

						<a href="dashboard-1.html" data-toggle="tab-max">全屏</a>
                        <strong>Update Highlights</strong>
                    </li>
                </ol>
            
            </div>
        </div>
        
        <div class="form-group">
            <div class="col-md-12">
                <div class="tabs-vertical-env">
                    <div class="tab-content">
                        <div class="tab-pane active" id="tab-site">
                            <div class="wrapper page">
                                <form method="post" enctype="multipart/form-data" id="site-setting-form" name="form1"
                                      class="form-horizontal">
                                    <input type="hidden" name="config_type[]" value="site"/>
                                    <div class="form-group">
                                        <label class="col-sm-2 control-label" for="site_name">网站名称</label>
                                        
                                        <div class="col-sm-10">
                                            <input id="site_name" name="site[site_name]"
                                                   value="<?= ($data['site_name']['config_value']) ?>"
                                                   class="form-control" type="text"/>
                                            <p class="help-block">网站名称，将显示在前台顶部欢迎信息等位置</p>
                                        </div>
                                    </div>
                                    <div class="form-group-separator"></div>
                                    
                                    
                                    <div class="form-group">
                                        <label class="col-sm-2 control-label" for="theme_id_wrap">网站默认模板</label>
                                        <div class="col-sm-10">
                                            <span id="theme_id_wrap"></span>
                                            <input id="theme_id" name="site[theme_id]"
                                                   value="<?= ($data['theme_id']['config_value']) ?>"
                                                   type="hidden"/>
                                            <p class="help-block">设置网站默认模板</p>
                                        </div>
                                    </div>
                                    <div class="form-group-separator"></div>
                                    
                                    
                                    <div class="form-group">
                                        <label class="col-sm-2 control-label" for="language_id_wrap">系统默认语言</label>
                                        <div class="col-sm-10">
                                            <span id="language_id_wrap"></span>
                                            <input id="language_id" name="site[language_id]"
                                                   value="<?= ($data['language_id']['config_value']) ?>"
                                                   type="hidden"/>
                                        </div>
                                    </div>
                                    <div class="form-group-separator"></div>
                                    
                                    
                                    <div class="form-group">
                                        <label class="col-sm-2 control-label" for="date_default_timezone_set_wrap">使用时区</label>
                                        <div class="col-sm-10">
                                            <span id="date_default_timezone_set_wrap"></span>
                                            <input id="date_default_timezone_set" name="site[date_default_timezone_set]"
                                                   value="<?= ($data['date_default_timezone_set']['config_value']) ?>"
                                                   type="hidden"/>
                                            <p class="help-block">设置系统使用的时区，中国为+8</p>
                                        </div>
                                    </div>
                                    <div class="form-group-separator"></div>
                                    
                                    
                                    <div class="form-group">
                                        <label class="col-sm-2 control-label" for="monetary_unit">货币单位符号</label>
                                        <div class="col-sm-10">
                                            <input id="monetary_unit" name="site[monetary_unit]"
                                                   value="<?= ($data['monetary_unit']['config_value']) ?>"
                                                   class="form-control" type="text"/>
                                        </div>
                                    </div>
                                    <div class="form-group-separator"></div>
                                    
                                    
                                    <div class="form-group">
                                        <label class="col-sm-2 control-label" for="date_format_wrap">日期格式</label>
                                        <div class="col-sm-10">
                                            <span id="date_format_wrap"></span>
                                            <input id="date_format" name="site[date_format]"
                                                   value="<?= ($data['date_format']['config_value']) ?>"
                                                   type="hidden"/>
                                        </div>
                                    </div>
                                    <div class="form-group-separator"></div>
                                    
                                    <div class="form-group">
                                        <label class="col-sm-2 control-label" for="time_format_wrap">时间格式</label>
                                        <div class="col-sm-10">
                                            <span id="time_format_wrap"></span>
                                            <input id="time_format" name="site[time_format]"
                                                   value="<?= ($data['time_format']['config_value']) ?>"
                                                   type="hidden"/>
                                        </div>
                                    </div>
                                    <div class="form-group-separator"></div>
                                    
                                    
                                    <div class="form-group">
                                        <label class="col-sm-2 control-label" for="icp_number">ICP证书号</label>
                                        <div class="col-sm-10">
                                            <input id="icp_number" name="site[icp_number]"
                                                   value="<?= ($data['icp_number']['config_value']) ?>"
                                                   class="form-control" type="text"/>
                                            <p class="help-block">前台页面底部可以显示 ICP
                                                备案信息，如果网站已备案，在此输入你的授权码，它将显示在前台页面底部，如果没有请留空</p>
                                        </div>
                                    </div>
                                    <div class="form-group-separator"></div>
                                    
                                    <div class="form-group">
                                        <label class="col-sm-2 control-label" for="statistics_code">第三方流量统计代码</label>
                                        <div class="col-sm-10">
                                            <textarea class="form-control autosize" name="site[statistics_code]"
                                                      id="statistics_code"><?= ($data['statistics_code']['config_value']) ?></textarea>
                                        </div>
                                    </div>
                                    <div class="form-group-separator"></div>
                                    
                                    
                                    <div class="form-group">
                                        <label class="col-sm-2 control-label" for="copyright">版权信息</label>
                                        <div class="col-sm-10">
                                            <textarea class="form-control autosize" name="site[copyright]"
                                                      id="copyright"><?= ($data['copyright']['config_value']) ?></textarea>
                                        </div>
                                    </div>
                                    <div class="form-group-separator"></div>
                                    
                                    
                                    <div class="form-group">
                                        <label class="col-sm-2 control-label" for="site_status">站点状态</label>
                                        <div class="col-sm-10">
                                            <label title="开启" for="site_status1"><input class="cbr cbr-success"
                                                                                        id="site_status1"
                                                                                        name="site[site_status]"
                                                                                        value="1"
                                                                                        type="radio" <?= ($data['site_status']['config_value'] == 1 ? 'checked' : '') ?>>
                                                开启</label>
                                            &nbsp;&nbsp;
                                            <label title="关闭" for="site_status0"><input class="cbr " id="site_status0"
                                                                                        name="site[site_status]"
                                                                                        value="0"
                                                                                        type="radio" <?= ($data['site_status']['config_value'] == 0 ? 'checked' : '') ?>>关闭</label>
                                            
                                            <p class="help-block">可暂时将站点关闭，其他人无法访问，但不影响管理员访问后台</p>
                                        </div>
                                    </div>
                                    <div class="form-group-separator"></div>
                                    
                                    
                                    <div class="form-group">
                                        <label class="col-sm-2 control-label" for="closed_reason">关闭原因</label>
                                        <div class="col-sm-10">
                                            <textarea class="form-control autosize" name="site[closed_reason]"
                                                      id="closed_reason"><?= ($data['closed_reason']['config_value']) ?></textarea>
                                            
                                            <p class="help-block">当网站处于关闭状态时，关闭原因将显示在前台</p>
                                        </div>
                                    </div>
                                    <div class="form-group-separator"></div>
                                    
                                    
                                    <div class="form-group">
                                        <div class="col-sm-4"></div>
                                        <div class="col-sm-4">
                                            <a type="submit"
                                               class="btn btn-primary btn-single btn-block btn-icon btn-icon-standalone"
                                               id="submit-btn">
                                                <i class="fa-pencil"></i>
                                                <span>修改</span>
                                            </a>
                                        </div>
                                        <div class="col-sm-4"></div>
                                    </div>
                                </form>
                            </div>
                        </div>
                        <div class="tab-pane" id="tab-dump">
							<form role="form">

								<div class="form-group">
									<label class="control-label" for="tagsinput-1">Tags Input</label>
									<input type="text" class="form-control" id="tagsinput-1" data-role="tagsinput" value="Sample tag, Another great tag, Awesome!" />
								</div>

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

							</form>

						</div>
                        
                        
                        <div class="tab-pane" id="tab-api">
                            <div class="wrapper page">
                                
                                <form method="post" id="shop_api-setting-form" name="settingForm"
                                      class="form-horizontal">
                                    <input type="hidden" name="config_type[]" value="shop_api"/>
                                    
                                    <div class="form-group">
                                        <label class="col-sm-2 control-label" for="site_name">店铺网站URL</label>
                                        <div class="col-sm-10">
                                            <input id="shop_app_url" name="shop_api[shop_app_url]"
                                                   value="<?= Base_ConfigModel::getConfig('shop_app_url') ?>"
                                                   class="form-control" type="text"/>
                                            <p class="help-block">后台与网站通信的URL</p>
                                        </div>
                                    </div>
                                    <div class="form-group-separator"></div>
                                    
                                    
                                    <div class="form-group">
                                        <label class="col-sm-2 control-label" for="site_name">店铺网站URL</label>
                                        <div class="col-sm-10">
                                            <input id="shop_app_key" name="shop_api[shop_app_key]"
                                                   value="<?= Base_ConfigModel::getConfig('shop_app_key') ?>" class="form-control"
                                                   type="text"/>
                                            
                                            <p class="help-block">后台与网站通信的数据加密验证Key</p>
                                        </div>
                                    </div>
                                    <div class="form-group-separator"></div>
                                    
                                    <div class="form-group">
                                        <div class="col-sm-4"></div>
                                        <div class="col-sm-4">
                                            <a type="submit"
                                               class="btn btn-primary btn-single btn-block btn-icon btn-icon-standalone"
                                               id="submit-btn">
                                                <i class="fa-pencil"></i>
                                                <span>修改</span>
                                            </a>
                                        </div>
                                        <div class="col-sm-4"></div>
                                    </div>
                                </form>

                                <br />
                                <br />

                                <form method="post" id="ucenter-shop_api-setting-form" name="ucenterSettingForm"
                                      class="form-horizontal">
                                    <input type="hidden" name="config_type[]" value="passport_api"/>
                                    
                                    <div class="form-group">
                                        <label class="col-sm-2 control-label" for="site_name">用户中心API URL</label>
                                        <div class="col-sm-10">
                                            <input id="passport_app_url" name="passport_api[passport_app_url]"
                                                   value="<?= Base_ConfigModel::getConfig('passport_app_url') ?>"
                                                   class="form-control" type="text"/>
                                            
                                            <p class="help-block">后台与用户中心网站通信的URL</p>
                                        </div>
                                    </div>
                                    <div class="form-group-separator"></div>
                                    
                                    
                                    <div class="form-group">
                                        <label class="col-sm-2 control-label" for="site_name">管理用户中心KEY</label>
                                        <div class="col-sm-10">
                                            <input id="passport_app_key" name="passport_api[passport_app_key]"
                                                   value="<?= Base_ConfigModel::getConfig('passport_app_key') ?>"
                                                   class="form-control" type="text"/>
                                            <p class="help-block">后台与用户中心网站通信的数据加密验证Key</p>
                                        </div>
                                    </div>
                                    <div class="form-group-separator"></div>
                                    
                                    <div class="form-group">
                                        <div class="col-sm-4"></div>
                                        <div class="col-sm-4">
                                            <a type="submit"
                                               class="btn btn-primary btn-single btn-block btn-icon btn-icon-standalone"
                                               id="submit-btn">
                                                <i class="fa-pencil"></i>
                                                <span>修改</span>
                                            </a>
                                        </div>
                                        <div class="col-sm-4"></div>
                                    </div>
                                </form>
                            </div>
                        
                        </div>
                        
                        
                        <div class="tab-pane" id="tab-ichcek">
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
                        <li class="active"><a href="#tab-site" data-toggle="tab">站点设置</a></li>
                        <li><a href="#tab-dump" data-toggle="tab">Tags Input</a></li>
                        <li><a href="#tab-api" data-toggle="tab">API设置</a></li>
                        <li><a href="#tab-ichcek" data-toggle="tab">icheck</a></li>
                        <li><a href="#tab-select2" data-toggle="tab">select2</a></li>
                        <li><a href="#tab-multiple_select" data-toggle="tab">Multiple select</a></li>
                    </ul>
                
                </div>
            </div>
        
        </div>
    </div>
</div>
<script type="text/javascript">
    var date_default_timezone_set = '<?= ($data['date_default_timezone_set']['config_value']) ?>';
    
    var language_id = <?= intval($data['language_id']['config_value']) ?>;
    var language_row = <?= encode_json($data['language_row']) ?>;
    
    var theme_id =  <?= encode_json($data['theme_id']['config_value']) ?>;
    var theme_row = <?= encode_json($data['theme_row']) ?>;
    
    
    var date_format_combo = "<?= ($data['date_format']['config_value']) ?>";
    var time_format_combo = "<?= ($data['time_format']['config_value']) ?>";

</script>
<script type="text/javascript" src="<?=$this->js('plugins/tagsinput/bootstrap-tagsinput.min', true)?>" charset="utf-8"></script>
<script type="text/javascript" src="<?=$this->js('plugins/multiselect/js/jquery.multi-select', true)?>" charset="utf-8"></script>
<script type="text/javascript" src="<?=$this->js('plugins/select2/js/select2.full', true)?>" charset="utf-8"></script>
<script type="text/javascript" src="<?=$this->js('controllers/config')?>" charset="utf-8"></script>
