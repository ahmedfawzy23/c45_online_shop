<?php include 'inc/header.php';
include 'App.php';
if (!$admin->isAdmin()) {
    $request->redirect('login.php');
}

?>



<div class="container my-5">
    <div class="row">
        <div class="col-lg-6 offset-lg-3">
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
            ?>


            <form method="post" action="handlers/add.php" enctype="multipart/form-data">
                <div class="mb-3">
                    <label for="name" class="form-label">Name:</label>
                    <input type="text" class="form-control" id="name" name="name" value="<?= $session->getOldValue('name') ?>">
                </div>

                <div class="mb-3">
                    <label for="price" class="form-label">Price:</label>
                    <input type="number" class="form-control" id="price" name="price" value="<?= $session->getOldValue('price') ?>">
                </div>

                <div class="mb-3">
                    <label for="exampleFormControlTextarea1" class="form-label">Description:</label>
                    <textarea class="form-control" id="exampleFormControlTextarea1" rows="3" name="desc"><?= $session->getOldValue('desc') ?></textarea>
                </div>

                <div class="mb-3">
                    <label for="formFile" class="form-label">Image:</label>
                    <input class="form-control" type="file" id="formFile" name="img">
                </div>

                <center><button on type="submit" class="btn btn-primary" name="add">Add</button></center>
            </form>
        </div>
    </div>
</div>


<?php include 'inc/footer.php'; ?>