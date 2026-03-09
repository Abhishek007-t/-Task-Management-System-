<?php
include('connection.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Leave Applications</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- External CSS -->
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="container mt-4" id="right_sidebar">
    <h4 class="text-white mb-4">All Leave Applications</h4>
    <table class="table table-striped table-bordered table-hover bg-white">
    <thead class="table-primary text-dark">
    <tr>
        <th>S.No</th>
        <th>Leave ID</th>
        <th>User ID</th>
        <th>Subject</th>
        <th>Message</th>
        <th>Status</th>
        <th>Action</th>
    </tr>
</thead>
<tbody>
<?php
$query = "SELECT * FROM leaves";
$result = mysqli_query($connection, $query);
$sno = 1;
while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr data-lid='{$row['lid']}'>
            <td>{$sno}</td>
            <td>{$row['lid']}</td>
            <td>{$row['uid']}</td>
            <td>{$row['subject']}</td>
            <td>{$row['message']}</td>
            <td class='status-cell'>{$row['status']}</td>
            <td>
                <a href='#' class='approve-link text-success' data-lid='{$row['lid']}'>Approve</a> | 
                <a href='#' class='reject-link text-danger' data-lid='{$row['lid']}'>Reject</a>
            </td>
          </tr>";
    $sno++;
}
?>
</tbody>
</table>
</div>

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
$(document).ready(function() {
    $(".approve-link, .reject-link").click(function(e) {
        e.preventDefault();
        const lid = $(this).data("lid");
        const status = $(this).hasClass("approve-link") ? "Approved" : "Rejected";
        const row = $(this).closest("tr");

        $.post("update_leave_status.php", { lid: lid, status: status }, function(response) {
            if (response.trim() === "success") {
                row.find(".status-cell").text(status);
            } else {
                alert("Failed to update status.");
            }
        });
    });
});
</script>
</body>
</html>
