<?php

namespace App\RMVC\Route;

class Route
{
    private static array $routes = [];

    public static function get(string $uri, array $controller): RouteConfiguration
    {
        $routeConfiguration = new RouteConfiguration($uri, $controller[0], $controller[1]);
        self::$routes['GET'][] = $routeConfiguration;

        return $routeConfiguration;
    }

    public static function post(string $uri, array $controller): RouteConfiguration
    {
        $routeConfiguration = new RouteConfiguration($uri, $controller[0], $controller[1]);
        self::$routes['POST'][] = $routeConfiguration;

        return $routeConfiguration;
    }

    public static function getRoutes(): array
    {
        return self::$routes;
    }

    public static function redirect(string $uri): void
    {
        header('Location: ' . $uri);
    }
}
