<?php


require_once '../App.php';

use Classes\Helpers\Img;


    $id = $request->get('id');
    if (!$id) {
        $request->back();
    }
    $productData = $product->getProduct($id);

    if (empty($productData)) {
        $request->back();
    }
if($product->delete($id)){
    Img::delete('../images', $productData->img);
    $session->push('success', 'Product deleted successfully');
}else{
    $session->push('errors', 'Failed to delete product');
}
    $request->redirect('../index.php');

