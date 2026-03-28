<?php

namespace Classes\Validation;

require_once 'ValidationInterface.php';

class MinLength implements ValidationInterface
{
    private $min;
    public function __construct($min)
    {
        $this->min = $min;
    }
    public function validate($key, $value)
    {
        if (strlen($value) < $this->min) {
            return false;
        }
        return true;
    }
    public function message($key, $message)
    {
        return $message ?: "$key must be at least $this->min characters long";
    }
}
