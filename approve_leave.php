<?php
include('connection.php');

if (isset($_GET['lid'])) {
    $lid = intval($_GET['lid']);
    $query = "UPDATE leaves SET status='Approved', action='Approved by Admin' WHERE lid='$lid'";
    mysqli_query($connection, $query);
    header("Location: view_leave.php");
    exit();
}
?>
