<?php include 'inc/header.php';
include 'App.php';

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


            <form method="post" action="handlers/login.php">
                <div class="mb-3">
                    <label for="name" class="form-label">Email:</label>
                    <input type="text" class="form-control" id="email" name="email" value="<?= $session->getOldValue('email') ?>">
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Password:</label>
                    <input type="password" class="form-control" id="password" name="password" value="<?= $session->getOldValue('password') ?>">
                </div>

                <center><button on type="submit" class="btn btn-primary" name="login">Login</button></center>
            </form>
        </div>
    </div>
</div>


<?php include 'inc/footer.php'; ?>