<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User</title>
    <style>
        
        button[type="submit"] {
            padding: 10px 20px;
            background-color: #4CAF50; 
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <h2>Edit User</h2>
    <?php
    $host = 'localhost'; 
    $db = 'daycare'; 
    $user = 'root'; 
    $pass = ''; 
    $charset = 'utf8mb4';

    // Data Source Name (DSN)
    $dsn = "mysql:host=$host;dbname=$db;charset=$charset";

    // PDO options
    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ];

    // Check if user ID is provided
    if (!isset($_GET['id'])) {
        die("Error: User ID not provided.");
    }

    // Get user ID from the URL parameter
    $userId = $_GET['id'];

    try {
        // Create a PDO instance (connect to the database)
        $pdo = new PDO($dsn, $user, $pass, $options);
    } catch (PDOException $e) {
        // Handle database connection error
        die("Error: Database connection failed. " . $e->getMessage());
    }

    // Define the SQL query to fetch user details by ID
    $sql = "SELECT id, username, email FROM users WHERE id = :id";

    try {
        // Prepare and execute the query
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['id' => $userId]);

        // Fetch the user details as an associative array
        $user = $stmt->fetch();

        // Check if user exists
        if (!$user) {
            die("Error: User not found.");
        }
    } catch (PDOException $e) {
        // Handle database query error
        die("Error: " . $e->getMessage());
    }

    // If form is submitted
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // Update user details in the database
        $username = $_POST['username'];
        $email = $_POST['email'];

        $updateSql = "UPDATE users SET username = :username, email = :email WHERE id = :id";

        try {
            // Prepare and execute the update query
            $updateStmt = $pdo->prepare($updateSql);
            $updateStmt->execute(['username' => $username, 'email' => $email, 'id' => $userId]);

            // Display success message and redirect back
            echo '<script>
                    alert("User Details Updated Successfully");
                    window.location.href = "details2.php";
                  </script>';
            exit(); // Stop further execution
        } catch (PDOException $e) {
            // Handle database query error
            die("Error: " . $e->getMessage());
        }
    }
    ?>

    <form method="post">
        <label for="username">Username:</label>
        <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($user['username']); ?>" required><br><br>
        <label for="email">Email:</label>
        <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required><br><br>
        <button type="submit">Update</button>
    </form>
</body>
</html>
