<?php

class Validation
{
    public static function required($value)
    {
        return !empty(trim($value));
    }

    public static function email($value)
    {
        return filter_var($value, FILTER_VALIDATE_EMAIL) !== false;
    }

    public static function minLength($value, $length)
    {
        return strlen(trim($value)) >= $length;
    }

    public static function maxLength($value, $length)
    {
        return strlen(trim($value)) <= $length;
    }

    public static function match($value1, $value2)
    {
        return $value1 === $value2;
    }
}
