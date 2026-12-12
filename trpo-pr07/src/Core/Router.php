<?php
final class Router { public function __construct(private array $routes) {} public function dispatch(string $method,string $path): array { foreach($this->routes as $route){ if($route['method']===$method && $route['path']===$path) return $route; } return ['controller'=>'ErrorController','action'=>'notFound']; } }
