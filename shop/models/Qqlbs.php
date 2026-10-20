<?php

class Qqlbs {
    private $key = 'LWIBZ-JJKKJ-TDUFX-K2FDV-UOLNQ-L5BNU';

    public function __construct()
    {
//        $this->key = $key;
    }

    public function  request($url,$params){
        $valueArr = '';
        foreach ($params as $key => $val) {
            $valueArr[] = "$key=$val";
        }
        $valueString = implode('&', $valueArr);
        $url = $url . $valueString.'&key=' . $this->key;

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
        curl_setopt($ch, CURLOPT_URL, $url);
        $response = curl_exec($ch);

        curl_close($ch);
        //-------请求为空
        if (empty($response)) {
            return null;
        }
        return json_decode($response,true);
    }

    /**
     * 参考 https://lbs.qq.com/service/webService/webServiceGuide/webServiceMatrix
     * 距离矩阵
     * 用于批量计算一组起终点的路面距离（或称导航距离），可应用于网约车派单、多目的地最优路径智能计算等场景中，支持驾车、步行、骑行多种交通方式，满足不同应用需要
     * @param string $from  起点坐标 eg:39.984092,116.306934
     * @param string $to    终点坐标 eg:39.981987,116.362896
     * @return array $data 返回数据
     */
    public function distanceMatrix($from,$to){
        $url = 'https://apis.map.qq.com/ws/distance/v1/matrix/?';
        $params = [
            'from' => $from,
            'to'   => $to,
            'mode' => 'bicycling'
        ];
       
        $res = $this->request($url,$params);

        $data = [];
        if( $res ){
            $data = $res['result']['rows'];
        }
        return $data;
    }


    /**
     * 参考 http://lbs.qq.com/webservice_v1/guide-road.html
     * 路线规划返回规划路线列表
     * 路线规划服务
     * @param array $param
     * mode:计算方式：driving[驾车]、walking[步行]、bicycling[骑行]、bicycling[骑行]
     * from:起点坐标，格式：lat,lng 起点坐标 eg:39.984092,116.306934
     * to:终点坐标，格式：lat,lng eg:39.981987,116.362896
     * from_poi:(非必填)起点POI ID，腾讯地图地点唯一id由其他接口如关键词查询返回，格式：4077524088693206111
     * to_poi:(非必填)终点POI ID，腾讯地图地点唯一id由其他接口如关键词查询返回，格式：5371594408805356897
     * 更多参数见参考
     * @return array
     */
    public function direction($from,$to)
    {
        $url = 'https://apis.map.qq.com/ws/direction/v1/bicycling/?';
        $params = [
            'from' => $from,
            'to'   => $to
        ];
        $res = $this->request($url,$params);

        $data = [];
        if( $res ){
            $data = $res['result']['routes'][0];
        }
        return $data;
    }

    /**
     * 参考 https://lbs.qq.com/service/webService/webServiceGuide/webServiceGeocoder
     * 地址解析（地址转坐标）
     * 本接口提供由地址描述到所述位置坐标的转换，与逆地址解析的过程正好相反。
     * @param string $address 起点坐标
     * @param string $region 终点坐标
     * @return array $data 返回数据
     */
    public function geocoder($address,$region){
        $url = 'https://apis.map.qq.com/ws/geocoder/v1/?';
        $params = [
            'address' => $address,
            'region'   => $region
        ];
        $res = $this->request($url,$params);

        $data = [];
        if( $res ){
            $data = $res['result']['location'];
        }
        return $data;
    }


    /**
     * 根据IP获取用户位置 腾讯
     * @return false|string
     */
    public function getIpDress(){
        $url = "https://apis.map.qq.com/ws/location/v1/ip?";
        $ip  = get_ip();
        $params = [
            'ip' => $ip,
        ];

        $res = $this->request($url, $params);

        $data = [];
        if( $res ){
            $data = $res['result'];
        }
        return $data;
    }




    //根据经纬度获取两地距离
    public function getDistance($lat_two, $lng_two, $lat_one, $lng_one){
        $radLat1 = deg2rad($lat_one);  //当前地址 纬度
        $radLat2 = deg2rad($lat_two);  //目标地址 纬度
        $radLng1 = deg2rad($lng_one);  //当前地址 经度
        $radLng2 = deg2rad($lng_two);  //目标地址 经度
        $a = $radLat1 - $radLat2;//两纬度之差,纬度<90
        $b = $radLng1 - $radLng2;//两经度之差纬度<180
        $s_distance = 2*asin(sqrt(pow(sin($a/2),2) + cos($radLat1)*cos($radLat2)*pow(sin($b/2),2)))*6378.137;
        return round($s_distance*1000,2);  //单位km
    }


}