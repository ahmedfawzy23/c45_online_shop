<?php
require_once 'classes/Product.php';
require_once 'classes/Helpers/Str.php';
require_once 'classes/Helpers/Request.php';
require_once 'classes/Helpers/Session.php';
require_once 'classes/Helpers/Img.php';
require_once 'classes/Validation/Validator.php';
require_once 'classes/Admin.php';

use Classes\Product;
use Classes\Helpers\Request;
use Classes\Helpers\Session;
use Classes\Validation\Validator;
use Classes\Admin;

$product = new Product();
$request = new Request();
$session = new Session();
$validator = new Validator();
$admin = new Admin();
