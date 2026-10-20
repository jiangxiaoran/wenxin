
;$(function () {

    $(document).on('click', '#next_button', function (e) {
        e.preventDefault();

        var params = $('#form').serializeArray();
        var  url =SYS.CONFIG.index_url + '?ctl=Exam_Base&met=addAnswer&typ=json';
        $.send(url, params, function (res) {

            if (200 === res.status) {
                Public.showErrorModal('提交成功！');
            } else {
                Public.showErrorModal(res.msg);
            }
        });

    });



});
