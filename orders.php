<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit;
}

$userId = $_SESSION['user_id'];

// Fetch orders
$orderStmt = $conn->prepare("SELECT * FROM orders WHERE user_id=? ORDER BY created_at DESC");
$orderStmt->bind_param("i", $userId);
$orderStmt->execute();
$orders = $orderStmt->get_result();
?>
<!DOCTYPE html>
<html>
<head>
  <title>Orders - SamTos Express</title>
  <link rel="stylesheet" href="style.css">
  <style>
    table { border-collapse: collapse; width: 100%; margin-top:15px; }
    th, td { border:1px solid #ccc; padding:8px; text-align:left; }
    th { background:#eee; }
    a.order-link { color:#222; text-decoration:none; }
    a.order-link:hover { text-decoration:underline; }
  </style>
</head>
<body>
<header><h1>SamTos Express</h1></header>
<nav>
  <a href="index.html">Home</a>
  <a href="dashboard.php">Dashboard</a>
  <a href="create_order.html">Place Order</a>
</nav>
<div class="container">
  <div class="card">
    <h2>Your Orders</h2>
    <p>Click an order ID to view full details and history.</p>
    <table>
      <tr><th>ID</th><th>Tracking</th><th>Status</th><th>Amount</th></tr>
      <?php while($o = $orders->fetch_assoc()): ?>
        <tr>
          <td>
            <a class="order-link" href="order_details.php?id=<?php echo $o['id']; ?>">
              <?php echo $o['id']; ?>
            </a>
          </td>
          <td><?php echo $o['tracking']; ?></td>
          <td><?php echo $o['status']; ?></td>
          <td><?php echo $o['amount'] ? '$'.$o['amount'] : '-'; ?></td>
        </tr>
      <?php endwhile; ?>
    </table>
    <a href="dashboard.php" class="btn-inline">Back to Dashboard</a>
  </div>
</div>
</body>
</html>