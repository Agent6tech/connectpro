<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Contact Us - ConnectPro</title>
  <style>
    /* ===== RESET ===== */
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: "Poppins", sans-serif;
    }

    body {
      background: radial-gradient(circle at 20% 20%, #0a0014, #000);
      color: #fff;
      overflow-x: hidden;
    }

    a {
      color: #b968ff;
      text-decoration: none;
      transition: 0.3s;
    }

    a:hover {
      color: #fff;
    }

    /* ===== HEADER ===== */
    header.main-header {
      background: rgba(10, 0, 30, 0.95);
      backdrop-filter: blur(10px);
      border-bottom: 1px solid rgba(185, 104, 255, 0.4);
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 1rem 2rem;
      box-shadow: 0 0 20px rgba(185, 104, 255, 0.2);
      position: sticky;
      top: 0;
      z-index: 1000;
    }

    .header-left {
      display: flex;
      align-items: center;
      gap: 1rem;
    }

    .logo {
      font-weight: 700;
      font-size: 1.8rem;
      color: #b968ff;
      text-shadow: 0 0 12px #9400d3;
    }

    .brand-name {
      font-size: 1.2rem;
      color: #fff;
      letter-spacing: 1px;
    }

    nav.nav-links {
      display: flex;
      gap: 1.5rem;
    }

    nav.nav-links a {
      color: #fff;
      position: relative;
      font-weight: 500;
    }

    nav.nav-links a::after {
      content: "";
      position: absolute;
      bottom: -5px;
      left: 0;
      width: 0%;
      height: 2px;
      background: linear-gradient(90deg, #9400d3, #b968ff);
      transition: 0.3s;
    }

    nav.nav-links a:hover::after,
    nav.nav-links a.active::after {
      width: 100%;
    }

    /* ===== HERO ===== */
    .contact-hero {
      text-align: center;
      padding: 4rem 1rem;
      background: linear-gradient(135deg, rgba(148, 0, 211, 0.15), rgba(0, 0, 0, 0.9));
      box-shadow: inset 0 0 40px rgba(185, 104, 255, 0.2);
    }

    .contact-hero h1 {
      font-size: 2.8rem;
      color: #b968ff;
      text-shadow: 0 0 15px rgba(185, 104, 255, 0.6);
    }

    .contact-hero p {
      font-size: 1.1rem;
      color: #ccc;
      margin-top: 1rem;
    }

    /* ===== CONTACT SECTION ===== */
    .contact-section {
      display: flex;
      justify-content: center;
      padding: 4rem 2rem;
    }

    .contact-container {
      display: flex;
      flex-wrap: wrap;
      max-width: 1100px;
      background: rgba(20, 0, 50, 0.5);
      border: 1px solid rgba(185, 104, 255, 0.3);
      border-radius: 18px;
      box-shadow: 0 0 40px rgba(185, 104, 255, 0.15);
      overflow: hidden;
    }

    .contact-info, .contact-form {
      flex: 1;
      min-width: 300px;
      padding: 2rem;
    }

    .contact-info {
      background: linear-gradient(145deg, rgba(10, 0, 20, 0.9), rgba(40, 0, 80, 0.6));
      border-right: 1px solid rgba(148, 0, 211, 0.3);
    }

    .contact-info h2 {
      color: #b968ff;
      margin-bottom: 1rem;
      text-shadow: 0 0 10px rgba(148, 0, 211, 0.4);
    }

    .contact-info p {
      margin-bottom: 0.7rem;
      color: #ccc;
    }

    .social-icons {
      margin-top: 1.5rem;
      display: flex;
      gap: 1rem;
    }

    .social-icons img {
      width: 35px;
      height: 35px;
      border-radius: 50%;
      border: 2px solid rgba(185, 104, 255, 0.5);
      transition: 0.3s;
    }

    .social-icons img:hover {
      transform: scale(1.1);
      box-shadow: 0 0 15px rgba(185, 104, 255, 0.7);
    }

    /* ===== FORM ===== */
    .contact-form h2 {
      color: #b968ff;
      margin-bottom: 1rem;
    }

    form {
      display: flex;
      flex-direction: column;
      gap: 1.2rem;
    }

    .form-group {
      display: flex;
      flex-direction: column;
      text-align: left;
    }

    label {
      margin-bottom: 0.4rem;
      color: #ccc;
      font-size: 0.9rem;
    }

    input, textarea {
      background: rgba(0, 0, 0, 0.7);
      border: 1px solid rgba(185, 104, 255, 0.3);
      color: #fff;
      padding: 0.8rem;
      border-radius: 8px;
      transition: border-color 0.3s, box-shadow 0.3s;
      font-size: 1rem;
    }

    input:focus, textarea:focus {
      border-color: #b968ff;
      box-shadow: 0 0 12px rgba(185, 104, 255, 0.4);
      outline: none;
    }

    .submit-btn {
      background: linear-gradient(90deg, #9400d3, #b968ff);
      border: none;
      color: #fff;
      font-weight: 600;
      padding: 0.9rem;
      border-radius: 8px;
      cursor: pointer;
      transition: 0.3s;
      box-shadow: 0 0 20px rgba(185, 104, 255, 0.3);
    }

    .submit-btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 0 30px rgba(185, 104, 255, 0.6);
    }

    /* ===== MAP SECTION ===== */
    .map-section {
      padding: 2rem;
      text-align: center;
    }

    .map-section iframe {
      width: 90%;
      max-width: 1000px;
      height: 400px;
      border: 2px solid rgba(185, 104, 255, 0.3);
      border-radius: 12px;
      box-shadow: 0 0 30px rgba(185, 104, 255, 0.2);
    }

    /* ===== FOOTER ===== */
    footer.site-footer {
      text-align: center;
      background: linear-gradient(90deg, #0a0014, #1a0033);
      border-top: 1px solid rgba(185, 104, 255, 0.3);
      padding: 2rem;
      color: #aaa;
      font-size: 0.9rem;
      box-shadow: 0 -5px 20px rgba(148, 0, 211, 0.15);
    }

    /* ===== ANIMATED GLOW ===== */
    body::before {
      content: "";
      position: fixed;
      width: 120%;
      height: 120%;
      top: -10%;
      left: -10%;
      background: radial-gradient(circle, rgba(148, 0, 211, 0.15) 0%, transparent 60%),
                  radial-gradient(circle at 80% 20%, rgba(185, 104, 255, 0.15) 0%, transparent 70%);
      animation: glowMove 10s infinite alternate;
      z-index: -1;
    }

    @keyframes glowMove {
      0% { transform: translate(0, 0); }
      100% { transform: translate(50px, -30px); }
    }

    /* ===== RESPONSIVE ===== */
    @media (max-width: 768px) {
      .contact-container {
        flex-direction: column;
      }

      .contact-info {
        border-right: none;
        border-bottom: 1px solid rgba(148, 0, 211, 0.3);
      }
    }
  </style>
</head>
<body>
  <!-- Header -->
  <header class="main-header">
    <div class="header-left">
      <div class="logo">CP</div>
      <span class="brand-name">ConnectPro</span>
    </div>
    <nav class="nav-links">
      <a href="index.php">Home</a>
      <a href="product-listing.php">Products</a>
      <a href="shopping-cart.php">Cart</a>
      <a href="about.php">About</a>
      <a href="contact.php" class="active">Contact</a>
    </nav>
  </header>

  <!-- Contact Hero -->
  <section class="contact-hero">
    <h1>Contact Us</h1>
    <p>We’re here to help. Let’s connect and create something extraordinary together.</p>
  </section>

  <!-- Contact Info + Form -->
  <section class="contact-section">
    <div class="contact-container">
      <div class="contact-info">
        <h2>Reach Out</h2>
        <p><strong>📍 Address:</strong> 45 Samora Machel Ave, Harare, Zimbabwe</p>
        <p><strong>📞 Phone:</strong> +263 78 013 9256</p>
        <p><strong>✉️ Email:</strong> support@connectpro.com</p>
        <p><strong>🕒 Hours:</strong> Mon–Sat: 8:00 AM – 6:00 PM</p>

        <div class="social-icons">
          <a href="#"><img src="images/insta.jpeg" alt="Instagram"></a>
          <a href="#"><img src="images/facebook.png" alt="Facebook"></a>
          <a href="#"><img src="images/twitter.png" alt="Twitter"></a>
        </div>
      </div>

      <div class="contact-form">
        <h2>Send Us a Message</h2>
        <form action="send-message.php" method="POST">
          <div class="form-group">
            <label for="name">Full Name</label>
            <input type="text" id="name" name="name" required placeholder="Your Name">
          </div>
          <div class="form-group">
            <label for="email">Email Address</label>
            <input type="email" id="email" name="email" required placeholder="you@example.com">
          </div>
          <div class="form-group">
            <label for="subject">Subject</label>
            <input type="text" id="subject" name="subject" placeholder="Subject">
          </div>
          <div class="form-group">
            <label for="message">Message</label>
            <textarea id="message" name="message" rows="5" required placeholder="Write your message here..."></textarea>
          </div>
          <button type="submit" class="submit-btn">Send Message</button>
        </form>
      </div>
    </div>
  </section>

  <!-- Map -->
  <section class="map-section">
    <iframe src="https://www.google.com/maps?q=Harare,Zimbabwe&output=embed" allowfullscreen></iframe>
  </section>

  <!-- Footer -->
  <footer class="site-footer">
    <p>© 2025 ConnectPro. All rights reserved.</p>
  </footer>
</body>
</html>
