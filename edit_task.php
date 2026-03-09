<?php
include('connection.php');

if (isset($_GET['id'])) {
    $tid = intval($_GET['id']);
    $query = "SELECT * FROM tasks WHERE tid = $tid";
    $result = mysqli_query($connection, $query);
    $task = mysqli_fetch_assoc($result);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Task</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- External CSS -->
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container mt-5" id="right_sidebar">
        <h4 class="form-heading">Edit Task</h4>
        <div class="row">
            <div class="col-md-6">
                <form action="update_task.php" method="post" id="edit_task_form">
                    <input type="hidden" name="tid" value="<?php echo $task['tid']; ?>">

                    <div class="form-group mb-3">
                        <label for="description" class="form-label">Task Description:</label>
                        <input type="text" name="description" class="form-control" id="description" value="<?php echo $task['description']; ?>" required>
                    </div>

                    <div class="form-group mb-3">
                        <label for="start_date" class="form-label">Start Date:</label>
                        <input type="date" name="start_date" class="form-control" id="start_date" value="<?php echo $task['start_date']; ?>" required>
                    </div>

                    <div class="form-group mb-3">
                        <label for="end_date" class="form-label">End Date:</label>
                        <input type="date" name="end_date" class="form-control" id="end_date" value="<?php echo $task['end_date']; ?>" required>
                    </div>

                    <div class="form-group mb-3">
                        <label for="status" class="form-label">Status:</label>
                        <input type="text" name="status" class="form-control" id="status" value="<?php echo $task['status']; ?>" required>
                    </div>

                    <button type="submit" name="update_task" class="btn btn-success" id="submit_task">Update Task</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
