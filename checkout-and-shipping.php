<?php
session_start();

// --- DATABASE CONNECTION ---
$host = "localhost";
$db   = "connect_pro";
$user = "root";
$pass = "";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("DB Connection failed: " . $e->getMessage());
}

// --- REDIRECT TO LOGIN IF NOT LOGGED IN ---
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php?redirect=checkout-and-shipping.php");
    exit();
}

// --- FETCH USER INFO ---
$stmtUser = $pdo->prepare("SELECT full_name, email, role FROM users WHERE id = ?");
$stmtUser->execute([$_SESSION['user_id']]);
$user = $stmtUser->fetch(PDO::FETCH_ASSOC);

// --- CART HANDLING ---
if (isset($_SESSION['buy_now']) && is_array($_SESSION['buy_now'])) {
    $cart = [$_SESSION['buy_now']];
} else {
    $cart = $_SESSION['cart'] ?? [];
}

// --- CALCULATIONS ---
$subtotal = !empty($cart) ? array_sum(array_map(fn($i) => $i['price'] * $i['quantity'], $cart)) : 0;
$shipping = 5.00;
$tax = $subtotal * 0.05;
$total = $subtotal + $shipping + $tax;

// --- HANDLE SHIPPING FORM SUBMISSION ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id   = $_SESSION['user_id'];
    $fullname  = $_POST['fullname'] ?? '';
    $email     = $_POST['email'] ?? '';
    $phone     = $_POST['phone'] ?? '';
    $apartment = $_POST['apartment'] ?? '';
    $city      = $_POST['city'] ?? '';
    $state     = $_POST['state'] ?? '';
    $zip       = $_POST['zip'] ?? '';
    $country   = $_POST['country'] ?? '';
    $shipping  = $_POST['shipping_method'] ?? 5.00;

    $stmt = $pdo->prepare("INSERT INTO shipping_details 
        (user_id, fullname, email, phone, apartment, city, state, zip, country, shipping_method) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([$user_id, $fullname, $email, $phone, $apartment, $city, $state, $zip, $country, $shipping]);

    header("Location: payment.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Checkout - ConnectPro</title>
<link rel="stylesheet" href="all-css/checkout.css">
<style>
/* === GLOBAL FUTURISTIC STYLE === */
* {
  box-sizing: border-box;
  transition: all 0.3s ease;
}
body {
  font-family: 'Poppins', sans-serif;
  background: radial-gradient(circle at 50% 0%, #0a001a, #000);
  color: #fff;
  overflow-x: hidden;
  margin: 0;
  padding: 0;
}

/* === HEADER === */
.main-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  background: rgba(20, 0, 40, 0.9);
  padding: 1rem 3rem;
  backdrop-filter: blur(10px);
  border-bottom: 2px solid #7a28ff;
  box-shadow: 0 0 15px #7a28ff66;
  position: sticky;
  top: 0;
  z-index: 10;
}
.logo {
  font-size: 1.8rem;
  font-weight: 800;
  color: #fff;
  text-shadow: 0 0 10px #a855ff, 0 0 25px #7a28ff;
}
.brand-name {
  font-size: 1.2rem;
  color: #aaa;
}
.nav-links a {
  color: #fff;
  margin: 0 1rem;
  position: relative;
  text-decoration: none;
  font-weight: 500;
}
.nav-links a::after {
  content: '';
  position: absolute;
  bottom: -5px;
  left: 0;
  height: 2px;
  width: 0;
  background: linear-gradient(90deg, #7a28ff, #b372ff);
  transition: width 0.3s;
}
.nav-links a:hover::after {
  width: 100%;
}
.nav-links a:hover {
  color: #b372ff;
}
.header-right .account-btn {
  background: none;
  border: 1px solid #7a28ff;
  border-radius: 30px;
  padding: 0.5rem 1rem;
  color: #fff;
  cursor: pointer;
  font-weight: 500;
}
.header-right .account-btn:hover {
  background: linear-gradient(90deg, #7a28ff, #b372ff);
  box-shadow: 0 0 15px #7a28ff88;
}

/* === CHECKOUT CONTAINER === */
.checkout-container {
  max-width: 1200px;
  margin: 2rem auto;
  background: rgba(30, 0, 60, 0.3);
  border: 1px solid #7a28ff44;
  border-radius: 20px;
  box-shadow: 0 0 40px #7a28ff22;
  padding: 2rem;
  backdrop-filter: blur(8px);
  animation: fadeIn 1s ease forwards;
}
@keyframes fadeIn {
  from {opacity: 0; transform: translateY(30px);}
  to {opacity: 1; transform: translateY(0);}
}
.checkout-container h2 {
  text-align: center;
  color: #b372ff;
  font-size: 2rem;
  margin-bottom: 2rem;
  text-shadow: 0 0 8px #7a28ff;
}

/* === GRID === */
.checkout-grid {
  display: grid;
  grid-template-columns: 2fr 1fr;
  gap: 2rem;
}

/* === SHIPPING DETAILS === */
.shipping-details {
  background: rgba(255,255,255,0.05);
  border: 1px solid #7a28ff33;
  padding: 1.5rem;
  border-radius: 16px;
  box-shadow: 0 0 20px #7a28ff11;
}
.shipping-details h3 {
  color: #b372ff;
  margin-bottom: 1rem;
}
.shipping-details input,
.shipping-details select {
  width: 100%;
  padding: 0.8rem;
  border-radius: 10px;
  border: none;
  margin-bottom: 1rem;
  background: rgba(255,255,255,0.1);
  color: #fff;
  outline: none;
}
.shipping-details input:focus,
.shipping-details select:focus {
  box-shadow: 0 0 10px #7a28ff;
  transform: scale(1.02);
}
.shipping-details h4 {
  margin-top: 1rem;
  color: #b372ff;
}

/* ✅ FIXED RADIO BUTTON ALIGNMENT */
.shipping-details label {
  display: flex;
  align-items: center;
  gap: 10px;
  margin: 0.5rem 0;
  cursor: pointer;
  color: #ccc;
}
.shipping-details input[type="radio"] {
  accent-color: #7a28ff;
  margin-right: 10px;
  width: 18px;
  height: 18px;
  cursor: pointer;
}

/* === BUTTON === */
.continue-btn {
  width: 100%;
  background: linear-gradient(90deg, #7a28ff, #b372ff);
  border: none;
  padding: 0.9rem;
  border-radius: 12px;
  color: #fff;
  font-size: 1rem;
  cursor: pointer;
  font-weight: bold;
  letter-spacing: 1px;
  transition: all 0.3s ease;
  box-shadow: 0 0 15px #7a28ff88;
}
.continue-btn:hover {
  transform: scale(1.05);
  box-shadow: 0 0 25px #b372ffcc;
}

/* === ORDER SUMMARY === */
.order-summary {
  background: rgba(255,255,255,0.05);
  border: 1px solid #7a28ff33;
  padding: 1.5rem;
  border-radius: 16px;
  box-shadow: 0 0 20px #7a28ff11;
}
.order-summary h3 {
  color: #b372ff;
  margin-bottom: 1rem;
}
.summary-item {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 0.7rem;
  color: #eee;
}
.summary-item img {
  border: 1px solid #7a28ff44;
  box-shadow: 0 0 10px #7a28ff44;
  transition: transform 0.3s;
}
.summary-item img:hover {
  transform: scale(1.1);
}
.summary-item.total {
  border-top: 1px solid #7a28ff33;
  padding-top: 1rem;
  font-weight: bold;
  color: #fff;
}
.placeholder {
  text-align: center;
  color: #ccc;
  padding: 2rem 0;
  border: 2px dashed #7a28ff33;
  border-radius: 12px;
}

/* === FOOTER === */
.site-footer {
  text-align: center;
  padding: 1rem;
  background: rgba(10,0,20,0.9);
  color: #999;
  font-size: 0.9rem;
  border-top: 1px solid #7a28ff33;
}
.site-footer p {
  margin: 0;
  color: #b372ff88;
}

/* === RESPONSIVE === */
@media(max-width: 900px) {
  .checkout-grid { grid-template-columns: 1fr; }
}
</style>
</head>
<body>

<header class="main-header">
  <div class="header-left">
    <div class="logo">CP</div>
    <span class="brand-name">ConnectPro</span>
  </div>
  <nav class="nav-links">
    <a href="index.php">Home</a>
    <a href="product-listing.php">All Gadgets</a>
    <a href="shopping-cart.php">Cart</a>
  </nav>
  <div class="header-right">
    <?php if ($user): ?>
      <form method="POST" action="logout.php" style="display:inline;">
        <button class="account-btn" type="submit">👤 <?= htmlspecialchars($user['full_name']) ?> | Logout</button>
      </form>
    <?php else: ?>
      <button onclick="window.location.href='login.php';" class="account-btn">Login</button>
    <?php endif; ?>
  </div>
</header>

<main class="checkout-container">
  <h2><?= isset($_SESSION['buy_now']) ? 'Instant Purchase Checkout' : 'Step 1 of 3: Shipping' ?></h2>
  <div class="checkout-grid">
    
    <!-- Shipping Form -->
    <section class="shipping-details">
      <h3>Shipping Details</h3>
      <form id="shippingForm" action="" method="POST">
        <input type="text" name="fullname" placeholder="Full Name" required value="<?= htmlspecialchars($user['full_name'] ?? '') ?>"/>
        <input type="email" name="email" placeholder="Email Address" required value="<?= htmlspecialchars($user['email'] ?? '') ?>"/>
        <input type="tel" name="phone" placeholder="Phone Number" required />
        <input type="text" name="apartment" placeholder="Apartment, suite, etc. (optional)" />
        <input type="text" name="city" placeholder="City" required />
        <input type="text" name="state" placeholder="State / Province" required />
        <input type="text" name="zip" placeholder="ZIP / Postal Code" required />
        <select name="country" required>
          <option>United States</option>
          <option>Canada</option>
          <option>United Kingdom</option>
          <option>Africa</option>
        </select>

        <h4>Shipping Method</h4>
        <label><input type="radio" name="shipping_method" value="5.00" checked> Standard – $5.00</label>
        <label><input type="radio" name="shipping_method" value="15.00"> Express – $15.00</label>
        <label><input type="radio" name="shipping_method" value="25.00"> Overnight – $25.00</label>

        <button type="submit" class="continue-btn">Continue to Payment</button>
      </form>
    </section>

    <!-- Order Summary -->
    <aside class="order-summary">
      <h3>Order Summary</h3>
      <?php if (!empty($cart)): ?>
        <?php foreach ($cart as $item): ?>
          <div class="summary-item">
            <img src="<?= htmlspecialchars($item['image']) ?>" width="70" style="border-radius:8px;margin-right:8px;">
            <span><?= htmlspecialchars($item['name']) ?> (x<?= $item['quantity'] ?>)</span>
            <span>$<?= number_format($item['price'] * $item['quantity'], 2) ?></span>
          </div>
        <?php endforeach; ?>
        <hr>
        <div class="summary-item"><span>Subtotal:</span><span id="subtotal">$<?= number_format($subtotal,2) ?></span></div>
        <div class="summary-item"><span>Shipping:</span><span id="shipping">$<?= number_format($shipping,2) ?></span></div>
        <div class="summary-item"><span>Tax (5%):</span><span id="tax">$<?= number_format($tax,2) ?></span></div>
        <div class="summary-item total"><strong>Total:</strong><strong id="total">$<?= number_format($total,2) ?></strong></div>
      <?php else: ?>
        <div class="placeholder">
          🛒 No items selected for checkout.<br>
          <small>Add a product or click “Buy Now” to begin.</small>
        </div>
      <?php endif; ?>
    </aside>
  </div>
</main>

<footer class="site-footer">
  <p>© 2025 ConnectPro. All rights reserved.</p>
</footer>

<script>
const cartSubtotal = <?= $subtotal ?>;
const taxRate = 0.05;

document.querySelectorAll('input[name="shipping_method"]').forEach(radio => {
  radio.addEventListener('change', function() {
    const shipping = parseFloat(this.value);
    const tax = cartSubtotal * taxRate;
    const total = cartSubtotal + shipping + tax;

    document.getElementById('shipping').textContent = `$${shipping.toFixed(2)}`;
    document.getElementById('tax').textContent = `$${tax.toFixed(2)}`;
    document.getElementById('total').textContent = `$${total.toFixed(2)}`;
  });
});
</script>

</body>
</html>
