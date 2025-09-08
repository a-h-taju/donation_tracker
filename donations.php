<?php
session_start();
include 'db.php';
if(!isset($_SESSION['user_id'])){ header("Location: index.php"); exit; }

$user_id = $_SESSION['user_id'];
$sql = "SELECT * FROM donations WHERE user_id='$user_id'";
$result = mysqli_query($con,$sql);
?>
<!DOCTYPE html>
<html>
<head>
  <title>My Donations - Donation Tracker</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
  <h2>📜 My Donations</h2>
  <table>
    <tr><th>Type</th><th>Amount</th><th>Description</th><th>Date</th></tr>
    <?php while($row = mysqli_fetch_assoc($result)){ ?>
      <tr>
        <td><?= $row['donation_type'] ?></td>
        <td><?= $row['amount'] ?></td>
        <td><?= $row['description'] ?></td>
        <td><?= $row['donation_date'] ?></td>
      </tr>
    <?php } ?>
  </table>
  <a href="dashboard.php">🔙 Back to Dashboard</a>
</div>
</body>
</html>
