<?php

namespace Classes\Helpers;

class Request
{
    public static function get($key)
    {
        return $_GET[$key] ?? null;
    }

    public static function post($key)
    {
        return $_POST[$key] ?? null;
    }
    public static function method()
    {
        return $_SERVER['REQUEST_METHOD'];
    }

    public static function isPost()
    {
        return self::method() === 'POST';
    }

    public static function isGet()
    {
        return self::method() === 'GET';
    }
    public static function has($key)
    {
        return isset($_REQUEST[$key]) ?? false;
    }

    public static function redirect($url)
    {
        header("Location: $url");
        exit;
    }

    public static function back($default = 'index.php')
    {
        self::redirect($_SERVER['HTTP_REFERER'] ?? $default);
    }

    public static function input($key)
    {
        return $_REQUEST[$key] ?? null;
    }

    public static function file($key)
    {
        return $_FILES[$key] ?? null;
    }

    public static function previousUrl()
    {
        return $_SERVER['HTTP_REFERER'] ?? '/';
    }
}
