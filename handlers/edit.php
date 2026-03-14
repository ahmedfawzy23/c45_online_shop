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
