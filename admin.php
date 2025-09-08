<?php
session_start();
include 'db.php';
if(!isset($_SESSION['role']) || $_SESSION['role']!='admin'){ 
    header("Location: index.php"); 
    exit;
}

$sql = "SELECT donations.*, users.name FROM donations 
        JOIN users ON donations.user_id=users.id ORDER BY donations.donation_date DESC";
$result = mysqli_query($con,$sql);
?>
<!DOCTYPE html>
<html>
<head>
  <title>Admin Panel - Donation Tracker</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
  <h2>🛠 Admin Panel - All Donations</h2>
  <table>
    <tr><th>Donor</th><th>Type</th><th>Amount</th><th>Description</th><th>Date</th></tr>
    <?php while($row = mysqli_fetch_assoc($result)){ ?>
      <tr>
        <td><?= $row['name'] ?></td>
        <td><?= $row['donation_type'] ?></td>
        <td><?= $row['amount'] ?></td>
        <td><?= $row['description'] ?></td>
        <td><?= $row['donation_date'] ?></td>
      </tr>
    <?php } ?>
  </table>
  <a href="logout.php">🚪 Logout</a>
</div>
</body>
</html>
