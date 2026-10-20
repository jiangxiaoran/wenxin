<?php
class Zero_Utils_String
{

	static public function isMobile($tel)
	{
        if(strlen($tel) =="11"){
			 // $n=preg_match_all("/13[123569]{1}\d{8}|15[1235689]\d{8}|188\d{8}/", $tel,$array);
            $array = array();
		    $n=preg_match_all("/^[1][3-9][0-9]{9}$/", $tel,$array);
			if(empty($array)){
				 return false ;
            }
			  return true ;
		}
		return false ;
	}


}
?>