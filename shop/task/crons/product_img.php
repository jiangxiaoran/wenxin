<?php
if (!defined('ROOT_PATH'))
{
    if (is_file('../../../shop/configs/config.ini.php'))
    {
        require_once '../../../shop/configs/config.ini.php';
    }
    else
    {
        die('请先运行index.php,生成应用程序框架结构！');
    }
}

//执行任务
$images = Product_ImageModel::getInstance()->find(['item_image_default:!='=>'']);

foreach ($images as $img)
{
    if($img['item_image_default'] == 'null')continue;
    $file = str_replace("https://shop.xunyoutest.com/image.php","/home/test/newshop",$img['item_image_default']);
    $hash = getHashValue($file);
//    echo $hash.'\\';
    $hash1 = substr($hash,0,4);
    $hash2 = substr($hash,4,4);
    $hash3 = substr($hash,8,4);
    $hash4 = substr($hash,12,4);
//    echo $hash1.'\\';
//    echo $hash2.'\\';
//    echo $hash3.'\\';
//    echo $hash4.'\\';
//    break;
//    var_dump($img['product_image_id']);
    var_dump(Product_ImageModel::getInstance()->edit($img['product_image_id'],['img_hash1'=>$hash1,'img_hash2'=>$hash2,'img_hash3'=>$hash3,'img_hash4'=>$hash4]));
    //break;
}


function getImage($file) {

    $extname = pathinfo($file, PATHINFO_EXTENSION);
    if(!in_array($extname, ['jpg','jpeg','png','gif'])) exit(self::FILE_EXTNAME_ILLEGAL);
    $img = call_user_func('imagecreatefrom'. ( $extname == 'jpg' ? 'jpeg' : $extname ) , $file);
    return $img;

}

function getHashValue($file) {

    $w = 8;
    $h = 8;
    $img = imagecreatetruecolor($w, $h);
    list($src_w, $src_h) = getimagesize($file);
    $src = getImage($file);
    imagecopyresampled($img, $src, 0, 0, 0, 0, $w, $h, $src_w, $src_h);
    imagedestroy($src);

    $total = 0;
    $array = array();
    for( $y = 0; $y < $h; $y++) {
        for ($x = 0; $x < $w; $x++) {
            $gray = (imagecolorat($img, $x, $y) >> 8) & 0xFF;
            if(!isset($array[$y])) $array[$y] = array();
            $array[$y][$x] = $gray;
            $total += $gray;
        }
    }

    imagedestroy($img);

    $average = intval($total / ($w * $h * 2));
    $hash = '';
    for($y = 0; $y < $h; $y++) {
        for($x = 0; $x < $w; $x++) {
            $hash .= ($array[$y][$x] >= $average) ? '1' : '0';
        }
    }
    //$hash = "1111111111111111110000111000001110000011110000111100001111100111";
    $hash = base_convert($hash,2,16);//算出来的精度不够，马
    return $hash;

}


$flag = true;
return $flag;
