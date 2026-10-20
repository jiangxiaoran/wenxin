<?php if (!defined('ROOT_PATH')) {exit('No Permission');}?>
<div id="manage-wrap">
    <div class="manage-edit-box">
        <div class="box-main row">
            <form method="post" enctype="multipart/form-data" id="manage-form" name="manage-form">
                <input type="hidden" class="input-text form-control" name="crontab_id" id="crontab_id"  placeholder="任务id" autocomplete="off" />
                <div class="form-section col-sm-6">
                    <label class="input-label" for="crontab_name"><?=('名称')?></label>
                    <input type="text" class="input-text form-control" name="crontab_name" id="crontab_name"  placeholder="<?=('名称')?>" autocomplete="off" />
                </div>
                <div class="form-section col-sm-6">
                    <label class="input-label" for="crontab_file"><?=('脚本')?></label>
                    <select class="form-control " name="crontab_file" id="crontab_file" style="width:100%;">
                    </select>
                </div><!--
                <div class="form-section col-sm-6">
                    <label class="input-label" for="crontab_last_exe_time">上次执行时间</label>
                    <input type="text" class="input-text form-control" name="crontab_last_exe_time" id="crontab_last_exe_time"  placeholder="上次执行时间" autocomplete="off" />
                </div>
                <div class="form-section col-sm-6">
                    <label class="input-label" for="crontab_next_exe_time">下次执行时间</label>
                    <input type="text" class="input-text form-control" name="crontab_next_exe_time" id="crontab_next_exe_time"  placeholder="下次执行时间" autocomplete="off" />
                </div>-->
                <div class="form-section col-sm-6">
                    <label class="input-label" for="crontab_minute"><?=__('分钟')?></label>
                    <select class="form-control " name="crontab_minute" id="crontab_minute" style="width:100%;">
                        <option value="*" selected ><?=('每分')?></option><option value="1"  >1</option><option value="2"  >2</option><option value="3"  >3</option><option value="4"  >4</option><option value="5"  >5</option><option value="6"  >6</option><option value="7"  >7</option><option value="8"  >8</option><option value="9"  >9</option><option value="10"  >10</option><option value="11"  >11</option><option value="12"  >12</option><option value="13"  >13</option><option value="14"  >14</option><option value="15"  >15</option><option value="16"  >16</option><option value="17"  >17</option><option value="18"  >18</option><option value="19"  >19</option><option value="20"  >20</option><option value="21"  >21</option><option value="22"  >22</option><option value="23"  >23</option><option value="24"  >24</option><option value="25"  >25</option><option value="26"  >26</option><option value="27"  >27</option><option value="28"  >28</option><option value="29"  >29</option><option value="30"  >30</option><option value="31"  >31</option><option value="32"  >32</option><option value="33"  >33</option><option value="34"  >34</option><option value="35"  >35</option><option value="36"  >36</option><option value="37"  >37</option><option value="38"  >38</option><option value="39"  >39</option><option value="40"  >40</option><option value="41"  >41</option><option value="42"  >42</option><option value="43"  >43</option><option value="44"  >44</option><option value="45"  >45</option><option value="46"  >46</option><option value="47"  >47</option><option value="48"  >48</option><option value="49"  >49</option><option value="50"  >50</option><option value="51"  >51</option><option value="52"  >52</option><option value="53"  >53</option><option value="54"  >54</option><option value="55"  >55</option><option value="56"  >56</option><option value="57"  >57</option><option value="58"  >58</option><option value="59"  >59</option><option value="60"  >60</option>
                    </select>
                </div>
                <div class="form-section col-sm-6">
                    <label class="input-label" for="crontab_hour"><?=__('小时')?></label>
                    <select class="form-control " name="crontab_hour" id="crontab_hour" style="width:100%;">
                        <option value="*" selected ><?=('任意')?></option><option value="1"  >1</option><option value="2"  >2</option><option value="3"  >3</option><option value="4"  >4</option><option value="5"  >5</option><option value="6"  >6</option><option value="7"  >7</option><option value="8"  >8</option><option value="9"  >9</option><option value="10"  >10</option><option value="11"  >11</option><option value="12"  >12</option><option value="13"  >13</option><option value="14"  >14</option><option value="15"  >15</option><option value="16"  >16</option><option value="17"  >17</option><option value="18"  >18</option><option value="19"  >19</option><option value="20"  >20</option><option value="21"  >21</option><option value="22"  >22</option><option value="23"  >23</option><option value="24"  >24</option>
                    </select>
                </div>
                <div class="form-section col-sm-6">
                    <label class="input-label" for="crontab_day"><?=__('每天')?></label>
                    <select class="form-control " name="crontab_day" id="crontab_day" style="width:100%;">
                        <option value="*" selected ><?=('任意')?></option><option value="1"  >1</option><option value="2"  >2</option><option value="3"  >3</option><option value="4"  >4</option><option value="5"  >5</option><option value="6"  >6</option><option value="7"  >7</option><option value="8"  >8</option><option value="9"  >9</option><option value="10"  >10</option><option value="11"  >11</option><option value="12"  >12</option><option value="13"  >13</option><option value="14"  >14</option><option value="15"  >15</option><option value="16"  >16</option><option value="17"  >17</option><option value="18"  >18</option><option value="19"  >19</option><option value="20"  >20</option><option value="21"  >21</option><option value="22"  >22</option><option value="23"  >23</option><option value="24"  >24</option><option value="25"  >25</option><option value="26"  >26</option><option value="27"  >27</option><option value="28"  >28</option><option value="29"  >29</option><option value="30"  >30</option>
                    </select>
                </div>
                <div class="form-section col-sm-6">
                    <label class="input-label" for="crontab_month"><?=__('每月')?></label>
                    <select class="form-control " name="crontab_month" id="crontab_month" style="width:100%;">
                        <option value="*" selected ><?=('任意')?></option><option value="1"  ><?=('1月')?></option><option value="2"  ><?=('2月')?></option><option value="3"  ><?=('3月')?></option><option value="4"  ><?=('4月')?></option><option value="5"  ><?=('5月')?></option><option value="6"  ><?=('6月')?></option><option value="7"  ><?=('7月')?></option><option value="8"  ><?=('8月')?></option><option value="9"  ><?=('9月')?></option><option value="10"  ><?=('10月')?></option><option value="11"  ><?=('11月')?></option><option value="12"  ><?=('12月')?></option>
                    </select>
                </div>
                <div class="form-section col-sm-6">
                    <label class="input-label" for="crontab_week"><?=__('每周')?></label>
                    <select class="form-control " name="crontab_week" id="crontab_week" style="width:100%;">
                        <option value="*" selected ><?=('每周')?></option><option value="1"  ><?=('周一')?></option><option value="2"  ><?=('周二')?></option><option value="3"  ><?=('周三')?></option><option value="4"  ><?=('周四')?></option><option value="5"  ><?=('周五')?></option><option value="6"  ><?=('周六')?></option><option value="7"  ><?=('周日')?></option>
                    </select>
                </div>
                <div class="form-section radio-inline col-sm-6">
                    <label title="<?=('禁用')?>" for="crontab_enable_0"><input class="cbr cbr-success form-control" id="crontab_enable_0" name="crontab_enable" value="0" type="radio"  ><?=('禁用')?></label><label title="<?=('启用')?>" for="crontab_enable_1"><input class="cbr cbr-success form-control" id="crontab_enable_1" name="crontab_enable" value="1" type="radio" checked ><?=('启用')?></label>
                </div>
            </form>
        </div>
    </div>
</div>

<script type="text/javascript" src="<?=$this->js('controllers/base/crontab_list')?>" charset="utf-8"></script>