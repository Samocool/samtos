<?php
session_start();
include 'db.php';

$email    = $_POST['email'];
$password = $_POST['password'];
$role     = $_POST['role'];

$stmt = $conn->prepare("SELECT id FROM users WHERE email=?");
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->store_result();
if ($stmt->num_rows > 0) { echo "Email already registered."; exit; }

$hashed   = password_hash($password, PASSWORD_BCRYPT);
$approved = ($role === 'user') ? 1 : 0;

$stmt = $conn->prepare("INSERT INTO users (email, password, role, approved) VALUES (?,?,?,?)");
$stmt->bind_param("sssi", $email, $hashed, $role, $approved);

if ($stmt->execute()) {
    if ($role === 'user') {
        $_SESSION['user_id'] = $stmt->insert_id;
        $_SESSION['email']   = $email;
        $_SESSION['role']    = $role;
        echo "success";
    } else {
        echo "Admin registered. Awaiting approval.";
    }
} else { echo "Error creating account."; }
?>