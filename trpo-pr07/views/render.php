<?php
function e(string $s): string { return htmlspecialchars($s,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8'); }
function render(string $view,array $data=[]): void { extract($data,EXTR_SKIP); ob_start(); require __DIR__.'/'.$view.'.php'; $content=ob_get_clean(); require __DIR__.'/layout.php'; }
