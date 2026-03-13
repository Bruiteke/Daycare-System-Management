<?php
$env = parse_ini_file(__DIR__ . '/admin.env');
if (!$env) {
    error_log("Warning: admin.env file not found or cannot be parsed at " . __DIR__ . '/admin.env');
    $correctAdminCode = 'MY_SUPER_SECRET_CODE_123'; // Fallback
} else {
    $correctAdminCode = $env['ADMIN_ACCESS_CODE'] ?? 'MY_SUPER_SECRET_CODE_123';
}


session_start();
include 'connection.php';

//  REGISTRATION LOGIC
if (isset($_POST['register'])) {
    $username   = trim($_POST['username']);
    $email      = trim($_POST['email']);
    $password1  = $_POST['password1'];
    $password2  = $_POST['password2'];
    $adminCode  = trim($_POST['adminCode']);

    // Default role = guest
    $role = 0;

    // Load admin access code from .env file
    $env = parse_ini_file(__DIR__ . '/admin.env');
    $correctAdminCode = $env['ADMIN_ACCESS_CODE'];

    // Log the values for debugging reasons
    error_log("Admin Code Entered: '$adminCode'");
    error_log("Correct Admin Code: '$correctAdminCode'");
    error_log("Match: " . ($adminCode === $correctAdminCode ? "YES" : "NO"));

    // If correct admin code is entered, assign admin role
    if (!empty($adminCode) && $adminCode === $correctAdminCode) {
        $role = 1;
        error_log("Role set to: 1");
    } else {
        error_log("Role set to: 0");
    }

    // Check password match
    if ($password1 !== $password2) {
        $_SESSION['status'] = "Passwords do not match!";
        header("Location: register.php");
        exit();
    }

    // Hash password securely
    $hashedPassword = password_hash($password1, PASSWORD_DEFAULT);

    // Check if email already exists
    $checkQuery = "SELECT * FROM users WHERE email = ?";
    $stmt = mysqli_prepare($conn, $checkQuery);
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) > 0) {
        $_SESSION['status'] = "Email already exists!";
        header("Location: register.php");
        exit();
    }

    // Insert new user
    $insertQuery = "INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $insertQuery);
    mysqli_stmt_bind_param($stmt, "sssi", $username, $email, $hashedPassword, $role);

    if (mysqli_stmt_execute($stmt)) {
        $_SESSION['status'] = "Account created successfully!";
        
        // If admin role, set session and redirect to admin.php
        if ($role == 1) {
            $_SESSION['user_id'] = $conn->insert_id;
            $_SESSION['username'] = $username;
            $_SESSION['role'] = $role;
            header("Location: admin.php");
        } else {
            // Regular user redirects to login
            header("Location: login.php");
        }
        exit();
    } else {
        $_SESSION['status'] = "Error during registration!";
        header("Location: register.php");
        exit();
    }
}



//  LOGIN LOGIC
if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = mysqli_prepare($conn, "SELECT id, username, password, role FROM users WHERE email = ?");
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($user = mysqli_fetch_assoc($result)) {
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];

            error_log("Login successful. User role: " . $user['role']);
            error_log("Role type: " . gettype($user['role']));

            if ($user['role'] == 1) {
                error_log("Redirecting to admin.php");
                header("Location: admin.php");
            } else {
                error_log("Redirecting to index1.php");
                header("Location: index1.php");
            }
            exit();
        } else {
            $_SESSION['status'] = "Incorrect password!";
            header("Location: login.php");
            exit();
        }
    } else {
        $_SESSION['status'] = "No account found with that email!";
        header("Location: login.php");
        exit();
    }
}
?>
