<?php
session_start();

$conn = new mysqli("localhost", "root", "", "learning_tracker");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$username = $_POST['username'];
$password = $_POST['password'];

$sql = "SELECT * FROM login_users WHERE username=? AND password=? AND role='faculty'";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $username, $password);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $_SESSION['username'] = $username;
    $_SESSION['role'] = 'faculty';
    header("Location: faculty_dashboard.php");
} else {
    echo "<script>alert('Invalid Faculty Credentials'); window.location.href='index.html';</script>";
}

$stmt->close();
$conn->close();
?>
