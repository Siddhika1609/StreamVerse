<?php
include('db.php');
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (name, email, password) VALUES ('$name', '$email', '$password')";
    if (mysqli_query($conn, $sql)) {
        header("Location: login.php");
        exit();
    } else {
        $error = "Email already exists!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Register - Stream Verse</title>
  <link rel="stylesheet" href="style.css" />
</head>
<body>
  <div style="width:300px;margin:100px auto;text-align:center;">
    <h2>Create Account</h2>
    <?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>
    <form method="POST">
      <input type="text" name="name" placeholder="Full Name" required style="width:100%;padding:8px;margin:5px 0;"><br>
      <input type="email" name="email" placeholder="Email" required style="width:100%;padding:8px;margin:5px 0;"><br>
      <input type="password" name="password" placeholder="Password" required style="width:100%;padding:8px;margin:5px 0;"><br>
      <button type="submit" style="padding:8px 16px;">Register</button>
    </form>
    <p>Already have an account? <a href="login.php">Login</a></p>
  </div>
</body>
</html>
