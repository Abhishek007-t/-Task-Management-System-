<?php
include('connection.php');
$tid = intval($_GET['id']);
$query = "SELECT * FROM tasks WHERE tid = $tid";
$result = mysqli_query($connection, $query);
$row = mysqli_fetch_assoc($result); // Fetch the task data
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Task Status</title>
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- External CSS -->
    <link rel="stylesheet" href="css/style.css">

    <style>
        body {
            background-color: #355764; /* Set the background color to #355764 */
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .form-container {
            background-color: rgba(255, 255, 255, 0.8); /* Transparent background */
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            width: 400px;
        }

        .form-heading {
            text-align: center;
            margin-bottom: 20px;
            color: #000000; /* Keep the heading text color as black */
        }

        .btn-success {
            width: 100%;
            background-color: #28a745; /* Keep the same green color for the button */
            border-color: #28a745;
        }

        .btn-success:hover {
            background-color: #218838;
            border-color: #1e7e34;
        }

        select.form-select {
            background-color: #ffffff; /* Keep select background same */
            border-color: #ced4da;
        }
    </style>
</head>
<body>
    
<div class="form-container">
    <h4 class="form-heading">Update Task Status</h4>
    <form method="POST" action="update_status_action.php">
        <input type="hidden" name="tid" value="<?php echo $row['tid']; ?>"> <!-- Send task ID to action script -->

        <div class="mb-4">
            <label for="status" class="form-label">Status</label>
            <select name="status" id="status" class="form-select">
                <option value="In Progress" <?php echo ($row['status'] == 'In Progress') ? 'selected' : ''; ?>>In Progress</option>
                <option value="Completed" <?php echo ($row['status'] == 'Completed') ? 'selected' : ''; ?>>Completed</option>
            </select>
        </div>

        <button type="submit" class="btn btn-success">Update</button>
    </form>
</div>

</body>
</html>
