<?php
include('db_connect.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $name = $_POST['name'];
  $email = $_POST['email'];
  $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
  $age = $_POST['age'];
  $weight = $_POST['weight'];
  $disease = isset($_POST['disease']) ? $_POST['disease'] : '';
  $preference = $_POST['preference'];

  $sql = "INSERT INTO users (name, email, password, age, weight, disease, preference)
          VALUES ('$name', '$email', '$password', '$age', '$weight', '$disease', '$preference')";

  if ($conn->query($sql)) {
      echo "<script>alert('✅ Registration successful! You can now log in.'); window.location='login.php';</script>";
  } else {
      echo "<script>alert('❌ Error: Email already exists or invalid input.');</script>";
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Register - Diet Plan</title>
  <link rel="stylesheet" href="styles.css" />
</head>
<body>
  <div class="form-container">
    <h2>Create Your Diet Profile</h2>
    <form action="register.php" method="POST">
      <label>Full Name</label>
      <input type="text" name="name" required />

      <label>Age</label>
      <input type="number" name="age" required />

      <label>Gender</label>
      <select name="gender" required>
        <option value="">Select</option>
        <option>Male</option>
        <option>Female</option>
        <option>Other</option>
      </select>
<br>
      <label>Weight (kg)</label>
      <input type="number" name="weight" required />

      <label>Email</label>
      <input type="email" name="email" required />

      <label>Password</label>
      <input type="password" name="password" required />

       <label >Diet Preference:</label>
        <select name="preference" required>
          <option value="">select</option>
          <option>Vegetarian</option>
          <option> Non-vegetarian</option>
         </select> <br><br>

      <button type="submit">Register</button>
    </form>
    <p>Already have an account? <a href="login.php">Login here</a></p>
  </div>
</body>
</html>
