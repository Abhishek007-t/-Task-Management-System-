<?php
include('connection.php');
session_start();

// Session validation - redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: admin_login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_task'])) {
    error_log("Form submitted to admin_dashboard.php");

    $uid = mysqli_real_escape_string($connection, $_POST['user_id']);
    $description = mysqli_real_escape_string($connection, $_POST['task_description']);
    $start_date = mysqli_real_escape_string($connection, $_POST['start_date']);
    $end_date = mysqli_real_escape_string($connection, $_POST['end_date']);
    $status = 'Not Started';

    $query = "INSERT INTO tasks (uid, description, start_date, end_date, status) 
              VALUES ('$uid', '$description', '$start_date', '$end_date', '$status')";

    if (mysqli_query($connection, $query)) {
        echo "<script>alert('Task assigned successfully!');</script>";
    } else {
        echo "<script>alert('Error assigning task.');</script>";
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <title>ETMS</title>
    <!-- jquery file -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
 <!-- External css -->
 <link rel="stylesheet" href="css/style.css">
 <!-- jquery code -->
 <script>
$(document).ready(function() {
    $('#create_task').click(function(e) {
        e.preventDefault(); // Prevent default link behavior
        $('#right_sidebar').load('create_task.php'); // Load page content
    });
    $('#manage_task').click(function(e) {
    e.preventDefault();
    $('#right_sidebar').load('manage_task.php');
});
$('#view_leave').click(function(e) {
    e.preventDefault();
    $('#right_sidebar').load('view_leave.php');
});
});
</script>


</head>
<body>
    <!-- header code stars from here -->
     <div class="row" id="header">
        <div class="col-md-12">
            <div class="col-md-4" style="display: inline-block;">
                <h3>Task management sys</h3>
            </div>
            <div class="col-md-6"style="display: inline-block; text-align: right;">
                <b>Email:</b> <?= isset($_SESSION['admin_email']) ? htmlspecialchars($_SESSION['admin_email']) : 'Admin'; ?>
                <span style="margin-left: 25px;"> <b>Name: </b> <?= isset($_SESSION['user_name']) ? htmlspecialchars($_SESSION['user_name']) : 'Admin'; ?></span>
            </div>
        </div>
      </div>
     <!-- Header code end here -->
      <div class="row">
        <div class="col-md-2" id="left_sidebar">
            <table class="table">
                <tr>
                    <td id="tt">
                        <a href="admin_dashboard.php" type="button" id="logout_link">Dashboard</a>
                    </td>
               <!-- Sidebar buttons -->
               <tr>
    <td class="sidebar-option">
        <a href="#" class="sidebar-link" id="create_task">Create Task</a>
    </td>
</tr>
<tr>
    <td class="sidebar-option">
    <a href="#" class="sidebar-link" id="manage_task">Manage Task</a>
    </td>
</tr>
<tr>
    <td class="sidebar-option">
        <a href="#" class="sidebar-link" id="view_leave">Leave Application</a>
    </td>
</tr>


                <tr>
                    <td id="tt">
                        <a href="logout.php" type="button" id="logout_link">Log out</a>
                    </td>
                </tr>
            </table>

    </div>
<div class="col-md-10" id="right_sidebar">
<h4 style="color: white; margin-bottom: 15px;">Instructions for Admin:</h4>
    <ol>
        <li>All employee should mark thier attendance daily</li>
        <li>Every one must complete task assiged to them.</li>
        <li>Kindly maintain decorum of office.</li>
        <li>Keep office and your area neat and clean.</li>
    </ol>

</div>
      </div>
</body>
</html>