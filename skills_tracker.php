<?php
session_start();
if (!isset($_SESSION['roll_number'])) {
    echo "<script>alert('Unauthorized access!'); window.location.href = 'index.html';</script>";
    exit();
}

$roll = $_SESSION['roll_number'];
$conn = new mysqli("localhost", "root", "", "learning_tracker");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get student name
$nameQuery = $conn->query("SELECT name FROM students_details WHERE roll_number = '$roll'");
$studentName = ($nameQuery && $nameQuery->num_rows > 0) ? $nameQuery->fetch_assoc()['name'] : $roll;

// Get skill data
$sql = "SELECT skill_name, progress_percentage FROM skills_progress WHERE roll_number = '$roll'";
$result = $conn->query($sql);

$skills = [];
$percentages = [];

while ($row = $result->fetch_assoc()) {
    $skills[] = $row['skill_name'];
    $percentages[] = $row['progress_percentage'];
}

// Find max and min indexes
$maxIndex = array_search(max($percentages), $percentages);
$minIndex = array_search(min($percentages), $percentages);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Skill Progress Tracker</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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

    h2 {
      text-align: center;
      color: #1f4e8c;
      font-size: 26px;
      margin-bottom: 20px;
    }

    .roll-label {
      text-align: center;
      font-size: 16px;
      color: #555;
      margin-bottom: 30px;
    }

    .progress-section {
      max-width: 800px;
      margin: auto;
      background: white;
      padding: 30px;
      border-radius: 20px;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
    }

    .skill {
      margin-bottom: 25px;
    }

    .skill-name {
      font-weight: 600;
      margin-bottom: 6px;
    }

    .progress-bar {
      height: 20px;
      background: #ddd;
      border-radius: 10px;
      overflow: hidden;
    }

    .progress-fill {
      height: 100%;
      text-align: right;
      padding-right: 10px;
      color: white;
      font-size: 13px;
      line-height: 20px;
      border-radius: 10px;
    }

    .highlight-max {
      background-color: #38a169 !important; /* green */
    }

    .highlight-min {
      background-color: #e53e3e !important; /* red */
    }

    .default-fill {
      background-color: #2b6cb0;
    }

    .chart-container {
      max-width: 500px;
      margin: 40px auto 0;
    }
  </style>
</head>
<body>

  <div class="top-bar">
    <a href="main_dashboard.php">🏠 Home</a>
    <a href="logout.php">🚪 Logout</a>
  </div>

  <h2>📘 <?= htmlspecialchars($studentName) ?>'s Skill Progress</h2>
  <div class="roll-label">(Roll Number: <?= $roll ?>)</div>

  <div class="progress-section">
    <?php foreach ($skills as $index => $skill): 
      $progress = $percentages[$index];
      $fillClass = "default-fill";
      if ($index === $maxIndex) $fillClass = "highlight-max";
      if ($index === $minIndex) $fillClass = "highlight-min";
    ?>
      <div class="skill">
        <div class="skill-name"><?= htmlspecialchars($skill) ?></div>
        <div class="progress-bar">
          <div class="progress-fill <?= $fillClass ?>" style="width: <?= $progress ?>%;">
            <?= $progress ?>%
          </div>
        </div>
      </div>
    <?php endforeach; ?>

    <div class="chart-container">
      <canvas id="skillsChart"></canvas>
    </div>
  </div>

  <script>
    const ctx = document.getElementById('skillsChart').getContext('2d');
    const skillsChart = new Chart(ctx, {
      type: 'pie',
      data: {
        labels: <?= json_encode($skills) ?>,
        datasets: [{
          label: 'Skill Progress',
          data: <?= json_encode($percentages) ?>,
          backgroundColor: [
            '#2b6cb0',
            '#63b3ed',
            '#76e4f7',
            '#9ae6b4',
            '#f6ad55'
          ],
          borderColor: '#fff',
          borderWidth: 2
        }]
      },
      options: {
        responsive: true,
        plugins: {
          legend: {
            position: 'bottom',
            labels: {
              font: {
                size: 14
              }
            }
          }
        }
      }
    });
  </script>

</body>
</html>
