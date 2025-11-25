<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit;
}

$userId  = $_SESSION['user_id'];
$orderId = $_GET['id'] ?? null;

if (!$orderId) {
    echo "No order selected.";
    exit;
}

// Fetch order
$stmt = $conn->prepare("SELECT * FROM orders WHERE id=? AND user_id=?");
$stmt->bind_param("ii", $orderId, $userId);
$stmt->execute();
$order = $stmt->get_result()->fetch_assoc();

if (!$order) {
    echo "Order not found.";
    exit;
}

// Fetch history (transactions related to this order)
$txnStmt = $conn->prepare("SELECT * FROM transactions WHERE user_id=? AND note LIKE ? ORDER BY created_at DESC");
$like = "%$orderId%";
$txnStmt->bind_param("is", $userId, $like);
$txnStmt->execute();
$txns = $txnStmt->get_result();
?>
<!DOCTYPE html>
<html>
<head>
  <title>Order Details - SamTos Express</title>
  <link rel="stylesheet" href="style.css">
  <style>
    table { border-collapse: collapse; width: 100%; margin-top:15px; }
    th, td { border:1px solid #ccc; padding:8px; text-align:left; }
    th { background:#eee; }
    .btn-inline { padding:6px 10px; background:#222; color:#fff; border:none; border-radius:6px; cursor:pointer; }
    .btn-inline:hover { background:#444; }
  </style>
</head>
<body>
<header><h1>SamTos Express</h1></header>
<nav>
  <a href="index.html">Home</a>
  <a href="dashboard.php">Dashboard</a>
</nav>
<div class="container">
  <div class="card">
    <h2>Order <?php echo $order['id']; ?></h2>
    <p><strong>Tracking:</strong> <?php echo $order['tracking']; ?></p>
    <p><strong>Link:</strong> <a href="<?php echo $order['link']; ?>" target="_blank"><?php echo $order['link']; ?></a></p>
    <p><strong>Quantity:</strong> <?php echo $order['quantity']; ?></p>
    <p><strong>Color:</strong> <?php echo $order['color']; ?></p>
    <p><strong>Status:</strong> <?php echo $order['status']; ?></p>
    <p><strong>Amount:</strong> <?php echo $order['amount'] ? '$'.$order['amount'] : '— awaiting price'; ?></p>
    <?php if(($order['status'] === 'Pending Payment' || $order['status'] === 'Pending Payment Confirmation') && $order['amount']): ?>
      <form method="POST" action="dashboard.php" style="display:inline">
        <input type="hidden" name="action" value="pay_now">
        <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
        <button type="submit" class="btn-inline">Pay Now</button>
      </form>
    <?php endif; ?>
  </div>

  <div class="card">
    <h2>Order History</h2>
    <table>
      <tr><th>Time</th><th>Type</th><th>Note</th></tr>
      <?php while($t = $txns->fetch_assoc()): ?>
        <tr>
          <td><?php echo $t['created_at']; ?></td>
          <td><?php echo $t['type']; ?></td>
          <td><?php echo $t['note']; ?></td>
        </tr>
      <?php endwhile; ?>
    </table>
  </div>
</div>
</body>
</html>