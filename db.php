<?php
error_reporting(E_ALL); ini_set('display_errors', 1);
$servername = "localhost"; 
$username = "root"; // change if not root
$password = "";     // add your password if you set one
$dbname = "sweetmart";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}
?>
