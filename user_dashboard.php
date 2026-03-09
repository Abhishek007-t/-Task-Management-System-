<?php
include('connection.php');
session_start();

// Session validation
if (!isset($_SESSION['user_id'])) {
    header("Location: user_login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_leave'])) {
    $uid = $_SESSION['user_id']; // Make sure user_id is set at login
    $subject = mysqli_real_escape_string($connection, $_POST['subject']);
    $message = mysqli_real_escape_string($connection, $_POST['message']);
    $status = 'Pending';

    $query = "INSERT INTO leaves (uid, subject, message, status) VALUES ('$uid', '$subject', '$message', '$status')";
    if (mysqli_query($connection, $query)) {
        echo "<script>alert('Leave applied successfully!');</script>";
    } else {
        echo "<script>alert('Error while applying leave');</script>";
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ETMS</title>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- External CSS -->
    <link rel="stylesheet" href="css/style.css">

    <!-- jQuery Dynamic Content Loading -->
    <script>
$(document).ready(function() {
    $("a[href='task.php']").click(function(e) {
        e.preventDefault();
        $("#right_sidebar").load('task.php');
    });

    $("a[href='view_leave.php']").click(function(e) {
        e.preventDefault();
        $("#right_sidebar").load('view_leave.php');
    });

    $("a[href='apply_leave.php']").click(function(e) {
        e.preventDefault();
        $("#right_sidebar").load('apply_leave.php');
    });
    
    $("a[href='status.php']").click(function(e) {
    e.preventDefault();
    $("#right_sidebar").load('status.php');
});


    $("a[href='user_dashboard.php']").click(function(e) {
        e.preventDefault();
        $("#right_sidebar").html(`
            <h4 style="color: white; margin-bottom: 15px;">Instructions for Employees:</h4>
            <ol>
                <li>All employee should mark their attendance daily</li>
                <li>Everyone must complete tasks assigned to them.</li>
                <li>Kindly maintain decorum of office.</li>
                <li>Keep office and your area neat and clean.</li>
            </ol>
        `);
    });
});
</script>

</head>
<body>
    <!-- Header starts -->
    <div class="row" id="header">
        <div class="col-md-12">
            <div class="col-md-4" style="display: inline-block;">
                <h3>Task management sys</h3>
            </div>
            <div class="col-md-6" style="display: inline-block; text-align: right;">
                <b>Email:</b> <?= isset($_SESSION['user_email']) ? $_SESSION['user_email'] : 'Not set'; ?>
                <span style="margin-left: 25px;"><b>Name:</b> <?= isset($_SESSION['user_name']) ? $_SESSION['user_name'] : 'Not set'; ?></span>
            </div>
        </div>
    </div>
    <!-- Header ends -->

    <div class="row">
        <!-- Sidebar starts -->
        <div class="col-md-2" id="left_sidebar">
            <table class="table">
                <tr>
                    <td id="tt">
                        <a href="user_dashboard.php" type="button" id="logout_link">Dashboard</a>
                    </td>
                </tr>
                <tr>
                    <td id="tt">
                        <a href="task.php" type="button" id="link">Update Task</a>
                    </td>
                </tr>
                <tr>
                    <td id="tt">
                        <a href="apply_leave.php" type="button" id="link">Apply leave</a>
                    </td>
                </tr>
                <tr>
                    <td id="tt">
                        <a href="status.php" type="button" id="link">Leave status</a>
                    </td>
                </tr>
                <tr>
                    <td id="tt">
                        <a href="logout.php" type="button" id="logout_link">Log out</a>
                    </td>
                </tr>
            </table>
        </div>
        <!-- Sidebar ends -->

        <!-- Main content starts -->
        <div class="col-md-10" id="right_sidebar">
            <h4 style="color: white; margin-bottom: 15px;">Instructions for Employees:</h4>
            <ol>
                <li>All employee should mark their attendance daily</li>
                <li>Everyone must complete tasks assigned to them.</li>
                <li>Kindly maintain decorum of office.</li>
                <li>Keep office and your area neat and clean.</li>
            </ol>
        </div>
        <!-- Main content ends -->
    </div>
</body>
</html>
