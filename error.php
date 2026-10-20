<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8"><meta http-equiv="Content-Type" content="text/html;charset=utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="X-UA-Compatible" content="IE=edge,Chrome=1" />
    <meta name="renderer" content="webkit|ie-stand|ie-comp">
    <meta name="renderer" content="webkit">
    <title>错误页面</title>
    <script type="application/x-javascript"> addEventListener("load", function() { setTimeout(hideURLbar, 0); }, false); function hideURLbar(){ window.scrollTo(0,1); } </script>
    <!-- //Meta-Tags -->

    <link rel="stylesheet" href="css/font-awesome.min.css" media="all" />

    <!-- Style --> <link rel="stylesheet" href="css/style.css" type="text/css" media="all">

    <!-- Fonts -->
    <link href="http://fonts.googleapis.com/css?family=Quicksand:300,400,500,700" rel="stylesheet">
    <?php
    //request_string
    if (!function_exists("s"))
    {
        function s($key, $default = '')
        {
            $val = isset($_REQUEST[$key]) ? $_REQUEST[$key] : $default;

            return $val;
        }
    }
    $app_url = isset($app_url) ? $app_url : s('app_url', './account');
    ?>

</head>

<!-- Body -->
<body>

<h1> </h1>
<div class="w3layout-agileits">
    <h2><?php
        if (isset($error_code))
        {
            echo $error_code;
        }
        elseif (isset($_REQUEST['code']))
        {
            echo htmlspecialchars($_REQUEST['code']);
        }
        {

        }
        ?> </h2>
    <h3><?php
        if (isset($error_msg))
        {
            echo $error_msg;
        }
        elseif (isset($_REQUEST['msg']))
        {

            echo htmlspecialchars($_REQUEST['msg']);
        }
        ?></h3>
    <p>Something went wrong</p>
    <p>Go back to your home page or you may also refresh the page</p>
    <a href="/"><i class="fa fa-angle-double-left" aria-hidden="true"></i>返回首页</a>
</div>

</body>
<!-- //Body -->

</html>

