<?php

namespace Classes\Helpers;

class Session
{
    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public static function set($key, $value)
    {
        $_SESSION[$key] = $value;
    }
    public static function push($key, $value)
    {
        if (!isset($_SESSION[$key])) {
            $_SESSION[$key] = [];
        }
        var_dump($_SESSION);
        // unset($_SESSION[$key]);
        // die();
        $_SESSION[$key][] = $value;
    }

    public static function get($key)
    {
        return self::has($key) ? $_SESSION[$key] : null;
    }

    public static function has($key)
    {
        return isset($_SESSION[$key]);
    }
    public static function remove($key)
    {
        if (self::has($key)) {
            unset($_SESSION[$key]);
        }
    }

    public static function pull($key)
    {
        $value = self::get($key);
        self::remove($key);
        return $value;
    }

    public static function destroy()
    {
        session_destroy();
    }
}
