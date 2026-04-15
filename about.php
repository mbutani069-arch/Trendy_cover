<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>About Us | TreandyCover</title>

<style>
* {margin: 0; padding: 0; box-sizing: border-box;}

body {
  font-family: 'Segoe UI', sans-serif;
  line-height: 1.6;
  color: #333;
  background: #fff;
}

header {
  background: #111;
  color: white;
  padding: 15px 40px;
  display: flex;
  justify-content: space-between;
  align-items: center;
}

header h1 {
  font-size: 2rem;
  font-family: 'Georgia', serif;
  letter-spacing: 2px;
}

nav ul {
  list-style: none;
  display: flex;
  gap: 20px;
}

nav a {
  color: white;
  text-decoration: none;
  font-weight: bold;
  text-transform: uppercase;
  letter-spacing: 1px;
}

nav a:hover {color: #f1c40f;}

section {
  padding: 60px 20px;
  text-align: center;
  max-width: 900px;
  margin: auto;
}

section h2 {
  margin-bottom: 20px;
  font-size: 2rem;
  font-family: 'Georgia', serif;
}

section p {
  margin-bottom: 20px;
  font-size: 1.1rem;
}

.highlight-box {
  background: #fafafa;
  padding: 30px;
  margin-top: 30px;
  border-radius: 10px;
  box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}

.highlight-box h3 {
  margin-bottom: 15px;
  font-family: 'Georgia', serif;
}

footer {
  background: #111;
  color: white;
  text-align: center;
  padding: 20px;
  margin-top: 40px;
}

footer a {color: #f1c40f; text-decoration: none;}
footer a:hover {text-decoration: underline;}

.btn {
  display: inline-block;
  background: #f1c40f;
  color: #111;
  padding: 8px 15px;
  border-radius: 5px;
  font-weight: bold;
  border: none;
  cursor: pointer;
}
</style>
</head>

<body>

<header>
  <h1>TreandyCover</h1>
  <nav>
    <ul>
      <li><a href="index.php">Home</a></li>
      <li><a href="products.php">Products</a></li>
      <li><a href="about.php">About Us</a></li>
      <li><a href="contact.php">Contact</a></li>
    </ul>
  </nav>
</header>

<section>
  <h2>About Us</h2>

  <p>
    Welcome to <strong>TreandyCover</strong>, your trusted destination for premium, stylish, and durable mobile covers. 
    We believe your smartphone is more than just a device — it’s a reflection of your personality and lifestyle. 
    That’s why we provide trendy, modern, and high-quality mobile covers that perfectly combine protection with fashion.
  </p>

  <p>
    At TreandyCover, customer satisfaction and quality are our top priorities. Every product is carefully selected 
    to ensure maximum protection, perfect fitting, and long-lasting durability. Whether you prefer minimal transparent 
    cases, bold designer prints, or premium leather finishes — we have something for everyone.
  </p>

  <p>
    Our goal is simple: to offer affordable yet premium mobile accessories that help you protect your device in style. 
    We continuously update our collection with the latest trends to make sure you always get something new, fresh, and exciting.
  </p>

  <div class="highlight-box">
    <h3>Our Mission</h3>
    <p>
      To deliver stylish and high-quality mobile accessories at affordable prices while ensuring complete customer satisfaction.
    </p>
  </div>

  <div class="highlight-box">
    <h3>Our Vision</h3>
    <p>
      To become one of the most trusted and loved online brands for mobile covers by combining fashion, innovation, and protection.
    </p>
  </div>

  <div class="highlight-box">
    <h3>Why Choose TreandyCover?</h3>
    <p>✔ Premium Quality Materials</p>
    <p>✔ Trendy & Latest Designs</p>
    <p>✔ Affordable Prices</p>
    <p>✔ Customer Satisfaction Guaranteed</p>
  </div>

</section>

<footer>




  
  
</footer>

<script>
document.addEventListener('DOMContentLoaded', function() {

  const section = document.querySelector('section');
  section.style.opacity = 0;
  section.style.transform = 'translateY(10px)';

  setTimeout(() => {
    section.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
    section.style.opacity = 1;
    section.style.transform = 'translateY(0)';
  }, 100);

  const topBtn = document.createElement('button');
  topBtn.textContent = 'Top';
  topBtn.className = 'btn';
  topBtn.style.position = 'fixed';
  topBtn.style.bottom = '15px';
  topBtn.style.right = '15px';
  topBtn.style.display = 'none';

  document.body.appendChild(topBtn);

  window.addEventListener('scroll', function() {
    if (window.scrollY > 300) {
      topBtn.style.display = 'block';
    } else {
      topBtn.style.display = 'none';
    }
  });

  topBtn.addEventListener('click', function() {
    window.scrollTo({ top: 0, behavior: 'smooth' });
  });

});
</script>

</body>
</html>
