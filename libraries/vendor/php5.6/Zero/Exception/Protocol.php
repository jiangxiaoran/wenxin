<?php
class Zero_Exception_Protocol extends Exception
{
	protected $id;
    public function __construct($message = '', $type = 0, $id = 0, $file = __FILE__, $level = 6)
    {
        $this->id = $id;
        parent::__construct($message, $type);
    }
    final public function getId()
    {
        return $this->id;
    }
}

?>