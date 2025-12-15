<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BatStateU Cart</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <script>
        setTimeout(function () {
            window.location.href = "public/homepage.php";
        }, 3000);
    </script>

    <style>
        body {
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background-color: #f8f9fa;
            flex-direction: column;
        }

        .logo {
            width: 150px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>

    <div class="text-center">

        <img src="public/assets/images/BSU-Logo.webp" alt="BSU Cart Logo" class="logo">

        <h4>Welcome to BatStateU Cart</h4>
        <div>
            <p class="text-muted">Please wait</p>
            <div class="spinner-border text-danger mb-3" role="status" style="width: 3rem; height: 3rem;">
                <span class="visually-hidden">Loading...</span>
            </div>
        </div>

    </div>

</body>
</html>
