<?php
require "db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: signup.php");
    exit;
}

// Validate required fields
$required = ['name','surname','email','password','day','month','year','gender'];
foreach ($required as $field) {
    if (empty($_POST[$field])) {
        header("Location: signup.php?error=1");
        exit;
    }
}

$name     = $_POST['name'];
$surname  = $_POST['surname'];
$email    = $_POST['email'];
$password = password_hash ($_POST['password'], PASSWORD_DEFAULT);
$gender   = $_POST['gender'];

$dob = $_POST['year'] . "-" . $_POST['month'] . "-" . $_POST['day'];

// Prepared statement (SECURE)
$stmt = $conn->prepare(
    "INSERT INTO users (name, surname, email, password, dob, gender)
     VALUES (?, ?, ?, ?, ?, ?)"
);

$stmt->bind_param("ssssss", $name, $surname, $email, $password, $dob, $gender);

if ($stmt->execute()) {
    header("Location: login1.php?signup=success");
    exit;
}
 else {
    header("Location: signup.php?error=1");
}

$stmt->close();
$conn->close();
