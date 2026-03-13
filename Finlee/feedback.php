<?php
session_start();
include 'connection.php';

// Redirect the user to the login page if they are not logged in.
if (!isset($_SESSION['loggedIn'])) {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];

// Handle the form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['feedback'])) {
    $feedback = mysqli_real_escape_string($conn, $_POST['feedback']);
    
    $sql_username = "SELECT username FROM users WHERE id = '$user_id'";
    $result_username = mysqli_query($conn, $sql_username);
    $row_username = mysqli_fetch_assoc($result_username);
    $username = $row_username['username'];

    $sql = "INSERT INTO feedback (user_id, username, feedback_text) VALUES ('$user_id', '$username', '$feedback')";
    
    if (mysqli_query($conn, $sql)) {
        $feedback_message = "Feedback submitted successfully.";
    } else {
        $feedback_message = "Error submitting feedback: " . mysqli_error($conn);
    }
}

require_once('header.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Submit Feedback</title>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <!-- Custom CSS -->
    <style>
        body {
            background-color: #f8f9fa;
        }
        .container {
            max-width: 600px;
            margin-top: 50px;
        }
        .form-group label {
            color: #ff7200;
            font-weight: bold;
        }
        .form-control {
            border-color: #ff7200;
        }
        .form-control:focus {
            box-shadow: 0 0 0 0.2rem rgba(255, 114, 0, 0.5);
            border-color: #ff7200;
        }
        .btn-submit {
            background-color: #ff7200;
            color: #fff;
            border: none;
        }
        .btn-submit:hover {
            background-color: #ff6b00;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2 class="mb-4">Submit Feedback</h2>
        <?php if (isset($feedback_message)) : ?>
            <div class="alert alert-<?php echo isset($feedback_message) ? 'success' : 'danger'; ?>" role="alert">
                <?php echo $feedback_message; ?>
            </div>
        <?php endif; ?>
        <form action="feedback.php" method="post">
            <div class="form-group">
                <label for="feedback">Your Feedback</label>
                <textarea class="form-control" name="feedback" id="feedback" rows="5" required></textarea>
            </div>
            <button type="submit" class="btn btn-submit">Submit Feedback</button>
        </form>
    </div>
</body>
</html>
