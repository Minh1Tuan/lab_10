<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: profile.php");
    exit;
}

$email = trim($_POST['email'] ?? "");

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header("Location: profile.php?edit=1&status=invalid");
    exit;
}

require_once "settings.php";

// Update the logged-in user's email
$stmt = mysqli_prepare($conn, "UPDATE user SET email = ? WHERE username = ?");
mysqli_stmt_bind_param($stmt, "ss", $email, $_SESSION['username']);
$ok = mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);
mysqli_close($conn);

header("Location: profile.php?status=" . ($ok ? "updated" : "error"));
exit;
?>
