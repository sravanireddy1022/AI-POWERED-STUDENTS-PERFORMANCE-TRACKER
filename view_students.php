<?php
session_start();

if (!isset($_SESSION['roll_number'])) {
    echo "<script>alert('Unauthorized Access'); window.location.href = 'index.html';</script>";
    exit();
}

$roll_number = $_SESSION['roll_number'];

// Connect to DB
$conn = new mysqli("localhost", "root", "", "learning_tracker");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch the current student name
$name_query = "SELECT name FROM students_details WHERE roll_number = '$roll_number'";
$name_result = $conn->query($name_query);
$student_name = ($name_result->num_rows == 1) ? $name_result->fetch_assoc()['name'] : "Student";

// Fetch all students data
$sql = "SELECT * FROM students_details";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>View Students Data</title>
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
      margin-bottom: 20px;
    }
    .top-bar a {
      background: #2b6cb0;
      color: white;
      padding: 10px 18px;
      border-radius: 25px;
      text-decoration: none;
      font-weight: 600;
      font-size: 14px;
      transition: 0.3s;
    }
    .top-bar a:hover {
      background: #1f4e8c;
    }
    .student-box {
      text-align: center;
      background-color: #f8faff;
      border: 2px solid #2b6cb0;
      color: #2b6cb0;
      font-weight: 600;
      padding: 12px;
      margin: 20px auto 30px;
      width: fit-content;
      border-radius: 12px;
      box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
    table {
      width: 100%;
      border-collapse: collapse;
      background: white;
      box-shadow: 0 10px 25px rgba(0,0,0,0.1);
      border-radius: 12px;
      overflow: hidden;
    }
    th, td {
      padding: 12px 15px;
      text-align: center;
      border-bottom: 1px solid #e0e0e0;
    }
    th {
      background-color: #2b6cb0;
      color: white;
    }
    tr:hover {
      background-color: #f1f9ff;
    }
    @media (max-width: 768px) {
      th, td {
        font-size: 12px;
        padding: 8px;
      }
    }
  </style>
</head>
<body>

  <div class="top-bar">
    <a href="main_dashboard.php">⬅ Back to Dashboard</a>
    <a href="logout.php">🚪 Logout</a>
  </div>

  <div class="student-box">
    Logged in as: <?php echo htmlspecialchars($student_name); ?>
  </div>

  <?php if ($result->num_rows > 0): ?>
  <table>
    <thead>
      <tr>
        <th>Roll No</th>
        <th>Name</th>
        <th>Mobile</th>
        <th>Gender</th>
        <th>Email</th>
        <th>College</th>
        <th>Department</th>
        <th>Year</th>
      </tr>
    </thead>
    <tbody>
      <?php while ($row = $result->fetch_assoc()): ?>
      <tr>
        <td><?php echo htmlspecialchars($row['roll_number']); ?></td>
        <td><?php echo htmlspecialchars($row['name']); ?></td>
        <td><?php echo htmlspecialchars($row['mobile_number']); ?></td>
        <td><?php echo htmlspecialchars($row['gender']); ?></td>
        <td><?php echo htmlspecialchars($row['email_id']); ?></td>
        <td><?php echo htmlspecialchars($row['college_name']); ?></td>
        <td><?php echo htmlspecialchars($row['department']); ?></td>
        <td><?php echo htmlspecialchars($row['year']); ?></td>
      </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
  <?php else: ?>
    <p style="text-align:center; color: red;">No student data found.</p>
  <?php endif; ?>

</body>
</html>
