<?php include 'inc/header.php';
require_once 'App.php';
$id = $request->get('id');
if (!$id) {
    $request->back();
}
$product = $product->getProduct($id);

if (empty($product)) {
    $request->back();
}
?>

<div class="container my-5">
    <div class="row">
        <div class="col-lg-6 offset-lg-3">


            <form method="post" action="handlers/edit.php" enctype="multipart/form-data">
                <div class="mb-3">
                    <label for="name" class="form-label">Name:</label>
                    <input type="text" class="form-control" id="name" name="name" value="<?= $product->name; ?>">
                </div>

                <div class="mb-3">
                    <label for="price" class="form-label">Price:</label>
                    <input type="number" class="form-control" id="price" name="price" value="<?= $product->price; ?>">
                </div>

                <div class="mb-3">
                    <label for="exampleFormControlTextarea1" class="form-label">Description:</label>
                    <textarea class="form-control" id="exampleFormControlTextarea1" rows="3" name="desc"><?= $product->desc; ?></textarea>
                </div>

                <div class="mb-3">
                    <label for="formFile" class="form-label">Image:</label>
                    <input class="form-control" type="file" id="formFile" name="img">
                </div>

                <div class="col-lg-3">
                    <img src="images/<?= $product->img; ?>" class="card-img-top">
                </div>
                <input type="hidden" name="id" value="<?= $product->id; ?>">

                <center><button on type="submit" class="btn btn-primary" name="edit">Add</button></center>
            </form>
        </div>
    </div>
</div>



<?php include 'inc/footer.php'; ?>
