<?php
session_start();

if (isset($_SESSION['buy_now'])) {
    unset($_SESSION['buy_now']);
    header("Location: /bsucart/public/homepage.php");
    exit;
}
?>