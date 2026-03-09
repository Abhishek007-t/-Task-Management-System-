<?php
include('connection.php');

// Check if the form was submitted using POST method
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $tid = intval($_POST['tid']); // Task ID
    $status = $_POST['status']; // New status from the form

    // Validate the status to make sure it's either 'In Progress' or 'Completed'
    if ($status == 'In Progress' || $status == 'Completed') {
        // Update the task status in the database
        $update_query = "UPDATE tasks SET status = '" . mysqli_real_escape_string($connection, $status) . "' WHERE tid = $tid";
        
        if (mysqli_query($connection, $update_query)) {
            // Successfully updated, redirect to a confirmation page or back to the task management page
            echo "<script>alert('Task status updated successfully!'); window.location.href='user_dashboard.php';</script>";
        } else {
            // Error updating task status
            echo "<script>alert('Error updating task status.'); window.location.href='user_dashboard.php';</script>";
        }
    } else {
        // Invalid status
        echo "<script>alert('Invalid status.'); window.location.href='user_dashboard.php';</script>";
    }
} else {
    // Redirect if the form is not accessed via POST
    header("Location: user_dashboard.php");
    exit();
}
?>
