<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) { header("Location: login.html"); exit; }
$userId = $_SESSION['user_id'];

$orderStmt = $conn->prepare("SELECT * FROM orders WHERE user_id=? ORDER BY created_at DESC");
$orderStmt->bind_param("i", $userId);
$orderStmt->execute();
$orders = $orderStmt->get_result();

$txnStmt = $conn->prepare("SELECT * FROM transactions WHERE user_id=? ORDER BY created_at DESC");
$txnStmt->bind_param("i", $userId);
$txnStmt->execute();
$txns = $txnStmt->get_result();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['action'] === 'pay_now') {
    $orderId = $_POST['order_id'];
    $stmt = $conn->prepare("UPDATE orders SET status='Pending Payment Confirmation' WHERE id=? AND user_id=?");
    $stmt->bind_param("ii", $orderId, $userId);
    $stmt->execute();
    $note = "Payment initiated for order $orderId";
    $txn = $conn->prepare("INSERT INTO transactions (user_id, type, note) VALUES (?,?,?)");
    $type = "PAYMENT";
    $txn->bind_param("iss", $userId, $type, $note);
    $txn->execute();
    header("Location: https://www.samocool.online");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Dashboard - SamTos Express</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<header><h1>SamTos Express</h1></header>
<nav>
  <a href="index.html">Home</a>
  <a href="create_order.html">Place Order</a>
  <a href="orders.php">Orders</a>
  <a href="reset.html">Reset Password</a>
  <a href="admin.php">Admin Panel</a>
</nav>
<div class="container">
  <div class="card">
    <h2>Welcome, <?php echo $_SESSION['email']; ?></h2>
  </div>
  <div class="card">
    <h2>Your Orders</h2>
    <table>
      <tr><th>ID</th><th>Tracking</th><th>Status</th><th>Amount</th><th>Action</th></tr>
      <?php while($o = $orders->fetch_assoc()): ?>
        <tr>
          <td><a href="order_details.php?id=<?php echo $o['id']; ?>"><?php echo $o['id']; ?></a></td>
          <td><?php echo $o['tracking']; ?></td>
          <td><?php echo $o['status']; ?></td>
          <td><?php echo $o['amount'] ? '$'.$o['amount'] : '-'; ?></td>
          <td>
            <?php if(($o['status']==='Pending Payment'||$o['status']==='Pending Payment Confirmation') && $o['amount']): ?>
              <form method="POST">
                <input type="hidden" name="action" value="pay_now">
                <input type="hidden" name="order_id" value="<?php echo $o['id']; ?>">
                <button type="submit" class="btn-inline">Pay Now</button>
              </form>
            <?php else: ?> — <?php endif; ?>
          </td>
        </tr>
      <?php endwhile; ?>
    </table>
  </div>
  <div class="card">
    <h2>Transactions</h2>
    <table>
      <tr><th>Time</th><th>Type</th><th>Note</th></tr>
      <?php while($t = $txns->fetch_assoc()): ?>
        <tr><td><?php echo $t['created_at']; ?></td><td><?php echo $t['type']; ?></td><td><?php echo $t['note']; ?></td></tr>
      <?php endwhile; ?>
    </table>
  </div>
</div>
</body>
</html>