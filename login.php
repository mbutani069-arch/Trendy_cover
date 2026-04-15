<?php
// DATABASE CONNECTION
$conn = mysqli_connect("localhost", "root", "", "trendy_covers");

// CREATE DATABASE & TABLE (AUTO)
mysqli_query($conn, "CREATE DATABASE IF NOT EXISTS trendy_covers");
mysqli_select_db($conn, "trendy_covers");

mysqli_query($conn, "CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    email VARCHAR(100),
    password VARCHAR(100)
)");

// REGISTER
if (isset($_POST['register'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    mysqli_query($conn, "INSERT INTO users (name,email,password)
    VALUES ('$name','$email','$password')");

    echo "<script>alert('Registered Successfully!');</script>";
}

// LOGIN
if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $result = mysqli_query($conn, "SELECT * FROM users 
    WHERE email='$email' AND password='$password'");

    if (mysqli_num_rows($result) > 0) {
        echo "<script>alert('Login Successful'); window.location='home.php';</script>";
    } else {
        echo "<script>alert('Invalid Login');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login/Register | Trendy Covers</title>

<style>
body {
    font-family: Arial;
    background: #f4f4f4;
}

.container {
    width: 350px;
    margin: 80px auto;
    background: white;
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0 0 15px rgba(0,0,0,0.1);
}

h2 {
    text-align: center;
}

input {
    width: 100%;
    padding: 10px;
    margin: 8px 0 15px;
}

button {
    width: 100%;
    padding: 12px;
    background: #111;
    color: white;
    border: none;
    cursor: pointer;
}

button:hover {
    background: #ff9800;
}

.toggle {
    text-align: center;
    margin-top: 10px;
    cursor: pointer;
    color: blue;
}
</style>

</head>

<body>

<div class="container">

<!-- LOGIN FORM -->
<div id="loginBox">
    <h2>Login</h2>
    <form method="POST">
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button name="login">Login</button>
    </form>

    <p class="toggle" onclick="showRegister()">Don't have account? Register</p>
</div>

<!-- REGISTER FORM -->
<div id="registerBox" style="display:none;">
    <h2>Register</h2>
    <form method="POST">
        <input type="text" name="name" placeholder="Name" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button name="register">Register</button>
    </form>

    <p class="toggle" onclick="showLogin()">Already have account? Login</p>
</div>

</div>

<script>
function showRegister() {
    document.getElementById("loginBox").style.display = "none";
    document.getElementById("registerBox").style.display = "block";
}

function showLogin() {
    document.getElementById("registerBox").style.display = "none";
    document.getElementById("loginBox").style.display = "block";
}
</script>

</body>
</html>