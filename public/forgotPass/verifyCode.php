<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Verify Code</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="d-flex justify-content-center align-items-center vh-100">
  <div class="card p-4 shadow" style="width: 350px;">
    <h4 class="mb-3">Enter Verification Code</h4>
    <form action="resetpass.php" method="POST">
      <div class="mb-3">
        <input type="text" name="code" class="form-control" placeholder="Enter code" required>
      </div>
      <button class="btn btn-primary w-100">Verify</button>
    </form>
  </div>
</body>
</html>
