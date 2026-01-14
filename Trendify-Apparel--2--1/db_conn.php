<?php
// Settings para sa XAMPP (Default values ito)
$servername = "localhost";
$username = "root";
$password = ""; // Walang password ang default na XAMPP, iwan itong blanko
$dbname = "trendify_db"; // Ito ang pangalan ng database na ginawa natin sa Step 1

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection (Optional: Para malaman kung may error)
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>