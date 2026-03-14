<?php include 'inc/header.php';

require_once 'App.php';

$id = $request->get('id');
if(!$id){
    $request->back();
}
$product = $product->getProduct($id);

if(empty($product)){
    $request->back();
}

?>




<div class="container my-5">

    <div class="row">


    <div class="col-lg-6">
            <img src="images/<?= $product->img; ?>" class="card-img-top">
            </div>
            <div class="col-lg-6">
            <h5 ><?= $product->name; ?></h5>
            <p class="text-muted">Price: <?= $product->price; ?> EGP</p>
            <p><?= $product->desc; ?></p>
            <a href="<?= $request->previousUrl(); ?>" class="btn btn-primary">Back</a>
            <a href="edit.php?id=<?= $product->id; ?>" class="btn btn-info">Edit</a>
            <a href="delete.php?id=<?= $product->id; ?>" class="btn btn-danger">Delete</a>
        </div>

    </div>
</div>



<?php include 'inc/footer.php'; ?>
