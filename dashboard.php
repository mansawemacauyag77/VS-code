<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <link rel="stylesheet" href="dashboard.css">
</head>
<body>

<div class="sidebar">
    <h2>My WEBSITE</h2>
    <ul>
        <li><a href="dashboard.php">🏠 Dashboard</a></li>
        <li><a href="profile.php">👤 Profile</a></li>
        <li><a href="#">📊 Reports</a></li>
        <li><a href="#">⚙ Settings</a></li>
        <li><a href="logout.php" onclick="return confirm('Are you sure you want to log out?');">
        🚪 Logout
        </a></li>

    </ul>
</div>

<div class="main-content">
    <h1>Welcome, <?php echo htmlspecialchars($_SESSION['name']); ?> 🎉</h1>
    <p>This is your dashboard.</p>
</div>

</body>
</html>
