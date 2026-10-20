<?php
/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 2018\11\27 0027
 * Time: 16:12
 */
class Zero_Utils_Video
{
    static function getVideoInfo($file) {
        ob_start();
        passthru(sprintf('/usr/bin/ffmpeg -i "%s" 2>&1', $file));

        Zero_Log::log(sprintf('/usr/bin/ffmpeg -i "%s" 2>&1', $file), 'upload_info_cli', Zero_Log::INFO);

        $info = ob_get_contents();
        ob_end_clean();
        // 通过使用输出缓冲，获取到ffmpeg所有输出的内容。
        $data = array();
        if (preg_match("/Duration: (.*?), start: (.*?), bitrate: (\d*) kb\/s/", $info, $match)) {

            $data['duration'] = $match[1]; //播放时间

            $arr_duration = explode(':', $match[1]);

            $data['seconds'] =floor( $arr_duration[0] * 3600 + $arr_duration[1] * 60 + $arr_duration[2]); //转换播放时间为秒数

            $data['start'] = $match[2]; //开始时间

            $data['bitrate'] = $match[3]; //码率(kb)

        }



        if (preg_match("/Video: (.*), ((.*?)x(.*?)), (.*)[,\s]/", $info, $match)) {


            $data['vcodec'] = $match[1]; //视频编码格式


            $arr_resolution = explode('x', $match[2]);

            $data['width'] = $arr_resolution[0];

            $data['height'] = $arr_resolution[1];


            // Zero_Log::log($videoInfo, 'getVideoCoverNew', Zero_Log::INFO);

        }


        if (preg_match("/Audio: (.*?), (\d*) Hz/", $info, $match)) {

            $data['acodec'] = $match[1]; //音频编码

            $data['asamplerate'] = $match[2]; //音频采样频率

        }

        // rotate?
        if (preg_match('/rotate *: (.*?)\n/', $info, $match))
        {
            $rotation = $match[1];
            // if ($rotation == "90")
            // {
            //     echo shell_exec($ffmpeg . ' -i ' . $file . ' -metadata:s:v:0 rotate=0 -vf "transpose=1" ' . $file . ".rot.mp4 2>&1") . "\n";
            //     echo shell_exec("mv $file.rot.mp4 $file") . "\n";
            // }
            // else if ($rotation == "180")
            // {
            //     echo shell_exec($ffmpeg . ' -i ' . $file . ' -metadata:s:v:0 rotate=0 -vf "transpose=1" ' . $file . ".rot2.mp4 2>&1") . "\n";
            //     echo shell_exec($ffmpeg . ' -i ' . $file . '.rot2.mp4 -metadata:s:v:0 rotate=0 -vf "transpose=1" ' . $file . ".rot.mp4 2>&1") . "\n";
            //     echo shell_exec("mv $file.rot.mp4 $file") . "\n";
            // }
            // else if ($rotation == "270")
            // {
            //     echo shell_exec($ffmpeg . ' -i ' . $file . ' -metadata:s:v:0 rotate=0 -vf "transpose=2" ' . $file . ".rot.mp4 2>&1") . "\n";
            //     echo shell_exec("mv $file.rot.mp4 $file") . "\n";
            // }
            $data['rotate'] = $rotation;

            if( $rotation == 90 || $rotation == 270 ){
                $data['width'] = $arr_resolution[1];
                $data['height'] = $arr_resolution[0];
            }
        }



        if (isset($data['seconds']) && isset($data['start'])) {

            $data['play_time'] = $data['seconds'] + $data['start']; //实际播放时间

        }

        $data['size'] = floor(filesize($file)/1000); //文件大小

        return $data;
    }

    static function getVideoCover($file,$time=1,$size = '320x240',$name="cover.jpg") {


        // $ffmpegCommand = "ffprobe -v error -select_streams v:0 -show_entries stream=width,height -of csv=s=x:p=0 {$file}";
        // $videoInfo = shell_exec($ffmpegCommand);
        // list($width, $height) = explode('x', $videoInfo);
        //$size = $width.'x'.$height;
        // $size = '720x1280';
        //Zero_Log::log($size, 'getVideoCoverNew1', Zero_Log::INFO);

        //return passthru(sprintf("/usr/bin/ffmpeg -i ".$file." -y -f mjpeg -ss 0 -t ".$time." -s ".$size.' '.$name, $file,$time,$name));
        //$command = sprintf("/usr/bin/ffmpeg -i ".$file." -y -f mjpeg -ss 0 -t ".$time." -s ".$size.' '.$name, $file,$time,$name);

        //组装命令
        $command = sprintf(
            "/usr/bin/ffmpeg -ss %s -i %s -y -vframes 1 -s %s %s",
            escapeshellarg($time),
            escapeshellarg($file),
            escapeshellarg($size),
            escapeshellarg($name)
        );

        //$command = "/usr/bin/ffmpeg -i {$file} -y -f mjpeg -ss 0 -t {$time} -s {$size} {$name}";
        Zero_Log::log($command, 'getVideoCoverNew1', Zero_Log::INFO);
        exec($command, $output, $returnVar);
        Zero_Log::log('returnVar:'.$returnVar, 'getVideoCoverNew1', Zero_Log::INFO);
        Zero_Log::log($output, 'getVideoCoverNew1', Zero_Log::INFO);

    }

    static function putVideoWatermark($infile,$logo,$outfile) {
        return passthru("/usr/bin/ffmpeg -i ".$infile." -i ".$logo." -filter_complex overlay -strict -2 ".$outfile);
    }
    static function getVideoCoverNew( $input, $output ) {
        $command = "/usr/bin/ffmpeg -i $input  -y -f mjpeg -ss 0 -t 1 -s 320x240 ".$output;

        // 视频 a.mp4 第一帧导出为 a.jpg
        //ffmpeg -i a.mp4 -y -f image2 -frames 1 a.jpg// 指定封面图大小
        // //ffmpeg -i a.mp4 -y -f image2 -s 640*480 -frames 1 a.jpg
        shell_exec( $command );
        //Zero_Log::log($output, 'getVideoCoverNew', Zero_Log::INFO);
    }


}