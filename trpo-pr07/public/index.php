<?php
require_once __DIR__ . "/../src/Core/Router.php";
require_once __DIR__ . "/../src/Controller/HomeController.php";
require_once __DIR__ . "/../src/Controller/CatalogController.php";
require_once __DIR__ . "/../src/Controller/ErrorController.php";
require_once __DIR__ . "/../views/render.php";
$path = parse_url($_SERVER["REQUEST_URI"] ?? "/", PHP_URL_PATH) ?: "/";
$method = $_SERVER["REQUEST_METHOD"] ?? "GET";
$static = __DIR__ . $path;
if ($path !== "/" && is_file($static)) return false;
$lines = array_slice(file(__DIR__ . "/../data/routes.csv", FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [], 1);
$map = [];
foreach ($lines as $line) { $r = str_getcsv($line, ";"); $map[] = ["method"=>$r[0]??"GET", "path"=>$r[1]??"/", "controller"=>$r[2]??"ErrorController", "action"=>$r[3]??"notFound"]; }
$route = (new Router($map))->dispatch($method, $path);
$class = $route["controller"];
$controller = new $class();
$result = $controller->{$route["action"]}();
render($result["view"], $result["data"]);
