<?php
session_start();
include 'db.php';

$email    = $_POST['email'];
$password = $_POST['password'];

$stmt = $conn->prepare("SELECT id, email, password, role, approved FROM users WHERE email=?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    if (password_verify($password, $row['password'])) {
        if ($row['role'] === 'admin' && !$row['approved']) { echo "Admin pending approval."; exit; }
        $_SESSION['user_id'] = $row['id'];
        $_SESSION['email']   = $row['email'];
        $_SESSION['role']    = $row['role'];
        echo "success";
    } else { echo "Invalid password."; }
} else { echo "User not found."; }
?>