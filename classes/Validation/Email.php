<?php

namespace Classes\Validation;

require_once 'ValidationInterface.php';

class Email implements ValidationInterface
{
    public function validate($key, $value)
    {
        if (!filter_var($value, FILTER_VALIDATE_EMAIL)) {
            return false;
        }
        return true;
    }
    public function message($key, $message)
    {
        return $message ?: "$key must be a valid email";
    }
}
