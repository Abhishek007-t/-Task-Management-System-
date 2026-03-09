<?php
include('connection.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tid = intval($_POST['tid']);
    $description = mysqli_real_escape_string($connection, $_POST['description']);
    $start = mysqli_real_escape_string($connection, $_POST['start_date']);
    $end = mysqli_real_escape_string($connection, $_POST['end_date']);
    $status = mysqli_real_escape_string($connection, $_POST['status']);

    $update = "UPDATE tasks SET description='$description', start_date='$start', end_date='$end', status='$status' WHERE tid=$tid";
    if (mysqli_query($connection, $update)) {
        echo "<script>alert('Task updated successfully!'); window.location.href='admin_dashboard.php';</script>";
    } else {
        echo "<script>alert('Error updating task.');</script>";
    }
}
?>
