<?php
include 'inc/header.php';

$products = $product->getAll();
// use Classes\Helpers\Str;
?>



<div class="container my-5">

    <div class="row">




        <?php
        $errors = $session->pull('errors');
        $success = $session->pull('success');
        if (isset($errors)) {
            foreach ($errors as $error) {
                echo '<div class="alert alert-danger">' . $error . '</div>';
            }
        }
        if (isset($success)) {
            foreach ($success as $s) {
                echo '<div class="alert alert-success">' . $s . '</div>';
            }
        }

        if (!empty($products)):
            foreach ($products as $product) :
        ?>
                <div class="col-lg-4 mb-3">



                    <div class="card">
                        <img src="images/<?= $product->img; ?>" class="card-img-top">
                        <div class="card-body">
                            <h5 class="card-title"><?= $product->name; ?></h5>
                            <p class="text-muted"><?= $product->price; ?> EGP</p>
                            <p class="card-text"><?= Classes\Helpers\Str::limit($product->desc, 300); ?></p>
                            <a href="show.php?id=<?= $product->id; ?>" class="btn btn-primary">Show</a>
                            <?php if ($admin->isAdmin()) : ?>
                                <a href="edit.php?id=<?= $product->id; ?>" class="btn btn-info">Edit</a>
                                <a href="handlers/delete.php?id=<?= $product->id; ?>" class="btn btn-danger">Delete</a>
                            <?php endif; ?>

                        </div>
                    </div>

                </div>
            <?php
            endforeach;
        else: ?>
            <div class="col-lg-12">
                <div class="alert alert-danger">No Products Found</div>
            </div>
        <?php endif; ?>
    </div>


</div>



<?php include 'inc/footer.php'; ?>