<?php
session_start();
include 'connection.php';

if (!isset($_SESSION['loggedIn'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

/* Fetch enrollment + child info */
$enrollQuery = "
    SELECT e.*, c.child_name, c.age, c.gender
    FROM enrollment e
    JOIN children c ON e.child_id = c.id
    WHERE e.user_id = '$user_id'
";
$enrollRun = mysqli_query($conn, $enrollQuery);
$enrollment = mysqli_fetch_assoc($enrollRun);

/* Fetch payment info */
$payQuery = "
    SELECT *, SUM(amount) AS total_paid
    FROM sale
    WHERE user_id='$user_id' AND status=1
";
$payRun = mysqli_query($conn, $payQuery);
$payment = mysqli_fetch_assoc($payRun);

$totalFee = 50000;
$paid = $payment['total_paid'] ?? 0;
$balance = $totalFee - $paid;

/* Fetch latest receipt */
$receiptQuery = "
    SELECT * FROM sale 
    WHERE user_id='$user_id' AND status=1
    ORDER BY created_at DESC LIMIT 1
";
$receiptRun = mysqli_query($conn, $receiptQuery);
$receipt = mysqli_fetch_assoc($receiptRun);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Parent Dashboard</title>

    <!-- Bootstrap & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        @media print {
            .no-print { display: none; }
        }
    </style>
</head>

<body class="bg-light">

<!-- HEADER -->
<div class="bg-warning text-white p-3 d-flex justify-content-between">
    <h4>🌞 Child Daycare Registration</h4>
    <div>
        <?= $_SESSION['username'] ?> |
        <a href="logout.php" class="text-white">Logout</a>
    </div>
</div>

<div class="container mt-4">

    <!-- CHILD INFO -->
    <div class="card shadow mb-4">
        <div class="card-body">
            <h5><i class="bi bi-person-badge"></i> Child Information</h5>
            <?php if ($enrollment): ?>
                <p><strong>Name:</strong> <?= htmlspecialchars($enrollment['child_name']) ?></p>
                <p><strong>Age:</strong> <?= $enrollment['age'] ?></p>
                <p><strong>Gender:</strong> <?= $enrollment['gender'] ?></p>
            <?php else: ?>
                <p>No child enrolled yet.</p>
                <a href="enroll.php" class="btn btn-primary">Enroll Child</a>
            <?php endif; ?>
        </div>
    </div>

    <!-- ENROLLMENT STATUS -->
    <div class="card shadow mb-4">
        <div class="card-body">
            <h5><i class="bi bi-check-circle"></i> Enrollment Status</h5>
            <?php if ($enrollment): ?>
                <span class="badge 
                <?= $enrollment['status'] == 'approved' ? 'bg-success' : 'bg-warning' ?>">
                    <?= ucfirst($enrollment['status']) ?>
                </span>
            <?php endif; ?>
        </div>
    </div>

    <!-- PAYMENT SUMMARY -->
    <div class="card shadow mb-4">
        <div class="card-body">
            <h5><i class="bi bi-credit-card"></i> Payment Summary</h5>
            <p>Total Fee: KSH<?= number_format($totalFee) ?></p>
            <p>Paid: KSH<?= number_format($paid) ?></p>
            <p>Balance: KSH<?= number_format($balance) ?></p>

            <?php if ($balance > 0): ?>
                <a href="payment/index.php" class="btn btn-success">
                    <i class="bi bi-wallet2"></i> Make Payment
                </a>
            <?php else: ?>
                <span class="badge bg-success">Fully Paid</span>
            <?php endif; ?>
        </div>
    </div>

    <!-- INVOICE / RECEIPT -->
    <?php if ($receipt): ?>
    <div class="card shadow mb-4">
        <div class="card-body">
            <h5><i class="bi bi-receipt"></i> Latest Payment Receipt</h5>
            <hr>

            <p><strong>Receipt Ref:</strong> <?= $receipt['reference'] ?></p>
            <p><strong>Date:</strong> <?= $receipt['created_at'] ?></p>
            <p><strong>Amount:</strong> ₦<?= number_format($receipt['amount']) ?></p>

            <button onclick="window.print()" class="btn btn-primary no-print">
                <i class="bi bi-printer"></i> Print Receipt
            </button>
        </div>
    </div>
    <?php endif; ?>

</div>

</body>
</html>
