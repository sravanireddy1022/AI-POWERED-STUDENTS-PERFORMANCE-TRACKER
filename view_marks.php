<?php
session_start();

// Ensure student is logged in
if (!isset($_SESSION['roll_number'])) {
    echo "<script>alert('Unauthorized access!'); window.location.href = 'index.html';</script>";
    exit();
}

$roll_number = $_SESSION['roll_number'];
$conn = new mysqli("localhost", "root", "", "learning_tracker");

// Connection check
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get student name
$studentRes = $conn->query("SELECT name FROM students_details WHERE roll_number = '$roll_number'");
$student = $studentRes->fetch_assoc();
$name = $student['name'] ?? 'Student';

// Get marks
$marksQuery = "SELECT * FROM marks WHERE roll_number = '$roll_number'";
$marksResult = $conn->query($marksQuery);

// Prepare chart data arrays
$subjects = [];
$internal = [];
$external = [];
$total = [];

if ($marksResult->num_rows > 0) {
    $marksResult->data_seek(0); // Reset pointer for loop
    while ($row = $marksResult->fetch_assoc()) {
        $subjects[] = $row['subject_name'];
        $internal[] = $row['internal_marks'];
        $external[] = $row['external_marks'];
        $total[] = $row['total_marks'];
    }
    $marksResult->data_seek(0); // Reset pointer again for table
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>View Marks - AI Learning Tracker</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <style>
    * {
      box-sizing: border-box;
      font-family: 'Poppins', sans-serif;
    }

    body {
      margin: 0;
      padding: 0;
      background: linear-gradient(to bottom right, #e0f7ff, #c9e4ff);
      color: #333;
      padding: 40px 20px;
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
      border-radius: 25px;
      text-decoration: none;
      font-weight: 600;
      transition: background 0.3s ease;
    }

    .top-bar a:hover {
      background: #1f4e8c;
    }

    .title {
      text-align: center;
      font-size: 28px;
      font-weight: 600;
      color: #1f4e8c;
      margin-bottom: 10px;
    }

    .student-info {
      text-align: center;
      font-size: 17px;
      margin-bottom: 30px;
      color: #444;
    }

    .marks-card {
      max-width: 950px;
      margin: auto;
      background: white;
      border-radius: 20px;
      padding: 30px;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 15px;
    }

    th, td {
      padding: 12px 15px;
      text-align: center;
      border-bottom: 1px solid #ddd;
    }

    th {
      background-color: #2b6cb0;
      color: white;
      font-size: 16px;
    }

    tr:hover {
      background-color: #f0f7ff;
    }

    .no-marks {
      text-align: center;
      color: #c62828;
      font-weight: bold;
      font-size: 16px;
      margin-top: 20px;
    }

    .grade-A {
      color: green;
      font-weight: 600;
    }
    .grade-B {
      color: #1976d2;
      font-weight: 600;
    }
    .grade-C {
      color: #ffa000;
      font-weight: 600;
    }
    .grade-D {
      color: red;
      font-weight: 600;
    }

    canvas {
      max-width: 100%;
      margin-top: 50px;
    }
  </style>
</head>
<body>

  <div class="top-bar">
    <a href="main_dashboard.php">🏠 Home</a>
    <a href="logout.php">🚪 Logout</a>
  </div>

  <div class="title">📊 Student Marks Report</div>

  <div class="student-info">
    Welcome <strong><?= htmlspecialchars($name) ?></strong> <br />
    Roll Number: <strong><?= htmlspecialchars($roll_number) ?></strong>
  </div>

  <div class="marks-card">
    <?php if ($marksResult->num_rows > 0): ?>
      <table>
        <tr>
          <th>Year</th>
          <th>Semester</th>
          <th>Subject Name</th>
          <th>Subject Code</th>
          <th>Internal</th>
          <th>External</th>
          <th>Total</th>
          <th>Grade</th>
        </tr>
        <?php while ($row = $marksResult->fetch_assoc()): 
          $gradeClass = 'grade-' . substr($row['grade'], 0, 1); ?>
          <tr>
            <td><?= $row['year'] ?></td>
            <td><?= $row['semester'] ?></td>
            <td><?= $row['subject_name'] ?></td>
            <td><?= $row['subject_code'] ?></td>
            <td><?= $row['internal_marks'] ?></td>
            <td><?= $row['external_marks'] ?></td>
            <td><?= $row['total_marks'] ?></td>
            <td class="<?= $gradeClass ?>"><?= $row['grade'] ?></td>
          </tr>
        <?php endwhile; ?>
      </table>

      <!-- Chart Section -->
      <canvas id="barChart" height="150"></canvas>
      <canvas id="lineChart" height="150"></canvas>

      <script>
        const subjects = <?= json_encode($subjects) ?>;
        const internalMarks = <?= json_encode($internal) ?>;
        const externalMarks = <?= json_encode($external) ?>;
        const totalMarks = <?= json_encode($total) ?>;

        new Chart(document.getElementById('barChart'), {
          type: 'bar',
          data: {
            labels: subjects,
            datasets: [
              {
                label: 'Internal Marks',
                data: internalMarks,
                backgroundColor: '#42a5f5'
              },
              {
                label: 'External Marks',
                data: externalMarks,
                backgroundColor: '#66bb6a'
              },
              {
                label: 'Total Marks',
                data: totalMarks,
                backgroundColor: '#ffca28'
              }
            ]
          },
          options: {
            responsive: true,
            plugins: {
              title: {
                display: true,
                text: '📊 Marks Comparison by Subject',
                font: { size: 18 }
              }
            },
            scales: {
              y: {
                beginAtZero: true,
                max: 100
              }
            }
          }
        });

        new Chart(document.getElementById('lineChart'), {
          type: 'line',
          data: {
            labels: subjects,
            datasets: [{
              label: 'Total Marks',
              data: totalMarks,
              borderColor: '#1e88e5',
              backgroundColor: 'rgba(30,136,229,0.1)',
              tension: 0.3,
              fill: true,
              pointRadius: 5,
              pointHoverRadius: 8
            }]
          },
          options: {
            responsive: true,
            plugins: {
              title: {
                display: true,
                text: '📈 Progress Trend (Total Marks)',
                font: { size: 18 }
              }
            },
            scales: {
              y: {
                beginAtZero: true,
                max: 100
              }
            }
          }
        });
      </script>

    <?php else: ?>
      <div class="no-marks">❌ No marks available for your account.</div>
    <?php endif; ?>
  </div>

</body>
</html>
