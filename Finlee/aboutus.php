<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - Child Daycare Management System</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .container {
            margin-top: 50px;
        }
        .jumbotron {
            background-color: #ff7200;
            color: #fff;
            padding: 2rem;
            border-radius: 0;
        }
        .img-fluid {
            max-width: 600px; /* Set maximum width */
            height: auto;
        }
        .social-icons {
            margin-top: 30px;
        }
        .social-icons a {
            color: #ff7200;
            font-size: 30px; /* Increase font size */
            margin-right: 15px;
        }
        .social-icons a:hover {
            color: #fff;
        }
        .contact-info {
            color: #fff;
            font-size: 16px;
            margin-top: 10px;
        }
        .contact-info i {
            margin-right: 5px;
        }
    </style>
</head>
<body>
    <div class="container" id="about-us">
        <div class="jumbotron">
            <h1 class="display-4">About Us</h1>
            <p class="lead">Welcome to the Child Daycare Management System!</p>
            <hr class="my-4">
            <div class="row">
                <div class="col-md-6">
                    <img src="childcare.jpg" alt="Childcare Image" class="img-fluid">
                </div>
                <div class="col-md-6">
                    <p>This system is designed to streamline and simplify the management of daycare centers, making it easier for daycare owners and administrators to manage enrollments, track children's progress, handle payments, and collect feedback from parents.</p>
                    <p>Our mission is to provide an efficient and user-friendly platform that enhances the daycare experience for both childcare providers and parents. We strive to create a safe and nurturing environment where children can learn, grow, and thrive.</p>
                    <p>Thank you for choosing our Child Daycare Management System. We are committed to continuously improving our system to meet the evolving needs of daycare centers and families.</p>
                    <div class="contact-info">
                        <span><i class="fas fa-envelope"></i>Email: infodaycare@gmail.com</span><br>
                        <span><i class="fas fa-phone"></i>Phone: +254707702001</span>
                    </div>
                </div>
            </div>

            <div class="social-icons text-center mt-4">
                <span class="contact-info">Find us on:</span><br>
                <a href="#" class="fab fa-facebook"></a>
                <a href="#" class="fab fa-twitter"></a>
                <a href="#" class="fab fa-instagram"></a>
                <a href="#" class="fab fa-linkedin"></a>
            </div>
        </div>
    </div>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/js/all.min.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            document.getElementById("about-us").scrollIntoView();
        });
    </script>
</body>
</html>
