<?php

namespace App\RMVC\Route;

class RouteDispatcher
{
    private string $requestUri = '/';

    private array $paramMap = [];

    private array $requestRouteParams = [];

    public function __construct(
        private RouteConfiguration $routeConfiguration,
    ) {}

    public function process(): void
    {
        try {
            $this->saveRequestUri();
            $this->setParamMap();
            $this->makeRegexRequest();
            $this->run();
        } catch (\Exception $e) {
            http_response_code($e->getCode());
            echo $e->getMessage();
        }
    }

    private function setParamMap(): void
    {
        $routeArray = explode('/', $this->routeConfiguration->getUri());

        foreach ($routeArray as $itemKey => $itemValue) {
            if (preg_match('/{.*}/', $itemValue)) {
                $this->paramMap[$itemKey] = preg_replace('/(^{)|(}$)/', '', $itemValue);
            }
        }
    }

    private function saveRequestUri(): void
    {
        if ($_SERVER['REQUEST_URI'] !== '/') {
            $this->requestUri = $this->cleanUri($_SERVER['REQUEST_URI']);
            $this->routeConfiguration->setUri($this->cleanUri($this->routeConfiguration->getUri()));
        }
    }

    private function cleanUri(string $uri): string
    {
        return preg_replace('/(^\/+)|(\/+$)/', '', $uri);
    }

    private function makeRegexRequest(): void
    {
        $requestUriArray = explode('/', $this->requestUri);

        foreach ($this->paramMap as $mapKey => $mapValue) {

            if (! isset($requestUriArray[$mapKey])) {
                return;
            }
            $this->requestRouteParams[$mapValue] = $requestUriArray[$mapKey];
            $requestUriArray[$mapKey] = '([^\/]+)';
        }

        $this->requestUri = implode('/', $requestUriArray);
        $this->prepareRegex();
    }

    private function prepareRegex(): void
    {
        $this->requestUri = str_replace('/', '\/', $this->requestUri);
    }

    private function run(): void
    {
        if (preg_match("#^$this->requestUri$#", $this->routeConfiguration->getUri())) {
            $this->render();
        }
    }

    private function render(): void
    {
        $controller = $this->routeConfiguration->getController();
        $action = $this->routeConfiguration->getAction();
        $handler = [new $controller, $action];
        $response = call_user_func_array($handler, $this->requestRouteParams);
        echo $response;

        exit();
    }
}
