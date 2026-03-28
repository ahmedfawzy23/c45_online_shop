<?php

namespace Classes\Validation;

require_once 'ValidationInterface.php';

class MaxLength implements ValidationInterface
{
    private $max;
    public function __construct($max)
    {
        $this->max = $max;
    }
    public function validate($key, $value)
    {
        if (strlen($value) > $this->max) {
            return false;
        }
        return true;
    }
    public function message($key, $message)
    {
        return $message ?: "$key must be at most $this->max characters long";
    }
}
