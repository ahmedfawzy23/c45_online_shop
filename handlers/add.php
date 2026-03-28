<?php


require_once '../App.php';

use Classes\Helpers\Img;

if ($request->isPost() && $request->has('add')) {
    $name = $request->post('name');
    $price = $request->post('price');
    $desc = $request->post('desc');
    $img = $request->file('img');
    $imgObj = new Img($img);

    $validator->validate('name', $name, ['required', 'string', 'min:3', 'max:100']);
    $validator->validate('price', $price, ['required', 'number', 'min:1']);
    $validator->validate('desc', $desc, ['required', 'string', 'min:10']);
    $validator->validate('img', $img['name'], ['required', 'img']);

    if ($validator->hasErrors()) {
        $session->set('errors', $validator->getErrors());
        $session->setOldValue('name', $name);
        $session->setOldValue('price', $price);
        $session->setOldValue('desc', $desc);
        $request->back();
    }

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
