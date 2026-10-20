$(document).on('click', '.J_getVoucher:not(.disabled)', function () {
    var that = $(this);
    get_voucher(that.data('activity_id'));
});