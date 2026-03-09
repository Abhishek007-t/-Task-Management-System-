<?php
session_start();
include('connection.php');

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: user_login.php");
    exit();
}

$user_id = intval($_SESSION['user_id']);

// Fetch tasks assigned to the logged-in user
$query = "SELECT * FROM tasks WHERE uid = $user_id";
$result = mysqli_query($connection, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Tasks</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- External CSS -->
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="container mt-4" id="right_sidebar">
    <h4 class="form-heading">All Assigned Tasks</h4>
    <div class="table-responsive">
        <table class="table table-bordered table-striped bg-light mt-3">
            <thead class="table-dark">
                <tr>
                    <th>S.No</th>
                    <th>Task ID</th>
                    <th>Description</th>
                    <th>Start Date</th>
                    <th>End Date</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $serial = 1;
                if (mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo "<tr>";
                        echo "<td>{$serial}</td>";
                        echo "<td>{$row['tid']}</td>";
                        echo "<td>{$row['description']}</td>";
                        echo "<td>{$row['start_date']}</td>";
                        echo "<td>{$row['end_date']}</td>";
                        echo "<td>{$row['status']}</td>";
                        echo "<td>
                             <a href='update_status.php?id={$row['tid']}' style='color: blue; text-decoration:none;'>Update</a>
                              </td>";
                        echo "</tr>";
                        $serial++;
                    }
                } else {
                    echo "<tr><td colspan='7' class='text-center'>No tasks assigned.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>
