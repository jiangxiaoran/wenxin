<?php if (!defined('ROOT_PATH'))
{
    exit('No Permission');
} ?>


<div class="page-container">
    <!-- add class "sidebar-collapsed" to close sidebar by default, "chat-visible" to make chat appear always -->
    <div class="main-content">


        <title><?=__('电商网站型')?></title>
        <style>
    thead {
        display: table-header-group
    }
table {
    background-color: transparent
}

caption {
    padding-top: 6px;
    padding-bottom: 6px;
    color: #526069;
    text-align: left
}

th {
    text-align: left
}

.table {
    width: 100%;
    max-width: 100%;
    margin-bottom: 22px
}

.table>tbody>tr>td,.table>tbody>tr>th,.table>tfoot>tr>td,.table>tfoot>tr>th,.table>thead>tr>td,.table>thead>tr>th {
    padding: 6px;
    line-height: 1.6;
    vertical-align: top;
    border-top: 1px solid #e4eaec
}

.table>thead>tr>th {
    vertical-align: bottom;
    border-bottom: 1px solid #e4eaec
}

.table>caption+thead>tr:first-child>td,.table>caption+thead>tr:first-child>th,.table>colgroup+thead>tr:first-child>td,.table>colgroup+thead>tr:first-child>th,.table>thead:first-child>tr:first-child>td,.table>thead:first-child>tr:first-child>th {
    border-top: 0
}

.table>tbody+tbody {
    border-top: 2px solid #e4eaec
}

.table .table {
    background-color: #fff
}

.table-condensed>tbody>tr>td,.table-condensed>tbody>tr>th,.table-condensed>tfoot>tr>td,.table-condensed>tfoot>tr>th,.table-condensed>thead>tr>td,.table-condensed>thead>tr>th {
    padding: 5px
}

.table-bordered {
    border: 1px solid #e4eaec
}

.table-bordered>tbody>tr>td,.table-bordered>tbody>tr>th,.table-bordered>tfoot>tr>td,.table-bordered>tfoot>tr>th,.table-bordered>thead>tr>td,.table-bordered>thead>tr>th {
    border: 1px solid #e4eaec
}

.table-bordered>thead>tr>td,.table-bordered>thead>tr>th {
    border-bottom-width: 2px
}

.table-striped>tbody>tr:nth-of-type(odd) {
    background-color: rgba(243,247,249,.3)
}

.table-hover>tbody>tr:hover {
    background-color: #f3f7f9
}

table col[class*=col-] {
    position: static;
    display: table-column;
    float: none
}

table td[class*=col-],table th[class*=col-] {
    position: static;
    display: table-cell;
    float: none
}

.table>tbody>tr.active>td,.table>tbody>tr.active>th,.table>tbody>tr>td.active,.table>tbody>tr>th.active,.table>tfoot>tr.active>td,.table>tfoot>tr.active>th,.table>tfoot>tr>td.active,.table>tfoot>tr>th.active,.table>thead>tr.active>td,.table>thead>tr.active>th,.table>thead>tr>td.active,.table>thead>tr>th.active {
    background-color: #f3f7f9
}

.table-hover>tbody>tr.active:hover>td,.table-hover>tbody>tr.active:hover>th,.table-hover>tbody>tr:hover>.active,.table-hover>tbody>tr>td.active:hover,.table-hover>tbody>tr>th.active:hover {
    background-color: #e2ecf1
}

.table>tbody>tr.success>td,.table>tbody>tr.success>th,.table>tbody>tr>td.success,.table>tbody>tr>th.success,.table>tfoot>tr.success>td,.table>tfoot>tr.success>th,.table>tfoot>tr>td.success,.table>tfoot>tr>th.success,.table>thead>tr.success>td,.table>thead>tr.success>th,.table>thead>tr>td.success,.table>thead>tr>th.success {
    background-color: #46be8a
}

.table-hover>tbody>tr.success:hover>td,.table-hover>tbody>tr.success:hover>th,.table-hover>tbody>tr:hover>.success,.table-hover>tbody>tr>td.success:hover,.table-hover>tbody>tr>th.success:hover {
    background-color: #3dae7d
}

.table>tbody>tr.info>td,.table>tbody>tr.info>th,.table>tbody>tr>td.info,.table>tbody>tr>th.info,.table>tfoot>tr.info>td,.table>tfoot>tr.info>th,.table>tfoot>tr>td.info,.table>tfoot>tr>th.info,.table>thead>tr.info>td,.table>thead>tr.info>th,.table>thead>tr>td.info,.table>thead>tr>th.info {
    background-color: #57c7d4
}

.table-hover>tbody>tr.info:hover>td,.table-hover>tbody>tr.info:hover>th,.table-hover>tbody>tr:hover>.info,.table-hover>tbody>tr>td.info:hover,.table-hover>tbody>tr>th.info:hover {
    background-color: #43c0cf
}

.table>tbody>tr.warning>td,.table>tbody>tr.warning>th,.table>tbody>tr>td.warning,.table>tbody>tr>th.warning,.table>tfoot>tr.warning>td,.table>tfoot>tr.warning>th,.table>tfoot>tr>td.warning,.table>tfoot>tr>th.warning,.table>thead>tr.warning>td,.table>thead>tr.warning>th,.table>thead>tr>td.warning,.table>thead>tr>th.warning {
    background-color: #f2a654
}

.table-hover>tbody>tr.warning:hover>td,.table-hover>tbody>tr.warning:hover>th,.table-hover>tbody>tr:hover>.warning,.table-hover>tbody>tr>td.warning:hover,.table-hover>tbody>tr>th.warning:hover {
    background-color: #f09a3c
}

.table>tbody>tr.danger>td,.table>tbody>tr.danger>th,.table>tbody>tr>td.danger,.table>tbody>tr>th.danger,.table>tfoot>tr.danger>td,.table>tfoot>tr.danger>th,.table>tfoot>tr>td.danger,.table>tfoot>tr>th.danger,.table>thead>tr.danger>td,.table>thead>tr.danger>th,.table>thead>tr>td.danger,.table>thead>tr>th.danger {
    background-color: #f96868
}

.table-hover>tbody>tr.danger:hover>td,.table-hover>tbody>tr.danger:hover>th,.table-hover>tbody>tr:hover>.danger,.table-hover>tbody>tr>td.danger:hover,.table-hover>tbody>tr>th.danger:hover {
    background-color: #f84f4f
}

.table-responsive {
    min-height: .01%;
    overflow-x: auto
}

@media screen and (max-width: 767px) {
    .table-responsive {
        width:100%;
        margin-bottom: 16.5px;
        overflow-y: hidden;
        -ms-overflow-style: -ms-autohiding-scrollbar;
        border: 1px solid #e4eaec
    }

    .table-responsive>.table {
        margin-bottom: 0
    }

    .table-responsive>.table>tbody>tr>td,.table-responsive>.table>tbody>tr>th,.table-responsive>.table>tfoot>tr>td,.table-responsive>.table>tfoot>tr>th,.table-responsive>.table>thead>tr>td,.table-responsive>.table>thead>tr>th {
        white-space: nowrap
    }

    .table-responsive>.table-bordered {
        border: 0
    }

    .table-responsive>.table-bordered>tbody>tr>td:first-child,.table-responsive>.table-bordered>tbody>tr>th:first-child,.table-responsive>.table-bordered>tfoot>tr>td:first-child,.table-responsive>.table-bordered>tfoot>tr>th:first-child,.table-responsive>.table-bordered>thead>tr>td:first-child,.table-responsive>.table-bordered>thead>tr>th:first-child {
        border-left: 0
    }

    .table-responsive>.table-bordered>tbody>tr>td:last-child,.table-responsive>.table-bordered>tbody>tr>th:last-child,.table-responsive>.table-bordered>tfoot>tr>td:last-child,.table-responsive>.table-bordered>tfoot>tr>th:last-child,.table-responsive>.table-bordered>thead>tr>td:last-child,.table-responsive>.table-bordered>thead>tr>th:last-child {
        border-right: 0
    }

    .table-responsive>.table-bordered>tbody>tr:last-child>td,.table-responsive>.table-bordered>tbody>tr:last-child>th,.table-responsive>.table-bordered>tfoot>tr:last-child>td,.table-responsive>.table-bordered>tfoot>tr:last-child>th {
        border-bottom: 0
    }
}



.table {
    color: #76838f
}

.table>tfoot>tr>th,.table>thead>tr>th {
    font-weight: 500;
    color: #526069;
    vertical-align: middle;
    background: rgba(243,247,249,.5)
}

.table>tfoot>tr>th small,.table>thead>tr>th small {
    font-weight: 300
}

.table>thead>tr>th {
    border-bottom: 1px solid #e4eaec
}

.table>tbody+tbody {
    border-top: 1px solid #e4eaec
}

.table td>.checkbox-custom:only-child,.table th>.checkbox-custom:only-child {
    margin-top: 0;
    margin-bottom: 0;
    text-align: center
}

.table .danger,.table .info,.table .success,.table .warning {
    color: #fff
}

.table .danger a,.table .info a,.table .success a,.table .warning a {
    color: #fff
}

.table .disabled {
    color: #ccd5db;
    -webkit-user-select: none;
    -moz-user-select: none;
    -ms-user-select: none;
    user-select: none
}

.table .disabled a {
    color: #ccd5db
}

.table .cell-30 {
    width: 30px
}

.table .cell-40 {
    width: 40px
}

.table .cell-50 {
    width: 50px
}

.table .cell-60 {
    width: 60px
}

.table .cell-80 {
    width: 80px
}

.table .cell-100 {
    width: 100px
}

.table .cell-120 {
    width: 120px
}

.table .cell-130 {
    width: 130px
}

.table .cell-150 {
    width: 150px
}

.table .cell-180 {
    width: 180px
}

.table .cell-200 {
    width: 200px
}

.table .cell-250 {
    width: 250px
}

.table .cell-300 {
    width: 300px
}

.table-danger thead tr,.table-dark thead tr,.table-info thead tr,.table-primary thead tr,.table-success thead tr,.table-warning thead tr {
    color: #fff
}

.table-default thead tr {
    background: #f3f7f9
}

.table-primary thead tr {
    background: #62a8ea
}

.table-success thead tr {
    background: #46be8a
}

.table-info thead tr {
    background: #57c7d4
}

.table-warning thead tr {
    background: #f2a654
}

.table-danger thead tr {
    background: #f96868
}

.table-dark thead tr {
    background: #526069
}

.table-gray thead tr {
    color: #526069;
    background: #ccd5db
}

.table-bordered>thead>tr>td,.table-bordered>thead>tr>th {
    border-bottom-width: 1px
}

.table-bordered>thead:first-child>tr:first-child>th {
    border: 1px solid #e4eaec
}

.table-section+tbody {
    display: none
}

.table-section-arrow {
    position: relative;
    display: inline-block;
    font-family: "Web Icons";
    font-style: normal;
    font-weight: 400;
    text-align: center;
    -webkit-transition: -webkit-transform .15s;
    -o-transition: -o-transform .15s;
    transition: -webkit-transform .15s;
    transition: transform .15s;
    transition: transform .15s,-webkit-transform .15s,-o-transform .15s;
    -webkit-transform: translate(0,0);
    -ms-transform: translate(0,0);
    -o-transform: translate(0,0);
    transform: translate(0,0);
    text-rendering: auto;
    speak: none;
    -webkit-font-smoothing: antialiased;
    -moz-osx-font-smoothing: grayscale
}

.table-section-arrow:before {
    content: "\f181"
}

.table-section.active tr {
    background-color: #f3f7f9
}

.table-section.active+tbody {
    display: table-row-group
}

.table-section.active .table-section-arrow {
    -webkit-transform: rotate(-180deg);
    -ms-transform: rotate(-180deg);
    -o-transform: rotate(-180deg);
    transform: rotate(-180deg)
}




.panel>.table-responsive>.table>tbody>tr>td:first-child,.panel>.table-responsive>.table>tbody>tr>th:first-child,.panel>.table-responsive>.table>tfoot>tr>td:first-child,.panel>.table-responsive>.table>tfoot>tr>th:first-child,.panel>.table-responsive>.table>thead>tr>td:first-child,.panel>.table-responsive>.table>thead>tr>th:first-child,.panel>.table-responsive>.table>tr>td:first-child,.panel>.table-responsive>.table>tr>th:first-child,.panel>.table>tbody>tr>td:first-child,.panel>.table>tbody>tr>th:first-child,.panel>.table>tfoot>tr>td:first-child,.panel>.table>tfoot>tr>th:first-child,.panel>.table>thead>tr>td:first-child,.panel>.table>thead>tr>th:first-child,.panel>.table>tr>td:first-child,.panel>.table>tr>th:first-child {
    padding-left: 20px
}

@media screen and (max-width: 480px) {
    .panel>.table-responsive>.table>tbody>tr>td:first-child,.panel>.table-responsive>.table>tbody>tr>th:first-child,.panel>.table-responsive>.table>tfoot>tr>td:first-child,.panel>.table-responsive>.table>tfoot>tr>th:first-child,.panel>.table-responsive>.table>thead>tr>td:first-child,.panel>.table-responsive>.table>thead>tr>th:first-child,.panel>.table-responsive>.table>tr>td:first-child,.panel>.table-responsive>.table>tr>th:first-child,.panel>.table>tbody>tr>td:first-child,.panel>.table>tbody>tr>th:first-child,.panel>.table>tfoot>tr>td:first-child,.panel>.table>tfoot>tr>th:first-child,.panel>.table>thead>tr>td:first-child,.panel>.table>thead>tr>th:first-child,.panel>.table>tr>td:first-child,.panel>.table>tr>th:first-child {
        padding-left:20px
    }
}

.panel>.table-responsive>.table>tbody>tr>td:last-child,.panel>.table-responsive>.table>tbody>tr>th:last-child,.panel>.table-responsive>.table>tfoot>tr>td:last-child,.panel>.table-responsive>.table>tfoot>tr>th:last-child,.panel>.table-responsive>.table>thead>tr>td:last-child,.panel>.table-responsive>.table>thead>tr>th:last-child,.panel>.table-responsive>.table>tr>td:last-child,.panel>.table-responsive>.table>tr>th:last-child,.panel>.table>tbody>tr>td:last-child,.panel>.table>tbody>tr>th:last-child,.panel>.table>tfoot>tr>td:last-child,.panel>.table>tfoot>tr>th:last-child,.panel>.table>thead>tr>td:last-child,.panel>.table>thead>tr>th:last-child,.panel>.table>tr>td:last-child,.panel>.table>tr>th:last-child {
    padding-right: 20px
}

@media screen and (max-width: 480px) {
    .panel>.table-responsive>.table>tbody>tr>td:last-child,.panel>.table-responsive>.table>tbody>tr>th:last-child,.panel>.table-responsive>.table>tfoot>tr>td:last-child,.panel>.table-responsive>.table>tfoot>tr>th:last-child,.panel>.table-responsive>.table>thead>tr>td:last-child,.panel>.table-responsive>.table>thead>tr>th:last-child,.panel>.table-responsive>.table>tr>td:last-child,.panel>.table-responsive>.table>tr>th:last-child,.panel>.table>tbody>tr>td:last-child,.panel>.table>tbody>tr>th:last-child,.panel>.table>tfoot>tr>td:last-child,.panel>.table>tfoot>tr>th:last-child,.panel>.table>thead>tr>td:last-child,.panel>.table>thead>tr>th:last-child,.panel>.table>tr>td:last-child,.panel>.table>tr>th:last-child {
        padding-right:20px
    }
}

.panel>.table>tbody:first-child>tr:first-child td,.panel>.table>tbody:first-child>tr:first-child th {
    border-top: 1px solid #e4eaec
}
.table+.panel-footer {
    padding-top: 10px;
    border-color: #e4eaec
}



.page-content-table {
    max-width: 100%;
    padding: 0;
    overflow-x: auto;
    -webkit-overflow-scrolling: touch
}

.page-content-table .table>tbody>tr>td,.page-content-table .table>tbody>tr>th,.page-content-table .table>thead>tr>td,.page-content-table .table>thead>tr>th {
    padding-top: 20px;
    padding-bottom: 20px
}

.page-content-table .table>tbody>tr>td:first-child,.page-content-table .table>tbody>tr>th:first-child,.page-content-table .table>thead>tr>td:first-child,.page-content-table .table>thead>tr>th:first-child {
    padding-left: 20px
}

.page-content-table .table>tbody>tr>td:last-child,.page-content-table .table>tbody>tr>th:last-child,.page-content-table .table>thead>tr>td:last-child,.page-content-table .table>thead>tr>th:last-child {
    padding-right: 20px
}

.page-content-table .table>tbody>tr:hover>td {
    background-color: #f3f7f9
}

.page-content-table .table>tbody>tr>td {
    cursor: pointer
}

.page-content-table .table>tbody>tr:last-child td {
    border-bottom: 1px solid #e4eaec
}

.page-content-table .table.is-indent>tbody>tr>td.pre-cell,.page-content-table .table.is-indent>tbody>tr>td.suf-cell,.page-content-table .table.is-indent>tbody>tr>th.pre-cell,.page-content-table .table.is-indent>tbody>tr>th.suf-cell,.page-content-table .table.is-indent>thead>tr>td.pre-cell,.page-content-table .table.is-indent>thead>tr>td.suf-cell,.page-content-table .table.is-indent>thead>tr>th.pre-cell,.page-content-table .table.is-indent>thead>tr>th.suf-cell {
    width: 30px;
    padding: 0;
    border-top: none;
    border-bottom: none
}

.page-content-table .table.is-indent>tbody>tr:first-child td {
    border-top: none
}

.page-content-table .table.is-indent>tbody>tr:last-child td.pre-cell,.page-content-table .table.is-indent>tbody>tr:last-child td.suf-cell {
    border-bottom: none
}

.page-content-table .table.is-indent>tfoot>tr>td {
    border-top: none
}

.page-content-table .pagination {
    margin-right: 20px;
    margin-left: 20px
}

.font-weight-unset {
    font-weight: unset!important
}

.font-weight-100 {
    font-weight: 100!important
}

.font-weight-200 {
    font-weight: 200!important
}

.font-weight-300 {
    font-weight: 300!important
}

.font-weight-400 {
    font-weight: 400!important
}

.font-weight-500 {
    font-weight: 500!important
}

.font-weight-600 {
    font-weight: 600!important
}

.font-weight-700 {
    font-weight: 700!important
}

.font-weight-800 {
    font-weight: 800!important
}

.font-weight-900 {
    font-weight: 900!important
}

.font-weight-light {
    font-weight: 300!important
}

.font-weight-normal {
    font-weight: 400!important
}

.font-weight-medium {
    font-weight: 500!important
}

.font-weight-bold {
    font-weight: 700!important
}

.font-size-0 {
    font-size: 0!important
}

.font-size-10 {
    font-size: 10px!important
}

.font-size-12 {
    font-size: 12px!important
}

.font-size-14 {
    font-size: 14px!important
}

.font-size-16 {
    font-size: 16px!important
}

.font-size-18 {
    font-size: 18px!important
}

.font-size-20 {
    font-size: 20px!important
}

.font-size-24 {
    font-size: 24px!important
}

.font-size-26 {
    font-size: 26px!important
}

.font-size-30 {
    font-size: 30px!important
}

.font-size-40 {
    font-size: 40px!important
}

.font-size-50 {
    font-size: 50px!important
}

.font-size-60 {
    font-size: 60px!important
}

.font-size-70 {
    font-size: 70px!important
}

.font-size-80 {
    font-size: 80px!important
}
            .btn-floating {
                width: 56px;
                height: 56px;
                padding: 0;
                margin: 0;
                font-size: 24px;
                text-align: center;
                border-radius: 100%;
                -webkit-box-shadow: 0 6px 10px rgba(0,0,0,.15);
                box-shadow: 0 6px 10px rgba(0,0,0,.15)
            }

            .btn-floating.btn-xs {
                width: 30px;
                height: 30px;
                padding: 0;
                font-size: 13px
            }

            .btn-floating.btn-sm {
                width: 40px;
                height: 40px;
                padding: 0;
                font-size: 15px
            }

            .btn-floating.btn-lg {
                width: 70px;
                height: 70px;
                padding: 0;
                font-size: 30px
            }

            .btn-floating i {
                position: relative;
                top: 0
            }

            .widget {
                position: relative;
                margin-bottom: 24px;
                background-color: #fff
            }

            .widget .cover {
                width: 100%
            }

            [class*=blocks-]>li>.widget {
                margin-bottom: 0
            }

            .widget-shadow {
                -webkit-box-shadow: 0 1px 1px rgba(0,0,0,.05);
                box-shadow: 0 1px 1px rgba(0,0,0,.05)
            }

            .widget {
                border-radius: 3px
            }

            .widget .widget-header {
                border-radius: 3px 3px 0 0
            }

            .widget .widget-header:last-child {
                border-radius: inherit
            }

            .widget .widget-body:last-child {
                border-radius: 0 0 3px 3px
            }

            .widget .widget-body:last-child .widget-body-footer {
                border-radius: 0 0 3px 3px
            }

            .widget .widget-footer {
                border-radius: 0 0 3px 3px
            }

            .widget .widget-footer:first-child {
                border-radiu: inherit
            }

            .widget-body {
                position: relative;
                padding: 30px 25px
            }

            .widget-body-footer {
                margin-top: 30px
            }

            .widget-body-footer:after,.widget-body-footer:before {
                display: table;
                content: " "
            }

            .widget-body-footer:after {
                clear: both
            }

            .widget-body-footer:after,.widget-body-footer:before {
                display: table;
                content: " "
            }

            .widget-body-footer:after {
                clear: both
            }

            .widget-content ul {
                padding: 0;
                margin: 0
            }

            .widget-content li {
                list-style: none
            }

            .widget-title {
                margin-top: 0;
                color: #37474f;
                text-transform: capitalize
            }

            div.widget-title {
                font-size: 22px
            }

            .overlay-panel .widget-title {
                color: #fff
            }

            .widget>.widget-title {
                padding: 12px 20px
            }

            .widget-metas {
                font-size: 12px;
                color: #a3afb7
            }

            .widget-metas.type-link>a {
                position: relative;
                display: inline-block;
                padding: 3px 5px;
                color: #a3afb7
            }

            .widget-metas.type-link>a:first-child {
                padding-left: 0
            }

            .widget-metas.type-link>a:hover {
                color: #ccd5db
            }

            .widget-metas.type-link>a+a:before {
                position: absolute;
                top: 10px;
                left: -2px;
                width: 3px;
                height: 3px;
                content: "";
                background-color: #a3afb7;
                border-radius: 50%
            }

            .overlay-background .widget-time {
                color: #fff;
                opacity: .8
            }

            .widget-category {
                font-size: 16px
            }

            .widget-actions {
                margin-top: 10px;
                text-align: right
            }

            .widget-actions a {
                display: inline-block;
                margin-right: 10px;
                color: #a3afb7;
                vertical-align: middle
            }

            .widget-actions a .icon,.widget-actions a.icon {
                text-decoration: none
            }

            .widget-actions a .icon+span,.widget-actions a.icon+span {
                margin-left: 2px
            }

            .widget-actions a.active,.widget-actions a:focus,.widget-actions a:hover {
                color: #ccd5db;
                text-decoration: none
            }

            .widget-actions a:last-child {
                margin-right: 0
            }

            .widget-actions-sidebar {
                position: absolute;
                top: 20px;
                left: 20px;
                width: 60px
            }

            .widget-actions-sidebar a {
                display: inline-block;
                width: 100%;
                height: 60px;
                margin-right: 0;
                text-align: center;
                border-right: 1px solid #e4eaec
            }

            .widget-actions-sidebar a:before {
                display: inline-block;
                height: 100%;
                vertical-align: middle;
                content: ""
            }

            .widget-actions-sidebar a+a {
                border-top: 1px solid #e4eaec
            }

            .widget-actions-sidebar+.widget-content {
                margin-left: 80px
            }

            .widget-watermark {
                position: absolute;
                right: 0;
                bottom: 0;
                line-height: 1;
                opacity: .1
            }

            .widget-watermark.darker {
                color: #000
            }

            .widget-watermark.lighter {
                color: #fff
            }

            .widget-divider:after {
                display: block;
                width: 20px;
                height: 2px;
                margin: 15px auto;
                content: "";
                background-color: #fff
            }

            .widget-left {
                position: absolute;
                top: 0;
                left: 0;
                width: 40%;
                height: 100%
            }

            .widget-left+.widget-body {
                width: 60%;
                margin-left: 40%
            }

            @media (max-width: 767px) {
                .widget-left {
                    position:relative;
                    width: 100%;
                    height: 320px
                }

                .widget-left+.widget-body {
                    width: 100%;
                    margin-left: 0
                }
            }

            .width-50 {
                width: 50px
            }

            .width-100 {
                width: 100px
            }

            .width-150 {
                width: 150px
            }

            .width-200 {
                width: 200px
            }

            .width-250 {
                width: 250px
            }

            .width-300 {
                width: 300px
            }

            .width-350 {
                width: 350px
            }

            .width-400 {
                width: 400px
            }

            .width-450 {
                width: 450px
            }

            .width-500 {
                width: 500px
            }

            .width-full {
                width: 100%!important
            }

            @media (max-width: 767px) {
                .width-xs-50 {
                    width:50px
                }

                .width-xs-100 {
                    width: 100px
                }

                .width-xs-150 {
                    width: 150px
                }

                .width-xs-200 {
                    width: 200px
                }

                .width-xs-250 {
                    width: 250px
                }

                .width-xs-300 {
                    width: 300px
                }

                .width-xs-350 {
                    width: 350px
                }

                .width-xs-400 {
                    width: 400px
                }

                .width-xs-450 {
                    width: 450px
                }

                .width-xs-500 {
                    width: 500px
                }

                .width-xs-100pc {
                    width: 100%
                }
            }

            @media (min-width: 768px) and (max-width:991px) {
                .width-sm-50 {
                    width:50px
                }

                .width-sm-100 {
                    width: 100px
                }

                .width-sm-150 {
                    width: 150px
                }

                .width-sm-200 {
                    width: 200px
                }

                .width-sm-250 {
                    width: 250px
                }

                .width-sm-300 {
                    width: 300px
                }

                .width-sm-350 {
                    width: 350px
                }

                .width-sm-400 {
                    width: 400px
                }

                .width-sm-450 {
                    width: 450px
                }

                .width-sm-500 {
                    width: 500px
                }

                .width-sm-100pc {
                    width: 100%
                }
            }

            @media (min-width: 992px) and (max-width:1199px) {
                .width-md-50 {
                    width:50px
                }

                .width-md-100 {
                    width: 100px
                }

                .width-md-150 {
                    width: 150px
                }

                .width-md-200 {
                    width: 200px
                }

                .width-md-250 {
                    width: 250px
                }

                .width-md-300 {
                    width: 300px
                }

                .width-md-350 {
                    width: 350px
                }

                .width-md-400 {
                    width: 400px
                }

                .width-md-450 {
                    width: 450px
                }

                .width-md-500 {
                    width: 500px
                }
            }

            @media (min-width: 1200px) {
                .width-lg-50 {
                    width:50px
                }

                .width-lg-100 {
                    width: 100px
                }

                .width-lg-150 {
                    width: 150px
                }

                .width-lg-200 {
                    width: 200px
                }

                .width-lg-250 {
                    width: 250px
                }

                .width-lg-300 {
                    width: 300px
                }

                .width-lg-350 {
                    width: 350px
                }

                .width-lg-400 {
                    width: 400px
                }

                .width-lg-450 {
                    width: 450px
                }

                .width-lg-500 {
                    width: 500px
                }
            }

            .height-50 {
                height: 50px
            }

            .height-100 {
                height: 100px
            }

            .height-120 {
                height: 120px
            }

            .height-150 {
                height: 150px
            }

            .height-200 {
                height: 200px
            }

            .height-250 {
                height: 250px
            }

            .height-300 {
                height: 300px
            }

            .height-350 {
                height: 350px
            }

            .height-400 {
                height: 400px
            }

            .height-450 {
                height: 450px
            }

            .height-500 {
                height: 500px
            }

            .height-full {
                height: 100%!important
            }

            @media (max-width: 767px) {
                .height-xs-50 {
                    height:50px
                }

                .height-xs-100 {
                    height: 100px
                }

                .height-xs-120 {
                    height: 120px
                }

                .height-xs-150 {
                    height: 150px
                }

                .height-xs-200 {
                    height: 200px
                }

                .height-xs-250 {
                    height: 250px
                }

                .height-xs-300 {
                    height: 300px
                }

                .height-xs-350 {
                    height: 350px
                }

                .height-xs-400 {
                    height: 400px
                }

                .height-xs-450 {
                    height: 450px
                }

                .height-xs-500 {
                    height: 500px
                }
            }

            @media (min-width: 768px) and (max-width:991px) {
                .height-sm-50 {
                    height:50px
                }

                .height-sm-100 {
                    height: 100px
                }

                .height-sm-120 {
                    height: 120px
                }

                .height-sm-150 {
                    height: 150px
                }

                .height-sm-200 {
                    height: 200px
                }

                .height-sm-250 {
                    height: 250px
                }

                .height-sm-300 {
                    height: 300px
                }

                .height-sm-350 {
                    height: 350px
                }

                .height-sm-400 {
                    height: 400px
                }

                .height-sm-450 {
                    height: 450px
                }

                .height-sm-500 {
                    height: 500px
                }
            }

            @media (min-width: 992px) and (max-width:1199px) {
                .height-md-50 {
                    height:50px
                }

                .height-md-100 {
                    height: 100px
                }

                .height-md-120 {
                    height: 120px
                }

                .height-md-150 {
                    height: 150px
                }

                .height-md-200 {
                    height: 200px
                }

                .height-md-250 {
                    height: 250px
                }

                .height-md-300 {
                    height: 300px
                }

                .height-md-350 {
                    height: 350px
                }

                .height-md-400 {
                    height: 400px
                }

                .height-md-450 {
                    height: 450px
                }

                .height-md-500 {
                    height: 500px
                }
            }

            @media (min-width: 1200px) {
                .height-lg-50 {
                    height:50px
                }

                .height-lg-100 {
                    height: 100px
                }

                .height-lg-120 {
                    height: 120px
                }

                .height-lg-150 {
                    height: 150px
                }

                .height-lg-200 {
                    height: 200px
                }

                .height-lg-250 {
                    height: 250px
                }

                .height-lg-300 {
                    height: 300px
                }

                .height-lg-350 {
                    height: 350px
                }

                .height-lg-400 {
                    height: 400px
                }

                .height-lg-450 {
                    height: 450px
                }

                .height-lg-500 {
                    height: 500px
                }
            }

            .margin-0 {
                margin: 0!important
            }

            .margin-3 {
                margin: 3px!important
            }

            .margin-5 {
                margin: 5px!important
            }

            .margin-10 {
                margin: 10px!important
            }

            .margin-15 {
                margin: 15px!important
            }

            .margin-20 {
                margin: 20px!important
            }

            .margin-25 {
                margin: 25px!important
            }

            .margin-30 {
                margin: 30px!important
            }

            .margin-35 {
                margin: 35px!important
            }

            .margin-40 {
                margin: 40px!important
            }

            .margin-45 {
                margin: 45px!important
            }

            .margin-50 {
                margin: 50px!important
            }

            .margin-60 {
                margin: 60px!important
            }

            .margin-70 {
                margin: 70px!important
            }

            .margin-80 {
                margin: 80px!important
            }

            .margin-vertical-0 {
                margin-top: 0!important;
                margin-bottom: 0!important
            }

            .margin-vertical-3 {
                margin-top: 3px!important;
                margin-bottom: 3px!important
            }

            .margin-vertical-5 {
                margin-top: 5px!important;
                margin-bottom: 5px!important
            }

            .margin-vertical-10 {
                margin-top: 10px!important;
                margin-bottom: 10px!important
            }

            .margin-vertical-15 {
                margin-top: 15px!important;
                margin-bottom: 15px!important
            }

            .margin-vertical-20 {
                margin-top: 20px!important;
                margin-bottom: 20px!important
            }

            .margin-vertical-25 {
                margin-top: 25px!important;
                margin-bottom: 25px!important
            }

            .margin-vertical-30 {
                margin-top: 30px!important;
                margin-bottom: 30px!important
            }

            .margin-vertical-35 {
                margin-top: 35px!important;
                margin-bottom: 35px!important
            }

            .margin-vertical-40 {
                margin-top: 40px!important;
                margin-bottom: 40px!important
            }

            .margin-vertical-45 {
                margin-top: 45px!important;
                margin-bottom: 45px!important
            }

            .margin-vertical-50 {
                margin-top: 50px!important;
                margin-bottom: 50px!important
            }

            .margin-vertical-60 {
                margin-top: 60px!important;
                margin-bottom: 60px!important
            }

            .margin-vertical-70 {
                margin-top: 70px!important;
                margin-bottom: 70px!important
            }

            .margin-vertical-80 {
                margin-top: 80px!important;
                margin-bottom: 80px!important
            }

            .margin-horizontal-0 {
                margin-right: 0!important;
                margin-left: 0!important
            }

            .margin-horizontal-3 {
                margin-right: 3px!important;
                margin-left: 3px!important
            }

            .margin-horizontal-5 {
                margin-right: 5px!important;
                margin-left: 5px!important
            }

            .margin-horizontal-10 {
                margin-right: 10px!important;
                margin-left: 10px!important
            }

            .margin-horizontal-15 {
                margin-right: 15px!important;
                margin-left: 15px!important
            }

            .margin-horizontal-20 {
                margin-right: 20px!important;
                margin-left: 20px!important
            }

            .margin-horizontal-25 {
                margin-right: 25px!important;
                margin-left: 25px!important
            }

            .margin-horizontal-30 {
                margin-right: 30px!important;
                margin-left: 30px!important
            }

            .margin-horizontal-35 {
                margin-right: 35px!important;
                margin-left: 35px!important
            }

            .margin-horizontal-40 {
                margin-right: 40px!important;
                margin-left: 40px!important
            }

            .margin-horizontal-45 {
                margin-right: 45px!important;
                margin-left: 45px!important
            }

            .margin-horizontal-50 {
                margin-right: 50px!important;
                margin-left: 50px!important
            }

            .margin-horizontal-60 {
                margin-right: 60px!important;
                margin-left: 60px!important
            }

            .margin-horizontal-70 {
                margin-right: 70px!important;
                margin-left: 70px!important
            }

            .margin-horizontal-80 {
                margin-right: 80px!important;
                margin-left: 80px!important
            }

            .margin-top-0 {
                margin-top: 0!important
            }

            .margin-top-3 {
                margin-top: 3px!important
            }

            .margin-top-5 {
                margin-top: 5px!important
            }

            .margin-top-10 {
                margin-top: 10px!important
            }

            .margin-top-15 {
                margin-top: 15px!important
            }

            .margin-top-20 {
                margin-top: 20px!important
            }

            .margin-top-25 {
                margin-top: 25px!important
            }

            .margin-top-30 {
                margin-top: 30px!important
            }

            .margin-top-35 {
                margin-top: 35px!important
            }

            .margin-top-40 {
                margin-top: 40px!important
            }

            .margin-top-45 {
                margin-top: 45px!important
            }

            .margin-top-50 {
                margin-top: 50px!important
            }

            .margin-top-60 {
                margin-top: 60px!important
            }

            .margin-top-70 {
                margin-top: 70px!important
            }

            .margin-top-80 {
                margin-top: 80px!important
            }

            .margin-bottom-0 {
                margin-bottom: 0!important
            }

            .margin-bottom-3 {
                margin-bottom: 3px!important
            }

            .margin-bottom-5 {
                margin-bottom: 5px!important
            }

            .margin-bottom-10 {
                margin-bottom: 10px!important
            }

            .margin-bottom-15 {
                margin-bottom: 15px!important
            }

            .margin-bottom-20 {
                margin-bottom: 20px!important
            }

            .margin-bottom-25 {
                margin-bottom: 25px!important
            }

            .margin-bottom-30 {
                margin-bottom: 30px!important
            }

            .margin-bottom-35 {
                margin-bottom: 35px!important
            }

            .margin-bottom-40 {
                margin-bottom: 40px!important
            }

            .margin-bottom-45 {
                margin-bottom: 45px!important
            }

            .margin-bottom-50 {
                margin-bottom: 50px!important
            }

            .margin-bottom-60 {
                margin-bottom: 60px!important
            }

            .margin-bottom-70 {
                margin-bottom: 70px!important
            }

            .margin-bottom-80 {
                margin-bottom: 80px!important
            }

            .margin-left-0 {
                margin-left: 0!important
            }

            .margin-left-3 {
                margin-left: 3px!important
            }

            .margin-left-5 {
                margin-left: 5px!important
            }

            .margin-left-10 {
                margin-left: 10px!important
            }

            .margin-left-15 {
                margin-left: 15px!important
            }

            .margin-left-20 {
                margin-left: 20px!important
            }

            .margin-left-25 {
                margin-left: 25px!important
            }

            .margin-left-30 {
                margin-left: 30px!important
            }

            .margin-left-35 {
                margin-left: 35px!important
            }

            .margin-left-40 {
                margin-left: 40px!important
            }

            .margin-left-45 {
                margin-left: 45px!important
            }

            .margin-left-50 {
                margin-left: 50px!important
            }

            .margin-left-60 {
                margin-left: 60px!important
            }

            .margin-left-70 {
                margin-left: 70px!important
            }

            .margin-left-80 {
                margin-left: 80px!important
            }

            .margin-right-0 {
                margin-right: 0!important
            }

            .margin-right-3 {
                margin-right: 3px!important
            }

            .margin-right-5 {
                margin-right: 5px!important
            }

            .margin-right-10 {
                margin-right: 10px!important
            }

            .margin-right-15 {
                margin-right: 15px!important
            }

            .margin-right-20 {
                margin-right: 20px!important
            }

            .margin-right-25 {
                margin-right: 25px!important
            }

            .margin-right-30 {
                margin-right: 30px!important
            }

            .margin-right-35 {
                margin-right: 35px!important
            }

            .margin-right-40 {
                margin-right: 40px!important
            }

            .margin-right-45 {
                margin-right: 45px!important
            }

            .margin-right-50 {
                margin-right: 50px!important
            }

            .margin-right-60 {
                margin-right: 60px!important
            }

            .margin-right-70 {
                margin-right: 70px!important
            }

            .margin-right-80 {
                margin-right: 80px!important
            }

            @media (max-width: 767px) {
                .margin-xs-0 {
                    margin:0!important
                }
            }

            @media (min-width: 768px) {
                .margin-sm-0 {
                    margin:0!important
                }
            }

            @media (min-width: 992px) {
                .margin-md-0 {
                    margin:0!important
                }
            }

            @media (min-width: 1200px) {
                .margin-lg-0 {
                    margin:0!important
                }
            }

            .padding-0 {
                padding: 0!important
            }

            .padding-3 {
                padding: 3px!important
            }

            .padding-5 {
                padding: 5px!important
            }

            .padding-10 {
                padding: 10px!important
            }

            .padding-15 {
                padding: 15px!important
            }

            .padding-20 {
                padding: 20px!important
            }

            .padding-25 {
                padding: 25px!important
            }

            .padding-30 {
                padding: 30px!important
            }

            .padding-35 {
                padding: 35px!important
            }

            .padding-40 {
                padding: 40px!important
            }

            .padding-45 {
                padding: 45px!important
            }

            .padding-50 {
                padding: 50px!important
            }

            .padding-60 {
                padding: 60px!important
            }

            .padding-70 {
                padding: 70px!important
            }

            .padding-80 {
                padding: 80px!important
            }

            .padding-vertical-0 {
                padding-top: 0!important;
                padding-bottom: 0!important
            }

            .padding-vertical-3 {
                padding-top: 3px!important;
                padding-bottom: 3px!important
            }

            .padding-vertical-5 {
                padding-top: 5px!important;
                padding-bottom: 5px!important
            }

            .padding-vertical-10 {
                padding-top: 10px!important;
                padding-bottom: 10px!important
            }

            .padding-vertical-15 {
                padding-top: 15px!important;
                padding-bottom: 15px!important
            }

            .padding-vertical-20 {
                padding-top: 20px!important;
                padding-bottom: 20px!important
            }

            .padding-vertical-25 {
                padding-top: 25px!important;
                padding-bottom: 25px!important
            }

            .padding-vertical-30 {
                padding-top: 30px!important;
                padding-bottom: 30px!important
            }

            .padding-vertical-35 {
                padding-top: 35px!important;
                padding-bottom: 35px!important
            }

            .padding-vertical-40 {
                padding-top: 40px!important;
                padding-bottom: 40px!important
            }

            .padding-vertical-45 {
                padding-top: 45px!important;
                padding-bottom: 45px!important
            }

            .padding-vertical-50 {
                padding-top: 50px!important;
                padding-bottom: 50px!important
            }

            .padding-vertical-60 {
                padding-top: 60px!important;
                padding-bottom: 60px!important
            }

            .padding-vertical-70 {
                padding-top: 70px!important;
                padding-bottom: 70px!important
            }

            .padding-vertical-80 {
                padding-top: 80px!important;
                padding-bottom: 80px!important
            }

            .padding-horizontal-0 {
                padding-right: 0!important;
                padding-left: 0!important
            }

            .padding-horizontal-3 {
                padding-right: 3px!important;
                padding-left: 3px!important
            }

            .padding-horizontal-5 {
                padding-right: 5px!important;
                padding-left: 5px!important
            }

            .padding-horizontal-10 {
                padding-right: 10px!important;
                padding-left: 10px!important
            }

            .padding-horizontal-15 {
                padding-right: 15px!important;
                padding-left: 15px!important
            }

            .padding-horizontal-20 {
                padding-right: 20px!important;
                padding-left: 20px!important
            }

            .padding-horizontal-25 {
                padding-right: 25px!important;
                padding-left: 25px!important
            }

            .padding-horizontal-30 {
                padding-right: 30px!important;
                padding-left: 30px!important
            }

            .padding-horizontal-35 {
                padding-right: 35px!important;
                padding-left: 35px!important
            }

            .padding-horizontal-40 {
                padding-right: 40px!important;
                padding-left: 40px!important
            }

            .padding-horizontal-45 {
                padding-right: 45px!important;
                padding-left: 45px!important
            }

            .padding-horizontal-50 {
                padding-right: 50px!important;
                padding-left: 50px!important
            }

            .padding-horizontal-60 {
                padding-right: 60px!important;
                padding-left: 60px!important
            }

            .padding-horizontal-70 {
                padding-right: 70px!important;
                padding-left: 70px!important
            }

            .padding-horizontal-80 {
                padding-right: 80px!important;
                padding-left: 80px!important
            }

            .padding-top-0 {
                padding-top: 0!important
            }

            .padding-top-3 {
                padding-top: 3px!important
            }

            .padding-top-5 {
                padding-top: 5px!important
            }

            .padding-top-10 {
                padding-top: 10px!important
            }

            .padding-top-15 {
                padding-top: 15px!important
            }

            .padding-top-20 {
                padding-top: 20px!important
            }

            .padding-top-25 {
                padding-top: 25px!important
            }

            .padding-top-30 {
                padding-top: 30px!important
            }

            .padding-top-35 {
                padding-top: 35px!important
            }

            .padding-top-40 {
                padding-top: 40px!important
            }

            .padding-top-45 {
                padding-top: 45px!important
            }

            .padding-top-50 {
                padding-top: 50px!important
            }

            .padding-top-60 {
                padding-top: 60px!important
            }

            .padding-top-70 {
                padding-top: 70px!important
            }

            .padding-top-80 {
                padding-top: 80px!important
            }

            .padding-bottom-0 {
                padding-bottom: 0!important
            }

            .padding-bottom-3 {
                padding-bottom: 3px!important
            }

            .padding-bottom-5 {
                padding-bottom: 5px!important
            }

            .padding-bottom-10 {
                padding-bottom: 10px!important
            }

            .padding-bottom-15 {
                padding-bottom: 15px!important
            }

            .padding-bottom-20 {
                padding-bottom: 20px!important
            }

            .padding-bottom-25 {
                padding-bottom: 25px!important
            }

            .padding-bottom-30 {
                padding-bottom: 30px!important
            }

            .padding-bottom-35 {
                padding-bottom: 35px!important
            }

            .padding-bottom-40 {
                padding-bottom: 40px!important
            }

            .padding-bottom-45 {
                padding-bottom: 45px!important
            }

            .padding-bottom-50 {
                padding-bottom: 50px!important
            }

            .padding-bottom-60 {
                padding-bottom: 60px!important
            }

            .padding-bottom-70 {
                padding-bottom: 70px!important
            }

            .padding-bottom-80 {
                padding-bottom: 80px!important
            }

            .padding-left-0 {
                padding-left: 0!important
            }

            .padding-left-3 {
                padding-left: 3px!important
            }

            .padding-left-5 {
                padding-left: 5px!important
            }

            .padding-left-10 {
                padding-left: 10px!important
            }

            .padding-left-15 {
                padding-left: 15px!important
            }

            .padding-left-20 {
                padding-left: 20px!important
            }

            .padding-left-25 {
                padding-left: 25px!important
            }

            .padding-left-30 {
                padding-left: 30px!important
            }

            .padding-left-35 {
                padding-left: 35px!important
            }

            .padding-left-40 {
                padding-left: 40px!important
            }

            .padding-left-45 {
                padding-left: 45px!important
            }

            .padding-left-50 {
                padding-left: 50px!important
            }

            .padding-left-60 {
                padding-left: 60px!important
            }

            .padding-left-70 {
                padding-left: 70px!important
            }

            .padding-left-80 {
                padding-left: 80px!important
            }

            .padding-right-0 {
                padding-right: 0!important
            }

            .padding-right-3 {
                padding-right: 3px!important
            }

            .padding-right-5 {
                padding-right: 5px!important
            }

            .padding-right-10 {
                padding-right: 10px!important
            }

            .padding-right-15 {
                padding-right: 15px!important
            }

            .padding-right-20 {
                padding-right: 20px!important
            }

            .padding-right-25 {
                padding-right: 25px!important
            }

            .padding-right-30 {
                padding-right: 30px!important
            }

            .padding-right-35 {
                padding-right: 35px!important
            }

            .padding-right-40 {
                padding-right: 40px!important
            }

            .padding-right-45 {
                padding-right: 45px!important
            }

            .padding-right-50 {
                padding-right: 50px!important
            }

            .padding-right-60 {
                padding-right: 60px!important
            }

            .padding-right-70 {
                padding-right: 70px!important
            }

            .padding-right-80 {
                padding-right: 80px!important
            }

            @media (max-width: 767px) {
                .padding-xs-0 {
                    padding:0!important
                }
            }

            @media (min-width: 768px) {
                .padding-sm-0 {
                    padding:0!important
                }
            }

            @media (min-width: 992px) {
                .padding-md-0 {
                    padding:0!important
                }
            }

            @media (min-width: 1200px) {
                .padding-lg-0 {
                    padding:0!important
                }
            }

        </style>
        <link rel="stylesheet" href="http://demo.admui.com/public/vendor/chartist-js/chartist.css">
        <link rel="stylesheet"
              href="http://demo.admui.com/public/vendor/chartist-plugin-tooltip/chartist-plugin-tooltip.css">
        <link rel="stylesheet" href="http://demo.admui.com/public/css/examples/pages/home/ecommerce.css">

        <div class="page animation-fade page-ecommerce">
            <div class="page-header">
                <h1 class="page-title font-size-26 font-weight-100">概览</h1>
            </div>
            <div class="page-content container-fluid">
                <div class="row" data-plugin="matchHeight" data-by-row="true">

                    <div class="col-lg-3 col-sm-6 col-xs-12 info-panel">
                        <div class="widget widget-shadow">
                            <div class="widget-content bg-white padding-20">
                                <button type="button" class="btn btn-floating btn-sm btn-warning">
                                    <i class="icon wb-shopping-cart"></i>
                                </button>
                                <span class="margin-left-15 font-weight-400">订单</span>
                                <div class="content-text text-center margin-bottom-0">
                                    <i class="text-danger icon wb-triangle-up font-size-20"> </i>
                                    <span class="font-size-40 font-weight-100">399</span>
                                    <p class="blue-grey-400 font-weight-100 margin-0">+45% 同比增长</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-sm-6 col-xs-12 info-panel">
                        <div class="widget widget-shadow">
                            <div class="widget-content bg-white padding-20">
                                <button type="button" class="btn btn-floating btn-sm btn-danger">
                                    <i class="icon fa-yen"></i>
                                </button>
                                <span class="margin-left-15 font-weight-400">收入</span>
                                <div class="content-text text-center margin-bottom-0">
                                    <i class="text-success icon wb-triangle-down font-size-20"> </i>
                                    <span class="font-size-40 font-weight-100">&yen;18,628</span>
                                    <p class="blue-grey-400 font-weight-100 margin-0">+45% 同比增长</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-sm-6 col-xs-12 info-panel">
                        <div class="widget widget-shadow">
                            <div class="widget-content bg-white padding-20">
                                <button type="button" class="btn btn-floating btn-sm btn-success">
                                    <i class="icon wb-eye"></i>
                                </button>
                                <span class="margin-left-15 font-weight-400">访客</span>
                                <div class="content-text text-center margin-bottom-0">
                                    <i class="text-danger icon wb-triangle-up font-size-20"> </i>
                                    <span class="font-size-40 font-weight-100">23,456</span>
                                    <p class="blue-grey-400 font-weight-100 margin-0">+25% 同比增长</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-sm-6 col-xs-12 info-panel">
                        <div class="widget widget-shadow">
                            <div class="widget-content bg-white padding-20">
                                <button type="button" class="btn btn-floating btn-sm btn-primary">
                                    <i class="icon wb-user"></i>
                                </button>
                                <span class="margin-left-15 font-weight-400">买家</span>
                                <div class="content-text text-center margin-bottom-0">
                                    <i class="text-danger icon wb-triangle-up font-size-20"> </i>
                                    <span class="font-size-40 font-weight-100">4,367</span>
                                    <p class="blue-grey-400 font-weight-100 margin-0">+25% 同比增长</p>
                                </div>
                            </div>
                        </div>
                    </div>


                    <div class="col-ms-12 col-xs-12 col-md-12" id="ecommerceChartView">
                        <div class="widget widget-shadow">
                            <div class="widget-header padding-20">
                                <div class="btn-group dropdown chart-menu">
                                    <button type="button" class="btn btn-outline btn-default dropdown-toggle"
                                            data-toggle="dropdown">
                                        产品销售 <span class="caret"></span>
                                    </button>
                                    <ul class="dropdown-menu animate" role="menu">
                                        <li role="presentation">
                                            <a href="#" role="menuitem">销售</a>
                                        </li>
                                        <li role="presentation">
                                            <a href="#" role="menuitem">总销售额</a>
                                        </li>
                                        <li role="presentation">
                                            <a href="#" role="menuitem">利润</a>
                                        </li>
                                    </ul>
                                </div>
                                <ul class="nav nav-pills nav-pills-rounded chart-action">
                                    <li class="active">
                                        <a data-toggle="tab" href="#scoreLineToDay">本日</a>
                                    </li>
                                    <li>
                                        <a data-toggle="tab" href="#scoreLineToWeek">本周</a>
                                    </li>
                                    <li>
                                        <a data-toggle="tab" href="#scoreLineToMonth">本月</a>
                                    </li>
                                </ul>
                            </div>
                            <div class="widget-content tab-content bg-white padding-20">
                                <div class="ct-chart tab-pane active" id="scoreLineToDay"></div>
                                <div class="ct-chart tab-pane" id="scoreLineToWeek"></div>
                                <div class="ct-chart tab-pane" id="scoreLineToMonth"></div>
                            </div>
                        </div>
                    </div>


                    <div class="col-lg-8 col-md-8 col-sm-12 col-xs-12" id="ecommerceRecentOrder">
                        <div class="widget widget-shadow table-row">
                            <div class="widget-header padding-20">
                                <div class="btn-group dropdown table-menu">
                                    <button type="button" class="btn btn-outline btn-default dropdown-toggle"
                                            data-toggle="dropdown">
                                        最近订单 <span class="caret"></span>
                                    </button>
                                    <ul class="dropdown-menu animate" role="menu">
                                        <li role="presentation">
                                            <a href="#" role="menuitem">销售</a>
                                        </li>
                                        <li role="presentation">
                                            <a href="#" role="menuitem">总销售额</a>
                                        </li>
                                        <li role="presentation">
                                            <a href="#" role="menuitem">利润</a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <div class="widget-content bg-white table-responsive">
                                <table class="table">
                                    <thead>
                                    <tr>
                                        <th>图片</th>
                                        <th>产品</th>
                                        <th>买家</th>
                                        <th>进度</th>
                                        <th>状态</th>
                                        <th>编号</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <tr>
                                        <td>
                                            <img src="/public/images/products/imac.png" width="40" alt="iMac">
                                        </td>
                                        <td>iMac</td>
                                        <td>南学斌</td>
                                        <td>2016.9.22</td>
                                        <td>
                                            <span class="label label-success font-weight-100">已完成</span>
                                        </td>
                                        <td>98BC85SD84</td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <img src="/public/images/products/iphone.png" width="40" alt="iPhone">
                                        </td>
                                        <td>iPhone</td>
                                        <td>吕佳</td>
                                        <td>2016.9.22</td>
                                        <td>
                                            <span class="label label-warning font-weight-100">待发货</span>
                                        </td>
                                        <td>98SA3C9SC</td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <img src="/public/images/products/applewatch.png" width="40"
                                                 alt="apple_watch">
                                        </td>
                                        <td>apple Watch</td>
                                        <td>赵烁利</td>
                                        <td>2016.9.22</td>
                                        <td>
                                            <span class="label label-success font-weight-100">已完成</span>
                                        </td>
                                        <td>98BC85SD84</td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <img src="/public/images/products/macmouse.png" width="40" alt="mac_mouse">
                                        </td>
                                        <td>mac Mouse</td>
                                        <td>付于倩</td>
                                        <td>2016.9.22</td>
                                        <td>
                                            <span class="label label-default font-weight-100">待发货</span>
                                        </td>
                                        <td>98SA3C9SC</td>
                                    </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>


                    <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12" id="ecommerceRevenue">
                        <div class="widget widget-shadow text-center padding-top-10">
                            <h3 class="widget-header blue-grey-700 font-size-14">收入</h3>
                            <div class="widget-content bg-white">
                                <div class="ct-chart barChart"></div>
                                <div class="pie-view">
                                    <div class="col-lg-6 col-sm-6 col-xs-6 pie-left text-center">
                                        <h5 class="blue-grey-500 font-size-14 font-weight-100">总收入</h5>
                                        <p class="font-size-20 blue-grey-700">
                                            9,362,74 </p>
                                        <div class="pie-progress pie-progress-sm" data-valuemax="100" data-valuemin="0"
                                             data-barcolor="#a58add" data-size="100" data-barsize="4" data-goal="60"
                                             aria-valuenow="60" role="progressbar">
                                            <span class="pie-progress-number">60%</span>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-sm-6 col-xs-6 pie-right text-center">
                                        <h5 class="blue-grey-500 font-size-14 font-weight-100">线上收入</h5>
                                        <p class="font-size-20 blue-grey-700">
                                            6,734,58 </p>
                                        <div class="pie-progress pie-progress-sm" data-valuemax="100" data-valuemin="0"
                                             data-barcolor="#77d6e1" data-size="100" data-barsize="4" data-goal="78"
                                             aria-valuenow="78" role="progressbar">
                                            <span class="pie-progress-number">78%</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>


                </div>
            </div>
        </div>


    </div>
</div>

<script src="http://demo.admui.com//public/vendor/chartist-js/chartist.js" data-name="chartist"></script>
<script src="http://demo.admui.com//public/vendor/chartist-plugin-tooltip/chartist-plugin-tooltip.js"
        data-deps="chartist"></script>

<script src="http://demo.admui.com//public/js/examples/pages/home/ecommerce.js"></script>
