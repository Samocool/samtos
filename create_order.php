<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) { echo "Not logged in."; exit; }

$userId = $_SESSION['user_id'];
$link   = $_POST['link'];
$qty    = $_POST['quantity'];
$color  = $_POST['color'];

if (!$link || !$qty || !$color) { echo "All fields are required."; exit; }

$tracking = "TRK-" . strtoupper(substr(md5(uniqid()),0,8));
$status   = "Awaiting Order Price";

$stmt = $conn->prepare("INSERT INTO orders (user_id, link, quantity, color, status, tracking) VALUES (?,?,?,?,?,?)");
$stmt->bind_param("isisss", $userId, $link, $qty, $color, $status, $tracking);

if ($stmt->execute()) { echo "success"; } else { echo "Error creating order."; }
?>