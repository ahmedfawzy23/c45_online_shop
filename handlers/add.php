<?php


require_once '../App.php';

use Classes\Helpers\Img;

if ($request->isPost() && $request->has('add')) {
    $name = $request->post('name');
    $price = $request->post('price');
    $desc = $request->post('desc');
    $img = $request->file('img');
    $imgObj = new Img($img);


    if ($product->create($name, $price, $desc, $imgObj->newName)) {
        $imgObj->upload('../images');
        $session->push('success', 'Product added successfully');
    } else {
        $session->push('errors', 'Failed to add product');
    }
    $request->redirect('../index.php');
} else {
    $request->back();
}
