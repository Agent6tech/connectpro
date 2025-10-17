<?php
session_start();
$pdo = new PDO("mysql:host=localhost;dbname=connect_pro", "root", "");

// Handle search query
$search = isset($_GET['search']) ? trim($_GET['search']) : "";
if (!empty($search)) {
    $stmt = $pdo->prepare("SELECT * FROM gadgets WHERE name LIKE :search OR brand LIKE :search OR features LIKE :search");
    $stmt->execute(['search' => "%$search%"]);
} else {
    $stmt = $pdo->query("SELECT * FROM gadgets");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>Product Listings - Connect Pro</title>
<link rel="stylesheet" href="all-css/product-listings.css" />
<style>
/* Ensure only active image is visible */
.carousel-image { display: none; max-width: 100%; height: auto; }
.carousel-image.active { display: block; }
.carousel-controls button { margin: 0 3px; cursor: pointer; }
</style>
</head>
<body>

<header class="main-header">
  <div class="header-left">
    <div class="logo">CP</div>
    <span class="brand-name">Connect Pro</span>
  </div>
  <nav class="nav-links">
    <a href="index.php">Home</a>
    <a href="#">Products</a>
    <a href="shopping-cart.php">Cart</a>
    <a href="about.php">About</a>
    <a href="contact.php">Contact</a>
  </nav>
  <div class="header-right">
    <form method="GET" class="search-form">
      <input type="text" name="search" placeholder="Search..." value="<?= htmlspecialchars($search) ?>" />
      <button type="submit" class="search-btn">🔍</button>
    </form>

    <?php if (isset($_SESSION['user_id'])): ?>
      <div class="account-container">
        <button class="account-btn" onclick="toggleAccountDropdown()">Account 👤</button>
        <div class="account-dropdown" id="accountDropdown">
          <a href="user-account.php">Manage Account</a>
          <a href="logout.php">Log Out</a>
        </div>
      </div>
    <?php else: ?>
      <button onclick="window.location.href='login.php';" class="login-btn">Log In</button>
    <?php endif; ?>
  </div>
</header>

<?php if ($stmt->rowCount() > 0): ?>
  <?php while ($product = $stmt->fetch()): ?>
    <div class="product-page">
      <!-- Carousel -->
      <div class="carousel" data-interval="3000">
        <img src="<?= htmlspecialchars($product['image_main']) ?>" alt="Main View" class="carousel-image active" />
        <img src="<?= htmlspecialchars($product['image_side']) ?>" alt="Side View" class="carousel-image" />
        <img src="<?= htmlspecialchars($product['image_detail']) ?>" alt="Detail View" class="carousel-image" />
        <div class="carousel-controls">
          <button onclick="showImage(0,this.closest('.carousel'))">1</button>
          <button onclick="showImage(1,this.closest('.carousel'))">2</button>
          <button onclick="showImage(2,this.closest('.carousel'))">3</button>
        </div>
      </div>

      <!-- Info -->
      <form method="POST" action="add-to-cart.php" class="product-form">
        <input type="hidden" name="id" value="<?= $product['id'] ?>">
        <input type="hidden" name="name" value="<?= htmlspecialchars($product['name']) ?>">
        <input type="hidden" name="brand" value="<?= htmlspecialchars($product['brand']) ?>">
        <input type="hidden" name="price" value="<?= $product['price'] ?>">
        <input type="hidden" name="image" value="<?= $product['image_main'] ?>">

        <div class="product-info">
          <h1><?= htmlspecialchars($product['name']) ?></h1>
          <h3>by <?= htmlspecialchars($product['brand']) ?></h3>
          <div class="rating">⭐ <?= $product['rating'] ?> (<?= $product['review_count'] ?> reviews)</div>
          <div class="price">
            <span class="discounted">$<?= $product['price'] ?></span>
            <span class="original">$<?= $product['original_price'] ?></span>
          </div>
          <p class="shipping">✅ <?= $product['stock_status'] ?> - <?= $product['shipping_info'] ?></p>
          <p class="delivery">🚚 <?= $product['delivery_info'] ?></p>

          <ul class="features">
            <?php foreach (explode(',', $product['features']) as $feature): ?>
              <li><?= htmlspecialchars($feature) ?></li>
            <?php endforeach; ?>
          </ul>

          <div class="purchase-options">
            <label for="quantity">Qty:</label>
            <input type="number" name="quantity" id="quantity" value="1" min="1" />
            <button type="submit" class="add-cart">Add to Cart</button>
            <button type="button" class="buy-now"
              onclick='buyNow(<?= json_encode([
                "id" => $product["id"],
                "name" => $product["name"],
                "price" => $product["price"],
                "image" => $product["image_main"]
              ]) ?>)'>
              Buy Now
            </button>
          </div>
        </div>
      </form>

      <!-- Specs -->
      <section class="specs">
        <h2>Technical Specifications</h2>
        <?php if (!empty($product['audio_specs'])): ?>
          <details open>
            <summary>Audio Specifications</summary>
            <ul><?php foreach (explode(',', $product['audio_specs']) as $spec): ?><li><?= htmlspecialchars(trim($spec)) ?></li><?php endforeach; ?></ul>
          </details>
        <?php endif; ?>
        <?php if (!empty($product['connectivity'])): ?>
          <details><summary>Connectivity</summary><p><?= htmlspecialchars($product['connectivity']) ?></p></details>
        <?php endif; ?>
        <?php if (!empty($product['battery_info'])): ?>
          <details><summary>Power & Battery</summary><p><?= htmlspecialchars($product['battery_info']) ?></p></details>
        <?php endif; ?>
        <?php if (!empty($product['dimensions'])): ?>
          <details><summary>Physical Dimensions</summary><p><?= htmlspecialchars($product['dimensions']) ?></p></details>
        <?php endif; ?>
      </section>
    </div>
  <?php endwhile; ?>
<?php else: ?>
  <p style="text-align:center;margin:2rem;">❌ No products found matching "<?= htmlspecialchars($search) ?>".</p>
<?php endif; ?>

<!-- Footer (same as before) -->
<footer class="site-footer">
  <div class="footer-container">
    <div class="footer-column">
      <h3>Products</h3>
      <ul>
        <li><a href="#">Smartphones</a></li>
        <li><a href="#">Laptops</a></li>
        <li><a href="#">Audio Devices</a></li>
        <li><a href="#">Wearables</a></li>
        <li><a href="#">Accessories</a></li>
      </ul>
    </div>

    <div class="footer-column">
      <h3>Customer Care</h3>
      <ul>
        <li><a href="#">Contact Support</a></li>
        <li><a href="#">Track Order</a></li>
        <li><a href="#">Return Policy</a></li>
        <li><a href="#">Warranty Info</a></li>
        <li><a href="#">FAQ</a></li>
      </ul>
    </div>

    <div class="footer-column">
      <h3>Company</h3>
      <ul>
        <li><a href="#">About Connected Pro</a></li>
        <li><a href="#">Contact Us</a></li>
        <li><a href="#">Privacy Policy</a></li>
        <li><a href="#">Careers</a></li>
      </ul>
    </div>
  </div>

  <div class="footer-bottom">
    <p>© 2025 Connected Pro. All rights reserved.</p>
    <p>Customer service: <a href="mailto:help@connectedpro.com">help@connectedpro.com</a> | 1-800-555-0199</p>
    <div class="footer-icons">
      <span>🔵</span><span>🟢</span><span>🟣</span><span>🔴</span>
    </div>
  </div>
</footer>

<script>
// Dropdown toggle
function toggleAccountDropdown(){
  const d=document.getElementById('accountDropdown');
  d.style.display=d.style.display==='block'?'none':'block';
}
document.addEventListener('click',e=>{
  const c=document.querySelector('.account-container');
  if(!c.contains(e.target)){document.getElementById('accountDropdown').style.display='none';}
});

// Carousel manual
function showImage(index,carouselElement){
  const imgs=carouselElement.querySelectorAll('.carousel-image');
  imgs.forEach((img,i)=>img.classList.toggle('active',i===index));
}

// Carousel auto-rotate
document.querySelectorAll('.carousel').forEach(carousel => {
  let currentIndex = 0;
  const images = carousel.querySelectorAll('.carousel-image');
  const intervalTime = parseInt(carousel.getAttribute('data-interval')) || 3000;

  setInterval(() => {
    currentIndex = (currentIndex + 1) % images.length;
    images.forEach((img, i) => img.classList.toggle('active', i === currentIndex));
  }, intervalTime);
});

// Buy Now
function buyNow(product){
  const isLoggedIn=<?= isset($_SESSION['user_id'])?'true':'false' ?>;
  if(!isLoggedIn){window.location.href='login.php?redirect=checkout-and-shipping.php';return;}
  const form=document.createElement('form');
  form.method='POST';form.action='buy-now-handler.php';
  for(let k in product){
    const input=document.createElement('input');
    input.type='hidden';input.name=k;input.value=product[k];
    form.appendChild(input);
  }
  document.body.appendChild(form);
  form.submit();
}
</script>
</body>
</html>
