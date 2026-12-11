<?php
$msg = "";
$success = false;

if(isset($_POST['register'])){
  $username  = trim($_POST['username']);
  $email     = trim($_POST['email']);
  $password  = $_POST['password'];
  $cpassword = $_POST['cpassword'];
  $phone     = trim($_POST['phone']);
  $gender    = $_POST['gender'];

  $pattern = "/^(?=.*[a-z])(?=.*[A-Z])(?=.*[!@$]).{8,}$/";

  if($username==""||$email==""||$password==""||$cpassword==""||$phone==""){
    $msg = "All fields are required.";
  } elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)){
    $msg = "Please enter a valid email address.";
  } elseif(!preg_match($pattern, $password)){
    $msg = "Password must be 8+ chars with uppercase, lowercase & special character (! @ $).";
  } elseif($password !== $cpassword){
    $msg = "Passwords do not match.";
  } else {
    $duplicate = false;
    if(file_exists("users.txt")){
      foreach(file("users.txt") as $u){
        $d = explode("|", trim($u));
        if(($d[0]??'')==$username || ($d[1]??'')==$email){ $duplicate=true; break; }
      }
    }
    if($duplicate){
      $msg = "Username or email already exists.";
    } else {
      $data = "$username|$email|$password|$phone|default.png||||\n";
      file_put_contents("users.txt", $data, FILE_APPEND);
      $success = true;
    }
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Register — SmartFarmer</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<style>
:root {
  --green-deep:#0a2e1a; --green-mid:#1a5c32; --green-bright:#2d8a4e;
  --green-accent:#4caf70; --gold:#c9a84c; --gold-light:#e8c97a;
  --cream:#f8f5ef; --text-light:#eef5f0; --text-dim:#a8c4b0;
  --glass:rgba(255,255,255,0.06); --glass-border:rgba(255,255,255,0.12);
}
*{ margin:0; padding:0; box-sizing:border-box; }
body { font-family:'DM Sans',sans-serif; background:var(--green-deep); color:var(--text-light); min-height:100vh; }

body::before {
  content:''; position:fixed; inset:0;
  background:radial-gradient(ellipse 70% 60% at 80% 20%, rgba(45,138,78,0.15) 0%, transparent 60%);
  pointer-events:none; z-index:0;
}

nav {
  background:rgba(10,46,26,0.95); backdrop-filter:blur(20px);
  border-bottom:1px solid var(--glass-border);
  padding:0 40px; height:68px;
  display:flex; align-items:center; justify-content:space-between;
  position:sticky; top:0; z-index:100;
}
.brand { display:flex; align-items:center; gap:12px; text-decoration:none; }
.brand-icon { width:40px; height:40px; background:linear-gradient(135deg,var(--green-bright),var(--green-accent)); border-radius:10px; display:flex; align-items:center; justify-content:center; font-size:20px; }
.brand-name { font-family:'Playfair Display',serif; font-size:20px; color:var(--cream); }
.nav-links-reg { display:flex; gap:6px; align-items:center; }
nav a.nav-link { color:var(--text-dim); text-decoration:none; font-size:14px; padding:7px 14px; border-radius:8px; transition:all 0.2s; }
nav a.nav-link:hover { color:var(--cream); background:var(--glass); }
nav a.login-btn { background:linear-gradient(135deg,var(--green-bright),var(--green-accent)); color:white; padding:8px 20px; border-radius:8px; text-decoration:none; font-size:14px; font-weight:600; }

.page { display:grid; grid-template-columns:1fr 480px; min-height:calc(100vh - 68px); position:relative; z-index:1; }

.left { padding:80px 70px; display:flex; flex-direction:column; justify-content:center; }
.left .tag { font-size:11px; text-transform:uppercase; letter-spacing:0.15em; color:var(--gold); margin-bottom:12px; }
.left h1 { font-family:'Playfair Display',serif; font-size:52px; font-weight:900; line-height:1.05; color:var(--cream); margin-bottom:16px; }
.left h1 span { color:var(--green-accent); }
.left p { font-size:16px; color:var(--text-dim); line-height:1.7; max-width:420px; margin-bottom:40px; }
.benefit { display:flex; align-items:center; gap:12px; padding:14px 18px; background:var(--glass); border:1px solid var(--glass-border); border-radius:10px; margin-bottom:10px; }
.benefit-icon { font-size:22px; }
.benefit-text strong { display:block; font-size:14px; color:var(--cream); }
.benefit-text span { font-size:12px; color:var(--text-dim); }

.form-panel { background:rgba(0,0,0,0.25); border-left:1px solid var(--glass-border); padding:50px; display:flex; align-items:center; }
.form-wrap { width:100%; }
.form-wrap h2 { font-family:'Playfair Display',serif; font-size:28px; color:var(--cream); margin-bottom:6px; }
.form-wrap .sub { font-size:13px; color:var(--text-dim); margin-bottom:28px; }

.form-group { margin-bottom:16px; }
label { display:block; font-size:11px; font-weight:600; text-transform:uppercase; letter-spacing:0.08em; color:var(--text-dim); margin-bottom:6px; }
input, select { width:100%; padding:12px 16px; background:rgba(255,255,255,0.06); border:1px solid var(--glass-border); border-radius:10px; color:var(--text-light); font-family:'DM Sans',sans-serif; font-size:14px; outline:none; transition:all 0.25s; }
input:focus, select:focus { border-color:var(--green-accent); background:rgba(255,255,255,0.09); }
input::placeholder { color:var(--text-dim); }
select option { background:var(--green-deep); }
.form-row { display:grid; grid-template-columns:1fr 1fr; gap:12px; }

.error-border { border:2px solid #ff6b6b !important; background:rgba(255,107,107,0.05)!important; }
.field-error-text { color:#ff6b6b; font-size:11px; margin-top:4px; display:none; font-weight:600; }

.strength-bar { height:4px; background:rgba(255,255,255,0.1); border-radius:4px; margin-top:8px; overflow:hidden; }
.strength-fill { height:100%; border-radius:4px; transition:all 0.4s ease; width:0%; }
.strength-text { font-size:11px; margin-top:4px; font-weight:600; }

.error-box { background:rgba(255,100,100,0.1); border:1px solid rgba(255,100,100,0.3); border-radius:10px; padding:12px 16px; color:#ff8a8a; font-size:13px; margin-bottom:16px; }
.success-box { background:rgba(77,175,112,0.12); border:1px solid rgba(77,175,112,0.35); border-radius:10px; padding:14px 18px; color:var(--green-accent); font-size:14px; margin-bottom:16px; font-weight:500; }

.btn-submit { width:100%; padding:15px; background:linear-gradient(135deg,var(--green-bright),var(--green-accent)); border:none; border-radius:12px; color:white; font-family:'DM Sans',sans-serif; font-size:15px; font-weight:600; cursor:pointer; transition:all 0.25s; box-shadow:0 6px 20px rgba(45,138,78,0.4); margin-top:6px; }
.btn-submit:hover { transform:translateY(-2px); box-shadow:0 10px 30px rgba(45,138,78,0.55); }

.login-link { text-align:center; font-size:13px; color:var(--text-dim); margin-top:18px; }
.login-link a { color:var(--green-accent); text-decoration:none; font-weight:600; }

.pass-wrap { position:relative; }
.pass-wrap input { padding-right:46px; }
.show-btn { position:absolute; right:14px; top:50%; transform:translateY(-50%); background:none; border:none; color:var(--text-dim); cursor:pointer; font-size:16px; padding:0; }

/* RESPONSIVE */
@media (max-width: 900px) {
  .page { grid-template-columns: 1fr; }
  .left { display: none; }
  .form-panel { border-left: none; border-top: 1px solid var(--glass-border); padding: 40px 24px; }
  nav { padding: 0 20px; }
  .nav-links-reg a.nav-link:not(.login-btn) { display: none; }
}
@media (max-width: 480px) {
  .form-row { grid-template-columns: 1fr; }
  .form-panel { padding: 30px 20px; }
}
</style>
</head>
<body>

<nav>
  <a href="home.php" class="brand">
    <div class="brand-icon">🌿</div>
    <div class="brand-name">SmartFarmer</div>
  </a>
  <div class="nav-links-reg">
    <a href="home.php" class="nav-link">Home</a>
    <a href="blog.php" class="nav-link">Community</a>
    <a href="contact.php" class="nav-link">Contact</a>
    <a href="login.php" class="login-btn">Login</a>
  </div>
</nav>

<div class="page">
  <div class="left">
    <div class="tag">🌱 Free Registration</div>
    <h1>Join the <span>SmartFarmer</span><br>Community</h1>
    <p>Get personalized crop plans, expert insights, and access to all government schemes in one place.</p>

    <div class="benefit">
      <div class="benefit-icon">🎯</div>
      <div class="benefit-text">
        <strong>Personalized Crop Suggestions</strong>
        <span>Based on your soil, land, and history</span>
      </div>
    </div>
    <div class="benefit">
      <div class="benefit-icon">📊</div>
      <div class="benefit-text">
        <strong>Market Price Intelligence</strong>
        <span>Real-time mandi rates and profit estimates</span>
      </div>
    </div>
    <div class="benefit">
      <div class="benefit-icon">🏛</div>
      <div class="benefit-text">
        <strong>Government Scheme Access</strong>
        <span>PM Kisan, Fasal Bima, and more</span>
      </div>
    </div>
    <div class="benefit">
      <div class="benefit-icon">🤝</div>
      <div class="benefit-text">
        <strong>Farmer Community</strong>
        <span>Connect with 1000+ farmers across India</span>
      </div>
    </div>
  </div>

  <div class="form-panel">
    <div class="form-wrap">
      <h2>Create Account</h2>
      <p class="sub">Fill in your details to get started for free</p>

      <?php if($msg): ?>
        <div class="error-box">⚠ <?php echo htmlspecialchars($msg); ?></div>
      <?php endif; ?>

      <?php if($success): ?>
        <div class="success-box">✅ Registration successful! <a href="login.php">Login now →</a></div>
      <?php else: ?>

      <form method="POST" id="registerForm" onsubmit="return validateForm(event)" autocomplete="off">
        <div class="form-row">
          <div class="form-group">
            <label>Username</label>
            <input type="text" name="username" id="regUser" placeholder="farmer01">
            <small class="field-error-text">Please fill this field</small>
          </div>
          <div class="form-group">
            <label>Phone</label>
            <input type="text" name="phone" id="regPhone" placeholder="9876543210">
            <small class="field-error-text">Please fill this field</small>
          </div>
        </div>

        <div class="form-group">
          <label>Email Address</label>
          <input type="email" name="email" id="regEmail" placeholder="you@email.com">
          <small class="field-error-text">Please fill this field</small>
        </div>

        <div class="form-group">
          <label>Gender</label>
          <select name="gender" id="regGender">
            <option value="">Select Gender</option>
            <option>Male</option><option>Female</option><option>Other</option>
          </select>
          <small class="field-error-text">Please select gender</small>
        </div>

        <div class="form-group">
          <label>Password</label>
          <div class="pass-wrap">
            <input type="password" name="password" id="passInput" placeholder="Min 8 chars, upper, lower, special" oninput="checkStrength()">
            <button type="button" class="show-btn" onclick="togglePass('passInput')">👁</button>
          </div>
          <small class="field-error-text">Please fill this field</small>
          <div class="strength-bar"><div class="strength-fill" id="sBar"></div></div>
          <div class="strength-text" id="sText"></div>
        </div>

        <div class="form-group">
          <label>Confirm Password</label>
          <div class="pass-wrap">
            <input type="password" name="cpassword" id="cPass" placeholder="Re-enter password">
            <button type="button" class="show-btn" onclick="togglePass('cPass')">👁</button>
          </div>
          <small class="field-error-text">Please fill this field</small>
        </div>

        <button type="submit" name="register" class="btn-submit">Create My Account →</button>
      </form>
      <?php endif; ?>

      <div class="login-link">Already have an account? <a href="login.php">Sign in →</a></div>
    </div>
  </div>
</div>

<script>
function validateForm(event) {
  const fields = ['regUser','regPhone','regEmail','regGender','passInput','cPass'];
  let valid = true;
  fields.forEach(id => {
    const el = document.getElementById(id);
    if(!el.value.trim()) {
      el.classList.add('error-border');
      const err = el.closest('.form-group').querySelector('.field-error-text');
      if(err) err.style.display = 'block';
      valid = false;
    }
  });
  if(!valid) event.preventDefault();
  return valid;
}
document.querySelectorAll('input, select').forEach(el => {
  el.addEventListener('input', function() {
    this.classList.remove('error-border');
    const err = this.closest('.form-group')?.querySelector('.field-error-text');
    if(err) err.style.display = 'none';
  });
});
function togglePass(id){ const i=document.getElementById(id); i.type=i.type==='password'?'text':'password'; }
function checkStrength(){
  const p=document.getElementById('passInput').value;
  const bar=document.getElementById('sBar'), txt=document.getElementById('sText');
  let s=0;
  if(p.length>=8)s++; if(p.match(/[A-Z]/))s++; if(p.match(/[a-z]/))s++; if(p.match(/[!@$]/))s++;
  const l=[{pct:'0%',color:'transparent',label:''},{pct:'25%',color:'#ff5252',label:'Weak'},{pct:'50%',color:'#ff9800',label:'Fair'},{pct:'75%',color:'#2196f3',label:'Good'},{pct:'100%',color:'#4caf70',label:'Strong ✔'}];
  bar.style.width=l[s].pct; bar.style.background=l[s].color;
  txt.textContent=l[s].label; txt.style.color=l[s].color;
}
</script>
</body>
</html>
