<?php
include "db.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullname = $_POST["fullname"];
    $email    = $_POST["email"];
    $password = password_hash($_POST["password"], PASSWORD_DEFAULT);
    $age      = $_POST["age"];
    $height   = $_POST["height"];
    $weight   = $_POST["weight"];

    $sql = "INSERT INTO users (fullname, email, password, age, height, weight) 
            VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssidd", $fullname, $email, $password, $age, $height, $weight);

    if ($stmt->execute()) {
        $message = "✅ Registration successful! You can now <a href='login.php'>login</a>.";
    } else {
        $message = "❌ Error: " . $stmt->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="overlay"></div>
<div class="container">
    <h1>Create an Account</h1>
    <form method="POST" action="">
        <input type="text" name="fullname" placeholder="Full Name" required><br>
        <input type="email" name="email" placeholder="Email" required><br>
        <input type="password" name="password" placeholder="Password" required><br>
        <input type="number" name="age" placeholder="Age"><br>
        <input type="number" step="0.1" name="height" placeholder="Height (cm)"><br>
        <input type="number" step="0.1" name="weight" placeholder="Weight (kg)"><br>
        <button type="submit" class="btn">Register</button>
    </form>
    <p><?php echo $message; ?></p>
</div>
</body>
</html>

