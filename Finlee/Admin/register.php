<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title><link rel="stylesheet" type="text/css" href="style1.css">
</head>
<body>
<?php include 'header.php';?>
<div style="background: #ff7200;" class="header d-flex justify-content-around align-content-center">
    <h2 class="text-white" style="padding-left: -5vh;">Child Daycare Management System</h2>
    <h2 class="text-white"><?php if(isset($_SESSION['username'])){
            echo $_SESSION['username'];
        }?>
</div>
<br>
<br>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-sm-12 col-md-5 col-lg-5">

            <div class="card mb-3">
                <h5><div class="card-header text-white" style="background-color:#ff7200;">
                    Register
                </div></h5>
                <div class="card-body">
                    <div>
                        <?php
                        session_start();
                        if(isset($_SESSION['status'])){
                            ?>
                            <div>
                                <p class="text-white bg-danger btn-danger p-2"><?php echo $_SESSION['status']; ?> ?</p>
                            </div>
                            <?php
                            unset($_SESSION['status']);
                        }
                        ?>
                    </div>
                    <form action="processor.php" method="post">
                        <div id="registerMessage"></div>
                        <div class="form-group">
                            <label for="registerFullName">Enter Full name<span class="requiredIcon"></span></label>
                            <input type="text" class="form-control" name="fullName">
                            <!-- <small id="emailHelp" class="form-text text-muted"></small> -->
                        </div>
                        <div class="form-group">
                            <label for="registerUsername">Email<span class="requiredIcon"></span></label>
                            <input type="email" class="form-control" name="email" autocomplete="on">
                        </div>
                        <div class="form-group">
                            <label for="registerPassword1">Password<span class="requiredIcon"></span></label>
                            <input type="password" class="form-control"  name="password1">
                        </div>
                        <div class="form-group">
                            <label for="registerPassword2">Re-enter password<span class="requiredIcon"></span></label>
                            <input type="password" class="form-control"  name="password2">
                        </div>
                        <br><div class="login d-flex justify-content-between">
                            <button type="submit" name="register" id="login" class="btn text-white" style="background-color: #ff7200;" style="text-color: white;">Register</button>
                            <button type="reset" class="btn">Clear</button>
                        </div>
                        <br>
                        <div>
<p style="text-align:center;">Already have an account ?<a class="links" href="login.php" style="color: #ff7200" style="text-decoration:none"> Login </a>Here</a><br>
<br>Go back to <a class="links" href="home.php" style="color:#ff7200" >Website</a><hr>
</div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>



