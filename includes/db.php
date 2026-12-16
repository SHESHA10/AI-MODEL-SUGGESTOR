<?php
// ============================================
// Database Connection (XAMPP defaults)
// ============================================
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "ai_model_suggestor";

$conn = mysqli_connect($host, $user, $pass, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
