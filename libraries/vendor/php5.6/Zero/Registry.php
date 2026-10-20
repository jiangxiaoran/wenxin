<?php
if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}
class Zero_Registry extends ArrayObject
{
    static private $_instanceClassName = __CLASS__;
    static private $_instance;
    final static public function getInstance()
    {
        if (self::$_instance === null) {
            self::init();
        }
        return self::$_instance;
    }
    static public function setInstance(Zero_Registry $registry)
    {
        if (self::$_instance !== null) {
            throw new Exception('Registry is already initialized');
        }

        self::setClassName(get_class($registry));
        self::$_instance = $registry;
    }
    static protected function init()
    {
        self::setInstance(new self::$_instanceClassName());
    }
    static public function setClassName($registryClassName = __CLASS__)
    {
        if (self::$_instance !== null) {
            throw new Exception('Registry is already initialized');
        }

        if (!is_string($registryClassName)) {
            throw new Exception("Argument is not a class name");
        }

        if (!class_exists($registryClassName)) {
        }

        self::$_instanceClassName = $registryClassName;
    }
    static public function _unsetInstance()
    {
        self::$_instance = NULL;
    }
    static public function get($index, $switch = NULL)
    {
        if($switch !== false)
        {
            $index = trim($index);
            $instance = self::getInstance();

            if (!$instance->offsetExists($index)) {
                //throw new Exception(__('No entry is registered for key \'' . $index . '\''));
                return  null;
            }

            return $instance->offsetGet($index);
        }
        else{
            return $switch;
        }

    }
    static public function set($index, $value)
    {
        $instance = self::getInstance();
        $instance->offsetSet($index, $value);
    }
    static public function isRegistered($index)
    {
        if(self::$_instance === NULL)
        {
            return false;
        }
        return self::$_instance->offsetExists($index);

    }
    public function __construct($array = array(), $flags = parent::ARRAY_AS_PROPS)
    {
        parent::__construct($array, $flags);
    }
    public function offsetExists($index)
    {
        return array_key_exists($index, $this);
    }
}
?>