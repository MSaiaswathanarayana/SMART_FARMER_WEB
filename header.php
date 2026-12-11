<?php
if(session_status() == PHP_SESSION_NONE){
    session_start();
}

// --- TRACKING LOGIC ---
if(isset($_SESSION['user'])) {
    $log_entry = date("Y-m-d H:i:s") . " | " . $_SESSION['user'] . " | Viewed: " . basename($_SERVER['PHP_SELF']) . " | IP: " . $_SERVER['REMOTE_ADDR'] . PHP_EOL;
    file_put_contents("logs.txt", $log_entry, FILE_APPEND);
}

$isLoggedIn = isset($_SESSION['user']);
$isAdmin = isset($_SESSION['admin']);
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>SmartFarmer — Agricultural Intelligence Platform</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<style>
:root {
  --green-deep: #0a2e1a;
  --green-mid: #1a5c32;
  --green-bright: #2d8a4e;
  --green-accent: #4caf70;
  --gold: #c9a84c;
  --gold-light: #e8c97a;
  --cream: #f8f5ef;
  --text-light: #eef5f0;
  --text-dim: #a8c4b0;
  --glass: rgba(255,255,255,0.07);
  --glass-border: rgba(255,255,255,0.12);
  --shadow: 0 8px 32px rgba(0,0,0,0.4);
}

*{ margin:0; padding:0; box-sizing:border-box; }

body {
  font-family: 'DM Sans', sans-serif;
  background: var(--green-deep);
  color: var(--text-light);
  min-height: 100vh;
  overflow-x: hidden;
}

/* ─── TOPBAR ─── */
.topbar {
  background: rgba(0,0,0,0.45);
  backdrop-filter: blur(10px);
  border-bottom: 1px solid var(--glass-border);
  padding: 7px 40px;
  display: flex;
  justify-content: space-between;
  align-items: center;
  font-size: 11px;
  color: var(--text-dim);
  letter-spacing: 0.05em;
}
.topbar span { display: flex; align-items: center; gap: 6px; flex-wrap: wrap; }

/* ─── NAVBAR ─── */
.navbar {
  position: sticky;
  top: 0;
  z-index: 1000;
  background: rgba(10,46,26,0.95);
  backdrop-filter: blur(20px);
  border-bottom: 1px solid var(--glass-border);
  padding: 0 40px;
  display: flex;
  align-items: center;
  justify-content: space-between;
  height: 72px;
  box-shadow: 0 4px 30px rgba(0,0,0,0.3);
}

.nav-brand {
  display: flex;
  align-items: center;
  gap: 12px;
  text-decoration: none;
}

.nav-logo {
  width: 42px;
  height: 42px;
  background: linear-gradient(135deg, var(--green-bright), var(--green-accent));
  border-radius: 10px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 22px;
  box-shadow: 0 4px 15px rgba(77,175,112,0.4);
  flex-shrink: 0;
}

.nav-title {
  font-family: 'Playfair Display', serif;
  font-size: 22px;
  font-weight: 700;
  color: var(--cream);
  line-height: 1;
}

.nav-subtitle {
  font-size: 10px;
  color: var(--gold);
  letter-spacing: 0.15em;
  text-transform: uppercase;
}

.nav-links {
  display: flex;
  align-items: center;
  gap: 4px;
  list-style: none;
}

.nav-links a {
  color: var(--text-dim);
  text-decoration: none;
  padding: 8px 14px;
  border-radius: 8px;
  font-size: 14px;
  font-weight: 500;
  transition: all 0.25s ease;
  letter-spacing: 0.02em;
  position: relative;
  white-space: nowrap;
}

.nav-links a:hover,
.nav-links a.active {
  color: var(--cream);
  background: var(--glass);
}

.nav-links a.active::after {
  content: '';
  position: absolute;
  bottom: 2px;
  left: 50%;
  transform: translateX(-50%);
  width: 20px;
  height: 2px;
  background: var(--green-accent);
  border-radius: 2px;
}

.nav-links a.btn-primary {
  background: linear-gradient(135deg, var(--green-bright), var(--green-accent));
  color: white;
  padding: 8px 18px;
  box-shadow: 0 4px 15px rgba(45,138,78,0.35);
}

.nav-links a.btn-primary:hover {
  transform: translateY(-1px);
  box-shadow: 0 6px 20px rgba(45,138,78,0.5);
}

.nav-links a.btn-outline {
  border: 1px solid var(--glass-border);
  color: var(--text-light);
}

.nav-links a.btn-outline:hover {
  border-color: var(--green-accent);
  color: var(--green-accent);
  background: transparent;
}

.nav-links a.btn-danger {
  background: rgba(220,53,69,0.15);
  color: #ff6b6b;
  border: 1px solid rgba(220,53,69,0.3);
}

.nav-links a.btn-danger:hover {
  background: rgba(220,53,69,0.3);
  color: white;
}

/* ─── HAMBURGER ─── */
.hamburger {
  display: none;
  flex-direction: column;
  gap: 5px;
  cursor: pointer;
  padding: 8px;
  border: none;
  background: none;
  z-index: 1100;
}
.hamburger span {
  display: block;
  width: 24px;
  height: 2px;
  background: var(--text-light);
  border-radius: 2px;
  transition: all 0.3s;
}
.hamburger.open span:nth-child(1) { transform: rotate(45deg) translate(5px, 5px); }
.hamburger.open span:nth-child(2) { opacity: 0; }
.hamburger.open span:nth-child(3) { transform: rotate(-45deg) translate(5px, -5px); }

/* ─── MOBILE MENU ─── */
.mobile-nav {
  display: none;
  position: fixed;
  top: 72px;
  left: 0; right: 0;
  background: rgba(10,46,26,0.98);
  backdrop-filter: blur(20px);
  border-bottom: 1px solid var(--glass-border);
  padding: 20px;
  z-index: 999;
  flex-direction: column;
  gap: 6px;
}
.mobile-nav.open { display: flex; }
.mobile-nav a {
  color: var(--text-dim);
  text-decoration: none;
  padding: 12px 16px;
  border-radius: 8px;
  font-size: 15px;
  font-weight: 500;
  transition: all 0.2s;
  border: 1px solid transparent;
}
.mobile-nav a:hover, .mobile-nav a.active {
  color: var(--cream);
  background: var(--glass);
  border-color: var(--glass-border);
}
.mobile-nav a.btn-primary {
  background: linear-gradient(135deg, var(--green-bright), var(--green-accent));
  color: white;
  text-align: center;
  margin-top: 4px;
}
.mobile-nav a.btn-danger {
  background: rgba(220,53,69,0.15);
  color: #ff6b6b;
  border-color: rgba(220,53,69,0.3);
}

/* ─── PAGE HERO MINI ─── */
.page-hero {
  background: linear-gradient(180deg, rgba(0,0,0,0.5) 0%, transparent 100%);
  padding: 40px 60px 20px;
  border-bottom: 1px solid var(--glass-border);
}

/* ─── FOOTER ─── */
footer {
  background: rgba(0,0,0,0.5);
  border-top: 1px solid var(--glass-border);
  padding: 40px 60px 20px;
  margin-top: 60px;
}

.footer-grid {
  display: grid;
  grid-template-columns: 2fr 1fr 1fr 1fr;
  gap: 40px;
  margin-bottom: 30px;
}

.footer-brand h3 {
  font-family: 'Playfair Display', serif;
  font-size: 20px;
  color: var(--cream);
  margin-bottom: 8px;
}

.footer-brand p {
  font-size: 13px;
  color: var(--text-dim);
  line-height: 1.7;
}

.footer-col h4 {
  font-size: 11px;
  text-transform: uppercase;
  letter-spacing: 0.12em;
  color: var(--gold);
  margin-bottom: 14px;
}

.footer-col a {
  display: block;
  color: var(--text-dim);
  text-decoration: none;
  font-size: 13px;
  margin-bottom: 8px;
  transition: color 0.2s;
}

.footer-col a:hover { color: var(--green-accent); }

.footer-bottom {
  border-top: 1px solid var(--glass-border);
  padding-top: 20px;
  display: flex;
  justify-content: space-between;
  align-items: center;
  font-size: 12px;
  color: var(--text-dim);
  flex-wrap: wrap;
  gap: 10px;
}

.badge-gold {
  background: linear-gradient(135deg, var(--gold), var(--gold-light));
  color: var(--green-deep);
  font-size: 11px;
  font-weight: 700;
  padding: 3px 10px;
  border-radius: 20px;
  letter-spacing: 0.05em;
}

/* ─── UTILITY ─── */
.container { max-width: 1200px; margin: 0 auto; padding: 0 40px; }
.section { padding: 60px 0; }

.glass-card {
  background: var(--glass);
  border: 1px solid var(--glass-border);
  border-radius: 16px;
  backdrop-filter: blur(10px);
  padding: 28px;
  transition: transform 0.3s, box-shadow 0.3s;
}

.glass-card:hover {
  transform: translateY(-4px);
  box-shadow: 0 20px 40px rgba(0,0,0,0.3);
}

.btn {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  padding: 12px 28px;
  border-radius: 10px;
  font-family: 'DM Sans', sans-serif;
  font-size: 15px;
  font-weight: 600;
  border: none;
  cursor: pointer;
  text-decoration: none;
  transition: all 0.25s ease;
  letter-spacing: 0.02em;
}

.btn-green {
  background: linear-gradient(135deg, var(--green-bright), var(--green-accent));
  color: white;
  box-shadow: 0 4px 15px rgba(45,138,78,0.4);
}
.btn-green:hover { transform: translateY(-2px); box-shadow: 0 8px 25px rgba(45,138,78,0.5); }

.btn-gold {
  background: linear-gradient(135deg, var(--gold), var(--gold-light));
  color: var(--green-deep);
  box-shadow: 0 4px 15px rgba(201,168,76,0.4);
}

.btn-ghost {
  background: var(--glass);
  color: var(--text-light);
  border: 1px solid var(--glass-border);
}
.btn-ghost:hover { border-color: var(--green-accent); color: var(--green-accent); }

input, select, textarea {
  width: 100%;
  padding: 12px 16px;
  background: rgba(255,255,255,0.06);
  border: 1px solid var(--glass-border);
  border-radius: 10px;
  color: var(--text-light);
  font-family: 'DM Sans', sans-serif;
  font-size: 14px;
  outline: none;
  transition: border 0.2s, background 0.2s;
}
input:focus, select:focus, textarea:focus {
  border-color: var(--green-accent);
  background: rgba(255,255,255,0.09);
}
input::placeholder, textarea::placeholder { color: var(--text-dim); }
select option { background: var(--green-deep); color: var(--text-light); }

label {
  display: block;
  font-size: 12px;
  font-weight: 600;
  text-transform: uppercase;
  letter-spacing: 0.08em;
  color: var(--text-dim);
  margin-bottom: 6px;
}

.form-group { margin-bottom: 18px; }

.error-msg {
  color: #ff6b6b;
  font-size: 12px;
  margin-top: 5px;
  display: flex;
  align-items: center;
  gap: 4px;
}

.success-msg {
  color: var(--green-accent);
  font-size: 13px;
  padding: 12px 16px;
  background: rgba(77,175,112,0.1);
  border: 1px solid rgba(77,175,112,0.3);
  border-radius: 8px;
  margin-bottom: 16px;
}

.section-title {
  font-family: 'Playfair Display', serif;
  font-size: 38px;
  font-weight: 900;
  line-height: 1.1;
  color: var(--cream);
}
.section-title span { color: var(--green-accent); }
.section-tag {
  font-size: 11px;
  text-transform: uppercase;
  letter-spacing: 0.15em;
  color: var(--gold);
  margin-bottom: 10px;
}

/* ─── BG PATTERN ─── */
body::before {
  content: '';
  position: fixed;
  inset: 0;
  background:
    radial-gradient(ellipse 80% 60% at 20% 0%, rgba(45,138,78,0.12) 0%, transparent 60%),
    radial-gradient(ellipse 60% 80% at 80% 100%, rgba(10,46,26,0.8) 0%, transparent 60%);
  pointer-events: none;
  z-index: 0;
}
body > *:not(.navbar):not(.topbar):not(.mobile-nav) { position: relative; z-index: 1; }

/* ─── SCROLLBAR ─── */
::-webkit-scrollbar { width: 6px; }
::-webkit-scrollbar-track { background: var(--green-deep); }
::-webkit-scrollbar-thumb { background: var(--green-mid); border-radius: 3px; }

/* ─── RESPONSIVE ─── */
@media (max-width: 768px) {
  .topbar { display: none; }
  .navbar { padding: 0 20px; height: 64px; }
  .nav-links { display: none; }
  .hamburger { display: flex; }
  .page-hero { padding: 30px 20px 15px; }
  footer { padding: 30px 20px 20px; }
  .footer-grid { grid-template-columns: 1fr 1fr; gap: 24px; }
  .container { padding: 0 20px; }
  .section { padding: 40px 0; }
  .section-title { font-size: 28px; }
  .glass-card { padding: 20px; }
}

@media (max-width: 480px) {
  .footer-grid { grid-template-columns: 1fr; }
  .nav-title { font-size: 18px; }
  .nav-subtitle { display: none; }
}
</style>
</head>
<body>

<div class="topbar">
  <span>🌾 Smart Farmer — Agricultural Intelligence Platform | RKU College Project 2024–25</span>
  <span>
    <?php if($isLoggedIn || $isAdmin): ?>
      ✅ Logged in as <strong style="color:var(--green-accent)"><?php echo htmlspecialchars($_SESSION['user'] ?? $_SESSION['admin']); ?></strong>
    <?php else: ?>
      🔒 Not logged in &nbsp;·&nbsp; <a href="login.php" style="color:var(--gold-light);text-decoration:none;">Sign In</a>
    <?php endif; ?>
    &nbsp;·&nbsp; 📅 <?php echo date("d M Y"); ?>
  </span>
</div>

<nav class="navbar">
  <a href="home.php" class="nav-brand">
    <div class="nav-logo">🌿</div>
    <div>
      <div class="nav-title">SmartFarmer</div>
      <div class="nav-subtitle">Agricultural Platform</div>
    </div>
  </a>

  <ul class="nav-links">
    <li><a href="home.php" class="<?php echo $currentPage=='home.php'?'active':''; ?>">Home</a></li>
    <li><a href="index.php" class="<?php echo $currentPage=='index.php'?'active':''; ?>">Crop Advisor</a></li>
    <li><a href="blog.php" class="<?php echo $currentPage=='blog.php'?'active':''; ?>">Community</a></li>
    <li><a href="contact.php" class="<?php echo $currentPage=='contact.php'?'active':''; ?>">Contact</a></li>
    <?php if($isAdmin): ?>
      <li><a href="admin.php" class="btn-outline <?php echo $currentPage=='admin.php'?'active':''; ?>">⚙ Admin</a></li>
      <li><a href="logout.php" class="btn-danger">Logout</a></li>
    <?php elseif($isLoggedIn): ?>
      <li><a href="profile.php" class="btn-outline <?php echo $currentPage=='profile.php'?'active':''; ?>">👤 Profile</a></li>
      <li><a href="logout.php" class="btn-danger">Logout</a></li>
    <?php else: ?>
      <li><a href="register.php" class="btn-ghost">Register</a></li>
      <li><a href="login.php" class="btn-primary">Login</a></li>
    <?php endif; ?>
  </ul>

  <button class="hamburger" id="hamburger" onclick="toggleMobileNav()">
    <span></span><span></span><span></span>
  </button>
</nav>

<!-- Mobile Nav -->
<div class="mobile-nav" id="mobileNav">
  <a href="home.php" class="<?php echo $currentPage=='home.php'?'active':''; ?>">🏠 Home</a>
  <a href="index.php" class="<?php echo $currentPage=='index.php'?'active':''; ?>">🌾 Crop Advisor</a>
  <a href="blog.php" class="<?php echo $currentPage=='blog.php'?'active':''; ?>">🤝 Community</a>
  <a href="contact.php" class="<?php echo $currentPage=='contact.php'?'active':''; ?>">📞 Contact</a>
  <?php if($isAdmin): ?>
    <a href="admin.php" class="<?php echo $currentPage=='admin.php'?'active':''; ?>">⚙ Admin Panel</a>
    <a href="logout.php" class="btn-danger">🚪 Logout</a>
  <?php elseif($isLoggedIn): ?>
    <a href="profile.php" class="<?php echo $currentPage=='profile.php'?'active':''; ?>">👤 My Profile</a>
    <a href="logout.php" class="btn-danger">🚪 Logout</a>
  <?php else: ?>
    <a href="register.php">📝 Register</a>
    <a href="login.php" class="btn-primary">🔑 Login</a>
  <?php endif; ?>
</div>

<script>
function toggleMobileNav() {
  const nav = document.getElementById('mobileNav');
  const btn = document.getElementById('hamburger');
  nav.classList.toggle('open');
  btn.classList.toggle('open');
}
// Close on outside click
document.addEventListener('click', function(e) {
  const nav = document.getElementById('mobileNav');
  const btn = document.getElementById('hamburger');
  if (!nav.contains(e.target) && !btn.contains(e.target)) {
    nav.classList.remove('open');
    btn.classList.remove('open');
  }
});
</script>
