<?php
session_start();

// --- Database connection ---
$dbHost = 'agent6tech.infinityfreeapp.com';
$dbName = 'connect_pro';
$dbUser = 'root';
$dbPass = '';
$dsn = "mysql:host=$dbHost;dbname=$dbName;charset=utf8mb4";

try {
    $pdo = new PDO($dsn, $dbUser, $dbPass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (Exception $e) {
    die("Database connection failed: " . $e->getMessage());
}

// --- Fetch gadgets ---
try {
    $stmt = $pdo->query("SELECT * FROM `gadgets` ORDER BY created_at DESC");
    $gadgets = $stmt->fetchAll();
} catch (Exception $e) {
    $gadgets = [];
}

// --- Session User Info ---
$isLoggedIn = isset($_SESSION['user_id']);
$userEmail  = $isLoggedIn ? $_SESSION['email'] : '';
$userRole   = $isLoggedIn ? $_SESSION['role'] : '';
$userName   = $isLoggedIn && isset($_SESSION['username']) ? $_SESSION['username'] : '';
$accountLink = $isLoggedIn ? 'manage-account.php' : 'login.php';

$gadgets_json = json_encode($gadgets, JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Connect Pro</title>
<link rel="stylesheet" href="all-css/index.css">
</head>

<body>

<header>
  <div class="logo">CP</div>
  <nav>
    <ul>
      <li><a href="product-listing.php">Products</a></li>
      <li><a href="about.php">About</a></li>
      <li><a href="contact.php">Contact</a></li>
    </ul>
  </nav>
  <div class="nav-right">
    <?php if (!$isLoggedIn): ?>
      <button onclick="window.location.href='login.php';" class="login-btn">Login</button>
    <?php else: ?>
      <div class="account-container">
        <button class="account-btn" id="accountToggle">Account 👤</button>
        <div class="account-dropdown" id="accountDropdown">
          <p><strong><?= htmlspecialchars($userName ?: 'User') ?></strong></p>
          <p><?= htmlspecialchars($userEmail) ?></p>
          <div class="dropdown-divider"></div>
          <a class="dropdown-link" href="<?= htmlspecialchars($accountLink) ?>">Manage Account</a>
          <form method="POST" action="logout.php"><button type="submit" class="logout-btn">Logout</button></form>
        </div>
      </div>
    <?php endif; ?>
  </div>
</header>

<section class="hero">
  <video autoplay muted loop class="bg-video">
    <source src="videos/WhatsApp Video 2025-08-29 at 16.06.13_3ddc790a.mp4" type="video/mp4">
  </video>
  <div class="hero-overlay">
    <h1>Connect Pro: Elevate Your Tech Experience</h1>
    <p>Unleash the Future with Cutting-Edge Gadgets</p>
  </div>
</section>

<!-- Product Carousel -->
<section class="carousel-section">
  <h2>Explore Our Latest Tech</h2>
  <div class="carousel-container">
    <button class="carousel-btn prev" id="prev">‹</button>
    <div class="carousel" id="carousel">
      <div class="carousel-track" id="track"></div>
    </div>
    <button class="carousel-btn next" id="next">›</button>
  </div>
</section>

<!-- Kanban History / Company Carousel (no text, fades automatically) -->
<section class="company-carousel">
  <div class="carousel-bg" id="companyCarouselBg" style="background-image: url('images/gadgets1.jpg');"></div>
  <div class="overlay"></div>
</section>

<!-- Featured Products -->
<section class="featured">
  <button class="browse-bar" onclick="window.location.href='product-listing.php';">🔍 Browse All Gadgets</button>
  <h2>Featured Gear & Top Picks</h2>
  <div class="product-grid" id="productGrid">
    <div class="product-card"><div class="card-inner"></div></div>
    <div class="product-card"><div class="card-inner"></div></div>
    <div class="product-card"><div class="card-inner"></div></div>
    <div class="product-card"><div class="card-inner"></div></div>
  </div>
</section>

<!-- Footer -->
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
const gadgets = <?= $gadgets_json ?> || [];
const placeholder = 'images/placeholder.png';

// --- Account dropdown ---
const accountBtn=document.getElementById('accountToggle');
const drop=document.getElementById('accountDropdown');
if(accountBtn && drop){
  accountBtn.addEventListener('click',e=>{e.stopPropagation();drop.classList.toggle('active');});
  document.addEventListener('click',e=>{if(!drop.contains(e.target)&&!accountBtn.contains(e.target)){drop.classList.remove('active');}});
}

// --- Pick image helper ---
function pickImage(p){
  const keys=['image','image_main','image_url','img','photo','picture','thumbnail'];
  for(const k of keys){if(p[k])return p[k];}
  for(const k in p){const v=String(p[k]||'').toLowerCase();if(/\.(jpe?g|png|webp|gif)$/i.test(v))return p[k];}
  return '';
}

// --- Product Carousel ---
const track=document.getElementById('track');
const prev=document.getElementById('prev');
const next=document.getElementById('next');

if(gadgets.length){
  gadgets.forEach(g=>{
    const d=document.createElement('div');
    d.className='carousel-item';
    const img=pickImage(g)||placeholder;
    d.innerHTML=`<img src="${img}" onerror="this.src='${placeholder}'"><div class="meta"><h3>${g.name||'Gadget'}</h3><p>$${g.price||'0.00'}</p></div>`;
    track.appendChild(d);
  });
}

let index=0;
function showSlide(i){
  const items=document.querySelectorAll('.carousel-item');
  if(!items.length)return;
  if(i<0)i=items.length-1;
  if(i>=items.length)i=0;
  index=i;
  const width=items[0].offsetWidth+16;
  track.style.transform=`translateX(${-index*width}px)`;
  items.forEach((it,j)=>it.classList.toggle('center',j===index));
}
prev.onclick=()=>showSlide(index-1);
next.onclick=()=>showSlide(index+1);
showSlide(0);
setInterval(()=>showSlide(index+1),5000);

// --- Featured rotating 4 ---
const productCards=document.querySelectorAll('.product-card .card-inner');
function renderProductHTML(product){
  if(!product)return `<img src="${placeholder}"><h3>No Product</h3>`;
  const img=pickImage(product)||placeholder;
  const title=product.name||'Product';
  const price=product.price?`$${Number(product.price).toFixed(2)}`:'';
  return `<img src="${img}" onerror="this.src='${placeholder}'"><h3>${title}</h3><div class='price'>${price}</div>`;
}
if(gadgets.length){
  productCards.forEach((card,i)=>{
    let idx=i%gadgets.length;
    card.innerHTML=renderProductHTML(gadgets[idx]);
    setInterval(()=>{
      idx=(idx+1)%gadgets.length;
      card.style.opacity='0';
      setTimeout(()=>{
        card.innerHTML=renderProductHTML(gadgets[idx]);
        card.style.opacity='1';
      },300);
    },3000);
  });
}else{
  productCards.forEach(c=>c.innerHTML=`<img src="${placeholder}"><h3>No Products</h3>`);
}

// --- Kanban History / Company Carousel (no text, smooth fade) ---
const companyImages = [
  "images/gadgets1.jpg",
  "images/gadgets2.jpg",
  "images/gadgets3.jpg",
  "images/gadgets4.jpg",
  "images/bg1.jpg",
  "images/bg2.jpg",
  "images/bg3.webp",
];

// Preload images
companyImages.forEach(src => {
  const img = new Image();
  img.src = src;
});

let companyIndex = 0;
const companyBg = document.getElementById("companyCarouselBg");

function showCompanySlide(i) {
  if (!companyBg) return;
  companyBg.style.opacity = 0;
  setTimeout(() => {
    companyBg.style.backgroundImage = `url('${companyImages[i]}')`;
    companyBg.style.opacity = 1;
  }, 500);
}

showCompanySlide(companyIndex);
setInterval(() => {
  companyIndex = (companyIndex + 1) % companyImages.length;
  showCompanySlide(companyIndex);
}, 5000);
</script>
</body>
</html>
