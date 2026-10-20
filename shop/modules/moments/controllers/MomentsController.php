<?php if (!defined('ROOT_PATH')){exit('No Permission');}
/**
 * @author Luo
 */
class MomentsController extends PlatformController
{
	public function __construct(&$ctl, $met, $typ)
	{
		parent::__construct($ctl, $met, $typ);

        $user_id = Zero_Perm::getUserId();

        if( $user_id ){
            $analytics_row = Moments_AnalyticsModel::getInstance()->getOne( $user_id );

            if( !$analytics_row ){
                Moments_AnalyticsModel::getInstance()->add( array('user_id' => $user_id) );
            }
        }
	}

    /**
    *  @desc 根据两点间的经纬度计算距离
    *  @param float $lat 纬度值
    *  @param float $lng 经度值
    */
     function getDistance($lat1, $lng1, $lat2, $lng2)
     {  


        $earthRadius = 6367000; //approximate radius of earth in meters

         /*
           Convert these degrees to radians
           to work with the formula
         */

         $lat1 = ($lat1 * pi() ) / 180;
         $lng1 = ($lng1 * pi() ) / 180;

         $lat2 = ($lat2 * pi() ) / 180;
         $lng2 = ($lng2 * pi() ) / 180;

       

         $calcLongitude = $lng2 - $lng1;
         $calcLatitude = $lat2 - $lat1;
         $stepOne = pow(sin($calcLatitude / 2), 2) + cos($lat1) * cos($lat2) * pow(sin($calcLongitude / 2), 2);  
         $stepTwo = 2 * asin(min(1, sqrt($stepOne)));
         $distance = $earthRadius * $stepTwo;

         if( $distance > 1000 ){
            $distance = round($distance / 1000) .'km';
         } else {
            $distance = round($distance) .'m';
         }


         return $distance;


     }

    //时间处理
    public function formatTime( $time ){
        $time = strtotime( $time );
        $todayLast = strtotime(date('Y-m-d 23:59:59'));
        $agoTimeTrue = time() - $time;
        $agoTime     = $todayLast - $time;
        $agoDay      = floor( $agoTime / 86400 );

        
        if( $agoTimeTrue < 60 ){
            $result = '刚刚';
        } elseif( $agoTimeTrue < 3600 ){
            $result = ceil($agoTimeTrue / 60 ).'分钟前';
        } elseif( $agoTimeTrue < 3600 * 12 ){
            $result = ceil($agoTimeTrue / 3600 ).'小时前';
        } elseif( $agoDay == 0 ){
            $result = '今天 '.date('H:i',$time);
        } elseif( $agoDay == 1 ){
            $result = '昨天 '.date('H:i',$time);
        } elseif( $agoDay == 2 ){
            $result = '前天 '.date('H:i',$time);
        } elseif( $ageDay > 2 && $ageDay < 16 ){
            $result = $ageDay .'天前 '.date('H:i',$time );
        } else {
            $result = date('Y-m-d H:i:s',$time);
        }
        return $result;
    } 


}

?>