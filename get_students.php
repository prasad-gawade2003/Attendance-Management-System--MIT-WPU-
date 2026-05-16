<?php
// Database connection credentials
$servername = "localhost";
$username = "root"; 
$password = ""; 
$dbname = "attendance_system";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// Query to select all students
$sql = "SELECT * FROM students";
$result = $conn->query($sql);

$students = array();
if ($result->num_rows > 0) {
  while($row = $result->fetch_assoc()) {
    $students[] = $row;
  }
}

// Return the results as JSON
header('Content-Type: application/json');
echo json_encode($students);

$conn->close();
?>