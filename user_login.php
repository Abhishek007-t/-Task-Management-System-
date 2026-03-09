<?php 
include('connection.php');
session_start();

if (isset($_POST['userlogin'])) {
    $email = mysqli_real_escape_string($connection, $_POST['email']);
    $password = $_POST['password'];

    $query = "SELECT * FROM users WHERE email='$email'";
    $query_run = mysqli_query($connection, $query);

    if (mysqli_num_rows($query_run) > 0) {
        $row = mysqli_fetch_assoc($query_run);

        // Verify password correctly
        if (password_verify($password, $row['password'])) {
            // ✅ Set session variables
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['user_name'] = $row['name'];
            $_SESSION['user_email'] = $row['email'];

            // Redirect to user dashboard
            header("Location: user_dashboard.php");
            exit();
        } else {
            echo "<script>alert('Invalid password!'); window.location.href='user_login.php';</script>";
        }
    } else {
        echo "<script>alert('User not found! Please register first.'); window.location.href='registration.php';</script>";
    }
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ETMS</title>
    <!-- jQuery CDN -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- External css -->
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="row"> 
    <div class="col-md-3 m-auto" id="user_login_home">
        <center><h3 id="hh">User Login</h3></center>
        <form action="" method="post">
            <div class="form_group"> 
                <input type="email" name="email" class="form-control" placeholder="Enter the email" required>
            </div><br>
            <div class="form_group"> 
                <input type="password" name="password" class="form-control" placeholder="Enter the password" required>
            </div><br>
            <div class="form_group">
                <input type="submit" name="userlogin" value="Login" class=" btn btn-warning">
            </div>
        </form>
        <div class="text-center mt-4">
        <a href="index.php" class= "btn btn-danger" id="back">Go to Home</a>
        </div>
    </div>
    
   
</div>
</body>
</html> 
