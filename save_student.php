<?php
// Database connection credentials (default for XAMPP)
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

// Get the JSON data sent from JavaScript fetch API
$data = json_decode(file_get_contents('php://input'), true);

if($data) {
    $name = $conn->real_escape_string($data['name']);
    $number = $conn->real_escape_string($data['number']);
    $city = $conn->real_escape_string($data['city']);
    $rollNo = $conn->real_escape_string($data['rollNo']);

    $sql = "INSERT INTO students (name, number, city, rollNo) VALUES ('$name', '$number', '$city', '$rollNo')";

    if ($conn->query($sql) === TRUE) {
      echo "Student saved to database successfully!";
    } else {
      echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

$conn->close();
?>