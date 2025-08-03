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

$roll = $_SESSION['roll_number'];

// Get student name
$nameQuery = $conn->query("SELECT name FROM students_details WHERE roll_number = '$roll'");
$name = $nameQuery->fetch_assoc()['name'] ?? $roll;

// Fetch skill progress
$skills = [];
$skillQuery = $conn->query("SELECT skill_name, progress_percentage FROM skills_progress WHERE roll_number = '$roll'");
while ($row = $skillQuery->fetch_assoc()) {
    $skills[$row['skill_name']] = $row['progress_percentage'];
}

// Fetch marks
$marks = [];
$marksQuery = $conn->query("SELECT subject_name, total_marks FROM marks WHERE roll_number = '$roll'");
while ($row = $marksQuery->fetch_assoc()) {
    $marks[$row['subject_name']] = $row['total_marks'];
}

// Determine weakest skill
$weakSkill = null;
$lowestProgress = 101;
foreach ($skills as $skill => $progress) {
    if ($progress < $lowestProgress) {
        $lowestProgress = $progress;
        $weakSkill = $skill;
    }
}

// Determine lowest subject
$weakSubject = null;
$lowestMark = 101;
foreach ($marks as $subject => $mark) {
    if ($mark < $lowestMark) {
        $lowestMark = $mark;
        $weakSubject = $subject;
    }
}

// Recommendation logic
$recommendation = "Based on your current performance:\n";
if ($weakSkill) {
    $recommendation .= "🔹 Focus more on <b>$weakSkill</b> (Progress: $lowestProgress%).\n";
}
if ($weakSubject) {
    $recommendation .= "🔸 Revise <b>$weakSubject</b> (Marks: $lowestMark).\n";
}
$recommendation .= "📌 Spend 30 mins daily on these topics using the resources below.";

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>AI Skills Recommendations</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@500;600&display=swap" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(to bottom right, #e0f7ff, #c9e4ff);
      margin: 0;
      padding: 40px 20px;
    }

    .container {
      max-width: 950px;
      margin: auto;
      background: #fff;
      padding: 40px;
      border-radius: 20px;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
    }

    h2 {
      text-align: center;
      font-size: 30px;
      color: #2b6cb0;
      margin-bottom: 10px;
    }

    .student {
      text-align: center;
      margin-bottom: 20px;
      font-size: 18px;
      color: #444;
    }

    .recommendation-box {
      background: #f5faff;
      border-left: 6px solid #2b6cb0;
      padding: 20px;
      border-radius: 12px;
      font-size: 17px;
      line-height: 1.6;
      white-space: pre-wrap;
      margin-bottom: 30px;
    }

    .resources {
      background: #f1fbff;
      border-radius: 12px;
      padding: 20px;
      margin-top: 20px;
    }

    .resources h3 {
      color: #1f4e8c;
      margin-bottom: 10px;
    }

    .resources ul {
      padding-left: 20px;
    }

    .resources ul li {
      margin-bottom: 8px;
    }

    .resources a {
      color: #2b6cb0;
      font-weight: 600;
      text-decoration: none;
    }

    .resources a:hover {
      text-decoration: underline;
    }

    .btn {
      display: block;
      width: fit-content;
      margin: 30px auto 0;
      background: #2b6cb0;
      color: white;
      padding: 10px 24px;
      border-radius: 10px;
      text-decoration: none;
      font-weight: bold;
    }

    .btn:hover {
      background: #1f4e8c;
    }

    .chart-container {
      width: 100%;
      max-width: 500px;
      margin: 40px auto 20px;
    }
  </style>
</head>
<body>

<div class="container">
  <h2>💡 AI Skills Recommendations</h2>
  <div class="student"><?= htmlspecialchars($name) ?> (<?= htmlspecialchars($roll) ?>)</div>

  <div class="recommendation-box"><?= $recommendation ?></div>

  <!-- Skills Radar Chart -->
  <?php if (!empty($skills)): ?>
  <div class="chart-container">
    <canvas id="skillsChart"></canvas>
  </div>
  <script>
    const ctx = document.getElementById('skillsChart');
    new Chart(ctx, {
      type: 'radar',
      data: {
        labels: <?= json_encode(array_keys($skills)) ?>,
        datasets: [{
          label: 'Skill Progress (%)',
          data: <?= json_encode(array_values($skills)) ?>,
          backgroundColor: 'rgba(43, 108, 176, 0.2)',
          borderColor: '#2b6cb0',
          borderWidth: 2,
          pointBackgroundColor: '#2b6cb0'
        }]
      },
      options: {
        scales: {
          r: {
            suggestedMin: 0,
            suggestedMax: 100,
            ticks: {
              stepSize: 20
            },
            pointLabels: {
              font: {
                size: 14
              }
            }
          }
        }
      }
    });
  </script>
  <?php endif; ?>

  <!-- Learning Resources -->
  <div class="resources">
    <h3>📚 Recommended Learning Resources</h3>
    <ul>
      <li><a href="https://www.w3schools.com/python/" target="_blank">W3Schools – Python</a></li>
      <li><a href="https://www.geeksforgeeks.org/data-structures/" target="_blank">GeeksforGeeks – DSA</a></li>
      <li><a href="https://www.freecodecamp.org/learn/" target="_blank">FreeCodeCamp – Web Development</a></li>
    </ul>
  </div>

  <a href="main_dashboard.php" class="btn">⬅ Back to Dashboard</a>
</div>

</body>
</html>
