<?php
require __DIR__ . '/app/bootstrap.php';
require_login();
http_response_code(403);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
  <title>Unauthorized</title>
</head>
<body class="bg-light d-flex justify-content-center align-items-center" style="height:100vh;">
  <div class="text-center">
    <h3 class="text-danger">Access denied</h3>
    <p>You do not have permission to perform this action.</p>
    <a href="dashboard.php" class="btn btn-secondary">Back to Dashboard</a>
  </div>
</body>
</html>
