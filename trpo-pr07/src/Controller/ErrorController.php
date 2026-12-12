<?php
final class ErrorController { public function notFound(): array { http_response_code(404); return ['view'=>'404','data'=>[]]; } }
