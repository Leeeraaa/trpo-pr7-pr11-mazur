<?php
final class HomeController { public function index(): array { $page=json_decode((string)file_get_contents(__DIR__.'/../../data/pages.json'),true); return ['view'=>'home','data'=>$page]; } public function about(): array { return ['view'=>'about','data'=>['title'=>'О магазине','text'=>'Учебный проект показывает разделение маршрутов, контроллеров и представлений.']]; } }
