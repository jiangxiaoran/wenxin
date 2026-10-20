<?php if (!defined('ROOT_PATH')) {exit('No Permission');}?>

<link rel="stylesheet" href="<?=$this->css('area')?>">
<script type="text/javascript" src="<?=$this->js('plugins/citypicker/jquery.areaSelection', true)?>"></script>
<script>
    $(function(){	//调用模板
        var obj = $(this);
        var areaid = [
            [110000,110100, 110101],
            [140000,140100,140107]
        ];
        var option = {
            allareaid:[
                [130000,130100,130101]
            ],
            areaid:areaid,
            isScroll:true,					//是否阻止滚动
            fnYesBack:function(data){
                console.log(data);
            }			//回调函数
        };
        obj.areaSelection(option);
    });
    </script>