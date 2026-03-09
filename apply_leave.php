<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Apply Leave</title>
</head>
<body>
    <div class="container mt-5" id="right_sidebar">
        <h4 class="form-heading">Apply Leave</h4>
        <div class="row">
            <div class="col-md-6">
                <form action="user_dashboard.php" method="post">
                    <!-- Subject Field -->
                    <div class="form-group mb-3">
                        <label for="subject" class="form-label">Subject:</label>
                        <input type="text" name="subject" class="form-control" placeholder="Enter leave subject" required>
                    </div>

                    <!-- Message Field -->
                    <div class="form-group mb-3">
                        <label for="message" class="form-label">Message:</label>
                        <textarea name="message" class="form-control" rows="4" placeholder="Enter leave message" required></textarea>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" name="submit_leave" class="btn btn-primary">Submit Leave</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
