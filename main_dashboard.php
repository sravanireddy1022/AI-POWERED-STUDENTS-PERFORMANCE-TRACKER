<?php
session_start();
if (!isset($_SESSION['roll_number'])) {
    echo "<script>alert('Unauthorized Access'); window.location.href = 'index.html';</script>";
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Student Main Dashboard</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <style>
    * {
      box-sizing: border-box;
      font-family: 'Poppins', sans-serif;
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
      padding: 10px 18px;
      border-radius: 25px;
      font-size: 14px;
      font-weight: 600;
      text-decoration: none;
      transition: background 0.3s ease;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }
    .top-bar a:hover {
      background: #1f4e8c;
    }
    .dashboard-title {
      text-align: center;
      color: #1f4e8c;
      font-size: 28px;
      font-weight: 600;
      margin-bottom: 30px;
    }
    .box-container {
      max-width: 500px;
      margin: auto;
      background-color: #ffffff;
      padding: 30px;
      border-radius: 20px;
      box-shadow: 0 10px 25px rgba(0,0,0,0.1);
      display: flex;
      flex-direction: column;
      gap: 20px;
    }
    .action-button {
      padding: 15px;
      background: #2b6cb0;
      color: white;
      font-size: 16px;
      font-weight: bold;
      text-align: center;
      border: none;
      border-radius: 10px;
      cursor: pointer;
      transition: transform 0.3s ease, background 0.3s ease;
      text-decoration: none;
    }
    .action-button:hover {
      background: #1f4e8c;
      transform: scale(1.03);
    }
    @media (max-width: 600px) {
      .action-button {
        font-size: 15px;
      }
      .top-bar a {
        font-size: 12px;
        padding: 8px 14px;
      }
    }
  </style>
</head>
<body>

  <!-- Top bar -->
  <div class="top-bar">
    <a href="index.html">🏠 Home</a>
    <a href="logout.php">🚪 Logout</a>
  </div>

  <!-- Title -->
  <div class="dashboard-title">STUDENT DASHBOARD</div>

  <!-- Button Box -->
  <div class="box-container">
    <a href="view_students.php" class="action-button">👨‍🎓 View Students Data</a>
    <a href="view_syllabus.php" class="action-button">📘 View Syllabus</a>
    <a href="view_marks.php" class="action-button">📊 View Marks</a>
    <a href="view_updates.php" class="action-button">📰 View Latest Updates</a>
    <a href="view_timetable.php" class="action-button">📅 View Timetable</a>
    <a href="skills_tracker.php" class="action-button">🛠️ Skills Progress Tracker</a>
    <a href="ai_skill_recommender.php" class="action-button">🤖 AI Skills Recommender</a>
  </div>

</body>
</html>
