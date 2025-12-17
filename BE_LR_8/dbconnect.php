<?php
$servername = "localhost";
$username = "root";
$password = "zacVy5-hufqew-ciwpad";
$dbname = "imager";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}
?>