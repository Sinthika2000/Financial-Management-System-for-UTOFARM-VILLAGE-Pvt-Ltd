<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];
    
    // Connect to the database
    $conn = new mysqli('localhost', 'root', '', 'financial_management');
    
    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    
    // Prepare and bind
    $stmt = $conn->prepare("SELECT id, password_hash FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $stmt->store_result();
    
    if ($stmt->num_rows > 0) {
        $stmt->bind_result($user_id, $password_hash);
        $stmt->fetch();
        
        if (password_verify($password, $password_hash)) {
            // Set session variables
            session_start();
            $_SESSION['user_id'] = $user_id;
            
            // Redirect to the dashboard without alert
            header("Location: dashbord.php");
            exit(); // Ensure no further code is executed after redirection
        } else {
            // Display invalid password alert
            echo "<script>alert('Invalid password! Please try again.');</script>";
        }
    } else {
        // Display invalid username alert
        echo "<script>alert('Invalid username! Please try again.');</script>";
    }
    
    $stmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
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
</head>
<body>
<div class="container-fluid bg-fullscreen">
    <div class="container h-100 d-flex align-items-center">
        <div class="row justify-content-center w-100">
            <div class="col-lg-5 profile">
                <div class="text-center">
                    <h2>Login Your Account</h2>
                </div>
                <div class="card-body">
                    <form method="POST" action="">
                        <div class="form-group">
                            <label for="username">Username:</label>
                            <div class="input-container">
                                <i class="fas fa-user input-icon"></i>
                                <input type="text" class="form-control" id="username" name="username" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="password">Password:</label>
                            <div class="input-container">
                                <i class="fas fa-lock input-icon"></i>
                                <input type="password" class="form-control" id="password" name="password" required>
                            </div>
                        </div>
                        <div class="d-flex justify-content-around mt-3">
                            <a class="btn btn-link text-uppercase text-brown" href="#">Forgot password?</a>
                        </div>
                        <div class="text-center">
                            <input type="submit" class="btn btn-primary w-100 bg-brown" value="Login">
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
