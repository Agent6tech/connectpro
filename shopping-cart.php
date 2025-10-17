<?php
session_start();
$cart = $_SESSION['cart'] ?? [];

/* === Featured products array (can come from DB later) === */
$featured = [
  [
    "image" => "images/headset3.jpg",
    "name" => "Aura X Pro Headphones",
    "desc" => "Cybernetic Headphones",
    "price" => 349.99
  ],
  [
    "image" => "images/image2.webp",
    "name" => "Chrome-Link Watch X1",
    "desc" => "Smartwatch X1",
    "price" => 499.00
  ],
  [
    "image" => "images/image3.jpeg",
    "name" => "Nexus VR Headset",
    "desc" => "Immersive Reality Goggles",
    "price" => 799.50
  ],
  [
    "image" => "images/image4.jpg",
    "name" => "Stealth Drone S-4",
    "desc" => "Next-Gen Precision Drone",
    "price" => 1250.00
  ],
  [
    "image" => "images/jbl1.jpeg",
    "name" => "JBL Tune 760NC",
    "desc" => "Wireless Noise Cancelling Headphones",
    "price" => 129.00
  ],
    [
    "image" => "images/drone2.jpeg",
    "name" => "DJI Mini 3 Pro",
    "desc" => "Smart Drone with 4K Camera",
    "price" => 499.00
  ],
    [
    "image" => "images/huawei1.jpeg",
    "name" => "Huawei p30",
    "desc" => "Smartphone with Excellent Camera",
    "price" => 299.00
  ],
    [
    "image" => "images/macbook1.jpeg",
    "name" => "MacBook Pro 14",
    "desc" => "Apple M1 Pro Chip",
    "price" => 1999.00
  ],
    [
    "image" => "images/mouse.webp",
    "name" => "Logitech MX Master 3",
    "desc" => "Advanced Wireless Mouse",
    "price" => 99.99
  ],
    [
    "image" => "images/keyboard.webp",
    "name" => "Keychron K",
    "desc" => "Mechanical Keyboard",
    "price" => 89.99
  ],
    [
    "image" => "images/asus1.jpeg",
    "name" => "ASUS ROG Zephyrus G14",
    "desc" => "Gaming Laptop",
    "price" => 1499.00
  ],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>Connect Pro – Shopping Cart</title>
<style>
:root{
  --bg:#0a0a0d;
  --surface:#141418;
  --card:#1c1c22;
  --accent:#6a0dad;
  --accent2:#9b30ff;
  --text:#fff;
  --muted:#aaa;
  --glow:0 0 20px rgba(155,48,255,0.6);
}
body{
  margin:0;font-family:'Segoe UI',sans-serif;
  background:var(--bg);color:var(--text);
}

/* ===== HEADER ===== */
header{
  display:flex;justify-content:space-between;align-items:center;
  background:#000;padding:1rem 2rem;
  position:sticky;top:0;z-index:50;
  box-shadow:0 4px 20px rgba(155,48,255,0.15);
}
.logo{
  font-size:1.5rem;font-weight:bold;
  background:linear-gradient(135deg,var(--accent),var(--accent2));
  -webkit-background-clip:text;-webkit-text-fill-color:transparent;
}
nav ul{
  list-style:none;display:flex;gap:1.5rem;margin:0;padding:0;
}
nav a{
  color:#fff;text-decoration:none;font-weight:500;
  position:relative;transition:color .3s;
}
nav a::after{
  content:'';position:absolute;bottom:-4px;left:0;width:0;height:2px;
  background:var(--accent2);transition:width .3s;
}
nav a:hover{color:var(--accent2);}
nav a:hover::after{width:100%;}

/* ===== CART CONTAINER ===== */
.cart-container{
  display:flex;flex-wrap:wrap;gap:2rem;padding:2rem;justify-content:center;
}
.cart-items{
  flex:2;min-width:300px;
  background:rgba(28,28,34,0.8);backdrop-filter:blur(10px);
  padding:1.5rem;border-radius:14px;
  box-shadow:0 0 25px rgba(155,48,255,0.15);
}
.cart-items h2{
  font-size:1.8rem;text-shadow:0 0 10px var(--accent);
  margin-top:0;margin-bottom:1.5rem;
}

/* ===== CART ITEM ===== */
.cart-item{
  display:flex;align-items:center;
  background:rgba(20,20,25,0.85);
  border:1px solid rgba(155,48,255,0.15);
  padding:1rem;margin-bottom:1rem;border-radius:12px;
  box-shadow:inset 0 0 12px rgba(155,48,255,0.1);
  transition:transform .25s ease,box-shadow .25s ease;
}
.cart-item:hover{
  transform:translateY(-3px);
  box-shadow:0 0 15px rgba(155,48,255,0.3);
}
.cart-item img{
  width:100px;height:100px;object-fit:cover;
  border-radius:8px;margin-right:1rem;
  box-shadow:0 0 12px rgba(155,48,255,0.3);
}
.item-details h3{margin:0;color:#fff;}
.item-details p{color:#c9b8ff;margin:.3rem 0;}
.price-qty{
  display:flex;align-items:center;gap:1rem;
  margin-top:.6rem;
}
.price-qty input{
  width:60px;border:none;border-radius:6px;
  padding:.3rem;background:#1e1e1e;color:#fff;text-align:center;
}
.delete-btn{
  background:none;border:none;color:#ff5555;font-size:1.3rem;
  margin-left:auto;cursor:pointer;transition:transform .2s;
}
.delete-btn:hover{transform:scale(1.15);}

/* ===== ORDER SUMMARY ===== */
.order-summary{
  flex:1;min-width:280px;
  background:rgba(20,20,28,0.85);
  backdrop-filter:blur(12px);
  padding:1.5rem;border-radius:14px;
  box-shadow:0 0 25px rgba(155,48,255,0.15);
  height:fit-content;
}
.order-summary h2{
  margin-top:0;margin-bottom:1.2rem;
  text-shadow:0 0 10px var(--accent);
}
.summary-line{
  display:flex;justify-content:space-between;
  margin-bottom:.6rem;font-size:1rem;color:#ccc;
}
.total{
  color:#fff;font-weight:700;margin-top:1rem;font-size:1.1rem;
}
.summary-buttons{
  display:flex;flex-direction:column;gap:.7rem;margin-top:1.5rem;
}
.checkout-btn,.continue-btn{
  border:none;padding:.8rem;border-radius:10px;
  font-weight:600;cursor:pointer;
  transition:transform .25s ease,box-shadow .25s ease;
}
.checkout-btn{
  background:linear-gradient(135deg,var(--accent),var(--accent2));
  color:#fff;box-shadow:0 0 15px rgba(155,48,255,0.4);
}
.checkout-btn:hover{transform:translateY(-3px);}
.continue-btn{
  background:#333;color:#fff;
}
.continue-btn:hover{
  transform:translateY(-3px);
  background:rgba(155,48,255,0.3);
}

/* ===== FEATURED CAROUSEL ===== */
.featured-section{
  text-align:center;
  padding:3rem 2rem;
  margin-top:2rem;
  overflow:hidden;
  position:relative;
}
.featured-section h2{
  font-size:2rem;
  text-shadow:0 0 10px var(--accent);
  margin-bottom:2rem;
}
.carousel{
  display:flex;
  gap:2rem;
  transition:transform 0.6s ease-in-out;
}
.slide{
  min-width:250px;
  flex-shrink:0;
  background:rgba(28,28,34,0.9);
  border:1px solid rgba(155,48,255,0.1);
  border-radius:14px;
  padding:1rem;
  text-align:center;
  box-shadow:inset 0 0 12px rgba(155,48,255,0.15);
}
.slide img{
  width:100%;
  height:180px;
  object-fit:cover;
  border-radius:10px;
  margin-bottom:1rem;
}
.slide h3{margin:.4rem 0;color:#fff;}
.slide p{color:#ccc;margin:.2rem 0;}
.slide span{display:block;font-weight:700;margin-top:.6rem;color:#fff;}
.slide button{
  background:linear-gradient(135deg,var(--accent),var(--accent2));
  border:none;
  padding:.5rem 1rem;
  border-radius:8px;
  color:#fff;
  font-weight:600;
  cursor:pointer;
  margin-top:.5rem;
  transition:transform .2s;
}
.slide button:hover{transform:scale(1.05);}
.carousel-btn{
  position:absolute;
  top:50%;
  transform:translateY(-50%);
  background:rgba(0,0,0,0.4);
  color:#fff;
  border:none;
  border-radius:50%;
  width:40px;height:40px;
  cursor:pointer;
  font-size:1.5rem;
  transition:background .3s;
  z-index:10;
}
.carousel-btn:hover{background:rgba(155,48,255,0.6);}
.carousel-btn.prev{left:15px;}
.carousel-btn.next{right:15px;}
@media(max-width:768px){
  .carousel{gap:1rem;}
  .slide{min-width:80%;}
}

/* ===== FOOTER ===== */
footer{
  background:#000;
  color:#fff;
  text-align:center;
  padding:2rem 1rem;
  margin-top:3rem;
  border-top:1px solid rgba(155,48,255,0.2);
  box-shadow:0 -2px 15px rgba(155,48,255,0.1);
}
footer .footer-grid{
  display:grid;
  grid-template-columns:repeat(auto-fit,minmax(180px,1fr));
  gap:2rem;
  max-width:1000px;
  margin:0 auto 1.5rem;
}
footer .footer-col h3{
  color:var(--accent2);
  margin-bottom:.7rem;
  text-shadow:0 0 10px var(--accent);
}
footer .footer-col a{
  display:block;
  color:#bbb;
  text-decoration:none;
  margin-bottom:.3rem;
  font-size:.95rem;
  transition:color .3s;
}
footer .footer-col a:hover{color:#fff;}
footer .socials{
  display:flex;
  justify-content:center;
  align-items:center;
  gap:0.8rem;
  margin-top:1rem;
  flex-wrap:wrap;
}
footer .socials a{
  display:flex;
  justify-content:center;
  align-items:center;
  width:40px;
  height:40px;
  border-radius:50%;
  overflow:hidden;
  background:linear-gradient(135deg,var(--accent),var(--accent2));
  box-shadow:0 0 10px rgba(155,48,255,0.3);
  transition:transform 0.3s ease, box-shadow 0.3s ease;
}
footer .socials a:hover{
  transform:scale(1.1);
  box-shadow:0 0 15px rgba(155,48,255,0.5);
}
footer .socials a img{
  width:60%;
  height:60%;
  object-fit:cover;
  border-radius:50%;
}
footer p.copy{
  font-size:.9rem;color:#888;margin-top:1.5rem;
}
</style>
</head>
<body>

<header>
  <div class="logo">CP</div>
  <nav>
    <ul>
      <li><a href="index.php">Home</a></li>
      <li><a href="product-listing.php">Products</a></li>
      <li><a href="about.php">About</a></li>
      <li><a href="contact.php">Contact</a></li>
    </ul>
  </nav>
</header>

<main class="cart-container">
  <section class="cart-items">
    <h2>Your Cart</h2>

    <?php if (empty($cart)): ?>
      <p>Your cart is empty.</p>
    <?php else: ?>
      <?php foreach ($cart as $id => $item):
        $total = $item['price'] * $item['quantity'];
      ?>
      <div class="cart-item">
        <img src="<?= htmlspecialchars($item['image']) ?>" alt="<?= htmlspecialchars($item['name']) ?>">
        <div class="item-details">
          <h3><?= htmlspecialchars($item['name']) ?></h3>
          <p>by <?= htmlspecialchars($item['brand']) ?></p>
          <div class="price-qty">
            <span>$<?= number_format($item['price'], 2) ?></span>
            <input type="number" value="<?= $item['quantity'] ?>" min="1" readonly />
            <span>Total: $<?= number_format($total, 2) ?></span>
          </div>
        </div>
        <form method="POST" action="remove-item.php">
          <input type="hidden" name="id" value="<?= $id ?>">
          <button class="delete-btn">🗑️</button>
        </form>
      </div>
      <?php endforeach; ?>
    <?php endif; ?>
  </section>

  <aside class="order-summary">
    <h2>Order Summary</h2>
    <?php
      $subtotal = array_sum(array_map(fn($i) => $i['price'] * $i['quantity'], $cart));
      $shipping = $subtotal > 0 ? 5.98 : 0;
      $tax = $subtotal * 0.05;
      $total = $subtotal + $shipping + $tax;
    ?>
    <div class="summary-line"><span>Subtotal:</span><span>$<?= number_format($subtotal, 2) ?></span></div>
    <div class="summary-line"><span>Shipping:</span><span>$<?= number_format($shipping, 2) ?></span></div>
    <div class="summary-line"><span>Tax (5%):</span><span>$<?= number_format($tax, 2) ?></span></div>
    <div class="summary-line total"><span>Total:</span><span>$<?= number_format($total, 2) ?></span></div>

    <div class="summary-buttons">
      <button onclick="window.location.href='checkout-and-shipping.php';" class="checkout-btn">Proceed to Checkout</button>
      <button onclick="window.location.href='product-listing.php';" class="continue-btn">Continue Shopping</button>
    </div>
  </aside>
</main>

<!-- ✅ Featured Gear Carousel -->
<section class="featured-section">
  <h2>Featured Gear & Top Picks</h2>
  <button class="carousel-btn prev" id="prevBtn">‹</button>
  <button class="carousel-btn next" id="nextBtn">›</button>

  <div class="carousel" id="carousel">
    <?php foreach ($featured as $product): ?>
      <div class="slide">
        <img src="<?= htmlspecialchars($product['image']) ?>" alt="<?= htmlspecialchars($product['name']) ?>">
        <h3><?= htmlspecialchars($product['name']) ?></h3>
        <p><?= htmlspecialchars($product['desc']) ?></p>
        <span>$<?= number_format($product['price'], 2) ?></span>
        <button onclick="window.location.href='product-listing.php'">View Details</button>
      </div>
    <?php endforeach; ?>
  </div>
</section>

<footer>
  <div class="footer-grid">
    <div class="footer-col">
      <h3>Connect Pro</h3>
      <p>Your Ultimate Tech Destination. Discover futuristic gadgets built to empower your lifestyle.</p>
    </div>
    <div class="footer-col">
      <h3>Quick Links</h3>
      <a href="index.php">Home</a>
      <a href="product-listing.php">Shop</a>
      <a href="about.php">About Us</a>
      <a href="contact.php">Contact</a>
    </div>
    <div class="footer-col">
      <h3>Support</h3>
      <a href="#">FAQs</a>
      <a href="#">Shipping & Returns</a>
      <a href="#">Privacy Policy</a>
      <a href="#">Terms of Service</a>
    </div>
    <div class="footer-col">
      <h3>Follow Us</h3>
      <div class="socials">
        <a href="#"><img src="images/insta.jpeg" alt="Instagram"></a>
        <a href="#"><img src="images/twitter.png" alt="Twitter"></a>
        <a href="#"><img src="images/facebook.png" alt="Facebook"></a>
        <a href="#"><img src="images/facebook.png" alt="Facebook"></a>
      </div>
    </div>
  </div>
  <p class="copy">© <?= date('Y') ?> Connect Pro. All Rights Reserved.</p>
</footer>

<!-- ✅ Carousel Script -->
<script>
const carousel = document.getElementById('carousel');
const slides = document.querySelectorAll('.slide');
let index = 0;
const intervalTime = 3000;
let autoSlide = setInterval(nextSlide, intervalTime);

function nextSlide(){
  index = (index + 1) % slides.length;
  updateCarousel();
}
function prevSlide(){
  index = (index - 1 + slides.length) % slides.length;
  updateCarousel();
}
function updateCarousel(){
  const slideWidth = slides[0].offsetWidth + 32;
  carousel.style.transform = `translateX(-${index * slideWidth}px)`;
}
document.getElementById('nextBtn').addEventListener('click', () => {
  nextSlide();
  resetAuto();
});
document.getElementById('prevBtn').addEventListener('click', () => {
  prevSlide();
  resetAuto();
});
function resetAuto(){
  clearInterval(autoSlide);
  autoSlide = setInterval(nextSlide, intervalTime);
}
carousel.addEventListener('mouseover', () => clearInterval(autoSlide));
carousel.addEventListener('mouseleave', () => autoSlide = setInterval(nextSlide, intervalTime));
</script>

</body>
</html>
