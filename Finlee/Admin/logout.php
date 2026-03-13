
<?php
session_start();

// include('connection.php');

// make sure only logged‑in admins can reach this page
if (!isset($_SESSION['loggedIn'])) {
    
    session_destroy();
    session_start();
    $_SESSION['login'] = 'Login to view this page';
    // redirect to the site root login page
    header("Location: /Finlee/login.php");
    exit;
}

// at this point a logged in user is requesting logout
session_unset();
session_destroy();
session_start();
$_SESSION['login'] = 'You have logged out of the system';
header("Location: /Finlee/login.php");
exit;


?>
