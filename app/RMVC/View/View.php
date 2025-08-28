<?php

namespace App\RMVC\View;

class View
{
    private static string $path;
    private static array $params;

    public static function view(string $name, array $params = []): string
    {
        static::$path = ROOT.'/resources/views/'.str_replace('.', '/', $name).'.php';
        static::$params = $params;
        return static::getContent();
    }

    private static function getContent(): string
    {
        extract(static::$params);
        ob_start();
        include static::$path;
        return ob_get_clean();
    }
}
