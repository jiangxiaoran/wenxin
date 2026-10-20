<?php
if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}
class Zero_Locale
{
    static private $_instances;
    static public $_key;
    static public $options;

    protected function __construct($path = NULL, $domain = 'default', $codeset = 'zh_CN', $lang = 'UTF-8')
    {
    }

    static public function getInstance($path = NULL, $domain = 'default', $codeset = 'zh_CN', $lang = 'UTF-8')
    {
        $key = $path . $domain . $codeset;
        self::$_key = $key;
        self::$options = array('lang' => $codeset, 'path' => $path, 'domain' => $domain, 'codeset' => $lang);
        if(extension_loaded('gettext')){
            self::$_instances[$key] = new Zero_Gettext_Php($path, $domain, $codeset, $lang);
        }
        else{
            self::$_instances[$key] = new Zero_Gettext_Extension($path, $domain, $codeset, $lang);
        }
        return self::$_instances[$key];
    }

    static public function gettext($text)
    {
        if(!isset(self::$_instances[self::$_key])) {
            return $text;
        }
        else {
            return self::$_instances[self::$_key]->gettext($text);
        }
    }

    static public function dgettext($msg, $domain = 'default')
    {
        if(!isset(self::$_instances[self::$_key])){
            return $msg;
        }
        else{
            return self::$_instances[self::$_key]->dgettext($domain, $msg);
        }
    }

    static public function setTextdomain($domain = 'default')
    {
        $key = self::$options['path'] . $domain . self::$options['lang'];
        if(!isset(self::$_instances[$key]))
        {
            self::$_key = $key;
        }
        return self::$_instances[self::$_key]->setTextdomain($domain);
    }

    static public function getLanguageOption()
    {
        return;

    }

    static public function getThemeOption()
    {
        return;
    }
}


?>
