<?php

namespace App\RMVC\Route;

class RouteConfiguration
{
    public function __construct(
        private string $uri,
        private string $controller,
        private string $action,
        private string $name = '',
        private string $middleware = ''
    ) {}

    public function getUri(): string
    {
        return $this->uri;
    }

    public function getController(): string
    {
        return $this->controller;
    }

    public function getAction(): string
    {
        return $this->action;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getMiddleware(): string
    {
        return $this->middleware;
    }

    public function setUri(string $uri): void
    {
        $this->uri = $uri;
    }

    public function name(string $name): self
    {
        $this->name = $name;

        return $this;
    }

    public function middleware(string $middleware): self
    {
        $this->middleware = $middleware;

        return $this;
    }
}
