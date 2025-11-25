<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) { header("Location: login.html"); exit; }
if ($_SESSION['role']!=='admin' && $_SESSION['role']!=='super-admin') { echo "Access denied."; exit;