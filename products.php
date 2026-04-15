<?php
session_start();

// CONNECT DATABASE
$conn = mysqli_connect("localhost", "root", "", "");

// CREATE DATABASE + TABLES
mysqli_query($conn, "CREATE DATABASE IF NOT EXISTS trendy_covers");
mysqli_select_db($conn, "trendy_covers");

mysqli_query($conn, "CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    price INT,
    image VARCHAR(255)
)");

mysqli_query($conn, "CREATE TABLE IF NOT EXISTS cart (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_name VARCHAR(100),
    price INT,
    session_id VARCHAR(255)
)");

// INSERT PRODUCTS (ONLY ONCE)
$check = mysqli_query($conn, "SELECT * FROM products");
if(mysqli_num_rows($check) == 0){
    mysqli_query($conn, "INSERT INTO products (name,price,image) VALUES
    ('Silicone Cover',299,'image/download.jpg'),
    ('Leather Cover',499,'image/download (1).jpg'),
    ('Transparent Cover',249,'image/3.png'),
    ('Transparent Cover',249,'image/4.jpg'),
    ('Transparent Cover',249,'image/5.jpg'),
    ('Transparent Cover',249,'image/6.jpg'),
    ('Transparent Cover',249,'image/7.jpg'),
    ('Transparent Cover',249,'image/8.png')
    ");
}

// ADD TO CART
if(isset($_GET['add'])){
    $id = $_GET['add'];

    $product = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM products WHERE id=$id"));

    mysqli_query($conn, "INSERT INTO cart (product_name,price,session_id)
    VALUES ('".$product['name']."','".$product['price']."','".session_id()."')");

    header("Location: cart.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Products | Trendy Covers</title>

<style>
* { box-sizing: border-box; font-family: 'Segoe UI'; }

body { margin: 0; background: #f2f4f7; }

header {
    background: #111;
    color: white;
    padding: 15px 40px;
    display: flex;
    justify-content: space-between;
}

nav a {
    color: white;
    margin-left: 20px;
    text-decoration: none;
}

.category-wrapper {
    max-width: 1200px;
    margin: auto;
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 25px;
    padding: 20px;
}

.category-card {
    background: white;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 6px 15px rgba(0,0,0,0.1);
}

.category-card img {
    width: 100%;
    height: 180px;
    object-fit: cover;
}

.category-content {
    padding: 15px;
    text-align: center;
}

.price { color: #ff9800; font-weight: bold; }

button {
    padding: 10px;
    background: #111;
    color: white;
    border: none;
    cursor: pointer;
}
html, body {
    height: 100%;
    margin: 0;
}

body {
    display: flex;
    flex-direction: column;
}

.category-wrapper {
    flex: 1;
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
button:hover { background: #ff9800; }
</style>
</head>

<body>

<header>
    <h1>Trendy Covers</h1>
    <nav>
        <a href="index.php">Home</a>
        <a href="cart.php">Cart</a>
    </nav>
</header>

<h2 style="text-align:center;">Select Your Cover</h2>

<div class="category-wrapper">

<?php
$result = mysqli_query($conn, "SELECT * FROM products");

while($row = mysqli_fetch_assoc($result)){
?>
    <div class="category-card">
        <img src="<?php echo $row['image']; ?>">
        <div class="category-content">
            <h3><?php echo $row['name']; ?></h3>
            <div class="price">₹<?php echo $row['price']; ?></div>
            <br>
            <a href="?add=<?php echo $row['id']; ?>">
                <button>Add to Cart</button>
            </a>
        </div>
    </div>
<?php } ?>

</div>

    <footer style="background:#111; color:white; padding:40px 20px; margin-top:40px;">

    <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(220px,1fr)); gap:30px; max-width:1200px; margin:auto;">

        <!-- Brand -->
        <div>
            <h2>Trendy Covers</h2>
            <p style="color:#ccc;">
                Stylish protection for your phone. Simple. Elegant. Durable.
            </p>
        </div>

        <!-- Links -->
        <div>
            <h3>Quick Links</h3>
            <p><a href="index.php">Home</a></p>
            <p><a href="products.php">Products</a></p>
            <p><a href="#">About</a></p>
            <p><a href="#">Contact</a></p>
        </div>

        <!-- Contact -->
        <div>
            <h3>Contact</h3>
            <p>📧 support@trendycovers.com</p>
            <p>📱 +91 9876543210</p>
            <p>📍 India</p>
        </div>

        <!-- Social -->
        <div>
            <h3>Follow Us</h3>
            <p>
                <a href="#">Facebook</a><br>
                <a href="#">Instagram</a><br>
                <a href="#">Twitter</a>
            </p>
        </div>

    </div>

    <hr style="margin:25px 0; border-color:#333;">

    <p style="text-align:center; color:#aaa; margin:0;">
        © 2026 Trendy Covers | All Rights Reserved
    </p>

</footer>

</body>
</html>