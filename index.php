<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Trendy Covers</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background-color: #f4f4f4;
        }

        header {
            background: #111;
            color: white;
            padding: 15px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        nav a {
            color: white;
            text-decoration: none;
            margin-left: 20px;
        }

        nav a:hover {
            color: #ff9800;
        }

        .hero {
            background: linear-gradient(to right, #000, #444);
            color: white;
            padding: 80px 20px;
            text-align: center;
        }

        .hero h2 {
            font-size: 36px;
            margin-bottom: 15px;
        }

        .hero button {
            padding: 12px 25px;
            background: #ff9800;
            border: none;
            color: white;
            font-size: 16px;
            cursor: pointer;
            border-radius: 5px;
        }

        .products {
            padding: 50px 40px;
            text-align: center;
        }

        .products h2 {
            margin-bottom: 30px;
        }

        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
        }

        .product-card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        .product-card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 8px;
        }

        .product-card h3 {
            margin: 10px 0 5px;
        }

        .rating {
            color: #ff9800;
            margin: 5px 0;
        }

        footer {
            background: #111;
            color: white;
            text-align: center;
            padding: 20px;
            margin-top: 40px;
        }
        footer a:hover {
    color: #ff9800;
}
    </style>
</head>

<body>

<header>
    <h1>Trendy Covers</h1>
    <nav>
      <a href="login.php">Home</a>
      <a href="login.php">Products</a>
      <a href="login.php">About Us</a>
      <a href="login.php">Contact</a>
    </nav>
</header>


<section class="hero">
    <div><?php 
    include './compoments/crawsel.php';
    ?>
    </div>
    <div style="margin-top : 50px">
    <h2>Stylish Mobile Covers</h2>
    <p>Protect your phone with premium & trendy covers</p>
    <button onclick="shopNow()">Shop Now</button>
    </div>
    
</section>

<section class="products">
    <h2>Featured Covers</h2>

    <div class="product-grid">

        <div class="product-card">
            <img src="image/9.jpg" alt="Cover 1">
            <h3>Silicone Black Cover</h3>
            <div class="rating">★★★★★</div>
            <p>₹299</p>
        </div>

        <div class="product-card">
            <img src="image/3.png" alt="Cover 2">
            <h3>Transparent Case</h3>
            <div class="rating">★★★★☆</div>
            <p>₹249</p>
        </div>

        <div class="product-card">
            <img src="image/4.jpg" alt="Cover 3">
            <h3>Leather Premium Cover</h3>
            <div class="rating">★★★★★</div>
            <p>₹499</p>
        </div>

        <div class="product-card">
            <img src="image/5.jpg" alt="Cover 4">
            <h3>Printed Designer Case</h3>
            <div class="rating">★★★★☆</div>
            <p>₹349</p>
        </div>

    </div>
</section>

<footer>


<footer>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; text-align: left; max-width: 1200px; margin: auto;">

        <!-- Brand -->
        <div>
            <h3>Trendy Covers</h3>
            <p>Premium and stylish mobile covers to protect your phone with elegance.</p>
        </div>

        <!-- Quick Links -->
        <div>
            <h4>Quick Links</h4>
            <p><a href="login.php" style="color:white; text-decoration:none;">Home</a></p>
            <p><a href="login.php" style="color:white; text-decoration:none;">Products</a></p>
            <p><a href="login.php" style="color:white; text-decoration:none;">About Us</a></p>
            <p><a href="login.php" style="color:white; text-decoration:none;">Contact</a></p>
        </div>

        <!-- Contact -->
        <div>
            <h4>Contact Us</h4>
            <p>Email: support@trendycovers.com</p>
            <p>Phone: +91 9876543210</p>
            <p>Location: India</p>
        </div>

        <!-- Social -->
        <div>
            <h4>Follow Us</h4>
            <p>
                <a href="#" style="color:white; margin-right:10px;">Facebook</a><br>
                <a href="#" style="color:white; margin-right:10px;">Instagram</a><br>
                <a href="#" style="color:white;">Twitter</a>
            </p>
        </div>

    </div>

    <hr style="margin: 20px 0; border-color: #444;">

    <p style="text-align:center; margin:0;">
        © 2026 Trendy Covers | All Rights Reserved
    </p>
</footer>

  
  
</footer>
<script>
    function shopNow() {
        window.location.href = "login.php";
    }
</script>

</body>
</html>
