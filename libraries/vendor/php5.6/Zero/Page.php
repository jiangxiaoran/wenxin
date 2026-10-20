<?php
class Zero_Page
{
    public $pageName = 'page';
    public $pageSeparator = '=';
    public $pageParameter = '&';
    public $pageSuffix = '.html';
    public $nextPage = '下一页';
    public $prePage = '上一页';
    public $firstPage = '首页';
    public $lastPage = '尾页';
    public $preBar = '<<';
    public $nextBar = '>>';
    public $isAjax = false;
    public $pageBarNum = 10;
    public $totalPage = 0;
    public $ajaxActionName = '';
    public $nowIndex = 0;
    public $url = '';
    public $requestUri = '';

    static public function multipage($total, $page, $tmp = '')
    {
		if($total <= 1)
        {
            return '';
        }
        else
        {
            $mdu = @$tmp['mdu'];
            $ctl = $tmp['ctl'];
            $met = $tmp['met'];

            unset($tmp['ctl']);
            unset($tmp['met']);
            unset($tmp['mdu']);
            unset($tmp['_pjax']);
            //unset($tmp['typ']);

            $pages = array();
            $show = 10;

            if ($total <= $show) {
                for ($i = 1; $i <= $total; $i++) {
                    $pages[] = $i;
                }
            } else {
                $numAdjacents = (int) floor(($show - 3) / 2);
                if ($page + $numAdjacents > $total) {
                    $slidingStart = $total - $show + 2;
                } else {
                    $slidingStart = $page - $numAdjacents;
                }
                if ($slidingStart < 2) $slidingStart = 2;
                $slidingEnd = $slidingStart + $show - 3;
                if ($slidingEnd >= $total) $slidingEnd = $total - 1;
                // Build the list of pages.
                $pages[] = 1;
                if ($slidingStart > 2) {
                    $pages[] = '...';
                }
                for ($i = $slidingStart; $i <= $slidingEnd; $i++) {
                    $pages[] = $i;
                }
                if ($slidingEnd < $total - 1) {
                    $pages[] = '...';
                }
                $pages[] = $total;
            }

            $html = '';

            if($page >  1)
            {
                //$html .= '<li><a href="' . url($ctl, $met, $mdu, 'page=1', $tmp).'">1</a></li><li><a href="'. url($ctl, $met, $mdu, 'page=' . ($page - 1), $tmp) . '">«</a></li>';
            }

            foreach ($pages as $i)
            {
                    if($i==$page)
                    {
                        $html .= '<li class="active"><a href="' . url($ctl, $met, $mdu, 'page=' . $i, $tmp) . '" >'. $i . '</a></li>';
                    }
                    else
                    {
                        $html .= '<li><a href="' . url($ctl, $met, $mdu, 'page=' . $i, $tmp) . '" >'. $i . '</a></li>';
                    }

            }

            if($page < $total)
            {
                //$html .= '<li><a href="' . url($ctl, $met, $mdu, 'page=' . ($page + 1), $tmp) . '">»</a></li><li><a href="' . url($ctl, $met, $mdu, 'page=' . $total, $tmp) . '" class="last" >...' . $total . '</a></li>';
            }

            if($total > $show)
            {
                $html .= ' <li><a href="#" ><input type="text" size="3"  onkeydown="if(event.keyCode==13) {self.window.location=\'?page=\'+this.value+\'&' . http_build_query($tmp) . '\'; return false;}" ></a></li>';
            }

            $html = '<ul class="pagination">' . $html . '</ul>';
            return $html;
        }
    }

    public function __construct($array = array())
    {
        if(isset($array['pageName']))
            $this->set('pageName', $array['pageName']);
        if(isset($array['ajax']) && !empty($array['ajax']))
            $this->openAjax($array['ajax']);
    }

    public function doPage($url, $total, $perPage, $pageBarNum)
    {
        $this->nowIndex = $this->nowIndex == 0 ? $this->getCurPage($url) : 0;
        $this->pageBarNum = $pageBarNum;
        $this->totalPage = ceil($total / $perPage);
    }

    public function set($var, $value)
    {
        if(in_array($var, get_object_vars($this)))
        {
            $this->{$var} = $value;
            return true;
        }
        return false;
    }

    public function openAjax($action)
    {
        $this->isAjax = true;
        $this->ajaxActionName = $action;
    }

    public function nextPage($style = 'nextPage')
    {
        if($this->nowIndex < $this->totalPage)
            return $this->_getLink($this->_getUrl($this->nowIndex + 1), $this->nextPage, $style);
        return '';
    }

    public function prePage($style = 'prePage')
    {
        if(1 < $this->nowIndex)
            return $this->_getLink($this->_getUrl($this->nowIndex - 1), $this->prePage, $style);
        return '';
    }

    public function firstPage($style = 'firstPage')
    {
        if($this->nowIndex == 1)
            return '';
        return $this->_getLink($this->_getUrl(1), $this->firstPage, $style);

    }

    public function lastPage($style = 'lastPage')
    {
        if($this->nowIndex == $this->totalPage)
            return '';
        return $this->_getLink($this->_getUrl($this->totalPage), $this->lastPage, $style);
    }

    public function nowBar($style = 'pages', $nowIndex_style = 'current')
    {
        $plus = ceil($this->pageBarNum / 2);

        if($this->totalPage < $this->pageBarNum - $plus + $this->nowIndex)
        {
            $plus = $this->pageBarNum - $this->totalPage + $this->nowIndex;
        }

        $begin = $this->nowIndex - $plus + 1;

        $begin = (1 <= $begin) ? $begin : 1;

        $return = '';

        for($i  = $begin;$i  < $begin + $this->pageBarNum;$i ++)
        {
            if($i  <= $this->totalPage)
            {
                if($i  != $this->nowIndex)
                    $return .= $this->_getText($this->_getLink($this->_getUrl($i ), $i , $style));
                else
                    $return .= $this->_getText('<span class="' . $nowIndex_style . '">' . $i  . '</span>');
            }
            else{
                break;
            }
            $return .= ' ';
        }

        return $return;
    }

    public function select()
    {
        if(1 < $this->totalPage)
        {
            $return = '<select onChange="window.location=this.options[this.selectedIndex].value">';

            for($i  = 1;$i  <= $this->totalPage;$i ++)
            {
                if($i  == $this->nowIndex)
                    $return .= '<option value="' . $this->_getUrl($i ) . '" selected>' . $i  . '</option>';
            }

            $return .= '<option value="' . $this->_getUrl($i ) . '">' . $i  . '</option>';

            $return .= '</select>';

            return $return;
        }
    }

    public function show($url = '', $total = 0, $perPage = 10, $pageBarNum = 10, $mode = 1)
    {
        $this->doPage($url, $total, $perPage, $pageBarNum);
        if($this->totalPage < 1)
            return '';
        switch ($mode)
        {
            case 1:
                return array('page_first' => $this->firstPage(), 'page_prev' => $this->prePage(), 'page_next' => $this->nextPage(), 'page_last' => $this->lastPage(), 'page_number' => $this->showselect(), 'page' => $this->nowIndex, 'page_count' => $this->totalPage, 'count' => $total);
                //return $this->firstPage().$this->prePage().$this->nowBar().$this->nextPage().$this->lastPage();
                break;
            case 2:
                return $this->firstPage() . $this->prePage() . '[第' . $this->nowIndex . '页]' . $this->nextPage() . $this->lastPage() . '第' . $this->select() . '页';
                break;
            case 3:
                return $this->firstPage() . $this->prePage() . $this->nextPage() . $this->lastPage();
                break;
            case 4:
                return $this->prePage() . $this->nowBar() . $this->nextPage();
                break;
            case 5:
                return $this->prePage() . $this->nowBar() . $this->nextPage() . $this->select();
                break;
            default:
                break;
        }

    }

    public function showselect()
    {
    }

    public function getCurPage($url = '')
    {
        $this->_setUrl($url);
        $nowIndex = 1;

        if(isset($_GET[$this->pageName]) && 0 < intval($_GET[$this->pageName]))
            return intval($_GET[$this->pageName]);

        $IBXcq = str_replace('\\{page\\}', '(\\d{1,})', preg_quote($this->url, '/'));

        if(preg_match('/' . $IBXcq . '/i', $this->requestUri, $matches))
        {
            if(isset($matches[1]) && 0 < $matches[1])
                return $matches[1];
        }

        return $nowIndex;
    }

    public function contentPage($content, $separator = '[page]', $url = '', $pageBarNum = 10, $mode = 1)
    {
        $content_array = explode($separator, $content);
        unset($content);
        $total = count($content_array);
        $this->nowIndex = $this->getCurPage($url);
        $index = $this->nowIndex - 1;
        $content = isset($content_array[$index]) ? $content_array[$index] : '';
        unset($content_array);
        if($total > 1)
            $page = $this->show($url, $total, $perPage = 1, $pageBarNum, $mode);
        else
            $page = '';
        return array('content' => $content, 'page' => $page);
    }

    private function _requestUri($url)
    {
        //???
        if(Zero_Registry::get('site_is_https'))
            $uri = $_SERVER['PHP_SELF'] . '?' . $_SERVER['QUERY_STRING'];
        if(isset($url))
            $uri = $url;
        if(isset($_SERVER['argv']))
            $uri = $_SERVER['PHP_SELF'] . '?' . $_SERVER['argv'][0];

        return '//' . $_SERVER['HTTP_HOST'] . $uri;
    }

    private function _setUrl($url = '')
    {
        $this->requestUri = $this->_requestUri($url);

        if(!empty($url) && preg_match('/\\{page\\}/', $url))
        {
            $this->url = $url;
        }
        else {
            $page_str = '&' . $this->pageName . '=';

            if(($url = preg_replace('/' . preg_quote($page_str, '/') . '(\\d{1,})/', $page_str . '{page}', $this->requestUri)) == $this->requestUri)
            {
                if((($url = str_replace($this->pageSuffix, $page_str . '{page}' . $this->pageSuffix, $this->requestUri)) == $this->requestUri))
                {
                    $uri_arr = explode('?', $this->requestUri, 2);

                    $str1 = rtrim($uri_arr[0], '/');

                    if(0 < ($pos = @strrpos($url, $_GET['_action'])))
                    {
                        $str1 = substr($str1, 0, $pos);
                    }

                    $str1 = rtrim($str1, '/') . '/' . $_GET['_action'];
                    $str2 = '';

                    if(isset($uri_arr[1]))
                    {
                        $str2 = '?' . $uri_arr[1];
                    }

                    $str1 = rtrim($str1, '/');
                    $url = $str1 . $str2 . $page_str . '{page}';
                }
            }
            $this->url = $url;
        }
    }

    private function _getUrl($pageNum = 1)
    {
        $url = $this->url;
        if($pageNum > 1)
        {
            $url = str_replace('{page}', $pageNum, $this->url);
        }
        else{
            $url = str_replace($this->pageSeparator . '{page}', '', $this->url);
            $url = str_replace($this->pageParameter . $this->pageName, '', $url);
        }
        return $url;
    }

    public function _getText($str)
    {
        return $str;
    }

    public function _getLink($url, $text, $style = '')
    {
        if(!empty($style))
            $style = 'class="' . $style . '"';
        if($this->isAjax)
        {
            return '<a ' . $style . ' href="javascript:' . $this->ajaxActionName . '(\'' . $url . '\')">' . $text . '</a>';
        }
        else{
            return $url;
        }
    }
}
?>
