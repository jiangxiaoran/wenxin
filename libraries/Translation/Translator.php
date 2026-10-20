<?php
include_once LIB_PATH . "/vendor/autoload.php";
include_once LIB_PATH.'/Redis.php';
use Libraries\Redis;
use amqp\TranslateProducer;

class Translation_Translator
{
    /**
     * 当前语言
     * @var string
     */
    public $locale = "zh_CN";

    /**
     * @var string[]
     */
    public $pool = ["zh_CN","en_US"];

    /**
     * 是否开启自动翻译
     * @var bool
     */
    public $auto = true;

    /**
     * 开启/关闭
     * @var bool
     */
    public $enabled = false;

    /**
     * 过期时间
     * @var float|int
     */
    public $expire = 7 * 24 * 3600;

    /**
     * 缓存
     * @var null
     */
    public $cache = null;

    /**
     * 状态
     * @var bool
     */
    public $invalid = false;

    public $translator = null;

    //创建静态私有的变量保存该类对象
    public static $instance;

    /**
     * Translator constructor.
     * @param string $locale
     * @param $sourcePath
     */
    private function __construct($locale, $auto, $enabled)
    {
        $this->locale = $locale;
        $this->auto = $auto;
        $this->enabled = $enabled;
        $this->cache = Redis::getInstance();
    }

    public static function getInstance($locale, $auto = true,$enabled = true){
        if (!self::$instance instanceof self) {
            self::$instance = new self($locale,$auto,$enabled);
        }
        return self::$instance;
    }

    /**
     * 设置缓存KEY
     * @param $key
     * @param $from
     * @param $to
     * @return string
     */
    public function getKey($key,$to){
        return 'language'.'|'. $to.'|' .md5($key);
    }

    /**
     * @param $key
     */
    public function getMessage($key){
        $message = $this->cache->get($key);
        if($message){
            $this->cache->expire($key,$this->expire);
            return $message;
        } else {
            return false;
        }
    }

    /**
     * @param $locale
     * @param $messages
     */
    public function setMessage($key, $message)
    {
        $this->cache->set($key,$message);
        $this->cache->expire($key,$this->expire);
    }

    /**
     * @return mixed
     */
    public function getTranslator(){
        if(!$this->translator){
            $this->translator = new Api_BdTranslate();
        }
        return $this->translator;
    }

    /**
     * @param $language
     * @return mixed|string
     */
    public function getPrefix($language){
        $arr = explode("_", $language);
        return $arr[0];
    }

    /**
     * @param $key
     * @param null $replace
     * @param null $language
     * @return mixed|string
     */
    public function translate($key,$replace = []){
	if(!$key) return $key;
        $message = $this->getMessage($this->getKey($key,$this->getPrefix($this->locale)));
        if(!$message){
            //自动翻译
            if($this->auto && !$this->invalid){
                $message = $this->apiTranslate($key);
            } else {
                $message = $key;
            }
        }
        if($replace){
            $message = $this->replace($message,$replace);
        }
        return $message;
    }


    /**
     * 字符串替换
     * @param $message
     * @param array $replace
     * @return string
     */
    public function replace($message,$replace = []){
        $arr = [];
        foreach ($replace as $name => $value) {
            $arr['{' . $name . '}'] = $value;
        }
        return strtr($message, $arr);
    }

    /**
     * @param $key
     * @param $from
     * @param $to
     * @return mixed
     */
    public function apiTranslate($key){
	if(!$key) return $key;
        $translator = $this->getTranslator();
        if($this->hasChinese($key)){
            $locale = 'zh_CN';
            $targte = current(array_diff($this->pool,[$locale]));
        }else{
            $targte = 'zh_CN';
            $locale = current(array_diff($this->pool,[$targte]));
        }
        $from = $this->getPrefix($locale);
        $to = $this->getPrefix($targte);
        $this->setMessage($this->getKey($key,$from),$key);
        $rs = $translator->translate( $key,$from,$to);
       if($rs['trans_result']){
            $message = $rs['trans_result'][0]['dst'];
            $this->setMessage($this->getKey($key,$to),$message);
            return $message;
        }else{
            $this->invalid = true;
            return $key;
        }
    }

    /**
     * 检测是否有中文 如果含有中文就标记为中文
     * @param $key
     * @return false|int
     */
    public function hasChinese($key){
        return preg_match("/[\x{4e00}-\x{9fa5}]+/u",$key);
    }


    /**
     *  监听数据库自动翻译
     * @param $row
     * @param $model
     */
    public function dbListenTranslate($row,$model){
        if(is_array($row[0])){
            $rows = $row;
        } else {
            $rows = [$row];
        }
        foreach ($rows as $row){
            foreach ($row as $value){
		        if(is_array($value)){
                    continue;
                }
                if($this->getMessage($value)){
                   continue;
                }
                if(!$this->hasChinese($value)){
                    continue;
                }
                $config = Zero_Registry::getInstance()->get('rebbitmq_cfg');
                $translateProducer = new TranslateProducer($config);
                $translateProducer->exchangeDeclare();
                $translateProducer->queueDeclare();
                $translateProducer->queueBind();
                $translateProducer->basicPublish($value);
            }
        }
    }
}
