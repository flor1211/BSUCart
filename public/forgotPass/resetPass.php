
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Reset Password</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="d-flex justify-content-center align-items-center vh-100">
  <div class="card p-4 shadow" style="width: 350px;">
    <h4 class="mb-3">Reset Password</h4>
    <form action="actions/do_reset.php" method="POST">
      <div class="mb-3">
        <input type="password" name="password" class="form-control" placeholder="New Password" required>
      </div>
      <button class="btn btn-primary w-100">Save Password</button>
    </form>
  </div>
</body>
</html>
