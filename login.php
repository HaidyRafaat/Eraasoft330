
<?php session_start();
require_once('inc/header.php'); ?>

<!--header-->
<header class="bg-dark py-5">
    <div class="container text-center text-white">
        <h1 class="display-4 fw-bolder">Shop in style</h1>
        <p class="lead fw-normal text-white-50 mb-0">With this shop homepage template</p>
    </div>
</header>

<section class="py-5">
    <div class="container mt-5">
        <div class="row">
            <div class="col-6 mx-auto">
                                 <?php include "core/function.php"?>
<?php showMessages()?>
                <form method="POST" action="handlers/login_handler.php">

                    <div class="mb-3">
                        <label for="name">Email</label>
                        <input type="text" name="email" id="email" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label for="password">Password</label>
                        <input type="password" name="password" id="password" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <input type="submit" value="Login" class="btn btn-success">
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<?php require_once('inc/footer.php'); ?>


