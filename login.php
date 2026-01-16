<?php
include('db_connect.php');
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $email = $_POST['email'];
  $password = $_POST['password'];

  $sql = "SELECT * FROM users WHERE email='$email'";
  $result = $conn->query($sql);

  if ($result->num_rows > 0) {
      $user = $result->fetch_assoc();

      if (password_verify($password, $user['password'])) {
          $_SESSION['user_id'] = $user['id'];
          $_SESSION['name'] = $user['name'];
          echo "<script>alert('✅ Login successful! Welcome ".$user['name']."'); window.location='diet_survey_plan.html';</script>";
      } else {
          echo "<script>alert('❌ Incorrect password.');</script>";
      }
  } else {
      echo "<script>alert('❌ No account found for this email.');</script>";
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Login - Diet Plan</title>
  <link rel="stylesheet" href="stylel.css" />
</head>
<body>
  <div class="form-container">
    <h2>Login to Your Account</h2>
    <form action="login.php" method="POST">
      <label>Email</label>
      <input type="email" name="email" required />

      <label>Password</label>
      <input type="password" name="password" required />

      <button type="submit">Login</button>
    </form>
    <p>Don't have an account? <a href="register.html">Register here</a></p>
  </div>
</body>
</html>
