<!DOCTYPE html>
<html lang="zh-CN" dropEffect="none" class="no-js">
<head>
    <meta charset="utf-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />
    <meta name="renderer" content="webkit" />

    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1" />
    <meta name="description" content="Qianyi Boostrap Admin Panel" />
    <meta name="author" content="" />

    <title>Qianyi - Update Highlights</title>

    <!--<link rel="stylesheet" href="http://fonts.googleapis.com/css?family=Arimo:400,700,400italic">-->
    <link rel="stylesheet" href="./app/static/assets/css/fonts/linecons/css/linecons.css">
    <link rel="stylesheet" href="./app/static/assets/css/fonts/fontawesome/css/font-awesome.min.css">
    <link rel="stylesheet" href=".//app/static/src/common/css/common.css">
    <link rel="stylesheet" href=".//app/static/src/default/css/default.css">


    <script type="text/javascript">
        var base_url = './';
        var url = './/index.php';
        var static_url = './/app/static/src';
    </script>


    <script src=".//app/static/src/common/js/jquery-1.12.0.js"></script>
    <script src=".//app/static/src/common/js/jquery-ext.js?ver=201510141132"></script>

    <!-- HTML5 shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js"></script>
    <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->

</head>

<body class="page-body">

<div class="page-container"><!-- add class "sidebar-collapsed" to close sidebar by default, "chat-visible" to make chat appear always -->
	<div class="main-content">
		<div class="page-title">

			<div class="title-env">
				<h1 class="title">Update Highlights</h1>
				<p class="description">News about the update and fixes in Qianyi theme</p>
			</div>

			<div class="breadcrumb-env">

				<ol class="breadcrumb bc-1" >
					<li>
						<a href="dashboard-1.html"><i class="fa-home"></i>Home</a>
					</li>
					<li>

						<a href="dashboard-1.html">Dashboard</a>
					</li>
					<li class="active">

						<strong>Update Highlights</strong>
					</li>
				</ol>

			</div>

		</div>


        <div id="wrapper">
            <div id="container">
                <!--头部，相册选择和格式选择-->

                <div id="uploader">
                    <div class="queueList">
                        <div id="dndArea" class="placeholder">
                            <div id="filePicker"></div>
                            <p><?=__('或将照片拖到这里，单次最多可选300张')?></p>
                        </div>
                    </div>
                    <div class="statusBar" style="display:none;">
                        <div class="progress">
                            <span class="text">0%</span>
                            <span class="percentage"></span>
                        </div><div class="info"></div>
                        <div class="btns">
                            <div id="filePicker2"></div><div class="uploadBtn"><?=__('开始上传')?></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

	</div>


</div>

<script type="text/javascript" src=".//app/static/src/common/js/webuploader/webuploader.js"></script>
<script type="text/javascript" src=".//app/static/src/default/js/img-upload.js"></script>

</body>
</html>