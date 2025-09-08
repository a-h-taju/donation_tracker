<?php
include 'db.php';
if(isset($_POST['register'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];

    $sql = "INSERT INTO users (name,email,password,role) VALUES ('$name','$email','$password','$role')";
    if(mysqli_query($con,$sql)){
        $msg = "✅ Registration Successful! <a href='index.php'>Login</a>";
    } else {
        $msg = "❌ Error: " . mysqli_error($con);
    }
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Register - Donation Tracker</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
  <h2>📝 Register</h2>
  <?php if(!empty($msg)) echo "<p style='color:green;'>$msg</p>"; ?>
  <form method="post">
    <input type="text" name="name" placeholder="Full Name" required>
    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="password" placeholder="Password" required>
    <select name="role" required>
      <option value="donor">Donor</option>
      <option value="admin">Admin</option>
    </select>
    <button type="submit" name="register">Register</button>
  </form>
  <a href="index.php">🔙 Back to Login</a>
</div>
</body>
</html>
