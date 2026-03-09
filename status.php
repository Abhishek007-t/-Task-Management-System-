<?php
include('connection.php');
session_start();

$uid = intval($_SESSION['user_id']);

$query = "SELECT * FROM leaves WHERE uid = '$uid'";
$result = mysqli_query($connection, $query);
?>

<div class="container mt-4" id="right_sidebar">
    <h4 class="text-white mb-4">Your Leave Applications</h4>
    <table class="table table-striped table-bordered table-hover bg-white">
        <thead class="table-primary text-dark">
            <tr>
                <th>S.No</th>
                <th>Subject</th>
                <th>Message</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $sno = 1;
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<tr>
                        <td>{$sno}</td>
                        <td>{$row['subject']}</td>
                        <td>{$row['message']}</td>
                        <td>{$row['status']}</td>
                      </tr>";
                $sno++;
            }
            ?>
        </tbody>
    </table>
</div>
