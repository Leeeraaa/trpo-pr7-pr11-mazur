<?php
namespace App\Core;
final class Router { public function dispatch(string $path):array{if($path==='/')return ['view'=>'home','data'=>[]];if($path==='/catalog')return ['action'=>'catalog'];if(preg_match('#^/product/(\d+)$#',$path,$m))return ['action'=>'product','id'=>(int)$m[1]];http_response_code(404);return ['view'=>'404','data'=>[]];} }
