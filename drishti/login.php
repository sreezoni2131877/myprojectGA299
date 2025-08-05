<?php
session_start();

// Database connection
$conn = new mysqli("localhost", "root", "", "drishti_db");
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// Receive form data safely
$username = $_POST['username'];
$password = $_POST['password'];

// Prepare statement to prevent SQL injection
$sql = "SELECT * FROM users WHERE username = ? OR email = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $username, $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
  $user = $result->fetch_assoc();
  // For now, direct password comparison (plain text) - improve later with hashing
  if ($user['password'] === $password) {
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['username'] = $user['username'];
    header("Location: dashboard.php");
    exit();
  } else {
    echo "Wrong password!";
  }
} else {
  echo "User not found!";
}

$stmt->close();
$conn->close();
?>
