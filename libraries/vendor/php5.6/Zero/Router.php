<?php
if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}
class Zero_Router extends Zero_Controller
{
    public $controller;

    public function __construct(&$ctl, &$met, &$typ)
    {
        parent::__construct($ctl, $met, $typ);
    }

    public function checkUrl()
    {
        if(!is_fie($this->path)){
            error_header(404, 'Page Not Found');
            throw new Zero_Exception_Protocol(sprintf(__('file: %s does not exists'), $this->path), 404);
        }
    }

    public function service()
    {
        $data = $this->getData();
        return $data;
    }

    public function setPath(&$ctl = 'main', &$m = 'index')
    {
        $this->path = CTL_PATH . '/' . implode('/', explode('_', $ctl . 'Ctl')) . '.php';
        $this->ctl = &$ctl;
        return $this->path;
    }

    public function getPath()
    {
        return $this->path;
    }

    public function getClassName()
    {
        return $this->className;
    }

    public function getData()
    {
        $this->controller = new $this->className($this->ctl, $this->met, $this->typ);
        $this->controller->run();
        $d = $this->controller->getData();
        $protocol_data = Zero_Data::encodeProtocolData($d, $this->typ);

        $plugin = Zero_Plugin_Manager::getInstance();
        $plugin->trigger('log');

        return $protocol_data;
    }
}

?>
