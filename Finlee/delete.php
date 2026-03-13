<?php
$host = 'localhost'; 
$db = 'daycare'; 
$user = 'root'; 
$pass = ''; 
$charset = 'utf8mb4';


$dsn = "mysql:host=$host;dbname=$db;charset=$charset";


$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
];


if (!isset($_GET['id'])) {
    die("Error: User ID not provided.");
}

// Get the user ID from the query parameter
$userId = $_GET['id'];

try {
    
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    //error handling for database connection failure
    die("Error: Database connection failed. " . $e->getMessage());
}


$sql = "DELETE FROM users WHERE id = :id";

try {
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['id' => $userId]);
    
    header('Location: details2.php');
    exit();
} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}
?>
