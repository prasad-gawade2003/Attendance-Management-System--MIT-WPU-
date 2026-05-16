<?php
include 'dbconnection.php';

// --- Database Auto-Setup ---
// This block automatically creates the necessary tables if they don't exist.
$create_teacher_table = "CREATE TABLE IF NOT EXISTS `teacherlogin` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(50) NOT NULL,
  `pass` VARCHAR(50) NOT NULL
)";
mysqli_query($conn, $create_teacher_table);

$check_user = mysqli_query($conn, "SELECT * FROM teacherlogin WHERE name='prasad'");
if ($check_user && mysqli_num_rows($check_user) == 0) {
    mysqli_query($conn, "INSERT INTO `teacherlogin` (name, pass) VALUES ('prasad', 'prasad')");
}

$create_students_table = "CREATE TABLE IF NOT EXISTS `students` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `number` VARCHAR(20),
  `city` VARCHAR(100),
  `rollNo` VARCHAR(50) NOT NULL UNIQUE,
  `attendance` VARCHAR(20) DEFAULT NULL
)";
mysqli_query($conn, $create_students_table);

$create_attendance_table = "CREATE TABLE IF NOT EXISTS `attendance` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `student_id` INT NOT NULL,
  `date` DATE NOT NULL,
  `status` VARCHAR(20) NOT NULL,
  UNIQUE KEY `unique_attendance` (`student_id`, `date`),
  FOREIGN KEY (`student_id`) REFERENCES `students`(`id`) ON DELETE CASCADE
)";
mysqli_query($conn, $create_attendance_table);
// ---------------------------

if (isset($_POST['login'])) {
    $name = $_POST['name'];
    $pass = $_POST['pass'];

    // It's good practice to escape inputs to prevent basic SQL injection
    $name = mysqli_real_escape_string($conn, $name);
    $pass = mysqli_real_escape_string($conn, $pass);

    $sql = "SELECT * FROM teacherlogin WHERE name='$name' AND pass='$pass'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        echo "<script>alert('Login Successful'); window.location='student.php';</script>";
    } else {
        echo "<script>alert('Invalid Username or Password');</script>";
    }
}
?>
<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <!-- FontAwesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <title>Student Management</title>
  </head>
  <body>

    <video autoplay muted loop playsinline id="bg-video">
        <source src="mitdrone.mp4" type="video/mp4">
    </video>
    <div class="video-overlay"></div>

    <div class="heading">
        <img src="mitlogo.png" alt="MIT Logo" class="header-logo">
        <div class="center-clock">
            <div id="clock-date"></div>
            <div id="clock-time"></div>
        </div>
        <div class="social-links">
            <a href="https://www.instagram.com/mitwpuofficial/" target="_blank" class="social-btn instagram-btn" title="Instagram"><i class="fa-brands fa-instagram"></i></a>
            <a href="https://in.linkedin.com/school/mitwpuofficial/" target="_blank" class="social-btn linkedin-btn" title="LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a>
        </div>
        <h1>Attendance Management System</h1>
        <h2 id="school">MIT School OF BUSINESS</h2>
    </div>

    <div class="login" >
        <div class="image">
            <img src="./mitlogo.png" alt="School Logo">
        </div>
        <div class="right">
            <h2 class="login_head">Teacher Login</h2>
            <!-- Added method="POST" and name attributes to inputs -->
            <form action="" method="POST" id="form">
                <input type="text" name="name" id="name" placeholder="Username" required>
                <input type="password" name="pass" id="password" placeholder="Password" required>
                
                <input type="submit" name="login" class="btn btn-primary" id="submit" value="Login">
            </form>
        </div>
    </div>

    <div class="footer">
        <p>&copy; 2026 Prasad Gawade - MCA Management</p>
        <a href="https://github.com/prasad-gawade2003" target="_blank" class="github-footer-link" title="GitHub Profile">
            <i class="fa-brands fa-github"></i>
        </a>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    
    <!-- Removed index.js because login is now handled by PHP above -->

    <!-- Live Date and Time Script -->
    <script>
        function updateLiveClock() {
            const now = new Date();
            const dateOptions = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
            const dateString = now.toLocaleDateString('en-US', dateOptions);
            const timeString = now.toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: true });
            const clockDate = document.getElementById('clock-date');
            const clockTime = document.getElementById('clock-time');
            if (clockDate) clockDate.innerText = dateString;
            if (clockTime) clockTime.innerText = timeString;
        }
        setInterval(updateLiveClock, 1000);
        updateLiveClock();
    </script>
    <!-- Custom Auto-Replied Chatbot 'Charlly' -->
    <div class="chatbot-container">
        <button id="chatbot-toggle" class="chatbot-toggle-btn">
            <i class="fa-solid fa-robot"></i>
        </button>
        <div id="chatbot-window" class="chatbot-window">
            <div class="chatbot-header">
                <span class="chatbot-name">Charlly</span>
                <button class="chatbot-close-btn" onclick="toggleChatbot()">X</button>
            </div>
            <div class="chatbot-messages" id="chatbot-messages">
                <div class="message bot-message">Hello! I'm Charlly, your MIT-WPU assistant. How can I help you today?</div>
            </div>
            <div class="chatbot-input-container">
                <input type="text" id="chatbot-input" placeholder="Type your message...">
                <button id="chatbot-send" class="chatbot-send-btn"><i class="fa-solid fa-paper-plane"></i></button>
            </div>
        </div>
    </div>
    <script src="./chatbot.js"></script>
  </body>
</html>