<?php if (!defined('ROOT_PATH')) exit('No Permission');?>
<?php include __DIR__ . '/_form_boot.php'; ?>
<div class="svc-form-page">
    <form id="manage-form">
        <input type="hidden" name="id" id="id" value="">
        <div class="form-row">
            <div class="lab"><span class="req">*</span>分类名称</div>
            <div class="ctl"><input type="text" class="form-control" name="name" id="name" maxlength="64" autocomplete="off"></div>
        </div>
        <div class="form-row">
            <div class="lab">分类图标</div>
            <div class="ctl">
                <input type="hidden" name="icon" id="icon" value="">
                <div class="img-one" data-input="#icon">
                    <img src="" alt="" style="display:none;">
                    <div class="ph">点击上传<br>图标</div>
                    <input type="file" accept="image/*">
                </div>
            </div>
        </div>
        <div class="form-row">
            <div class="lab">说明</div>
            <div class="ctl"><textarea class="form-control" name="description" id="description" rows="3" maxlength="255"></textarea></div>
        </div>
        <div class="form-row">
            <div class="lab">排序</div>
            <div class="ctl">
                <input type="number" class="form-control" name="sort_order" id="sort_order" value="0">
                <p class="help">数字越小越靠前</p>
            </div>
        </div>
        <div class="form-row">
            <div class="lab">状态</div>
            <div class="ctl">
                <select class="form-control" name="status" id="status">
                    <option value="ENABLED">启用</option>
                    <option value="DISABLED">停用</option>
                </select>
            </div>
        </div>
    </form>
</div>
<script>
$(function () {
    var api = frameElement && frameElement.api;
    var oper = (api && api.data && api.data.oper) ? api.data.oper : 'add';
    var tipFn = (parent && parent.Public && parent.Public.tips) ? parent.Public.tips : (Public.tips || function () {});
    var postFn = (parent && parent.Public && parent.Public.ajaxPost) ? parent.Public.ajaxPost.bind(parent.Public) : Public.ajaxPost;
    var getFn = (parent && parent.Public && parent.Public.ajaxGet) ? parent.Public.ajaxGet.bind(parent.Public) : Public.ajaxGet;
    var idFromUrl = ($.getUrlParam && $.getUrlParam('id')) || '';

    var fill = function (row) {
        $('#id').val(row.id || '');
        $('#name').val(row.name || '');
        $('#icon').val(row.icon || '');
        $('#description').val(row.description || '');
        $('#sort_order').val(row.sort_order != null ? row.sort_order : 0);
        $('#status').val(row.status || 'ENABLED');
        $('.img-one').removeData('bound');
        SvcImgUpload.init(document);
    };

    SvcImgUpload.init(document);

    if (oper === 'edit' && idFromUrl) {
        getFn(SYS.CONFIG.index_url + '?ctl=Service_Manage&met=categoryGet&typ=json', {id: idFromUrl}, function (res) {
            if (res && res.status == 200 && res.data) fill(res.data);
            else tipFn({type: 1, content: (res && res.msg) || '加载失败'});
        });
    }

    api && api.button({
        id: 'confirm',
        name: '保存',
        focus: true,
        callback: function () {
            if (!$.trim($('#name').val())) {
                tipFn({type: 1, content: '请填写分类名称'});
                return false;
            }
            postFn(SYS.CONFIG.index_url + '?ctl=Service_Manage&met=categorySave&typ=json', $('#manage-form').serializeArray(), function (res) {
                if (res && res.status == 200) {
                    tipFn({content: res.msg || '保存成功'});
                    if (api.data && api.data.callback) api.data.callback(res.data);
                    api.close();
                } else {
                    tipFn({type: 1, content: (res && res.msg) || '保存失败'});
                }
            });
            return false;
        }
    });
});
</script>
