<?php
session_start();
include 'db.php';
if(!isset($_SESSION['user_id'])){ header("Location: index.php"); exit; }

if(isset($_POST['donate'])){
    $user_id = $_SESSION['user_id'];
    $type = $_POST['donation_type'];
    $amount = $_POST['amount'];
    $desc = $_POST['description'];

    $sql = "INSERT INTO donations (user_id, donation_type, amount, description) 
            VALUES ('$user_id','$type','$amount','$desc')";
    if(mysqli_query($con,$sql)){
        $msg = "✅ Donation Successful!";
    } else {
        $msg = "❌ Error: " . mysqli_error($con);
    }
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Donate - Donation Tracker</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
  <h2>💝 Make a Donation</h2>
  <?php if(!empty($msg)) echo "<p style='color:green;'>$msg</p>"; ?>
  <form method="post">
    <select name="donation_type" required>
      <option value="">-- Select Donation Type --</option>
      <option value="Money">Money</option>
      <option value="Food">Food</option>
      <option value="Clothes">Clothes</option>
    </select>
    <input type="number" name="amount" placeholder="Amount" required>
    <textarea name="description" placeholder="Description"></textarea>
    <button type="submit" name="donate">Donate</button>
  </form>
  <a href="dashboard.php">🔙 Back to Dashboard</a>
</div>
</body>
</html>
