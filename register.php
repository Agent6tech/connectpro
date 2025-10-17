<?php
// Handle registration result
$message = '';
$type = ''; // success or fail
$redirect = 'login.php';

if (isset($_GET['status'])) {
    $type = $_GET['status'];
    $message = isset($_GET['msg']) ? htmlspecialchars($_GET['msg']) : '';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>ConnectPro - Create Account</title>

  <style>
    /* ==== Base Styling ==== */
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body {
      font-family: 'Poppins', sans-serif;
      background: radial-gradient(circle at 20% 30%, #0d001a, #000);
      color: #fff;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
    }

    /* ==== Header ==== */
    .main-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 1rem 2rem;
      background: rgba(15, 0, 30, 0.9);
      border-bottom: 1px solid rgba(155, 48, 255, 0.3);
      backdrop-filter: blur(10px);
      box-shadow: 0 0 20px rgba(155, 48, 255, 0.2);
    }
    .header-left { display: flex; align-items: center; gap: 1rem; }
    .logo {
      font-weight: 700;
      font-size: 1.2rem;
      padding: 0.6rem 0.8rem;
      border-radius: 6px;
      background: linear-gradient(135deg, #9b30ff, #4b0082);
      color: #fff;
      box-shadow: 0 0 15px rgba(155, 48, 255, 0.5);
    }
    .brand-name { font-size: 1.2rem; color: #fff; letter-spacing: 1px; }
    .nav-links a {
      color: #fff;
      margin: 0 1rem;
      text-decoration: none;
      font-weight: 500;
      transition: color 0.3s;
    }
    .nav-links a:hover { color: #9b30ff; }
    .user-icon { font-size: 1.4rem; }

    /* ==== Popup ==== */
    .popup {
      position: fixed;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%) scale(0.8);
      background: rgba(20, 0, 40, 0.95);
      color: #fff;
      padding: 1.5rem 2rem;
      border-radius: 15px;
      text-align: center;
      box-shadow: 0 0 25px rgba(155, 48, 255, 0.7);
      font-weight: bold;
      font-size: 1rem;
      z-index: 9999;
      opacity: 0;
      display: none;
      transition: all 0.5s ease;
    }
    .popup.show {
      display: block;
      opacity: 1;
      transform: translate(-50%, -50%) scale(1);
    }
    .popup.success {
      background: linear-gradient(135deg, #2e7d32, #4caf50);
      box-shadow: 0 0 25px rgba(76, 175, 80, 0.7);
    }
    .popup.fail {
      background: linear-gradient(135deg, #b71c1c, #d32f2f);
      box-shadow: 0 0 25px rgba(211, 47, 47, 0.7);
    }
    @keyframes fadeOut {
      from { opacity: 1; transform: translate(-50%, -50%) scale(1); }
      to { opacity: 0; transform: translate(-50%, -60%) scale(0.8); }
    }

    /* ==== Registration Form ==== */
    .register-container {
      display: flex;
      justify-content: center;
      align-items: center;
      flex-grow: 1;
      padding: 3rem 1rem;
    }
    .register-box {
      background: rgba(20, 0, 40, 0.9);
      border: 1px solid rgba(155, 48, 255, 0.5);
      border-radius: 15px;
      padding: 2.5rem;
      max-width: 420px;
      width: 100%;
      box-shadow: 0 0 25px rgba(155, 48, 255, 0.3);
      backdrop-filter: blur(15px);
      text-align: center;
    }
    .register-box h2 {
      color: #fff;
      text-shadow: 0 0 15px rgba(155, 48, 255, 0.6);
      margin-bottom: 1.5rem;
    }
    .register-box input {
      width: 100%;
      padding: 0.9rem;
      margin-bottom: 1rem;
      border: none;
      border-radius: 8px;
      background: #0a0016;
      color: #fff;
      outline: none;
      font-size: 0.95rem;
      transition: box-shadow 0.3s;
    }
    .register-box input:focus {
      box-shadow: 0 0 10px rgba(155, 48, 255, 0.7);
    }
    .register-box small { display: block; margin-bottom: 1rem; color: #bbb; font-size: 0.8rem; }

    .policy-check {
      display: flex;
      align-items: center;
      gap: 0.5rem;
      margin-bottom: 1.5rem;
      color: #ccc;
      font-size: 0.85rem;
      text-align: left;
    }

    .create-btn {
      width: 100%;
      background: linear-gradient(135deg, #9b30ff, #4b0082);
      color: #fff;
      padding: 1rem;
      border: none;
      border-radius: 10px;
      font-size: 1rem;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.3s ease;
      box-shadow: 0 0 15px rgba(155, 48, 255, 0.6);
    }
    .create-btn:hover {
      background: linear-gradient(135deg, #b75aff, #7a00cc);
      transform: translateY(-2px);
      box-shadow: 0 0 25px rgba(155, 48, 255, 0.8);
    }
    .login-link {
      margin-top: 1rem;
      color: #bbb;
    }
    .login-link a {
      color: #9b30ff;
      text-decoration: none;
      font-weight: 500;
    }
    .login-link a:hover { color: #fff; }

    /* ==== Footer ==== */
    .site-footer {
      background: #050009;
      padding: 2rem;
      color: #ccc;
      border-top: 1px solid rgba(155, 48, 255, 0.3);
    }
    .footer-top {
      display: flex;
      justify-content: space-between;
      align-items: flex-start;
      flex-wrap: wrap;
      gap: 2rem;
    }
    .footer-logo {
      flex: 1;
      min-width: 220px;
    }
    .footer-logo .logo {
      font-size: 1.3rem;
      margin-bottom: 0.5rem;
      background: linear-gradient(135deg, #9b30ff, #4b0082);
      display: inline-block;
      padding: 0.4rem 0.6rem;
      border-radius: 8px;
      box-shadow: 0 0 15px rgba(155, 48, 255, 0.6);
    }
    .footer-columns {
      display: flex;
      justify-content: space-evenly;
      flex: 3;
      width: 100%;
      text-align: left;
      flex-wrap: wrap;
      gap: 2rem;
    }
    .footer-columns h4 {
      color: #fff;
      margin-bottom: 0.8rem;
    }
    .footer-columns ul {
      list-style: none;
      padding: 0;
    }
    .footer-columns li {
      margin-bottom: 0.4rem;
      color: #ccc;
      font-size: 0.95rem;
      cursor: pointer;
      transition: color 0.3s;
    }
    .footer-columns li:hover { color: #9b30ff; }
    .footer-columns > div {
      flex: 1;
      min-width: 160px;
    }
    .footer-bottom {
      text-align: center;
      margin-top: 2rem;
      font-size: 0.9rem;
      color: #888;
    }

    /* ==== Responsive Footer ==== */
    @media (max-width: 992px) {
      .footer-columns {
        justify-content: space-between;
        gap: 1.5rem;
      }
      .footer-columns > div {
        min-width: 45%;
      }
    }

    @media (max-width: 600px) {
      .footer-top {
        flex-direction: column;
        text-align: center;
        align-items: center;
      }
      .footer-columns {
        flex-direction: column;
        align-items: center;
        text-align: center;
      }
      .footer-columns > div {
        min-width: 100%;
      }
      .footer-logo {
        text-align: center;
      }
      .footer-bottom {
        margin-top: 1.5rem;
        font-size: 0.8rem;
      }
    }
  </style>
</head>
<body>

<!-- Popup -->
<div id="popup" class="popup <?= htmlspecialchars($type) ?>"><?= $message ?></div>

<!-- Header -->
<header class="main-header">
  <div class="header-left">
    <div class="logo">CP</div>
    <span class="brand-name">ConnectPro</span>
  </div>
  <nav class="nav-links">
    <a href="index.php">Home</a>
    <a href="product-listing.php">Products</a>
    <a href="login.php">Admin</a>
  </nav>
  <div class="header-right">
    <span class="user-icon">👤</span>
  </div>
</header>

<!-- Registration Form -->
<main class="register-container">
  <div class="register-box">
    <h2>Create Your Account</h2>
    <form action="registerpage.php" method="POST">
      <input name="full_name" type="text" placeholder="Enter your full name" required />
      <input name="email" type="email" placeholder="Enter your email address" required />
      <input name="password" type="password" placeholder="Create a strong password" required />
      <small>Must be at least 8 characters long and include numbers/symbols.</small>
      <input name="confirm_password" type="password" placeholder="Confirm your password" required />

      <div class="policy-check">
        <input name="policy" type="checkbox" id="policy" required />
        <label for="policy">I agree to the Privacy, Contact, and Service Policy</label>
      </div>

      <button type="submit" class="create-btn">Create Account</button>
      <p class="login-link">Already have an account? <a href="login.php">Log in here</a></p>
    </form>
  </div>
</main>

<!-- Footer -->
<footer class="site-footer">
  <div class="footer-top">
    <div class="footer-logo">
      <div class="logo">CONNECTPRO</div>
      <p>Your premier destination for all things tech gadgets and innovation.</p>
      <small>Connecting you to the future of technology.</small>
    </div>

    <div class="footer-columns">
      <div>
        <h4>SHOP</h4>
        <ul>
          <li>Smartphones</li><li>Laptops</li><li>Tablets</li><li>Wearables</li><li>Audio</li><li>Gaming</li>
        </ul>
      </div>
      <div>
        <h4>SUPPORT</h4>
        <ul>
          <li>Help Center</li><li>Contact Us</li><li>Shipping Info</li><li>Returns</li><li>Warranty</li><li>Track Order</li>
        </ul>
      </div>
      <div>
        <h4>ACCOUNT</h4>
        <ul>
          <li>Sign In</li><li>Create Account</li><li>Order History</li><li>Privacy Policy</li><li>Terms of Service</li>
        </ul>
      </div>
      <div>
        <h4>PAYMENT</h4>
        <ul>
          <li>💳 PayPal</li><li>💰 Stripe</li>
        </ul>
      </div>
    </div>
  </div>
  <div class="footer-bottom">
    <p>© 2025 ConnectPro. All rights reserved.</p>
    <p>Sitemap | Accessibility</p>
  </div>
</footer>

<script>
  const popup = document.getElementById('popup');
  const type = popup.classList.contains('success') ? 'success' : 'fail';
  const message = popup.textContent.trim();

  if (message !== '') {
    popup.style.display = 'block';
    setTimeout(() => popup.classList.add('show'), 100);

    setTimeout(() => {
      popup.style.animation = 'fadeOut 0.6s ease forwards';
      setTimeout(() => {
        popup.style.display = 'none';
        if (type === 'success') {
          window.location.href = '<?= $redirect ?>';
        }
      }, 600);
    }, 2500);
  }
</script>

</body>
</html>
