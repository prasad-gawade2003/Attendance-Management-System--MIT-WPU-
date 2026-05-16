<?php
include 'student_db.php';

// Get filter values
$month = isset($_GET['month']) ? $_GET['month'] : date('m');
$year  = isset($_GET['year']) ? $_GET['year'] : date('Y');

// Fetch data
$query = "
SELECT 
    s.name,
    COUNT(a.id) as total_days,
    SUM(a.status='Present') as present_days
FROM students s
LEFT JOIN attendance a 
ON s.id = a.student_id 
AND MONTH(a.date) = '$month'
AND YEAR(a.date) = '$year'
GROUP BY s.id
";

$result = mysqli_query($conn, $query);

$names = [];
$percentages = [];
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <title>Attendance Report - Student Management</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
        <h1>Attendance Analysis</h1>
        <h2 id="school">MIT School OF BUSINESS</h2>
        <div class="header-actions">
            <a href="student.php" class="nav-btn">Dashboard</a>
            <a href="annual_calendar.html" class="nav-btn">Calendar</a>
            <a href="student_policies.html" class="nav-btn">Policies</a>
            <a href="contact_us.html" class="nav-btn">Contact Us</a>
            <a href="https://www.instagram.com/mitwpuofficial/" target="_blank" class="social-btn instagram-btn" title="Instagram"><i class="fa-brands fa-instagram"></i></a>
            <a href="https://in.linkedin.com/school/mitwpuofficial/" target="_blank" class="social-btn linkedin-btn" title="LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a>
        </div>
    </div>

    <div class="studentData">
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 20px;">
            <form method="GET" id="form1" style="margin: 0; flex: 1; max-width: 800px;">
                <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap; width: 100%;">
                    <span style="font-weight: 600; color: #4b5563;">Select Period:</span>
                    <select name="month" id="month" style="padding: 12px; border: 1px solid #d1d5db; border-radius: 8px; flex: 1;">
                        <?php for($m=1;$m<=12;$m++){ ?>
                        <option value="<?php echo $m; ?>" <?php if($m==$month) echo 'selected'; ?>>
                            <?php echo date('F', mktime(0, 0, 0, $m, 1)); ?>
                        </option>
                        <?php } ?>
                    </select>
                    <input type="number" name="year" value="<?php echo $year; ?>" style="flex: 1;">
                    <input type="submit" class="btn btn-primary" value="Generate Report" style="flex: 0 1 auto;">
                </div>
            </form>
            <a href="export_excel.php?month=<?php echo $month; ?>&year=<?php echo $year; ?>" class="nav-btn" style="background-color: #10b981; color: white; border: none; padding: 12px 20px; white-space: nowrap;">📥 Export Excel</a>
        </div>
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Student Name</th>
                    <th>Total Days</th>
                    <th>Present</th>
                    <th>Absent</th>
                    <th>Attendance %</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = mysqli_fetch_assoc($result)) {
                    $total = $row['total_days'];
                    $present = $row['present_days'];
                    $absent = $total - $present;
                    $percent = ($total > 0) ? ($present/$total)*100 : 0;

                    $displayName = ucwords(strtolower($row['name']));
                    $names[] = $displayName;
                    $percentages[] = round($percent, 2);
                ?>
                <tr>
                    <td style="font-weight: 600;"><?php echo $displayName; ?></td>
                    <td><?php echo $total; ?></td>
                    <td style="color: #059669; font-weight: 600;"><?php echo $present; ?></td>
                    <td style="color: #dc2626; font-weight: 600;"><?php echo $absent; ?></td>
                    <td>
                        <div style="display: flex; align-items: center; gap: 10px;">
                            <div style="flex-grow: 1; background: #e5e7eb; height: 8px; border-radius: 4px; overflow: hidden;">
                                <div style="width: <?php echo $percent; ?>%; background: #4f46e5; height: 100%;"></div>
                            </div>
                            <span style="min-width: 45px;"><?php echo round($percent, 2); ?>%</span>
                        </div>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

    <div class="content-container" style="margin-bottom: 50px; max-width: 1200px;">
        <h3 style="text-align: center; border-bottom: none;">Visual Representation</h3>
        <div style="display: flex; flex-wrap: wrap; gap: 20px; justify-content: center; background: white; padding: 20px; border-radius: 12px; margin-top: 20px;">
            <div style="flex: 1 1 30%; min-width: 300px;">
                <h5 style="text-align: center; color: #4b5563; margin-bottom: 15px; font-size: 16px;">Bar Chart</h5>
                <canvas id="barChart"></canvas>
            </div>
            <div style="flex: 1 1 30%; min-width: 300px;">
                <h5 style="text-align: center; color: #4b5563; margin-bottom: 15px; font-size: 16px;">Line Chart</h5>
                <canvas id="lineChart"></canvas>
            </div>
            <div style="flex: 1 1 30%; min-width: 300px; max-width: 350px;">
                <h5 style="text-align: center; color: #4b5563; margin-bottom: 15px; font-size: 16px;">Pie Chart</h5>
                <div style="position: relative; width: 100%; height: 220px; display: flex; justify-content: center;">
                    <canvas id="pieChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="footer">
        <p>&copy; 2026 Prasad Gawade - MCA Management</p>
    </div>

<script>
const labelsData = <?php echo json_encode($names); ?>;
const percentagesData = <?php echo json_encode($percentages); ?>;

// Vibrant color palette for the Pie Chart slices
const pieColors = [
    'rgba(79, 70, 229, 0.8)', 'rgba(16, 185, 129, 0.8)', 'rgba(239, 68, 68, 0.8)',
    'rgba(245, 158, 11, 0.8)', 'rgba(59, 130, 246, 0.8)', 'rgba(236, 72, 153, 0.8)',
    'rgba(139, 92, 246, 0.8)', 'rgba(14, 165, 233, 0.8)', 'rgba(244, 63, 94, 0.8)'
];

// 1. Bar Chart
new Chart(document.getElementById("barChart"), {
    type: 'bar',
    data: {
        labels: labelsData,
        datasets: [{
            label: 'Attendance %',
            data: percentagesData,
            backgroundColor: 'rgba(79, 70, 229, 0.7)',
            borderColor: 'rgba(79, 70, 229, 1)',
            borderWidth: 1,
            borderRadius: 4
        }]
    },
    options: {
        responsive: true,
        scales: { y: { beginAtZero: true, max: 100, grid: { display: false } }, x: { grid: { display: false } } }
    }
});

// 2. Line Chart
new Chart(document.getElementById("lineChart"), {
    type: 'line',
    data: {
        labels: labelsData,
        datasets: [{
            label: 'Attendance %',
            data: percentagesData,
            borderColor: 'rgba(16, 185, 129, 1)',
            backgroundColor: 'rgba(16, 185, 129, 0.2)',
            borderWidth: 2,
            fill: true,
            tension: 0.3
        }]
    },
    options: {
        responsive: true,
        scales: { y: { beginAtZero: true, max: 100, grid: { display: false } }, x: { grid: { display: false } } }
    }
});

// 3. Pie Chart
new Chart(document.getElementById("pieChart"), {
    type: 'pie',
    data: {
        labels: labelsData,
        datasets: [{
            label: 'Attendance %',
            data: percentagesData,
            backgroundColor: pieColors,
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false
    }
});
</script>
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
  </body>
</html>