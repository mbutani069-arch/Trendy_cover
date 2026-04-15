<?php
// DATABASE CONNECTION
$conn = mysqli_connect("localhost", "root", "", "");

// CREATE DATABASE + TABLE
mysqli_query($conn, "CREATE DATABASE IF NOT EXISTS trendy_covers");
mysqli_select_db($conn, "trendy_covers");

mysqli_query($conn, "CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100),
    email VARCHAR(100),
    password VARCHAR(100)
)");

// HANDLE FORM SUBMIT
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirmPassword = $_POST['confirmPassword'];

    if ($password != $confirmPassword) {
        echo "<script>alert('Passwords do not match!');</script>";
    } else {

        mysqli_query($conn, "INSERT INTO users (username,email,password)
        VALUES ('$username','$email','$password')");

        echo "<script>alert('Registration Successful!'); window.location='login.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Register | Trendy Covers</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}

body { background-color: #f4f4f4; }

header {
    background: #111;
    color: white;
    padding: 15px 40px;
}

.form-section {
    display: flex;
    justify-content: center;
    align-items: center;
    height: 80vh;
}

.form-box {
    background: white;
    padding: 25px;
    width: 350px;
    border-radius: 10px;
    box-shadow: 0 0 15px rgba(0,0,0,0.1);
}

.form-box h2 {
    text-align: center;
    margin-bottom: 20px;
}

.form-box input {
    width: 100%;
    padding: 10px;
    margin: 8px 0 15px;
    border: 1px solid #ccc;
    border-radius: 5px;
}

.form-box button {
    width: 100%;
    padding: 12px;
    background: #111;
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;
}

.form-box button:hover {
    background: #ff9800;
}
</style>
</head>

<body>

<header>
    <h1>Trendy Covers</h1>
</header>

<section class="form-section">
    <div class="form-box">
        <h2>Registration</h2>

        <!-- FORM NOW SENDS DATA TO PHP -->
        <form method="POST">
            <input type="text" name="username" placeholder="Username" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <input type="password" name="confirmPassword" placeholder="Confirm Password" required>
            <button type="submit">Register</button>
        </form>

    </div>
</section>

</body>
</html>