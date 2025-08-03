<?php
$conn = new mysqli("localhost", "root", "", "learning_tracker");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$subjects = [];
$year = '';
$semester = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $year = $_POST['year'];
    $semester = $_POST['semester'];

    $stmt = $conn->prepare("SELECT subject_name, subject_code FROM syllabus WHERE year = ? AND semester = ?");
    $stmt->bind_param("ii", $year, $semester);
    $stmt->execute();
    $subjects = $stmt->get_result();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>View Syllabus</title>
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
      margin-bottom: 30px;
    }
    .top-bar a {
      background: #2b6cb0;
      color: white;
      padding: 10px 18px;
      border-radius: 25px;
      text-decoration: none;
      font-weight: 600;
      font-size: 14px;
      transition: 0.3s ease;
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
    .form-box {
      max-width: 500px;
      margin: 0 auto 30px auto;
      background: #ffffff;
      padding: 25px;
      border-radius: 20px;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
    }
    select, button {
      width: 100%;
      padding: 12px;
      margin: 10px 0;
      border-radius: 8px;
      border: 1px solid #ccc;
      font-size: 16px;
    }
    button {
      background: #2b6cb0;
      color: white;
      font-weight: bold;
      cursor: pointer;
      transition: background 0.3s ease;
    }
    button:hover {
      background: #1f4e8c;
    }
    .syllabus-box {
      max-width: 700px;
      margin: auto;
      background: white;
      border-radius: 20px;
      padding: 30px;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
    }
    .subject {
      background: #f0f7ff;
      border-left: 6px solid #2b6cb0;
      padding: 15px 20px;
      border-radius: 12px;
      margin: 10px 0;
      transition: all 0.3s ease;
    }
    .subject:hover {
      background: #e6f2ff;
      transform: scale(1.01);
    }
    .subject-name {
      font-weight: 600;
      font-size: 17px;
      color: #2b6cb0;
    }
    .subject-code {
      font-size: 14px;
      color: #555;
    }
    .no-syllabus {
      text-align: center;
      color: red;
      font-weight: 600;
    }
  </style>
</head>
<body>

  <!-- Top Bar -->
  <div class="top-bar">
    <a href="main_dashboard.php">🏠 Home</a>
    <a href="logout.php">🚪 Logout</a>
  </div>

  <div class="title">📘 View Syllabus</div>

  <!-- Form to select Year and Semester -->
  <div class="form-box">
    <form method="POST" action="">
      <label for="year">Select Year:</label>
      <select name="year" required>
        <option value="">-- Select Year --</option>
        <option value="1" <?= $year == '1' ? 'selected' : '' ?>>1st Year</option>
        <option value="2" <?= $year == '2' ? 'selected' : '' ?>>2nd Year</option>
        <option value="3" <?= $year == '3' ? 'selected' : '' ?>>3rd Year</option>
        <option value="4" <?= $year == '4' ? 'selected' : '' ?>>4th Year</option>
      </select>

      <label for="semester">Select Semester:</label>
      <select name="semester" required>
        <option value="">-- Select Semester --</option>
        <?php for ($i = 1; $i <= 8; $i++): ?>
          <option value="<?= $i ?>" <?= $semester == $i ? 'selected' : '' ?>>Semester <?= $i ?></option>
        <?php endfor; ?>
      </select>

      <button type="submit">🔍 View Syllabus</button>
    </form>
  </div>

  <!-- Display syllabus -->
  <?php if ($_SERVER['REQUEST_METHOD'] == 'POST'): ?>
    <div class="syllabus-box">
      <?php if ($subjects && $subjects->num_rows > 0): ?>
        <?php while ($row = $subjects->fetch_assoc()): ?>
          <div class="subject">
            <div class="subject-name"><?= htmlspecialchars($row['subject_name']) ?></div>
            <div class="subject-code">Subject Code: <?= htmlspecialchars($row['subject_code']) ?></div>
          </div>
        <?php endwhile; ?>
      <?php else: ?>
        <div class="no-syllabus">No syllabus found for the selected year and semester.</div>
      <?php endif; ?>
    </div>
  <?php endif; ?>

</body>
</html>
