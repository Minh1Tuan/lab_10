<?php
// Database connection settings (XAMPP defaults)
$host     = "localhost";
$user     = "root";
$pwd      = "";
$sql_db   = "week10";

$conn = @mysqli_connect($host, $user, $pwd, $sql_db);
if (!$conn) {
    die("<p>Database connection failure: " . htmlspecialchars(mysqli_connect_error()) . "</p>");
}
?>
