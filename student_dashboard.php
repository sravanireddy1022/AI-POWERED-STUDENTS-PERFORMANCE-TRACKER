<?php
session_start();

if (!isset($_SESSION['roll_number'])) {
    echo "<script>alert('Unauthorized Access'); window.location.href = 'index.html';</script>";
    exit();
}

$roll_number = $_SESSION['roll_number'];

// DB Connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "learning_tracker";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch student data
$sql = "SELECT * FROM students_details WHERE roll_number = '$roll_number'";
$result = $conn->query($sql);

if ($result->num_rows === 1) {
    $student = $result->fetch_assoc();
} else {
    echo "<script>alert('Student details not found'); window.location.href = 'index.html';</script>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Student Dashboard</title>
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
    .container {
      max-width: 900px;
      margin: auto;
      background-color: #ffffff;
      padding: 40px;
      border-radius: 20px;
      box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    }
    h1 {
      text-align: center;
      color: #1f4e8c;
      font-size: 28px;
      margin-bottom: 10px;
    }
    .quote {
      text-align: center;
      font-size: 14px;
      font-style: italic;
      color: #666;
      margin-bottom: 30px;
    }
    .card-title {
      text-align: center;
      font-size: 22px;
      font-weight: 600;
      color: #2b6cb0;
      margin-bottom: 20px;
    }
    .info-box {
      background: #f8faff;
      border-radius: 15px;
      padding: 30px;
      box-shadow: 0 5px 15px rgba(0,0,0,0.08);
    }
    .info-row {
      display: flex;
      justify-content: space-between;
      padding: 12px 0;
      border-bottom: 1px solid #e0e0e0;
    }
    .info-row:last-child {
      border-bottom: none;
    }
    .info-label {
      color: #2b6cb0;
      font-weight: 600;
      width: 40%;
    }
    .info-value {
      width: 58%;
      text-align: right;
      color: #333;
    }
    .dashboard-btn {
      display: block;
      width: 220px;
      margin: 40px auto 0;
      padding: 14px;
      background: #2b6cb0;
      color: white;
      font-size: 16px;
      font-weight: bold;
      text-align: center;
      border: none;
      border-radius: 8px;
      text-decoration: none;
      transition: background 0.3s ease;
    }
    .dashboard-btn:hover {
      background: #1f4e8c;
    }
    @media (max-width: 600px) {
      .info-row {
        flex-direction: column;
        align-items: flex-start;
      }
      .info-label, .info-value {
        width: 100%;
        text-align: left;
      }
    }
  </style>
</head>
<body>

  <div class="container">
    <h1>Welcome, <?php echo htmlspecialchars($student['name']); ?> 👋</h1>
    <div class="quote">
      "We learn from failure, not from success!." – Malcolm X
    </div>

    <div class="card-title">PERSONAL INFORMATION CARD</div>

    <div class="info-box">
      <div class="info-row">
        <div class="info-label">Roll Number:</div>
        <div class="info-value"><?php echo htmlspecialchars($student['roll_number']); ?></div>
      </div>
      <div class="info-row">
        <div class="info-label">Name:</div>
        <div class="info-value"><?php echo htmlspecialchars($student['name']); ?></div>
      </div>
      <div class="info-row">
        <div class="info-label">Mobile Number:</div>
        <div class="info-value"><?php echo htmlspecialchars($student['mobile_number']); ?></div>
      </div>
      <div class="info-row">
        <div class="info-label">Gender:</div>
        <div class="info-value"><?php echo htmlspecialchars($student['gender']); ?></div>
      </div>
      <div class="info-row">
        <div class="info-label">Email ID:</div>
        <div class="info-value"><?php echo htmlspecialchars($student['email_id']); ?></div>
      </div>
      <div class="info-row">
        <div class="info-label">College Name:</div>
        <div class="info-value"><?php echo htmlspecialchars($student['college_name']); ?></div>
      </div>
      <div class="info-row">
        <div class="info-label">Department:</div>
        <div class="info-value"><?php echo htmlspecialchars($student['department']); ?></div>
      </div>
      <div class="info-row">
        <div class="info-label">Year:</div>
        <div class="info-value"><?php echo htmlspecialchars($student['year']); ?></div>
      </div>
    </div>

    <a href="main_dashboard.php" class="dashboard-btn">Go to Dashboard</a>
  </div>

</body>
</html>