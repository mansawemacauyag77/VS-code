<?php
session_start();
require 'db.php';

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (empty($_POST['email']) || empty($_POST['password'])) {
        $error = "Please fill in all fields.";
    } else {

        $email = trim($_POST['email']);
        $password = $_POST['password'];

        $stmt = $conn->prepare("SELECT id, name, password FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->bind_result($id, $name, $hash);
        $stmt->fetch();

        if ($hash && password_verify($password, $hash)) {
            // ✅ Login success
            $_SESSION['user_id'] = $id;
            $_SESSION['name'] = $name;

            header("Location: dashboard.php"); // change if needed
            exit;
        } else {
            $error = "Invalid email or password.";
        }

        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Login</title>
  <link rel="stylesheet" href="login1.css">
</head>



<body>

<div class="layout">
  <!-- LEFT SIDE -->
  <div class="left-panel">
    <h1>Welcome to UserApp</h1>
    <p>Some text, image, or marketing content here.</p>
  </div>

  <!-- RIGHT SIDE -->
  <div class="login-wrapper">
    <div class="signup-box">
      <h1>Login</h1>
      <p>Welcome back!</p>
      <hr>

      <?php if ($error): ?>
        <p style="color:red;"><?php echo $error; ?></p>
      <?php endif; ?>

      <form method="POST">
        <input type="email" name="email" placeholder="Email address" required>
        
       <input type="password" id="password" name="password" placeholder="Password"required>

      <div class="show-password">
        <input type="checkbox" id="showPassword">
        <label for="showPassword">Show password</label>
      </div>


        <button type="submit">Log In</button>
      </form>

      <hr>
      <p style="text-align:center;">
        Don't have an account?
        <a href="signup.php">Sign up</a>
      </p>
    </div>
  </div>
</div>
<script>
document.getElementById("showPassword").addEventListener("change", function () {
    const passwordInput = document.getElementById("password");
    passwordInput.type = this.checked ? "text" : "password";
});
</script>


</body>

</html>
