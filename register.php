<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $phone_number = $_POST['phone_number'];
    $password = $_POST['password'];
    
    // Server-side validation for phone number length and numeric check
    if (!preg_match('/^[0-9]{10}$/', $phone_number)) {
        echo "<script>alert('Please enter a valid 10-digit phone number using only numbers.');</script>";
    } else {
        // Hash the password
        $password_hash = password_hash($password, PASSWORD_DEFAULT);
        
        // Connect to the database
        $conn = new mysqli('localhost', 'root', '', 'financial_management');
        
        // Check connection
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }
        
        // Prepare and bind
        $stmt = $conn->prepare("INSERT INTO users (username, phone_number, password_hash) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $username, $phone_number, $password_hash);
        
        if ($stmt->execute()) {
            echo "<script>alert('Registration successful!'); window.location.href='index.php';</script>";
        } else {
            echo "Error: " . $stmt->error;
        }
        
        $stmt->close();
        $conn->close();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <?php include "head.php"?>  
    <style>
        body, html {
            height: 100%;
            margin: 0;
            padding: 0;
        }
        .bg-fullscreen {
            background: linear-gradient(rgb(106 0 218 / 70%), rgb(0 45 106 / 86%));
            background-size: cover;
            background-position: center;
            height: 100%;  
        }
    </style>
    <script>
        function validateForm() {
            var phoneNumber = document.getElementById("phone_number").value;
            
            // Check if phone number is numeric and 10 digits long
            if (!/^[0-9]{10}$/.test(phoneNumber)) {
                alert("Please enter a valid 10-digit phone number using only numbers.");
                return false;
            }
            return true;
        }

        // Ensure that only numeric input is allowed
        document.addEventListener('DOMContentLoaded', function () {
            var phoneInput = document.getElementById("phone_number");
            phoneInput.addEventListener('input', function () {
                this.value = this.value.replace(/[^0-9]/g, '');
            });
        });
    </script>
</head>
<body>
<div class="container-fluid bg-fullscreen">
    <div class="container h-100 d-flex align-items-center">
        <div class="row justify-content-center w-100">
            <div class="col-lg-5 profile">
                <div class="text-center">
                    <h2>Create New Account</h2>
                    <h6>Already Have an Account?</h6>
                    <div class="text-center mt-3">
                        <a class="btn btn-link text-uppercase text-brown" href="index.php">Go to Login</a>
                    </div>
                </div>
                <div class="card-body">
                    <form method="POST" action="" onsubmit="return validateForm()">
                        <div class="form-group">
                            <label for="username">Username:</label>
                            <div class="input-container">
                                <i class="fas fa-user input-icon"></i>
                                <input type="text" class="form-control" id="username" name="username" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="phone_number">Phone Number:</label>
                            <div class="input-container">
                                <i class="fas fa-mobile-alt input-icon"></i>
                                <input type="text" class="form-control" id="phone_number" name="phone_number" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="password">Password:</label>
                            <div class="input-container">
                                <i class="fas fa-lock input-icon"></i>
                                <input type="password" class="form-control" id="password" name="password" required>
                            </div>
                        </div>
                        <div class="text-center">
                            <input class="btn btn-primary w-100 bg-brown" type="submit" value="Register">
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
