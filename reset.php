<?php
session_start();
include 'db.php';

$email   = $_POST['email'];
$newPass = $_POST['new_password'];

$stmt = $conn->prepare("SELECT id FROM users WHERE email=?");
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->store_result();
if ($stmt->num_rows === 0) { echo "Email not found."; exit; }

$hashed = password_hash($newPass, PASSWORD_BCRYPT);
$update = $conn->prepare("UPDATE users SET password=? WHERE email=?");
$update->bind_param("ss", $hashed, $email);

if ($update->execute()) { echo "success"; } else { echo "error"; }
?>