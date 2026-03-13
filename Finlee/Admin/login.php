<?php
session_start();
require_once('header.php');
?>
<head><title>Child Daycare Management System</title>
<link rel="stylesheet" type="text/css" href="style1.css">
</head>
<body>
<div style="background: #ff7200;" class="header d-flex justify-content-around align-content-center">
    <h2 class="text-white">Child Daycare Management System </h2>
    <h2 class="text-white">
</div>
<div class="container">
    <div class="row d-flex align-content-center justify-content-center">
        <div class="col-sm-12 col-md-5 col-lg-5">
            <div class="card mb-4 mt-4">
                <div class="card-header text-center">
                    Admin Login
                </div>
                <div class="card-body">
                    <form action="processor.php" method="post">
                        <div>
                            <?php
                           //session_start();
                            if(isset($_SESSION['status'])){
                                ?>
                                <div>
                                    <p class="text-white bg-danger btn-danger p-2"><?php echo $_SESSION['status']; ?> ?</p>
                                </div>
                                <?php
                                unset($_SESSION['status']);
                            }
                            if(isset($_SESSION['error'])){
                                ?>
                                <div>
                                    <p class="text-white bg-danger btn-danger p-2"><?php echo $_SESSION['error']; ?> ?</p>
                                </div>
                                <?php
                                unset($_SESSION['error']);
                            }
                            ?>
                        </div>
                        <div class="form-group">
                            <label for="loginUsername">Email</label>
                            <input type="text" class="form-control" id="loginUsername" name="email">
                        </div>
                        <div class="form-group">
                            <label for="loginPassword">Password</label>
                            <input type="password" class="form-control" name="password">
                        </div>
                        <div class="login d-flex justify-content-between my-3">
                            <button type="submit" name="login" class="btn btn-primary w-25">Login</button>
                            <button type="reset" class="btn">Clear</button>
                        </div><div style="text-align:center;">Go back to <a class="links" href="index.php" style="color:#ff7200" >Website</a><hr>
              </div>          
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>