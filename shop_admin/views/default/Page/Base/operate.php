<?php if (!defined('ROOT_PATH')) {exit('No Permission');}?>

<div class="page-container">
    <!-- add class "sidebar-collapsed" to close sidebar by default, "chat-visible" to make chat appear always -->
    <div class="main-content" style="">
        
        
        <div class="container">
            <!--row-->
            <div class="row">
                <a href="#add" class="add btn btn-default" data-target="#addConponentModal"  data-toggle="modal" style="position:relative;margin: 20px 0"><i class="glyphicon-plus glyphicon"></i><?=__('添加新的楼层')?></a>
                <div style="min-height: 763px;" class="demo changeDimension">
                </div>
                
                <div id="download-layout">
                    <div class="container">
                    </div>
                </div>
            </div>
            <!--/row-->
            
            
            <script type="text/javascript">
                $(document).ready(function ()
                {
                    // alert($('#download-layout').html());
                });
            </script>
        </div>
        <!--/.fluid-container-->
    </div>
</div>