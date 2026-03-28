<?php

namespace Classes\Validation;

require_once 'ValidationInterface.php';

class Number implements ValidationInterface
{
    public function validate($key, $value)
    {
        if (!is_numeric($value)) {
            return false;
        }
        return true;
    }
    public function message($key, $message)
    {
        return $message ?: "$key must be a number";
    }
}
