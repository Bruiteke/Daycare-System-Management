<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lipa na M-PESA</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Rubik:wght@400;500;600&display=swap" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #f0f2f5, #e9ecef);
            font-family: "Rubik", sans-serif;
        }

        .container {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .card {
            width: 380px;
            border: none;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.12);
            padding: 25px;
            background: #ffffff;
        }

        .mpesa {
            background: linear-gradient(135deg, #28a745, #218838);
            border-radius: 12px;
            text-align: center;
            padding: 12px;
            color: white;
            font-size: 1.2rem;
            font-weight: 600;
        }

        .mpesa small {
            display: block;
            font-size: 0.75rem;
            opacity: 0.85;
        }

        .mpesa-logo {
            width: 160px;
            display: block;
            margin: 18px auto;
        }

        .form-group label {
            font-size: 0.85rem;
            font-weight: 500;
            color: #555;
        }

        .form-control {
            border-radius: 10px;
            padding: 10px 12px;
            font-size: 0.9rem;
        }

        .form-control:focus {
            box-shadow: 0 0 0 0.2rem rgba(40, 167, 69, 0.25);
            border-color: #28a745;
        }

        .btn-pay {
            background: linear-gradient(135deg, #ffc107, #ffb300);
            border: none;
            border-radius: 12px;
            color: #fff;
            padding: 12px;
            font-size: 1rem;
            font-weight: 600;
            width: 100%;
        }

        .secure-text {
            text-align: center;
            font-size: 0.75rem;
            color: #777;
            margin-top: 12px;
        }
        .stk-loader {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.6);
            display: none;
            justify-content: center;
            align-items: center;
            z-index: 9999;
        }

        .stk-box {
            background: #ffffff;
            border-radius: 16px;
            padding: 30px 25px;
            width: 90%;
            max-width: 320px;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0,0,0,0.25);
        }

        .stk-box h5 {
            margin-top: 15px;
            font-weight: 600;
            color: #333;
        }

        .stk-box p {
            font-size: 0.9rem;
            color: #555;
            margin-bottom: 10px;
        }

        .stk-box small {
            color: #888;
        }

        .spinner {
            width: 55px;
            height: 55px;
            border: 6px solid #e0e0e0;
            border-top: 6px solid #28a745;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin: 0 auto;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

    </style>
</head>

<body>

<div class="container">
    <div class="card">

        <div class="mpesa">
            Pay Using M-PESA
            <small>Fast • Secure • Instant</small>
        </div>

        <img src="./images/1200px-M-PESA_LOGO-01.svg.png" alt="M-PESA Logo" class="mpesa-logo">

        <form action="./stk_initiate.php" method="POST" id="paymentForm">

            <div class="form-group">
                <label>Pay For</label>
                <input type="text" class="form-control" name="childname" placeholder="Enter Name" required>
            </div>

            <div class="form-group">
                <label>Amount (KES)</label>
                <input type="number" class="form-control" name="amount" placeholder="Enter Amount" required>
            </div>

            <div class="form-group">
                <label>Phone Number</label>
                <input type="text" 
                       class="form-control" 
                       name="phone" 
                       id="phone"
                       placeholder="07XXXXXXXX" 
                       maxlength="12"
                       required>
            </div>

            <button type="submit" name="submit" value="1" class="btn btn-pay">
                Pay Now
            </button>

        </form>

        <div class="secure-text">
            Secure payment powered by Safaricom M-PESA
        </div>

    </div>
</div>

<div id="stkLoader" class="stk-loader">
    <div class="stk-box">
        <div class="spinner"></div>
        <h5>Waiting for M-PESA confirmation</h5>
        <p>
            Please check your phone and<br>
            enter your M-PESA PIN
        </p>
        <small>Do not refresh this page</small>
    </div>
</div>
<script>
document.getElementById("phone").addEventListener("input", function(e) {

    let value = e.target.value.replace(/\D/g, ""); // Remove non-numbers

    // If starts with 0
    if (value.startsWith("0")) {
        value = "254" + value.substring(1);
    }

    // If starts with 7 (no 0)
    else if (value.startsWith("7") && value.length === 9) {
        value = "254" + value;
    }

    // If starts with 2540
    else if (value.startsWith("2540")) {
        value = "254" + value.substring(4);
    }

    // Remove + if user typed +254
    if (value.startsWith("254") && value.length > 12) {
        value = value.substring(0, 12);
    }

    e.target.value = value;
});
</script>
<script>
document.getElementById("paymentForm").addEventListener("submit", function() {

    
    document.getElementById("stkLoader").style.display = "flex";
    document.querySelector(".btn-pay").disabled = true;
});
</script>

</body>
</html>
