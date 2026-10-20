Array.prototype.indexOf = function(val) {
    for (var i = 0; i < this.length; i++) {
        if (this[i] == val) return i;
    }
    return -1;
};
Array.prototype.remove = function(val) {
    var index = this.indexOf(val);
    if (index > -1) {
        this.splice(index, 1);
    }
};
var rightsGroupIds = new Array();
$(function () {
    $('.select_group').each(function () {
        $(this).is(':checked') && rightsGroupIds.push($(this).data('type'));
    });
    $('.select_all').on('click',function () {
        var right_group_id = $(this).data('type')
      
        if ($(this).is(':checked')){
            rightsGroupIds.push(right_group_id);
        } else {
            rightsGroupIds.remove(right_group_id)
        }
    })
});