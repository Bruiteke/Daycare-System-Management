<?php
session_start();
include 'connection.php';

if (!isset($_SESSION['loggedIn'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// M-Pesa API credentials and config
$consumerKey = 'OecYguILF50IQ3iMxaCISwQmkoQrw2pJs7NGiinHsGPiY9Hd';
$consumerSecret = 'qmueOGUiILoTFt9uE8xU21kxCYuy2AAnBCHGZHO4mAV6llkGumfRjbHhAuJMGIra';
$shortCode = '174379';
$passkey = 'bfb279f9aa9bdbcf158e97dd71a467cd2e0c893059b10f78e6b72ada1ed2c919';
$mpesaEnv = 'sandbox';
$enrollmentFee = 1; // IS IN KENYA SHILLINGS FOR TESTING PURPOSES. CHANGE TO 1000 FOR PRODUCTION.
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (
        isset($_POST['child_name'], $_POST['date_of_birth'], 
              $_POST['age'], $_POST['gender'], 
              $_POST['emergency_contact_name'], $_POST['emergency_contact_phone'])
    ) {

        $child_name = trim($_POST['child_name']);
        $dob = $_POST['date_of_birth'];
        $birthDate = new DateTime($dob);
        $today = new DateTime();
        $age = $today->diff($birthDate)->y;

if ($age < 5 || $age > 10) {
    $error = "Child must be between 5 and 10 years old.";
}

        $gender = $_POST['gender'];
        $emergency_name = trim($_POST['emergency_contact_name']);
        $emergency_phone = trim($_POST['emergency_contact_phone']);

        //Insert child into DB 
        $childStmt = $conn->prepare("
            INSERT INTO children 
            (user_id, child_name, date_of_birth, age, gender, emergency_contact_name, emergency_contact_phone)
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");
        $childStmt->bind_param("ississs", $user_id, $child_name, $dob, $age, $gender, $emergency_name, $emergency_phone);
        $childStmt->execute();
        $child_id = $conn->insert_id;

       if ($error) {
        $error = "Child age is not within the allowed range (5-10 years).";
} elseif (!$child_id) {

            $error = "Failed to create child record.";
        } else {

            // Generate OAuth token 
            $token_url = $mpesaEnv === 'sandbox'
                ? "https://sandbox.safaricom.co.ke/oauth/v1/generate?grant_type=client_credentials"
                : "https://api.safaricom.co.ke/oauth/v1/generate?grant_type=client_credentials";

            $curl = curl_init();
            curl_setopt($curl, CURLOPT_URL, $token_url);
            curl_setopt($curl, CURLOPT_HTTPHEADER, [
                "Authorization: Basic ".base64_encode($consumerKey.":".$consumerSecret)
            ]);
            curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
            $response = curl_exec($curl);
            curl_close($curl);

            $data = json_decode($response, true);
            $token = $data['access_token'] ?? false;

            if (!$token) {
                $error = "Failed to generate M-Pesa token. Check your Consumer Key/Secret.";
            } else {

                // Prepare STK Push payload 
                $timestamp = date('YmdHis');
                $password = base64_encode($shortCode.$passkey.$timestamp);

                $stkPayload = [
                    "BusinessShortCode" => $shortCode,
                    "Password" => $password,
                    "Timestamp" => $timestamp,
                    "TransactionType" => "CustomerPayBillOnline",
                    "Amount" => $enrollmentFee,
                    "PartyA" => $emergency_phone,
                    "PartyB" => $shortCode,
                    "PhoneNumber" => $emergency_phone,
                    "CallBackURL" => "https://yourdomain.com/mpesa_callback.php",
                    "AccountReference" => "Enrollment-$child_id",
                    "TransactionDesc" => "Daycare Enrollment Fee"
                ];

                $stkUrl = $mpesaEnv === 'sandbox'
                    ? "https://sandbox.safaricom.co.ke/mpesa/stkpush/v1/processrequest"
                    : "https://api.safaricom.co.ke/mpesa/stkpush/v1/processrequest";

                $curl = curl_init();
                curl_setopt($curl, CURLOPT_URL, $stkUrl);
                curl_setopt($curl, CURLOPT_HTTPHEADER, [
                    "Content-Type:application/json",
                    "Authorization:Bearer ".$token
                ]);
                curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($curl, CURLOPT_POST, true);
                curl_setopt($curl, CURLOPT_POSTFIELDS, json_encode($stkPayload));
                $response = curl_exec($curl);
                curl_close($curl);

                $resData = json_decode($response, true);

                if (isset($resData['ResponseCode']) && $resData['ResponseCode'] == '0') {
                    // Insert enrollment with pending status 
                    $enrollStmt = $conn->prepare("
                        INSERT INTO enrollment (user_id, child_id, status)
                        VALUES (?, ?, 'pending')
                    ");
                    $enrollStmt->bind_param("ii", $user_id, $child_id);
                    $enrollStmt->execute();

                    $success = "STK Push sent! Complete the KES $enrollmentFee payment on your phone.";
                } else {
                    $error = "MPESA payment initiation failed: " . $response;
                }

            }
        }

    } else {
        $error = "All fields are required!";
    }
}

$today = new DateTime();
$maxDate = $today->modify('-5 years')->format('Y-m-d');  
$today = new DateTime(); // reset
$minDate = $today->modify('-10 years')->format('Y-m-d'); 

?>


<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Enroll Child - Finlee Daycare</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background: #f9f9f9; }
.enroll-card { max-width: 550px; margin: 50px auto; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); border: 1px solid #ddd; }
.enroll-card .card-header { background-color:  #ffc107; color: #fff; font-weight: bold; font-size: 1.4rem; text-align: center; border-top-left-radius: 12px; border-top-right-radius: 12px; }
.btn-enroll { background-color: #ffc107; color: white; }
.btn-enroll:hover { background-color: #e66000; color: white; }
label { font-weight: 500; }
.error-message { color: red; text-align: center; margin-bottom: 15px; }
.success-message { color: green; text-align: center; margin-bottom: 15px; }
</style>
</head>
<body>

<div class="card enroll-card">
<div class="card-header">🚌 Enroll Your Child</div>
<div class="card-body">
<?php if($error): ?><p class="error-message"><?= htmlspecialchars($error) ?></p><?php endif; ?>
<?php if($success): ?><p class="success-message"><?= htmlspecialchars($success) ?></p><?php endif; ?>

<form method="post" action="enroll.php">
    <div class="mb-3">
        <label for="child_name">Child Name</label>
        <input type="text" name="child_name" id="child_name" class="form-control" required>
    </div>
    <div class="mb-3">
        <label for="date_of_birth">Date of Birth</label>
        <input type="date" name="date_of_birth" id="date_of_birth" class="form-control" min="<?= $minDate ?>" max="<?= $maxDate ?>" required>

    </div>
    <div class="mb-3">
    <label for="age">Age</label>
    <input type="number" name="age" id="age" class="form-control" readonly required>
</div>

    <div class="mb-3">
        <label for="gender">Gender</label>
        <select name="gender" id="gender" class="form-control" required>
            <option value="">Select gender</option>
            <option value="Male">Male</option>
            <option value="Female">Female</option>                    
        </select>
    </div>
    <div class="mb-3">
        <label for="emergency_contact_name">Emergency Contact Name</label>
        <input type="text" name="emergency_contact_name" id="emergency_contact_name" class="form-control" required>
    </div>
    <div class="mb-3">
        <label for="emergency_contact_phone">Emergency Contact Phone</label>
        <input type="text" name="emergency_contact_phone" id="emergency_contact_phone" class="form-control" required>
    </div>
    <div class="d-grid">
        <button type="submit" class="btn btn-enroll">Enroll Child & Pay KES <?= $enrollmentFee ?></button>
    </div>
</form>
</div>
</div>
<script>
document.addEventListener("DOMContentLoaded", function() {

    document.getElementById('date_of_birth').addEventListener('change', function () {

        let dob = new Date(this.value);
        let today = new Date();

        let age = today.getFullYear() - dob.getFullYear();
        let m = today.getMonth() - dob.getMonth();

        if (m < 0 || (m === 0 && today.getDate() < dob.getDate())) {
            age--;
        }

        document.getElementById('age').value = age;
    });

});
</script>

</body>
</html>
