<?php

class Validator
{

    public static function required($data, $fields)
    {
        foreach ($fields as $field)
        {
            if (!isset($data[$field]) || empty($data[$field]))
            {
                return false;
            }
        }

        return true;
    }

}