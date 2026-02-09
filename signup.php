<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Create a new account</title>
  <link rel="stylesheet" href="signup.css">
</head>
<body>

<div class="signup-box">
  <h1>Create a new account</h1>
  <p>It's quick and easy.</p>
  <hr>

  <!-- Success Message -->
  <?php if (isset($_GET['success'])): ?>
    <p style="color:green;">Signup successful!</p>
  <?php endif; ?>

  <!-- Error Message -->
  <?php if (isset($_GET['error'])): ?>
    <p style="color:red;">Please fill all fields correctly.</p>
  <?php endif; ?>

  <form method="POST" action="process_signup.php">

    <div class="name-row">
      <input type="text" name="name" placeholder="First name" required>
      <input type="text" name="surname" placeholder="Surname" required>
    </div>

    <input type="email" name="email" placeholder="Enter email address" required>
    <input type="password" name="password" placeholder="New password" required minlength="8">

    <label>Date of birth</label>
    <div class="row">
      <select name="day" required>
        <option value="">Day</option>
        <?php for ($i = 1; $i <= 31; $i++): ?>
          <option value="<?= sprintf('%02d', $i) ?>"><?= $i ?></option>
        <?php endfor; ?>
      </select>

      <select name="month" required>
        <option value="">Month</option>
        <?php for ($i = 1; $i <= 12; $i++): ?>
          <option value="<?= sprintf('%02d', $i) ?>">
            <?= date("M", mktime(0,0,0,$i,1)) ?>
          </option>
        <?php endfor; ?>
      </select>

      <select name="year" required>
        <option value="">Year</option>
        <?php for ($i = 1950; $i <= date('Y'); $i++): ?>
          <option value="<?= $i ?>"><?= $i ?></option>
        <?php endfor; ?>
      </select>
    </div>

    <label>Gender</label>
    <div class="row">
      <label><input type="radio" name="gender" value="Female" required> Female</label>
      <label><input type="radio" name="gender" value="Male"> Male</label>
      <label><input type="radio" name="gender" value="Custom"> Custom</label>
    </div>

    <button type="submit" >Sign Up</button>

    <hr>

    <p class="login-link">
  Already have an account?
  <a href="login1.php">Log In</a>
</p>

  </form>
</div>

</body>
</html>
