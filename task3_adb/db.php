<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "adb_2ndsem";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}
// echo "Connected successfully";
?>