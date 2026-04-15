<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "trendy_covers");

// REMOVE ITEM
if (isset($_GET['remove'])) {
    $id = $_GET['remove'];
    mysqli_query($conn, "DELETE FROM cart WHERE id=$id");
    header("Location: cart.php");
}

// FETCH CART ITEMS
$result = mysqli_query($conn, "SELECT * FROM cart WHERE session_id='".session_id()."'");

$total = 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Cart | Trendy Covers</title>

<style>
body {
    font-family: Arial;
    background: #f4f4f4;
    margin: 0;
}

header {
    background: #111;
    color: white;
    padding: 15px 40px;
    display: flex;
    justify-content: space-between;
}

.cart-container {
    max-width: 800px;
    margin: 40px auto;
    background: white;
    padding: 20px;
    border-radius: 10px;
}

.cart-item {
    display: flex;
    justify-content: space-between;
    padding: 10px 0;
    border-bottom: 1px solid #ddd;
    align-items: center;
}

.total {
    font-size: 18px;
    font-weight: bold;
    margin-top: 20px;
}

button {
    padding: 6px 12px;
    background: red;
    color: white;
    border: none;
    cursor: pointer;
}

.buy-btn {
    padding: 10px 20px;
    background: #111;
    border-radius: 5px;
}

.buy-btn:hover {
    background: #ff9800;
}
footer a {
    color: #ccc;
    text-decoration: none;
    transition: 0.3s;
    
}

footer a:hover {
    color: #ff9800;
    padding-left: 5px;
}
html, body {
    height: 100%;
    margin: 0;
}
.cart-container {
    flex: 1;
}
</style>
</head>

<body>

<header>
    <h1>Your Cart 🛒</h1>
    <a href="products.php" style="color:white;">Continue Shopping</a>
</header>

<div class="cart-container">

<?php
if (mysqli_num_rows($result) == 0) {
    echo "<p>Your cart is empty.</p>";
} else {
    while($row = mysqli_fetch_assoc($result)) {
        $total += $row['price'];
?>

    <div class="cart-item">
        <span><?php echo $row['product_name']; ?></span>
        <span>₹<?php echo $row['price']; ?></span>

        <!-- REMOVE BUTTON -->
        <a href="?remove=<?php echo $row['id']; ?>">
            <button>Remove</button>
        </a>
    </div>

<?php } } ?>

<div class="total">
    Total: ₹<?php echo $total; ?>
</div>

<br>

<!-- BUY BUTTON -->
<form method="POST">
    <button class="buy-btn" name="buy">Buy Now</button>
</form>

</div>

<?php
// BUY NOW FUNCTION
if (isset($_POST['buy'])) {

    mysqli_query($conn, "DELETE FROM cart WHERE session_id='".session_id()."'");

    echo "<script>alert('Order Placed Successfully! 🎉'); window.location='index.php';</script>";
}
?>

<footer style="background:#111; color:white; padding:40px 20px; margin-top:40px;">

    <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(220px,1fr)); gap:30px; max-width:1200px; margin:auto;">

        <!-- Brand -->
        <div>
            <h2 style="margin-bottom:10px;">Trendy Covers</h2>
            <p style="color:#ccc;">
                Your one-stop destination for stylish, durable, and premium mobile covers.
            </p>
        </div>

        <!-- Links -->
        <div>
            <h3>Explore</h3>
            <p><a href="index.php">🏠 Home</a></p>
            <p><a href="products.php">📦 Products</a></p>
            <p><a href="#">ℹ️ About</a></p>
            <p><a href="#">📞 Contact</a></p>
        </div>

        <!-- Help -->
        <div>
            <h3>Support</h3>
            <p>📧 support@trendycovers.com</p>
            <p>📱 +91 9876543210</p>
            <p>🚚 Fast Delivery Available</p>
            <p>🔒 Secure Payments</p>
        </div>

        <!-- Social -->
        <div>
            <h3>Stay Connected</h3>
            <p>
                <a href="#">📘 Facebook</a><br>
                <a href="#">📸 Instagram</a><br>
                <a href="#">🐦 Twitter</a>
            </p>
        </div>

    </div>

    <hr style="margin:25px 0; border-color:#333;">

    <p style="text-align:center; color:#aaa; margin:0;">
        © 2026 Trendy Covers | Designed with ❤️ in India
    </p>

</footer>

</body>
</html>