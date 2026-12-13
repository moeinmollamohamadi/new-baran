<?php

if (!function_exists('hslRed2Blue')) {
    function hslRed2Blue($value, $min = -1.0, $max = 1.0): string
    {
        $new_min = 175;
        $new_max = 225;

        if ($value <= 0) {
            $new_min = 0;
            $new_max = 60;
        }

        $scaled = ((($new_max - $new_min) * ($max - floatval($value))) / ($max - $min)) + $new_min;
        return "hsl(" . intval($scaled) . ", 100%, 50%)";
    }
}

if (!function_exists('hslRed2Green')) {
    function hslRed2Green($value, $min = -1.0, $max = 1.0): string
    {
        $new_min = 60;
        $new_max = 110;

        if ($value <= 0) {
            $new_min = 0;
            $new_max = 60;
        }

        $scaled = ((($new_max - $new_min) * ($max - floatval($value))) / ($max - $min)) + $new_min;
        return "hsl(" . intval($scaled) . ", 100%, 50%)";
    }
}
