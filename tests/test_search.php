<?php
// Simulate a GET request to index.php?route=catalog/list&q=светр
$_GET['route'] = 'catalog/list';
$_GET['q'] = 'светр';
require_once __DIR__ . '/config/init.php';
$app = new Application();
$app->run();
