
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Processing Order | BSU Cart</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        html, body {
            height: 100%;
            margin: 0;
            padding: 0;
        }

        body {
            background-color: #f8f9fa;
            font-family: 'Poppins', sans-serif;
        }

        .loading-container {
            height: calc(100vh - 56px);
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column;
        }

        .spinner-border {
            width: 3rem;
            height: 3rem;
        }

        .navbar {
            background-color: rgb(220, 53, 69) !important; 
        }

        .navbar .nav-link {
                color: white !important;
        }

        .navbar .nav-link:hover {
                font-weight: bold;
        }
    </style>
    <script>

    </script>
</head>
<body>
    <nav class="navbar navbar-expand-lg py-1">
        <div class="container">
            <a class="navbar-brand nav-link text-white" href="homepage.php">
            <i class="bi bi-cart3"></i> BSU Cart
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                <a class="nav-link" href="./cart.php"> Cart</a>
                </li>
                <li class="nav-item">
                <a class="nav-link" href="./account.php"> Account</a>
                </li>
                <li class="nav-item">
                <a class="nav-link" href="./signIn.php"><i class="bi bi-person-circle"></i> Sign In</a>
                </li>
            </ul>
            </div>
        </div>
    </nav>
    <div class="container">
        <div class="loading-container text-center">
        <div class="spinner-border text-danger" role="status">
            <span class="visually-hidden">Loading...</span>
        </div>
        <h4 class="mt-4">Processing your order...</h4>
        <p class="text-muted">Please wait while we finalize your checkout. Do not refresh or leave the site!</p>
        </div>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", () => {

            fetch("../../api/checkout/online/updateOrder.php", {
                method: "POST"
            })
            .then(res => res.json())
            .then(data => {
                console.log(data);
                if (data.success) {
                    window.location.href = data.redirect;
                } else {
                    window.location.href = "../../public/checkout/failedCheckout.php";
                }
            })
            .catch(() => {
                window.location.href = "../../public/checkout/failedCheckout.php";
            });

        });
    </script>
</body>
</html>
