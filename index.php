<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BSU Cart</title>

        <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

</head>
<body>
    <a class="btn btn-secondary" href="public/signIn.php">Sign In</a>
    <a class="btn btn-danger" href="public/forgotPass/forgotPass.php">Forgot Password</a>

    <a class="btn btn-success" href="public/signUp.php">Sign Up</a>

    <a class="btn btn-dark" href="public/homepage.php">Homepage</a>
    <a class="btn btn-warning" href="public/product.php">Products</a>
    <a class="btn btn-primary" href="public/cart.php">Cart</a>

    <a class="btn btn-secondary" href="public/admin/dashboard.php">Admin</a>
    <a class="btn btn-danger" href="public/staff/dashboard.php">Staff</a>

    <a class="btn btn-warming" href="api/sendSMS.php">Send</a>

    <form id="smsForm">
        <input type="text" name="to" placeholder="+639XXXXXXXXX" required>
        <input type="text" name="message" placeholder="Your message" required>
        <button type="submit">Send SMS</button>
    </form>

    <div id="response"></div>

    <script>
        document.getElementById('smsForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            const formData = new FormData(e.target);

            const res = await fetch('api/sendSMS.php', {
                method: 'POST',
                body: formData
            });

            const data = await res.json();
            document.getElementById('response').innerHTML = data.success
                ? '<span style="color:green;">SMS sent successfully!</span>'
                : '<span style="color:red;">Error: ' + data.response + '</span>';
        });
    </script>


</body>
</html>