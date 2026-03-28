<?php

namespace Classes\Validation;

require_once 'ValidationInterface.php';

class Img implements ValidationInterface
{
    public function validate($key, $value)
    {
        $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif'];
        $fileExtension = pathinfo($value, PATHINFO_EXTENSION);
        if (!in_array(strtolower($fileExtension), $allowedExtensions)) {
            return false;
        }
        return true;
    }
    public function message($key, $message)
    {
        return $message ?: "$key must be a valid image with extension jpg, jpeg, png, gif";
    }

    // name => srting , required, max:50
}
