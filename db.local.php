<?php
$host = "localhost";
$user = "phpuser";
$pass = "PhpUser@2026!";
$db   = "login_system";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
