<?php
session_start();
require 'config.php'; // Make sure your DB connection is here

if (!isset($_SESSION['email'])) {
  header("Location: index.php");
  exit();
}

$email = $_SESSION['email'];
$name = $_POST['name'] ?? '';
$gender = $_POST['gender'] ?? '';
$birthday = $_POST['birthday'] ?? '';
$phone = $_POST['phone'] ?? '';

// Update the user info in the database
$stmt = $conn->prepare("UPDATE users SET name=?, gender=?, birthday=?, phone=? WHERE email=?");
$stmt->bind_param("sssss", $name, $gender, $birthday, $phone, $email);
$stmt->execute();

// Update session values
$_SESSION['name'] = $name;
$_SESSION['gender'] = $gender;
$_SESSION['birthday'] = $birthday;
$_SESSION['phone'] = $phone;

// Redirect back to account page
header("Location: account.php");
exit();
?>
