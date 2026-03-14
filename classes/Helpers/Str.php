<?php

namespace Classes\Helpers;
class Str
{
    public static function limit($string, $limit = 100)
    {
        if (strlen($string) > $limit) {
            return substr($string, 0, $limit) . '...';
        }
        return $string;
    }
}
