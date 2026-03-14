<?php
require_once 'classes/Product.php';
require_once 'classes/Helpers/Str.php';
require_once 'classes/Helpers/Request.php';
require_once 'classes/Helpers/Session.php';
require_once 'classes/Helpers/Img.php';

use Classes\Product;
use Classes\Helpers\Request;
use Classes\Helpers\Session;

$product = new Product();
$request = new Request();
$session = new Session();
