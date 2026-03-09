<?php 
include('connection.php');

if (isset($_POST['userRegistration'])) {
    // Escape user inputs
    $name = mysqli_real_escape_string($connection, $_POST['name']);
    $email = mysqli_real_escape_string($connection, $_POST['email']);
    $password = mysqli_real_escape_string($connection, $_POST['password']);
    $mobile = mysqli_real_escape_string($connection, $_POST['mobile']);

    // 🔹 Hash the password before storing
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Insert query
    $query = "INSERT INTO users (name, email, password, mobile) VALUES ('$name', '$email', '$hashed_password', '$mobile')";
    $query_run = mysqli_query($connection, $query);

    if ($query_run) {
        echo "<script type='text/javascript'>
            alert('User registered successfully! Please log in.');
            window.location.href = 'index.php';
        </script>";
    } else {
        echo "<script type='text/javascript'>
            alert('Error: " . mysqli_error($connection) . "');
            window.location.href = 'registration.php';
        </script>";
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
    <div class="col-md-3 m-auto" id="Reg">
        <center><h3 id="hh">User Registration</h3></center>
        <form action="" method="post">
        <div class="form_group"> 
                <input type="text" name="name" class="form-control" placeholder="Enter the name" required>
            </div><br>
            <div class="form_group"> 
                <input type="email" name="email" class="form-control" placeholder="Enter the email" required>
            </div><br>
            <div class="form_group"> 
                <input type="password" name="password" class="form-control" placeholder="Enter the password" required>
            </div><br>
            <div class="form_group"> 
                <input type="text" name="mobile" class="form-control" placeholder="Enter the phone number" required>
            </div><br>
            <div class="form_group">
                <input type="submit" name="userRegistration" value="Register" class=" btn btn-warning">
            </div>
        </form>
        <div class="text-center mt-4">
        <a href="index.php" class= "btn btn-danger" id="back">Go to Home</a>
        </div>
    </div>
    
   
</div>
</body>
</html> 
