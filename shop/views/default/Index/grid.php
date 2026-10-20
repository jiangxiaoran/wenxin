<!DOCTYPE html>
<html lang="en">
<head>
    <!-- The jQuery library is a prerequisite for all jqSuite products -->
    <script type="text/ecmascript" src="./shop/static/src/common/js/jquery-1.12.0.js"></script>
    <!-- We support more than 40 localizations -->
    <script type="text/ecmascript" src="./shop/static/src/common/js/plugins/grid/i18n/grid.locale-cn.js"></script>
    <!-- This is the Javascript file of jqGrid -->
    <script type="text/ecmascript" src="./shop/static/src/common/js/plugins/grid/grid.base.js?ver=201510091045"></script>
    <script type="text/ecmascript" src="./shop/static/src/common/js/plugins/grid/grid.custom.js?ver=201510091045"></script>
    <script type="text/ecmascript" src="./shop/static/src/common/js/plugins/grid/grid.common.js?ver=201510091045"></script>
    <script type="text/ecmascript" src="./shop/static/src/common/js/plugins/grid/grid.celledit.js?ver=201510091045"></script>
    <script type="text/ecmascript" src="./shop/static/src/common/js/plugins/grid/grid.formedit.js?ver=201510091045"></script>
    <script type="text/ecmascript" src="./shop/static/src/common/js/plugins/grid/grid.treegrid.js?ver=201510091045"></script>
    <script type="text/ecmascript" src="./shop/static/src/common/js/plugins/grid/jquery.fmatter.js?ver=201510091045"></script>

    <!-- This is the localization file of the grid controlling messages, labels, etc.
    <!-- A link to a jQuery UI ThemeRoller theme, more than 22 built-in and many more custom -->
    <!-- The link to the CSS that the grid needs -->

    <link rel="stylesheet" type="text/css" media="screen" href="./shop/static/src/common/css/ui.jqgrid.css" />


    <script>
        $.jgrid.defaults.width = '100%';
    </script>
    <meta charset="utf-8" />
    <title>jqGrid Loading Data - JSON Live</title>
</head>
<body>
<div class="wrapper">
    <div class="grid-wrap">
        <table id="jqGrid"></table>
        <div id="jqGridPager"></div>
    </div>
</div>

<script type="text/javascript">

    $(document).ready(function () {
        $("#jqGrid").jqGrid({
            colModel: [
                {
                    label: 'Title',
                    name: 'Title',
                    width: 150,
                    formatter: formatTitle
                },
                {
                    label: 'Link',
                    name: 'Link',
                    width: 80,
                    formatter: formatLink
                },
                {
                    label: 'View Count',
                    name: 'ViewCount',
                    width: 35,
                    sorttype:'integer',
                    formatter: 'number',
                    align: 'right'
                },
                {
                    label: 'Answer Count',
                    name: 'AnswerCount',
                    width: 25
                }
            ],

            viewrecords: true, // show the current page, data rang and total records on the toolbar
            width: 800,
            height: 200,
            rowNum: 15,
            datatype: 'local',
            pager: "#jqGridPager",
            //caption: "Load live data from stackoverflow"
        });

        fetchGridData();

        function fetchGridData() {

            var gridArrayData = [];
            // show loading message
            $("#jqGrid")[0].grid.beginReq();
            $.ajax({
                url: "http://api.stackexchange.com/2.2/questions?order=desc&sort=activity&tagged=jqgrid&site=stackoverflow",
                success: function (result) {
                    for (var i = 0; i < result.items.length; i++) {
                        var item = result.items[i];
                        gridArrayData.push({
                            Title: item.title,
                            Link: item.link,
                            CreationDate: item.creation_date,
                            ViewCount: item.view_count,
                            AnswerCount: item.answer_count
                        });
                    }
                    // set the new data
                    $("#jqGrid").jqGrid('setGridParam', { data: gridArrayData});
                    // hide the show message
                    $("#jqGrid")[0].grid.endReq();
                    // refresh the grid
                    $("#jqGrid").trigger('reloadGrid');
                }
            });
        }

        function formatTitle(cellValue, options, rowObject) {
            return cellValue.substring(0, 50) + "...";
        };

        function formatLink(cellValue, options, rowObject) {
            return "<a href='" + cellValue + "'>" + cellValue.substring(0, 25) + "..." + "</a>";
        };



    });

</script>


</body>
</html>