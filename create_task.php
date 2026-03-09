<?php 
include('connection.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Task</title>
     <!-- jquery file -->
     <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
 <!-- External css -->
 <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="container mt-5" id="right_sidebar">
    <h4 class="form-heading">Create New Task</h4>
    <div class="row">
        <div class="col-md-6">
        <form action="admin_dashboard.php" method="post" id="create_task_form">
                <!-- Select User -->
                <div class="form-group mb-3">
                    <label for="user" class="form-label">Select User:</label>
                    <select name="user_id" class="form-control" id="user_select" required>
                        <option value="">-- Select --</option>
                        <?php
                        $query = "SELECT id, name FROM users";
                        $result = mysqli_query($connection, $query);
                        while ($row = mysqli_fetch_assoc($result)) {
                            echo "<option value='{$row['id']}'>{$row['name']}</option>";
                        }
                        ?>
                    </select>
                </div>

                <!-- Task Description -->
                <div class="form-group mb-3">
                    <label for="description" class="form-label">Assign Task (Description):</label>
                    <textarea name="task_description" class="form-control" id="task_description" rows="4" placeholder="Mention the task" required></textarea>
                </div>

                <!-- Start Date -->
                <div class="form-group mb-3">
                    <label for="start_date" class="form-label">Start Date:</label>
                    <input type="date" name="start_date" class="form-control" id="start_date" required>
                </div>

                <!-- End Date -->
                <div class="form-group mb-3">
                    <label for="end_date" class="form-label">Submission Date:</label>
                    <input type="date" name="end_date" class="form-control" id="end_date" required>
                </div>

                <!-- Submit Button -->
                <button type="submit" name="submit_task" class="btn btn-success" id="submit_task">Assign Task</button>

            </form>
        </div>
    </div>
</div>

</body>
</html>
