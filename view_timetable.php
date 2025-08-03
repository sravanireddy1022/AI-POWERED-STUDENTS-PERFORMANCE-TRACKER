<?php
session_start();
if (!isset($_SESSION['roll_number'])) {
  echo "<script>alert('Unauthorized access!'); window.location.href = 'index.html';</script>";
  exit();
}

$conn = new mysqli("localhost", "root", "", "learning_tracker");
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// Get the student's year and department
$roll = $_SESSION['roll_number'];
$studentQuery = $conn->query("SELECT year, department FROM students_details WHERE roll_number = '$roll'");
$student = $studentQuery->fetch_assoc();
$year = $student['year'];
$department = $student['department'];

$timetableResult = $conn->query("SELECT * FROM timetable WHERE year = '$year' AND department = '$department'");
$timetable = [];
while ($row = $timetableResult->fetch_assoc()) {
  $timetable[] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>View Timetable</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <style>
    * {
      font-family: 'Poppins', sans-serif;
      box-sizing: border-box;
    }

    body {
      margin: 0;
      padding: 40px 20px;
      background: linear-gradient(to bottom right, #e0f7ff, #c9e4ff);
      color: #333;
    }

    .top-bar {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 30px;
    }

    .top-bar a {
      background: #2b6cb0;
      color: white;
      padding: 10px 20px;
      border-radius: 20px;
      text-decoration: none;
      font-weight: 600;
    }

    .top-bar a:hover {
      background: #1f4e8c;
    }

    .page-title {
      text-align: center;
      font-size: 28px;
      font-weight: 600;
      color: #1f4e8c;
      margin-bottom: 20px;
    }

    .timetable-wrapper {
      max-width: 1200px;
      margin: auto;
      background: white;
      padding: 30px;
      border-radius: 20px;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
      overflow-x: auto;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      min-width: 800px;
    }

    th, td {
      padding: 12px;
      text-align: center;
      border: 1px solid #ddd;
    }

    th {
      background-color: #2b6cb0;
      color: white;
      font-weight: 600;
    }

    td {
      font-size: 13px;
      line-height: 1.6;
    }

    td b {
      color: #2b6cb0;
    }

    tr:hover {
      background-color: #f0faff;
    }

    .extra-info {
      margin-top: 6px;
      font-size: 11px;
      color: #555;
      background: #eef6ff;
      border-radius: 6px;
      padding: 4px;
    }
  </style>
</head>
<body>
  <div class="top-bar">
    <a href="main_dashboard.php">🏠 Home</a>
    <a href="logout.php">🚪 Logout</a>
  </div>

  <div class="page-title">📘 Timetable for <?php echo "$year - $department"; ?></div>

  <div class="timetable-wrapper">
    <table>
      <thead>
        <tr>
          <th>Day</th>
          <th>Period 1<br>9:00 - 10:00</th>
          <th>Period 2<br>10:00 - 11:00</th>
          <th>Period 3<br>11:00 - 12:00</th>
          <th>Period 4<br>12:00 - 1:00</th>
          <th>Lunch<br>1:00 - 2:00</th>
          <th>Period 5<br>2:00 - 3:00</th>
          <th>Period 6<br>3:00 - 4:00</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($timetable as $day): ?>
          <tr>
            <td><b><?= $day['day'] ?></b></td>
            <?php for ($i = 1; $i <= 4; $i++): ?>
              <td>
                <div><b><?= $day["period{$i}_subject"] ?></b></div>
                <div>(<?= $day["period{$i}_code"] ?>)</div>
                <div><?= $day["period{$i}_faculty"] ?></div>
                <div class="extra-info">Room: <?= rand(101, 120) ?> | Type: <?= (rand(0,1) ? "Theory" : "Lab") ?></div>
                <div class="extra-info">📚 Notes: Chapter <?= rand(1,10) ?></div>
              </td>
            <?php endfor; ?>
            <td style="background-color: #f0f0f0; font-weight: bold; color: #888;">Lunch</td>
            <?php for ($i = 5; $i <= 6; $i++): ?>
              <td>
                <div><b><?= $day["period{$i}_subject"] ?></b></div>
                <div>(<?= $day["period{$i}_code"] ?>)</div>
                <div><?= $day["period{$i}_faculty"] ?></div>
                <div class="extra-info">Room: <?= rand(121, 135) ?> | Type: <?= (rand(0,1) ? "Theory" : "Lab") ?></div>
                <div class="extra-info">🧪 Activity: <?= (rand(0,1) ? "Demo" : "Discussion") ?></div>
              </td>
            <?php endfor; ?>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</body>
</html>
