<?php
if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}
class Image_Driver_Gd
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
    private $info;
    public function __construct($gif_proess = NULL)
    {
        $gif_proess && $this->open($gif_proess);
    }
    public function open($imgname)
    {
        if (substr($imgname, 0, 4) != 'http' && !is_file($imgname)) {
            throw new Zero_Exception_Protocol(__('不存在的图像文件'));
        }

        $info = getimagesize($imgname);

        if (false === $info || (IMAGETYPE_GIF === $info[2] && empty($info['bits'])))
        {
            throw new Zero_Exception_Protocol(__('非法图像文件'));
        }

        $this->info = array('width' => $info[0], 'height' => $info[1], 'type' => image_type_to_extension($info[2], false), 'mime' => $info['mime']);

        empty($this->img) || imagedestroy($this->img);
        if ('gif' == $this->info['type']) {
            $class = 'Image_Driver_GIF';
            $this->gif = new $class($imgname);
            $this->img = imagecreatefromstring($this->gif->image());
        } else {
            $fun = 'imagecreatefrom'.$this->info['type'];
            $this->img = $fun($imgname);
        }
        //imagesavealpha($this->img, true);

    }
    public function save($imgname, $type = NULL, $quality = 80, $interlace = true)
    {
        if (empty($this->img)) {
            throw new Zero_Exception_Protocol(__('没有可以被保存的图像资源'));
        }

        if (is_null($type)) {
            $type = $this->info['type'];
        }
        else
        {
            $type = strtolower($type);
        }

        if ('jpeg' == $type || 'jpg' == $type) {
            imageinterlace($this->img, $interlace);
            imagejpeg($this->img, $imgname, $quality);
        }
        elseif ('gif' == $type && !empty($this->gif)) {
            $this->gif->save($imgname);
        }
        elseif ('png' == $type) {
            imagesavealpha($this->img, true);
            imagepng($this->img, $imgname, $quality / 10);
        }
        else
        {
            $fun = 'image' . $type;
            $fun($this->img, $imgname);
        }
    }
    public function width()
    {
        if (empty($this->img)) {
            throw new Zero_Exception_Protocol(__('没有指定图像资源'));
        }
        return $this->info['width'];
    }
    public function height()
    {
        if (empty($this->img)) {
            throw new Zero_Exception_Protocol(__('没有指定图像资源'));
        }
        return $this->info['height'];
    }
    public function type()
    {
        if (empty($this->img)) {
            throw new Zero_Exception_Protocol(__('没有指定图像资源'));
        }
        return $this->info['type'];
    }
    public function mime()
    {
        if (empty($this->img)) {
            throw new Zero_Exception_Protocol(__('没有指定图像资源'));
        }
        return $this->info['mime'];
    }
    public function size()
    {
        if (empty($this->img)) {
            throw new Zero_Exception_Protocol(__('没有指定图像资源'));
        }
        return array($this->info['width'], $this->info['height']);
    }
    public function crop($w, $h, $x = 0, $y = 0, $width = NULL, $height = NULL)
    {
        if (empty($this->img)) {
            throw new Zero_Exception_Protocol(__('没有可以被裁剪的图像资源'));
        }
        empty($width) && $width = $w;
        empty($height) && $height = $h;

        do
        {
            $img = imagecreatetruecolor($width, $height);
            $color = imagecolorallocate($img, 255, 255, 255);
            imagefill($img, 0, 0, $color);
            if ('png' == $this->info['type']) {
                imagealphablending($img, false);
            }
            imagecopyresampled($img, $this->img, 0, 0, $x, $y, $width, $height, $w, $h);
            imagedestroy($this->img);

            $this->img = $img;

        } while(!empty($this->gif) && $this->gifNext());

        //imagesavealpha($img, true);
        //imagecopyresized($img, $this->img, 0, 0, $x, $y, $width, $height, $w, $h);

        $this->info['height'] = $height;
        $this->info['width'] = $width;

    }
    public function thumb($width, $height, $type = self::IMAGE_THUMB_SCALE)
    {
        if (empty($this->img)) {
            throw new Zero_Exception_Protocol(__('没有可以被缩略的图像资源'));
        }

        $h = $this->info['height'];
        $w = $this->info['width'];

        switch ($type) {
            case self::IMAGE_THUMB_SCALE:
                if ($w < $width && $h < $height) {
                    return;
                }

                $scale = min($width / $w, $height / $h);

                $x = $y = 0;

                $height = $h * $scale;
                $width = $w * $scale;
                break;
            case self::IMAGE_THUMB_CENTER:
                $scale = max($width / $w, $height / $h);
                $w = $width / $scale;
                $h = $height / $scale;

                $y = ($this->info['height'] - $h) / 2;
                $x = ($this->info['width'] - $w) / 2;

                break;
            case self::IMAGE_THUMB_NORTHWEST:
                $scale = max($width / $w, $height / $h);
                $x = $y = 0;
                $w = $width / $scale;
                $h = $height / $scale;
                break;
            case self::IMAGE_THUMB_SOUTHEAST:
                $scale = max($width / $w, $height / $h);
                $w = $width / $scale;
                $h = $height / $scale;
                $y = $this->info['height'] - $h;
                $x = $this->info['width'] - $w;
                break;
            case self::IMAGE_THUMB_FIXED:
                $x = $y = 0;
                break;
            case self::IMAGE_THUMB_FILLED:
                if ($w < $width && $h < $height) {
                    $scale = 1;
                }
                else
                {
                    $scale = min($width / $w, $height / $h);
                }

                $neww = $w * $scale;
                $newh = $h * $scale;
                $posx = ($width - ($w * $scale)) / 2;
                $posy = ($height - ($h * $scale)) / 2;

                do
                {
                    $img = imagecreatetruecolor($width, $height);
                    $color = imagecolorallocate($img, 255, 255, 255);
                    imagefill($img, 0, 0, $color);
                    imagecopyresampled($img, $this->img, $posx, $posy, $x, $y, $neww, $newh, $w, $h);
                    imagedestroy($this->img);
                    $this->img = $img;
                }while(!empty($this->gif) && $this->gifNext());

                $this->info['height'] = $height;
                $this->info['width'] = $width;

                return NULL;
            default:
                throw new Zero_Exception_Protocol(__('不支持的缩略图裁剪类型'));

        }
        $this->crop($w, $h, $x, $y, $width, $height);

        //imagecopyresized($img, $this->img, $posx, $posy, $x, $y, $neww, $newh, $w, $h);
        //imagesavealpha($img, true);
        //imagealphablending($img, false);

    }
    public function water($source, $locate = self::IMAGE_WATER_SOUTHEAST, $alpha = 80)
    {
        //资源检测
        if (empty($this->img)) {
            E('没有可以被添加水印的图像资源');
        }

        if (!is_file($source)) {
            E('水印图像不存在');
        }

        //获取水印图像信息
        $info = getimagesize($source);
        if (false === $info || (IMAGETYPE_GIF === $info[2] && empty($info['bits']))) {
            E('非法水印文件');
        }

        //创建水印图像资源
        $fun   = 'imagecreatefrom' . image_type_to_extension($info[2], false);
        $water = $fun($source);

        //设定水印图像的混色模式
        imagealphablending($water, true);

        /* 设定水印位置 */
        switch ($locate) {
            /* 右下角水印 */
            case self::IMAGE_WATER_SOUTHEAST:
                $x = $this->info['width'] - $info[0];
                $y = $this->info['height'] - $info[1];
                break;

            /* 左下角水印 */
            case Image::IMAGE_WATER_SOUTHWEST:
                $x = 0;
                $y = $this->info['height'] - $info[1];
                break;

            /* 左上角水印 */
            case self::IMAGE_WATER_NORTHWEST:
                $x = $y = 0;
                break;

            /* 右上角水印 */
            case self::IMAGE_WATER_NORTHEAST:
                $x = $this->info['width'] - $info[0];
                $y = 0;
                break;

            /* 居中水印 */
            case self::IMAGE_WATER_CENTER:
                $x = ($this->info['width'] - $info[0]) / 2;
                $y = ($this->info['height'] - $info[1]) / 2;
                break;

            /* 下居中水印 */
            case self::IMAGE_WATER_SOUTH:
                $x = ($this->info['width'] - $info[0]) / 2;
                $y = $this->info['height'] - $info[1];
                break;

            /* 右居中水印 */
            case self::IMAGE_WATER_EAST:
                $x = $this->info['width'] - $info[0];
                $y = ($this->info['height'] - $info[1]) / 2;
                break;

            /* 上居中水印 */
            case self::IMAGE_WATER_NORTH:
                $x = ($this->info['width'] - $info[0]) / 2;
                $y = 0;
                break;

            /* 左居中水印 */
            case self::IMAGE_WATER_WEST:
                $x = 0;
                $y = ($this->info['height'] - $info[1]) / 2;
                break;

            default:
                /* 自定义水印坐标 */
                if (is_array($locate)) {
                    list($x, $y) = $locate;
                } else {
                    E('不支持的水印位置类型');
                }
        }

        do {
            //添加水印
            $src = imagecreatetruecolor($info[0], $info[1]);
            // 调整默认颜色
            $color = imagecolorallocate($src, 255, 255, 255);
            imagefill($src, 0, 0, $color);

            imagecopy($src, $this->img, 0, 0, $x, $y, $info[0], $info[1]);
            imagecopy($src, $water, 0, 0, 0, 0, $info[0], $info[1]);
            imagecopymerge($this->img, $src, $x, $y, 0, 0, $info[0], $info[1], $alpha);

            //销毁零时图片资源
            imagedestroy($src);
        } while (!empty($this->gif) && $this->gifNext());

        //销毁水印资源
        imagedestroy($water);
    }

    /**
     * 图像添加文字
     * @param  string  $text   添加的文字
     * @param  string  $font   字体路径
     * @param  integer $size   字号
     * @param  string  $color  文字颜色
     * @param  integer $locate 文字写入位置
     * @param  integer $offset 文字相对当前位置的偏移量
     * @param  integer $angle  文字倾斜角度
     */
    public function text($text, $font, $size, $color = '#00000000', $locate = self::IMAGE_WATER_SOUTHEAST, $offset = 0, $angle = 0) {
        //资源检测
        if (empty($this->img)) {
            throw new Zero_Exception_Protocol('没有可以被写入文字的图像资源');
        }

        if (!is_file($font)) {
            throw new Zero_Exception_Protocol("不存在的字体文件：{$font}");
        }

        //获取文字信息
        $info = imagettfbbox($size, $angle, $font, $text);
        $minx = min($info[0], $info[2], $info[4], $info[6]);
        $maxx = max($info[0], $info[2], $info[4], $info[6]);
        $miny = min($info[1], $info[3], $info[5], $info[7]);
        $maxy = max($info[1], $info[3], $info[5], $info[7]);

        /* 计算文字初始坐标和尺寸 */
        $x = $minx;
        $y = abs($miny);
        $w = $maxx - $minx;
        $h = $maxy - $miny;

        /* 设定文字位置 */
        switch ($locate) {
            /* 右下角文字 */
            case self::IMAGE_WATER_SOUTHEAST:
                $x += $this->info['width'] - $w;
                $y += $this->info['height'] - $h;
                break;

            /* 左下角文字 */
            case self::IMAGE_WATER_SOUTHWEST:
                $y += $this->info['height'] - $h;
                break;

            /* 左上角文字 */
            case self::IMAGE_WATER_NORTHWEST:
                // 起始坐标即为左上角坐标，无需调整
                break;

            /* 右上角文字 */
            case self::IMAGE_WATER_NORTHEAST:
                $x += $this->info['width'] - $w;
                break;

            /* 居中文字 */
            case self::IMAGE_WATER_CENTER:
                $x += ($this->info['width'] - $w) / 2;
                $y += ($this->info['height'] - $h) / 2;
                break;

            /* 下居中文字 */
            case self::IMAGE_WATER_SOUTH:
                $x += ($this->info['width'] - $w) / 2;
                $y += $this->info['height'] - $h;
                break;

            /* 右居中文字 */
            case self::IMAGE_WATER_EAST:
                $x += $this->info['width'] - $w;
                $y += ($this->info['height'] - $h) / 2;
                break;

            /* 上居中文字 */
            case self::IMAGE_WATER_NORTH:
                $x += ($this->info['width'] - $w) / 2;
                break;

            /* 左居中文字 */
            case self::IMAGE_WATER_WEST:
                $y += ($this->info['height'] - $h) / 2;
                break;

            default:
                /* 自定义文字坐标 */
                if (is_array($locate)) {
                    list($posx, $posy) = $locate;
                    $x += $posx;
                    $y += $posy;
                } else {
                    E('不支持的文字位置类型');
                }
        }

        /* 设置偏移量 */
        if (is_array($offset)) {
            $offset        = array_map('intval', $offset);
            list($ox, $oy) = $offset;
        } else {
            $offset = intval($offset);
            $ox     = $oy     = $offset;
        }

        /* 设置颜色 */
        if (is_string($color) && 0 === strpos($color, '#')) {
            $color = str_split(substr($color, 1), 2);
            $color = array_map('hexdec', $color);
            if (empty($color[3]) || $color[3] > 127) {
                $color[3] = 0;
            }
        } elseif (!is_array($color)) {
            throw new Zero_Exception_Protocol('错误的颜色值');
        }

        do {
            /* 写入文字 */
            $col = imagecolorallocatealpha($this->img, $color[0], $color[1], $color[2], $color[3]);
            imagettftext($this->img, $size, $angle, $x + $ox, $y + $oy, $col, $font, $text);
        } while (!empty($this->gif) && $this->gifNext());
    }

    /* 切换到GIF的下一帧并保存当前帧，内部使用 */
    private function gifNext()
    {
        ob_start();
        ob_implicit_flush(0);
        imagegif($this->img);
        $img = ob_get_clean();

        $this->gif->image($img);
        $next = $this->gif->nextImage();

        if ($next) {
            $this->img = imagecreatefromstring($next);
            return $next;
        } else {
            $this->img = imagecreatefromstring($this->gif->image());
            return false;
        }
    }

    /**
     * 析构方法，用于销毁图像资源
     */
    public function __destruct()
    {
        empty($this->img) || imagedestroy($this->img);
    }
}
?>