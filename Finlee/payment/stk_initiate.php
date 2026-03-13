<?php
session_start();

// Check if form was submitted with required fields
if (isset($_POST['phone']) && isset($_POST['amount'])) {
    date_default_timezone_set('Africa/Nairobi');

    
$consumerKey = 'OecYguILF50IQ3iMxaCISwQmkoQrw2pJs7NGiinHsGPiY9Hd';
$consumerSecret = 'qmueOGUiILoTFt9uE8xU21kxCYuy2AAnBCHGZHO4mAV6llkGumfRjbHhAuJMGIra';
$shortCode = '174379';
$passkey = 'bfb279f9aa9bdbcf158e97dd71a467cd2e0c893059b10f78e6b72ada1ed2c919';
$mpesaEnv = 'sandbox';

    $PartyA = $_POST['phone']; // This is your phone number,
    $AccountReference = '2255';
    $TransactionDesc = 'Test Payment';
    $Amount = $_POST['amount'];

    
    $Timestamp = date('YmdHis');
    $Password = base64_encode($shortCode . $passkey . $Timestamp);

    
    $token_url = $mpesaEnv === 'sandbox'
        ? "https://sandbox.safaricom.co.ke/oauth/v1/generate?grant_type=client_credentials"
        : "https://api.safaricom.co.ke/oauth/v1/generate?grant_type=client_credentials";

    $initiate_url = $mpesaEnv === 'sandbox'
        ? "https://sandbox.safaricom.co.ke/mpesa/stkpush/v1/processrequest"
        : "https://api.safaricom.co.ke/mpesa/stkpush/v1/processrequest";

    
    $CallBackURL = 'https://yourdomain.com/payment/callback_url.php';

    $curl = curl_init();
    curl_setopt($curl, CURLOPT_URL, $token_url);
    curl_setopt($curl, CURLOPT_HTTPHEADER, [
        "Authorization: Basic ".base64_encode($consumerKey.":".$consumerSecret)
    ]);
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
    $response = curl_exec($curl);
    curl_close($curl);

    $data = json_decode($response, true);
    $access_token = $data['access_token'] ?? false;

    if (!$access_token) {
        echo '<script>alert("Failed to generate M-Pesa token. Check your credentials.");</script>';
        echo '<script>window.location.href = "./index.php";</script>';
        exit;
    }

  
    $stkheader = ['Content-Type:application/json', 'Authorization:Bearer ' . $access_token];

    $curl = curl_init();
    curl_setopt($curl, CURLOPT_URL, $initiate_url);
    curl_setopt($curl, CURLOPT_HTTPHEADER, $stkheader);

    $curl_post_data = array(
        'BusinessShortCode' => $shortCode,
        'Password' => $Password,
        'Timestamp' => $Timestamp,
        'TransactionType' => 'CustomerPayBillOnline',
        'Amount' => $Amount,
        'PartyA' => $PartyA,
        'PartyB' => $shortCode,
        'PhoneNumber' => $PartyA,
        'CallBackURL' => $CallBackURL,
        'AccountReference' => $AccountReference,
        'TransactionDesc' => $TransactionDesc
    );

    $data_string = json_encode($curl_post_data);
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($curl, CURLOPT_POST, true);
    curl_setopt($curl, CURLOPT_POSTFIELDS, $data_string);
    $curl_response = curl_exec($curl);
    $response = json_decode($curl_response, true);

    if (isset($response['ResponseDescription'])) {
        echo '<script>alert("Check your phone and complete transaction: ' . $response['ResponseDescription'] . '");</script>';
        echo '<script>window.location.href = "./index.php";</script>'; // Redirect to payment page
    } else {
        echo '<script>alert("Failed to process the request");</script>';
        echo '<script>window.location.href = "./index.php";</script>'; // Redirect to payment page
    }

    curl_close($curl);
}
?>
