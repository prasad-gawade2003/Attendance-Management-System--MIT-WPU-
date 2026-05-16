<?php
// Included DB connection for the student database
include 'student_db.php';

$today = date("Y-m-d"); 

// INSERT DATA
if (isset($_POST['add_student'])) {
    $name = ucwords(strtolower(trim($_POST['name'])));
    $number = trim($_POST['number']);
    $city = ucwords(strtolower(trim($_POST['city'])));
    $rollNo = trim($_POST['rollNo']);

    // Check if the Roll No already exists to prevent duplicate entry errors
    $check_stmt = $conn->prepare("SELECT id FROM students WHERE rollNo = ?");
    $check_stmt->bind_param("s", $rollNo);
    $check_stmt->execute();
    $check_result = $check_stmt->get_result();

    if (mysqli_num_rows($check_result) > 0) {
        echo "<script>alert('Error: Student with Roll No. $rollNo already exists!');</script>";
    } else {
        $stmt = $conn->prepare("INSERT INTO students (name, number, city, rollNo) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $name, $number, $city, $rollNo);
        $stmt->execute();
        echo "<script>alert('Student added successfully!'); window.location.href='student.php';</script>";
    }
}

// UPDATE ATTENDANCE STATUS
if (isset($_GET['update_id']) && isset($_GET['status'])) {
    $id = $_GET['update_id'];
    $status = ($_GET['status'] === 'reset') ? null : $_GET['status'];
    
    $stmt = $conn->prepare("UPDATE students SET attendance = ? WHERE id = ?");
    $stmt->bind_param("si", $status, $id);
    $stmt->execute();

    header("Location: student.php");
    exit();
}

// DELETE STUDENT
if (isset($_GET['delete_id'])) {
    $id = $_GET['delete_id'];
    $stmt = $conn->prepare("DELETE FROM students WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    header("Location: student.php");
    exit();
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
        <h1>Attendance Dashboard</h1>
        <h2 id="school">MIT School OF BUSINESS</h2>
        <div class="header-actions">
            <a href="student.php" class="nav-btn active">Dashboard</a>
            <a href="annual_calendar.html" class="nav-btn">Calendar</a>
            <a href="student_policies.html" class="nav-btn">Policies</a>
            <a href="contact_us.html" class="nav-btn">Contact Us</a>
            <a href="https://www.instagram.com/mitwpuofficial/" target="_blank" class="social-btn instagram-btn" title="Instagram"><i class="fa-brands fa-instagram"></i></a>
            <a href="https://in.linkedin.com/school/mitwpuofficial/" target="_blank" class="social-btn linkedin-btn" title="LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a>
        </div>
    </div>

    <div class="studentData">
        <form action="" method="POST" id="form1">
            <input type="text" name="name" placeholder="Name" id="name" required>
            <input type="number" name="number" placeholder="Number" id="number" required>
            <input type="text" name="city" placeholder="City" id="city" required>
            <input type="number" name="rollNo" placeholder="Roll No" id="rollNo" required>
            <input type="submit" name="add_student" class="btn btn-primary" value="Add Student">
        </form>
    </div>

    <div class="table-container">
        <div style="display: flex; justify-content: flex-end; padding: 15px 24px 0 24px;">
            <a href="attendance_report.php">
                <button class="nav-btn" style="background-color: #4f46e5; color: white; border: none;">📊 View Reports</button>
            </a>
        </div>
        <form method="POST" action="save_attendance.php">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Number</th>
                    <th>City</th>
                    <th>Roll No.</th>
                    <th>Attendance</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody id="tbody">
            <?php
            $result = mysqli_query($conn, "SELECT * FROM students");

            if (mysqli_num_rows($result) > 0) {
                $counter = 1;
                while ($row = mysqli_fetch_assoc($result)) {
                    $check = mysqli_fetch_assoc(mysqli_query($conn, "SELECT status FROM attendance WHERE student_id='".$row['id']."' AND date='$today' ORDER BY id DESC LIMIT 1"));
                    $status = $check['status'] ?? '';

                    $p_checked = ($status === 'Present') ? 'checked' : '';
                    $a_checked = ($status === 'Absent') ? 'checked' : '';

                    $displayName = ucwords(strtolower($row['name']));
                    $displayCity = ucwords(strtolower($row['city']));

                    $rowStyle = "";
                    if ($status === 'Present') {
                        $rowStyle = "background-color: rgba(16, 185, 129, 0.15);"; // Light green
                    } elseif ($status === 'Absent') {
                        $rowStyle = "background-color: rgba(239, 68, 68, 0.15);"; // Light red
                    }

                    $attendanceHtml = "
                        <label style='margin-right: 10px; cursor: pointer;'><input type='radio' name='attendance[{$row['id']}]' value='Present' $p_checked required> P</label>
                        <label style='cursor: pointer;'><input type='radio' name='attendance[{$row['id']}]' value='Absent' $a_checked> A</label>
                    ";

                    echo "<tr style='{$rowStyle}'>
                            <td>{$counter}</td>
                            <td>{$displayName}</td>
                            <td>{$row['number']}</td>
                            <td>{$displayCity}</td>
                            <td>{$row['rollNo']}</td>
                            <td class='td6'>$attendanceHtml</td>
                            <td><button class='delete-btn' onclick=\"if(confirm('Are you sure you want to delete {$displayName}?')) window.location.href='student.php?delete_id={$row['id']}'\" title='Delete Student'><i class='fa-solid fa-trash'></i></button></td>
                          </tr>";
                    $counter++;
                }
            } else {
                echo "<tr><td colspan='7' style='text-align:center; padding: 20px; color: #6b7280;'>No students found</td></tr>";
            }
            ?>
            </tbody>
        </table>
        <div style="padding: 20px; text-align: right;">
            <button type="submit" class="btn btn-primary" style="width: auto;">Save Attendance</button>
        </div>
        </form>
    </div>

    <div class="footer">
        <p>&copy; 2026 Prasad Gawade - MCA Management</p>
    </div>
  
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    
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
    <!-- Removed student.js because insertion and listing is now handled by PHP above -->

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