<?php
session_start();
if(!isset($_SESSION['user_id'])){ header("Location: index.php"); exit; }
?>
<!DOCTYPE html>
<html>
<head>
  <title>Dashboard - Donation Tracker</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
  <h2>👤 Donor Dashboard</h2>
  <div class="dashboard-links">
    <a href="donate.php">💰 Make a Donation</a>
    <a href="donations.php">📜 View My Donations</a>
    <a href="logout.php">🚪 Logout</a>
  </div>
</div>
</body>
</html>
