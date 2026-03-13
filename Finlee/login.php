<?php
session_start();
require_once('header.php'); 
include 'connection.php';

if (isset($_POST['login'])) {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    $stmt = mysqli_prepare($conn, "SELECT id, username, password, role FROM users WHERE email = ?");
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($user = mysqli_fetch_assoc($result)) {

        $storedHash = $user['password'];
        $loginSuccess = false;

        // password_hash() format (secure)
        if (strlen($storedHash) > 50 && password_verify($password, $storedHash)) {
            $loginSuccess = true;
        }
        // Plain text passwords (insecure)
        elseif ($password === $storedHash) {
            $loginSuccess = true;
            // Rehash password securely
            $newHash = password_hash($password, PASSWORD_DEFAULT);
            $updateStmt = mysqli_prepare($conn, "UPDATE users SET password=? WHERE id=?");
            mysqli_stmt_bind_param($updateStmt, "si", $newHash, $user['id']);
            mysqli_stmt_execute($updateStmt);
        }
        // MD5 hashes (insecure)
        elseif (strlen($storedHash) == 32 && md5($password) === $storedHash) {
            $loginSuccess = true;
            // Rehash password securely
            $newHash = password_hash($password, PASSWORD_DEFAULT);
            $updateStmt = mysqli_prepare($conn, "UPDATE users SET password=? WHERE id=?");
            mysqli_stmt_bind_param($updateStmt, "si", $newHash, $user['id']);
            mysqli_stmt_execute($updateStmt);
        }

        if ($loginSuccess) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['email'] = $email;
            $_SESSION['role'] = $user['role'];
            $_SESSION['loggedIn'] = 'welcome back';

            if ($user['role'] == '1') {
                header("Location: Admin/index.php");
            } else {
                header("Location: index1.php");
            }
            exit();
        } else {
            $_SESSION['status'] = "Incorrect Password";
            header("Location: login.php");
            exit();
        }

    } else {
        $_SESSION['status'] = "No account found with that email.";
        header("Location: login.php");
        exit();
    }
}
?>

<html>
<head>
    <title>Child Daycare Management System</title>
    
</head>
<body>

<div style="background: #ffb700;" class="header d-flex justify-content-center align-content-center p-3">
    <h2 class="text-white">Child Daycare Management System</h2>
</div>

<div class="container">
    <div class="row d-flex align-content-center justify-content-center">
        <div class="col-sm-12 col-md-5 col-lg-5">
            <div class="card mb-4 mt-4">
                <div class="card-header text-center">
                    Login
                </div>
                <div class="card-body">
                    <form action="login.php" method="post">
                        <div>
                            <?php
                            if (isset($_SESSION['status'])) {
                                ?>
                                <div>
                                    <p class="text-white bg-success btn-success p-2"><?php echo $_SESSION['status']; ?></p>
                                </div>
                                <?php
                                unset($_SESSION['status']);
                            }
                            if (isset($_SESSION['error'])) {
                                ?>
                                <div>
                                    <p class="text-white bg-danger btn-danger p-2"><?php echo $_SESSION['error']; ?></p>
                                </div>
                                <?php
                                unset($_SESSION['error']);
                            }
                            ?>
                        </div>
                        <div class="form-group">
                            <label for="loginUsername">Email</label>
                            <input type="email" class="form-control" id="loginUsername" name="email" required>
                        </div>
                        <div class="form-group">
                            <label for="loginPassword">Password</label>
                            <input type="password" class="form-control" id="loginPassword" name="password" required>
                        </div>
                        <div class="login d-flex justify-content-between my-3">
                            <button type="submit" name="login" class="btn btn-primary w-25">Login</button>
                            <button type="reset" class="btn">Clear</button>
                        </div>
                        <hr>
                        <div>
                            <p style="text-align:center;">
                                Don't have an account? <a href="register.php" style="color: #ff7200; text-decoration:none;">Register Here</a>
                            </p>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>