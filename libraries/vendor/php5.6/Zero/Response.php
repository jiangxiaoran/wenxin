<?php
class Zero_Response extends Zero_Singleton
{
    private $headers = array();
    private $level = 0;
    private $output;
    private $cookie;
    public function __construct()
    {
        session_cache_limiter('private, must-revalidate');

        header('Access-Control-Allow-Origin: *');
        header('Access-Control-Allow-Headers: X-Requested-With,X_Requested_With');

        $this->headers[] = 'Access-Control-Allow-Origin: *';
        $this->headers[] = 'Cache-Control: no-store, no-cache, must-revalidate';
        $this->headers[] = 'Access-Control-Allow-Headers: X-Requested-With,X_Requested_With';
        $this->headers[] = 'P3P: CP=CAO PSA OUR';
        $this->headers[] = 'Cache-Control: post-check=0, pre-check=0';
        $this->headers[] = 'Pragma: no-cache';
        $this->headers[] = 'Expires: Mon, 26 Jul 1997 05:00:00 GMT';
        $this->headers[] = 'Last-Modified: ' . gmdate('D, d M Y H:i:s') . ' GMT';

        //$this->cookie = Zero_Cookie::getInstance();
        //exit();//
    }
    public function addHeader($header)
    {
        $this->headers[] = $header;
    }
    public function redirect($url, $status = 302)
    {
        header('Location: ' . str_replace(array('&amp;', "\n", "\r"), array('&', '', ''), $url), true, $status);
        exit();
    }
    public function setCompression($level)
    {
        $this->level = $level;
    }
    public function setOutput($output)
    {
        $this->output = $output;
    }
    public function getOutput()
    {
        return $this->output;
    }
    private function compress($data, $level = 0)
    {
        if (isset($_SERVER['HTTP_ACCEPT_ENCODING']) && (strpos($_SERVER['HTTP_ACCEPT_ENCODING'], 'gzip') !== FALSE)) {
            $encoding = 'gzip';
        }

        if (isset($_SERVER['HTTP_ACCEPT_ENCODING']) && (strpos($_SERVER['HTTP_ACCEPT_ENCODING'], 'x-gzip') !== FALSE)) {
            $encoding = 'x-gzip';
        }

        if (!isset($encoding)) {
            return $data;
        }

        if (!extension_loaded('zlib') || ini_get('zlib.output_compression')) {
            return $data;
        }

        if (headers_sent()) {
            return $data;
        }

        if (connection_status()) {
            return $data;
        }

        $this->addHeader('Content-Encoding', $encoding);

        return gzencode($data, (int)$level);
    }
    public function output()
    {
        if ($this->level) {
            $ouput = $this->compress($this->output, $this->level);
        } else {
            $ouput = $this->output;
        }
        if (!headers_sent()) {
            foreach ($this->headers as $key => $value) {
                header($key . ': ' . $value);
            }
        }

        echo $ouput;
    }
    public function sendHeaders()
    {
        ob_start();
        foreach ($this->headers as $header)
        {
            header($header, true);
        }
        //header($this->headers, true);
        $rs = ob_get_end_clean_start();
        echo $rs;
    }

    
}
?>