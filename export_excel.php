<?php
$conn = mysqli_connect("localhost","root","","attendance_system");

$month = $_GET['month'];
$year  = $_GET['year'];

header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=attendance_{$month}_{$year}.xls");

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

echo "<table border='1'>";
echo "<tr>
        <th>Name</th>
        <th>Total</th>
        <th>Present</th>
        <th>Absent</th>
        <th>%</th>
      </tr>";

while($row = mysqli_fetch_assoc($result)) {

    $total = $row['total_days'];
    $present = $row['present_days'];
    $absent = $total - $present;
    $percent = ($total > 0) ? ($present/$total)*100 : 0;

    echo "<tr>
        <td>{$row['name']}</td>
        <td>{$total}</td>
        <td>{$present}</td>
        <td>{$absent}</td>
        <td>".round($percent,2)."%</td>
    </tr>";
}

echo "</table>";
?>