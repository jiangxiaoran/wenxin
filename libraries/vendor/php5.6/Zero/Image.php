<?php
if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}
define('IMAGE_THUMB_SCALING', 1);
define('IMAGE_WATER_WEST', 4);
define('IMAGE_WATER_SOUTHEAST', 9);
define('IMAGE_GD', 1);
define('IMAGE_WATER_CENTER', 5);
define('IMAGE_THUMB_FIXED', 6);
define('IMAGE_WATER_NORTHWEST', 1);
define('IMAGE_WATER_EAST', 6);
define('IMAGE_WATER_SOUTHWEST', 7);
define('IMAGE_IMAGICK', 2);
define('IMAGE_WATER_SOUTH', 8);
define('IMAGE_THUMB_NORTHWEST', 4);
define('IMAGE_THUMB_CENTER', 3);
define('IMAGE_WATER_NORTH', 2);
define('IMAGE_THUMB_SOUTHEAST', 5);
define('IMAGE_WATER_NORTHEAST', 3);
define('IMAGE_THUMB_FILLED', 2);
class Zero_Image
{
    const IMAGE_GD = 1;
    const IMAGE_IMAGICK = 2;
    const IMAGE_THUMB_SCALE = 1;
    const IMAGE_THUMB_FILLED = 2;
    const IMAGE_THUMB_CENTER = 3;
    const IMAGE_THUMB_NORTHWEST = 4;
    const IMAGE_THUMB_SOUTHEAST = 5;
    const IMAGE_THUMB_FIXED = 6;
    const IMAGE_WATER_NORTHWEST = 1;
    const IMAGE_WATER_NORTH = 2;
    const IMAGE_WATER_NORTHEAST = 3;
    const IMAGE_WATER_WEST = 4;
    const IMAGE_WATER_CENTER = 5;
    const IMAGE_WATER_EAST = 6;
    const IMAGE_WATER_SOUTHWEST = 7;
    const IMAGE_WATER_SOUTH = 8;
    const IMAGE_WATER_SOUTHEAST = 9;
    private $img;
    public function __construct($type = self::IMAGE_GD, $gif_proess = NULL)
    {
        switch ($type) {
            case self::IMAGE_GD:
                $class = 'Image_Driver_Gd';
                break;
            case self::IMAGE_IMAGICK:
                $class = 'Image_Driver_Imagick';
                break;
            default:
                throw new Zero_Exception_Protocol(__('不支持的图片处理库类型'));
        }
        $this->img = new $class($gif_proess);
    }
    public function open($imgname)
    {
        $this->img->open($imgname);
        return $this;
    }
    public function save($imgname, $type = NULL, $quality = 80, $interlace = true)
    {
        $this->img->save($imgname, $type, $quality, $interlace);
        return $this;
    }
    public function width()
    {
        return $this->img->width();
    }
    public function height()
    {
        return $this->img->height();
    }
    public function type()
    {
        return $this->img->type();
    }
    public function mime()
    {
        return $this->img->mime();
    }
    public function size()
    {
        return $this->img->size();
    }
    public function crop($w, $h, $x = 0, $y = 0, $width = NULL, $height = NULL)
    {
        $this->img->crop($w, $h, $x, $y, $width, $height);
        return $this;
    }
    public function thumb($width, $height, $type = self::IMAGE_THUMB_SCALE)
    {
        $this->img->thumb($width, $height, $type);
        return $this;
    }
    public function water($source, $locate = self::IMAGE_WATER_SOUTHEAST, $alpha = 80)
    {
        $this->img->water($source, $locate, $alpha);
        return $this;
    }
    public function text($text, $font, $size, $color = '#00000000', $locate = self::IMAGE_WATER_SOUTHEAST, $offset = 0, $angle = 0)
    {
        $this->img->text($text, $font, $size, $color, $locate, $offset, $angle);
        return $this;
    }
}
?>