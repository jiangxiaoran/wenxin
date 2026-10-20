<?php
class ApiException extends Exception
{

    /**
     * ApiException constructor.
     */
    public function __construct($message,$code = 0)
    {
        parent::__construct($message,$code);
    }
}