<?php
$servername = "localhost";
$username = "root"; // your db username
$password = ""; // your db password
$dbname = "smarthire";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname, 3313);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>