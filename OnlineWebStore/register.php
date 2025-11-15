<?php 
session_start();
include('includes/Header.php');

if(isset($_SESSION['auth'])){
    $_SESSION['message'] = "You are already logged in";
    haeder('Location: index.php');
    exit();
}
?>

<div class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                    <?php
                        if(isset($_SESSION['message'])){?>
                        <div class="alert alert-warning alert-dismissible fade show" role="alert">
                            <?= $_SESSION['message'] ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php unset($_SESSION['message']);
                 } ?>
                <div class="card">
                    <div class="card-header">
                        <h4>Signup</h4>
                    </div>
                    <div class="card-body">
                    <form action="functions/authentication.php" method="POST">
                        <div class="mb-3">
                            <label for="InputName" class="form-label">Name</label>
                            <input type="text" name="name" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label for="InputEmail" class="form-label">Email address</label>
                            <input type="email" name="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
                        </div>
                        <div class="mb-3">
                            <label for="InputPassword" class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" id="exampleInputPassword1">
                        </div>
                        <div class="mb-3">
                            <label for="ConfirmPassword" class="form-label">Confirm Password</label>
                            <input type="password" name="cpassword" class="form-control">
                        </div>
                        <button type="submit" name="register_btn" class="btn btn-primary">Submit</button>
                    </form>
                    </div>
                </div>
            
            </div>
        </div>
    </div>
</div>





<?php include('includes/Footer.php');?>