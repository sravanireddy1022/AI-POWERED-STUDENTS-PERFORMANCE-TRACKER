<?php
// Start session (optional: if you want to store login info later)
session_start();

// Database configuration
$servername = "localhost";
$username = "root"; // change if different
$password = "";     // change if you have a password
$dbname = "learning_tracker";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get POST data
$roll_number = mysqli_real_escape_string($conn, $_POST['roll_number']);
$input_password = mysqli_real_escape_string($conn, $_POST['password']);

// Query to check user
$sql = "SELECT * FROM student_logins WHERE roll_number = '$roll_number' AND password = '$input_password'";
$result = $conn->query($sql);

if ($result->num_rows == 1) {
    // Optional: Store user session
    $_SESSION['roll_number'] = $roll_number;

    echo "<script>
            alert('Successfully Logged In');
            window.location.href = 'student_dashboard.php'; // Redirect to student dashboard
          </script>";
} else {
    echo "<script>
            alert('Invalid Roll Number or Password');
            window.location.href = 'index.html'; // Redirect back to login page
          </script>";
}

$conn->close();
?>
