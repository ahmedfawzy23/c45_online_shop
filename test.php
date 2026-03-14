<?php
require_once 'classes/Product.php';
$PRODUCT = new Product();
print_r($PRODUCT->getAll());
