<?php
include('connection.php'); // Connect to database

// Fetch tasks from the database
$query = "SELECT * FROM tasks";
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
                $sno = 1;
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>
                            <td>{$sno}</td>
                            <td>{$row['tid']}</td>
                            <td>{$row['description']}</td>
                            <td>{$row['start_date']}</td>
                            <td>{$row['end_date']}</td>
                            <td>{$row['status']}</td>
                            <td>
                                <a href='edit_task.php?id={$row['tid']}' class='text-warning me-3' style='text-decoration: none;'>Edit</a>
                                <a href='delete_task.php?id={$row['tid']}' class='text-danger' style='text-decoration: none;' onclick=\"return confirm('Are you sure you want to delete this task?');\">Delete</a>
                            </td>
                          </tr>";
                    $sno++;
                }
                ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>
