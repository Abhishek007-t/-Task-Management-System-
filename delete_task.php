<?php
include('connection.php');

if (isset($_GET['id'])) {
    $tid = intval($_GET['id']);
    $query = "DELETE FROM tasks WHERE tid = $tid";

    if (mysqli_query($connection, $query)) {
        echo "<script>alert('Task deleted successfully!'); window.location.href='admin_dashboard.php';</script>";
    } else {
        echo "<script>alert('Error deleting task.');</script>";
    }
}
?>
