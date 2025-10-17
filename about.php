<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>About Us - ConnectPro</title>
  <style>
    /* ======= GLOBAL RESET ======= */
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: "Poppins", sans-serif;
      background: radial-gradient(circle at 20% 30%, #0a0014, #000);
      color: #fff;
      overflow-x: hidden;
      min-height: 100vh;
      line-height: 1.6;
    }

    a {
      color: #b968ff;
      text-decoration: none;
      transition: color 0.3s;
    }

    a:hover {
      color: #fff;
    }

    /* ======= HEADER ======= */
    header {
      background: rgba(10, 0, 25, 0.95);
      backdrop-filter: blur(8px);
      border-bottom: 1px solid rgba(148, 0, 211, 0.4);
      padding: 1rem 2rem;
      position: sticky;
      top: 0;
      z-index: 1000;
      display: flex;
      flex-direction: column;
      align-items: center;
      box-shadow: 0 0 20px rgba(148, 0, 211, 0.2);
    }

    header .logo {
      font-weight: 700;
      font-size: 1.8rem;
      color: #b968ff;
      text-shadow: 0 0 10px #9400d3;
      letter-spacing: 2px;
    }

    nav.nav-links {
      display: flex;
      justify-content: center;
      gap: 2rem;
      margin-top: 0.8rem;
    }

    nav.nav-links a {
      font-weight: 600;
      color: #fff;
      position: relative;
    }

    nav.nav-links a::after {
      content: "";
      position: absolute;
      width: 0%;
      height: 2px;
      left: 0;
      bottom: -3px;
      background: linear-gradient(90deg, #9400d3, #b968ff);
      transition: 0.3s;
    }

    nav.nav-links a:hover::after {
      width: 100%;
    }

    /* ======= MAIN CONTENT ======= */
    main {
      max-width: 1100px;
      margin: 3rem auto;
      padding: 0 1rem;
      text-align: center;
    }

    h1, h2, h3 {
      color: #b968ff;
      text-shadow: 0 0 12px rgba(185, 104, 255, 0.7);
    }

    .about-section {
      display: flex;
      flex-direction: column;
      gap: 2.5rem;
    }

    .mission, .team, .values {
      background: linear-gradient(145deg, rgba(30, 0, 60, 0.8), rgba(10, 0, 30, 0.9));
      border: 1px solid rgba(148, 0, 211, 0.3);
      border-radius: 16px;
      padding: 2rem;
      box-shadow: 0 0 25px rgba(148, 0, 211, 0.2);
      transition: transform 0.4s, box-shadow 0.4s;
    }

    .mission:hover, .team:hover, .values:hover {
      transform: translateY(-6px);
      box-shadow: 0 0 35px rgba(185, 104, 255, 0.4);
    }

    /* ======= TEAM CARDS ======= */
    .team-cards {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 2rem;
      margin-top: 1.5rem;
    }

    .team-card {
      background: rgba(0, 0, 0, 0.8);
      border: 1px solid rgba(185, 104, 255, 0.4);
      border-radius: 14px;
      width: 200px;
      padding: 1rem;
      transition: 0.4s;
      backdrop-filter: blur(5px);
      box-shadow: 0 0 15px rgba(185, 104, 255, 0.2);
    }

    .team-card:hover {
      transform: translateY(-8px);
      box-shadow: 0 0 25px rgba(185, 104, 255, 0.5);
    }

    .team-card img {
      width: 100%;
      border-radius: 50%;
      border: 2px solid #9400d3;
      box-shadow: 0 0 15px rgba(148, 0, 211, 0.4);
      margin-bottom: 0.8rem;
    }

    .team-card h3 {
      margin: 0.5rem 0 0.2rem;
      color: #b968ff;
    }

    .team-card p {
      font-size: 0.9rem;
      color: #ccc;
    }

    /* ======= VALUES SECTION ======= */
    .values ul {
      list-style: none;
      padding: 0;
      margin-top: 1rem;
    }

    .values li {
      margin: 0.5rem 0;
      padding: 0.8rem 1rem;
      border-left: 3px solid #b968ff;
      background: rgba(185, 104, 255, 0.05);
      transition: background 0.3s;
    }

    .values li:hover {
      background: rgba(185, 104, 255, 0.15);
    }

    /* ======= FOOTER ======= */
    footer {
      background: linear-gradient(90deg, #0a0014, #1a0033);
      border-top: 1px solid rgba(148, 0, 211, 0.4);
      box-shadow: 0 -5px 20px rgba(148, 0, 211, 0.15);
      text-align: center;
      padding: 2rem 1rem;
    }

    footer .logo {
      font-size: 1.5rem;
      color: #b968ff;
      font-weight: 700;
      text-shadow: 0 0 10px #9400d3;
      margin-bottom: 1rem;
    }

    footer .footer-columns {
      display: flex;
      justify-content: space-around;
      flex-wrap: wrap;
      gap: 2rem;
      margin-bottom: 1.5rem;
    }

    footer h4 {
      color: #b968ff;
      margin-bottom: 0.5rem;
    }

    footer p {
      color: #ccc;
      font-size: 0.9rem;
    }

    footer small, footer p:last-child {
      display: block;
      margin-top: 1rem;
      color: #888;
    }

    /* ======= ANIMATED BACKGROUND GLOW ======= */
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

  </style>
</head>
<body>

<header>
  <div class="logo">CP</div>
  <nav class="nav-links">
    <a href="index.php">Home</a>
    <a href="product-listing.php">Products</a>
    <a href="contact.php">Contact</a>
    <a href="about.php">About</a>
  </nav>
</header>

<main>
  <div class="about-section">
    <section class="mission">
      <h1>About ConnectPro</h1>
      <p>At <strong>ConnectPro</strong>, we’re passionate about redefining the way people experience technology. We blend innovation, quality, and reliability to create a shopping experience that feels futuristic and seamless.</p>

      <h2>Our Mission</h2>
      <p>We aim to connect technology enthusiasts with the world’s most advanced gadgets. Every product we deliver empowers innovation and creativity — because at ConnectPro, the future is always connected.</p>
    </section>

    <section class="team">
      <h2>Meet Our Team</h2>
      <div class="team-cards">
        <div class="team-card">
          <img src="images/tanaka.jpg" alt="CEO Tanaka Vanhuvaone">
          <h3>Tanaka Vanhuvaone</h3>
          <p>CEO & Founder</p>
        </div>
        <div class="team-card">
          <img src="images/Obey.jpg" alt="CTO Obey Zhangu">
          <h3>Obey Zhangu</h3>
          <p>Chief Technology Officer</p>
        </div>
        <div class="team-card">
          <img src="images/courtney.jpg" alt="CMO Courtney Mushambi">
          <h3>Courtney Mushambi</h3>
          <p>Chief Marketing Officer</p>
        </div>
        <div class="team-card">
          <img src="images/panashe.jpg" alt="COO Panashe Rwaendepi">
          <h3>Panashe Rwaendepi</h3>
          <p>Chief Operating Officer</p>
        </div>
        <div class="team-card">
          <img src="images/vallary.jpg" alt="CTO Vallary Jonas">
          <h3>Vallary Jonas</h3>
          <p>Chief Technology Officer</p>
        </div>
      </div>
    </section>

    <section class="values">
      <h2>Our Values</h2>
      <ul>
        <li>Customer Satisfaction First</li>
        <li>Innovation and Quality</li>
        <li>Trust and Transparency</li>
        <li>Passion for Technology</li>
      </ul>
    </section>
  </div>
</main>

<footer>
  <div class="logo">CP</div>
  <div class="footer-columns">
    <div>
      <h4>Products</h4>
      <p>Smartphones, Laptops, Audio Devices, Wearables, Accessories</p>
    </div>
    <div>
      <h4>Support</h4>
      <p>Help Center, Contact, Shipping Info, Returns, Warranty</p>
    </div>
    <div>
      <h4>Company</h4>
      <p>About ConnectPro, Careers, Privacy Policy, Terms of Service</p>
    </div>
  </div>
  <p>© 2025 ConnectPro. All rights reserved.</p>
</footer>

</body>
</html>
