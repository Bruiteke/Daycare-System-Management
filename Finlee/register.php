<?php
session_start();
include 'header.php';
?>
<html>
<head>
    <title>Child Daycare Management System</title>
    
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    </head>
<body>
<div style="background: #ffb700;" class="header d-flex justify-content-around align-content-center p-3">
    <h2 class="text-white">Child Daycare Management System</h2>
    <h2 class="text-white">
        <?php 
        
        if(isset($_SESSION['username'])){
            echo $_SESSION['username'];
        }
        ?>
    </h2>
</div>
<br>
<br>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-sm-12 col-md-5 col-lg-5">
            <div class="card mb-3">
                <div class="card-header text-white" style="background-color:#ffb700;">
                    Register
                </div>
                <div class="card-body">
                    <form action="processor.php" method="post">
                        <div id="registerMessage"></div>
                        <div class="form-group">
                            <label for="registerFullName">Enter Full name<span class="requiredIcon"></span></label>
                            <input type="text" class="form-control" id="registerFullName" name="fullName" required>
                        </div>
                        <div class="form-group">
                            <label for="registerEmail">Email<span class="requiredIcon"></span></label>
                            <input type="email" class="form-control" id="registerEmail" name="email" autocomplete="on" required>
                        </div>
                        <div class="form-group">
                            <label for="registerPassword1">Password<span class="requiredIcon"></span></label>
                            <input type="password" class="form-control" id="registerPassword1" name="password1" required>
                        </div>
                        <div class="form-group">
                            <label for="registerPassword2">Re-enter password<span class="requiredIcon"></span></label>
                            <input type="password" class="form-control" id="registerPassword2" name="password2" required>
                        </div>
                        <div class="form-group">
                                <label for="adminCode">Admin Access Code (optional)</label>
                                <input type="password" class="form-control" name="adminCode">
                        </div>

                        <br>
                        <div class="login d-flex justify-content-between">
                            <button type="submit" name="register" id="registerButton" class="btn text-white" style="background-color: #ffb700; color: white;">Register</button>
                            <button type="reset" class="btn text-white" style="background-color: #ffb700; color: white;">Clear</button>
                        </div>
                        <br>
                        <div>
                            <p style="text-align:center;">Already have an account? <a class="links" href="login.php" style="color: #ffb700; text-decoration:none;">Login Here</a></p>
                            <p style="text-align:center;">Go back to <a class="links" href="index.php" style="color:#ffb700">Website</a></p>
                            <hr>
                        </div>
                        
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>