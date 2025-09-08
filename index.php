<?php
session_start();
include 'db.php';

if(isset($_POST['login'])){
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($con,$sql);

    if(mysqli_num_rows($result) > 0){
        $row = mysqli_fetch_assoc($result);
        if(password_verify($password, $row['password'])){
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['role'] = $row['role'];
            if($row['role'] == 'admin'){
                header("Location: admin.php");
            } else {
                header("Location: dashboard.php");
            }
            exit;
        } else {
            $msg = "❌ Invalid Password!";
        }
    } else {
        $msg = "❌ User Not Found!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Login - Donation Tracker</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
  <h2>🔑 Login</h2>
  <?php if(!empty($msg)) echo "<p style='color:red;'>$msg</p>"; ?>
  <form method="post">
    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="password" placeholder="Password" required>
    <button type="submit" name="login">Login</button>
  </form>
  <a href="register.php">👉 Create a new account</a>
</div>
</body>
</html>
