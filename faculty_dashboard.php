<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['role'] != 'faculty') {
    header("Location: index.html");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Faculty Dashboard</title>
</head>
<body>
  <h1>Welcome, <?php echo $_SESSION['username']; ?>!</h1>
  <p>This is the faculty dashboard.</p>
  <a href="logout.php">Logout</a>
</body>
</html>
