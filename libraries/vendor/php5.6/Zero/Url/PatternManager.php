<?php
class Zero_Url_PatternManager
{
	public function __construct()
    {
    }


    static public function url($ctl = 'Index', $met = 'index', $mdu = '', $query_str = '', $query_row='', $pattern_name = 'default', $typ = 'e', $host = NULL, $friendly = true)
	{
        if ($host)
        {
            //$host = Zero_Registry::get('base_url') . '/' .  $host;
        }
        else
        {
            $host = Zero_Registry::get('base_url');
            $script_name = pathinfo($_SERVER['SCRIPT_FILENAME'], PATHINFO_BASENAME);
            $host = $host . '/' . $script_name;
        }
		if($mdu)
		{
            $aRHvg = array(
                'mdu' => $mdu,
                'ctl' => $ctl,
                'met' => $met,
                'typ' => $typ,
                '*'   => array()
            );
		}
		else
		{
            $args = array(
                'ctl' => $ctl,
                'met' => $met,
                'typ' => $typ,
                '*'   => array()
            );
		}

		//var_dump(func_get_args());
        //parse_str($query_str, $qstr);;
        //var_dump($query_str);

		if(is_array($query_str))
		{
		    $qstr = http_build_query($query_str);
		}
       else
	   {
           $qstr = $query_str;
	   }

        //var_dump($query_row);
        if(is_array($query_row))
        {
            $qrow = http_build_query($query_row);
        }
        else
        {
            $qrow = $query_row;
            //parse_str($query_row, $qrow);
        }


		//var_dump($query_str);
        //var_dump($query_row);
		//var_dump($qstr);
        $queryStr = "";

		if($qrow != "0=") $queryStr .= $qrow;
        if($qstr != "0=")
        {
            if($queryStr != "")
            {
                $queryStr .= "&".$qstr;
            }
            else
            {
                $queryStr .= $qstr;
            }
        }

        //var_dump($queryStr);
		if($mdu)
		{
			if($typ != 'e')
			{
                $url = sprintf('%s?mdu=%s&ctl=%s&met=%s&typ=%s', $host, $mdu, $ctl, $met, $typ);
			}
			else
			{
                $url = sprintf('%s?mdu=%s&ctl=%s&met=%s', $host, $mdu, $ctl, $met);
			}
		}
		else
		{
            if($typ != 'e')
			{
                $url = sprintf('%s?ctl=%s&met=%s&typ=%s', $host, $ctl, $met, $typ);
			}
			else
			{
                $url = sprintf('%s?ctl=%s&met=%s', $host, $ctl, $met);
			}
		}

		if($queryStr)
            $url = $url . '&' . $queryStr;

        return $url;
	}
}


?>
