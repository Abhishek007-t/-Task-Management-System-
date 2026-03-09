<?php
include('connection.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['lid'], $_POST['status'])) {
    $lid = intval($_POST['lid']);
    $status = mysqli_real_escape_string($connection, $_POST['status']);

    // Validate status
    if ($status !== 'Approved' && $status !== 'Rejected') {
        echo "error";
        exit();
    }

    $query = "UPDATE leaves SET status='$status' WHERE lid='$lid'";
    if (mysqli_query($connection, $query)) {
        echo "success";
    } else {
        echo "error";
    }
}
?>
