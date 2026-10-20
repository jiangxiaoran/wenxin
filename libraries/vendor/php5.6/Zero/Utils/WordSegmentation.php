<?php
class Zero_Utils_WordSegmentation
{
	static public function segmentWord_OLD($title, $num_ = 10)
	{
		$pscws = new Text_Scws_PSCWS4('utf-8');
		$pscws->set_charset('utf8');
		$pscws->set_rule('etc/rules.ini');
		$pscws->set_dict('etc/dict.utf8.xdb');
		//$pscws = scws_new();
		$pscws->set_ignore(true);
		$pscws->send_text($title);

        $tags = array();

		while($rs = $pscws->get_result())
        {
            foreach ($rs as $v) {
                $tags[] = $v['word'];
            }
        }
        $pscws->close();
		$tops = $pscws->get_tops($num_, 'n,v');
		$tags = array_column($tops, 'word');


		return $tags;

	}

	static public function segmentWord($title)
    {
        if (!extension_loaded("scws"))return "";
        $so = scws_new();
        $so->set_charset('utf8');
        // 这里没有调用 set_dict 和 set_rule 系统会自动试调用 ini 中指定路径下的词典和规则文件
        $so->send_text($title);

        $words = array();
        while ($tmp = $so->get_result())
        {
            foreach ($tmp as $val) {
                if(!static::new_in_array($val, $words,'word')){
                    $words[] = array(
                        'word' => $val['word'],
                        'weight' => $val['idf'],
                    );
                }
            }
        }
        $so->close();
        return $words;
    }

    static function new_in_array($need,$array,$column=''){
        $flag = false;
        foreach ($array as $val) {
            if($val[$column] == $need[$column]){
                $flag = true;
                break;
            }
        }
        return $flag;
    }
}
?>