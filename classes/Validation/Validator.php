<?php

namespace Classes\Validation;

require_once 'Email.php';
require_once 'Img.php';
require_once 'MaxLength.php';
require_once 'MinLength.php';
require_once 'Number.php';
require_once 'Required.php';
require_once 'Str.php';

class Validator
{
    public $errors = [];

    private function makeValidation($name, $value, $object, $message = '')
    {
        if (!$object->validate($name, $value)) {
            return $object->message($name, $message);
        }
        return null;
    }


    public function validate(string $key, $value, array $rules)
    {
        foreach ($rules as $rule) {
            if ($rule == 'required') {

                $error = $this->makeValidation($key, $value, new Required());
                if ($error) {
                    $this->errors[] = $error;
                }
            } else if ($rule == 'email') {
                $error = $this->makeValidation($key, $value, new Email());
                if ($error) {
                    $this->errors[] = $error;
                }
            } else if ($rule == 'string') {
                $error = $this->makeValidation($key, $value, new Str());
                if ($error) {
                    $this->errors[] = $error;
                }
            } else if ($rule == 'required') {
                $error = $this->makeValidation($key, $value, new Required());
                if ($error) {
                    $this->errors[] = $error;
                }
            } else if ($rule == 'number') {
                $error = $this->makeValidation($key, $value, new Number());
                if ($error) {
                    $this->errors[] = $error;
                }
            } else if (strpos($rule, 'max:') === 0) { // max:10
                $max = explode(':', $rule)[1];
                $error = $this->makeValidation($key, $value, new MaxLength($max));
                if ($error) {
                    $this->errors[] = $error;
                }
            } else if (strpos($rule, 'min:') === 0) {
                $min = explode(':', $rule)[1];
                $error = $this->makeValidation($key, $value, new MinLength($min));
                if ($error) {
                    $this->errors[] = $error;
                }
            } else if ($rule == 'img') {
                $error = $this->makeValidation($key, $value, new Img());
                if ($error) {
                    $this->errors[] = $error;
                }
            }

            if (!empty($this->errors)) {
                break;
            }
        }
    }
    public function getErrors()
    {
        return $this->errors;
    }

    public function hasErrors()
    {
        return !empty($this->errors);
    }
}
