<?php

namespace Classes\Validation;

require_once 'ValidationInterface.php';

class Required implements ValidationInterface
{
    public function validate($key, $value)
    {
        if (empty($value)) {
            return false;
        }
        return true;
    }
    public function message($key, $message)
    {
        return $message ?: "$key is required";
    }
}
