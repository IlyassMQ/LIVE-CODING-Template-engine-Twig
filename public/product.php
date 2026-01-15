<?php

require_once '../vendor/autoload.php';
// require_once '../config/Database.php';

use App\Controllers\ProductController;

$product = new ProductController();
$product->getAll();