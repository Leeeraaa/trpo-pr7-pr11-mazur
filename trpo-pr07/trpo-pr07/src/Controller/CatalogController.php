<?php
final class CatalogController { public function index(): array { return ['view'=>'catalog','data'=>['products'=>[['name'=>'Товар для чтения','price'=>570],['name'=>'Учебный курс','price'=>1250],['name'=>'Набор инструментов','price'=>890]]]]; } }
