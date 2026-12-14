<?php
session_start();

// Only logged-in users can see this page
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

require_once "settings.php";

$stmt = mysqli_prepare($conn, "SELECT username, email FROM user WHERE username = ?");
mysqli_stmt_bind_param($stmt, "s", $_SESSION['username']);
mysqli_stmt_execute($stmt);
$user = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
mysqli_stmt_close($stmt);
mysqli_close($conn);

if (!$user) {
    // Account no longer exists: end the session
    session_destroy();
    header("Location: login.php");
    exit;
}

$editing = isset($_GET['edit']);
$status  = $_GET['status'] ?? "";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile</title>
</head>
<body>
    <h1>Welcome, <?php echo htmlspecialchars($user['username']); ?>!</h1>

    <?php if ($status === "updated"): ?>
        <p style="color: green;">Your email has been updated.</p>
    <?php elseif ($status === "invalid"): ?>
        <p style="color: red;">Please enter a valid email address.</p>
    <?php elseif ($status === "error"): ?>
        <p style="color: red;">Something went wrong. Your email was not updated.</p>
    <?php endif; ?>

    <h2>Your details</h2>
    <p><strong>Username:</strong> <?php echo htmlspecialchars($user['username']); ?></p>
    <p>
        <strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?>
        <?php if (!$editing): ?>
            <form method="get" action="profile.php" style="display: inline;">
                <input type="hidden" name="edit" value="1">
                <input type="submit" value="Edit">
            </form>
        <?php endif; ?>
    </p>

    <?php if ($editing): ?>
        <h2>Edit Profile</h2>
        <form method="post" action="update_profile.php">
            <p>
                <label for="email">New email:</label>
                <input type="email" id="email" name="email"
                       value="<?php echo htmlspecialchars($user['email']); ?>" required>
            </p>
            <p>
                <input type="submit" value="Save">
                <a href="profile.php">Cancel</a>
            </p>
        </form>
    <?php endif; ?>

    <p><a href="logout.php">Log out</a></p>
</body>
</html>
