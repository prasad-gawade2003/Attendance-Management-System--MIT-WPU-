<?php
include 'student_db.php';

$date = date("Y-m-d");

if (isset($_POST['attendance']) && is_array($_POST['attendance'])) {
    foreach ($_POST['attendance'] as $student_id => $status) {

        $student_id = mysqli_real_escape_string($conn, $student_id);
        $status = mysqli_real_escape_string($conn, $status);

        // Check if an attendance record already exists for today
        $check_query = "SELECT id FROM attendance WHERE student_id='$student_id' AND date='$date'";
        $check_result = mysqli_query($conn, $check_query);

        if (mysqli_num_rows($check_result) > 0) {
            // Update the existing record
            mysqli_query($conn, "UPDATE attendance SET status='$status' WHERE student_id='$student_id' AND date='$date'");
        } else {
            // Insert a new record
            mysqli_query($conn, "INSERT INTO attendance (student_id, date, status) VALUES ('$student_id', '$date', '$status')");
        }
    }
}

header("Location: student.php");
exit();
?>