<?php


require_once '../App.php';

use Classes\Helpers\Img;

if ($request->isPost() && $request->has('edit')) {

    $id = $request->post('id');
    if (!$id) {
        $request->back();
    }
    $productData = $product->getProduct($id);

    if (empty($productData)) {
        $request->back();
    }
    $name = $request->post('name');
    $price = $request->post('price');
    $desc = $request->post('desc');
    $img = $request->file('img');
    $newName = $productData->img;
    $imgObj = null;

    if ($img && $img['name']) {
        $imgObj = new Img($img);
        $newName = $imgObj->newName;
    }

    $validator->validate('name', $name, ['required', 'string', 'min:3', 'max:100']);
    $validator->validate('price', $price, ['required', 'number', 'min:1']);
    $validator->validate('desc', $desc, ['required', 'string', 'min:10']);
    if ($img && $img['name']) {
        $validator->validate('img', $img['name'], ['img']);
    }

    if ($validator->hasErrors()) {
        $session->set('errors', $validator->getErrors());
        $session->setOldValue('name', $name);
        $session->setOldValue('price', $price);
        $session->setOldValue('desc', $desc);
        $request->back();
    }


    if ($product->update($id, $name, $price, $desc, $newName)) {
        if ($imgObj) {
            $imgObj->upload('../images', $productData->img);
        }
        $session->push('success', 'Product updated successfully');
    } else {
        $session->push('errors', 'Failed to update product');
    }
    $request->redirect('../index.php');
} else {
    $request->back();
}
