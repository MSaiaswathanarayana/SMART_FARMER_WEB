<?php
$msg = "";

if(isset($_POST['login'])){
    session_start();
    $input    = trim($_POST['username']);
    $password = $_POST['password'];

    // ADMIN LOGIN
    if($input === "admin" && $password === "Admin@123"){
        $_SESSION['admin'] = "Administrator";
        $_SESSION['user']  = "Admin";
        header("Location: admin.php");
        exit();
    }

    // USER LOGIN
    if(file_exists("users.txt")){
        $users = file("users.txt");
        $found = false;
        foreach($users as $user){
            $data = explode("|", trim($user));
            if(isset($data[0]) && isset($data[2])){
                if(($data[0]==$input || $data[1]==$input || ($data[3]??'')==$input) && $data[2]==$password){
                    // Check if blocked
                    $blocked = file_exists("blocked_users.txt") ? file("blocked_users.txt", FILE_IGNORE_NEW_LINES) : [];
                    if(in_array($data[0], $blocked)){
                        $msg = "Your account has been restricted. Contact admin.";
                        $found = true; break;
                    }
                    $_SESSION['user'] = $data[0];
                    $found = true;
                    header("Location: home.php");
                    exit();
                }
            }
        }
        if(!$found) $msg = "Invalid credentials. Please try again.";
    } else {
        $msg = "No users registered yet.";
    }
}

// Check for messages from redirects
if(isset($_GET['msg'])){
    if($_GET['msg'] === 'password_reset') $msg_success = "Password updated successfully! Please login.";
}

include 'header.php';

if(isset($_GET['error']) && $_GET['error'] == 'unauthorized')
    $msg = "Please login or register to access the Smart Crop Advisor.";
?>

<style>
.login-wrapper {
  min-height: 80vh;
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 40px 20px;
}
.login-card {
  width: 100%;
  max-width: 420px;
  background: rgba(255,255,255,0.05);
  border: 1px solid var(--glass-border);
  border-radius: 20px;
  padding: 40px;
  backdrop-filter: blur(20px);
  border-top: 3px solid var(--gold);
}
.error-border { border: 2px solid #ff6b6b !important; background: rgba(255,107,107,0.05) !important; }
.field-error { color: #ff6b6b; font-size: 11px; display: none; margin-top: 5px; font-weight: 600; }
.pw-wrap { position: relative; }
.pw-wrap input { padding-right: 46px; }
.pw-eye { position:absolute; right:14px; top:50%; transform:translateY(-50%); background:none; border:none; color:var(--text-dim); cursor:pointer; font-size:16px; padding:0; }
.pw-eye:hover { color: var(--green-accent); }
.divider { display:flex; align-items:center; gap:12px; margin:20px 0; color:var(--text-dim); font-size:12px; }
.divider::before, .divider::after { content:''; flex:1; height:1px; background:var(--glass-border); }

@media (max-width:480px) {
  .login-card { padding:28px 20px; }
}
</style>

<div class="login-wrapper">
  <div class="login-card">
    <div style="text-align:center; margin-bottom:28px;">
      <div style="font-size:36px; margin-bottom:10px;">🌿</div>
      <div class="section-tag">Secure Access</div>
      <h2 class="section-title" style="font-size:26px; margin-top:6px;">Platform <span>Login</span></h2>
    </div>

    <?php if(isset($msg_success)): ?>
      <div style="padding:12px 16px; border-radius:10px; background:rgba(76,175,112,0.12); border:1px solid rgba(76,175,112,0.35); color:var(--green-accent); font-size:13px; margin-bottom:20px; text-align:center;">
        ✅ <?php echo $msg_success; ?>
      </div>
    <?php endif; ?>

    <?php if($msg): ?>
      <div style="padding:12px 16px; border-radius:10px; background:rgba(255,107,107,0.1); border:1px solid rgba(255,107,107,0.35); color:#ff8a8a; font-size:13px; margin-bottom:20px; text-align:center;">
        ⚠️ <?php echo htmlspecialchars($msg); ?>
      </div>
    <?php endif; ?>

    <form method="POST" id="loginForm" onsubmit="return validateLogin(event)">
      <div class="form-group">
        <label>Username / Email / Phone</label>
        <input type="text" name="username" id="loginUser" placeholder="Enter your details">
        <small class="field-error" id="errUser">Please enter your login details</small>
      </div>

      <div class="form-group" style="margin-bottom:10px;">
        <label>Password</label>
        <div class="pw-wrap">
          <input type="password" name="password" id="loginPass" placeholder="••••••••">
          <button type="button" class="pw-eye" onclick="document.getElementById('loginPass').type==='password'?document.getElementById('loginPass').type='text':document.getElementById('loginPass').type='password'">👁</button>
        </div>
        <small class="field-error" id="errPass">Please enter your password</small>
      </div>

      <div style="text-align:right; margin-bottom:20px;">
        <a href="forgot_password.php" style="font-size:12px; color:var(--text-dim); text-decoration:none; transition:0.3s;" onmouseover="this.style.color='var(--gold)'" onmouseout="this.style.color='var(--text-dim)'">
          Forgot Password?
        </a>
      </div>

      <button type="submit" name="login" class="btn btn-green" style="width:100%; justify-content:center; font-size:15px;">
        Sign In to Dashboard →
      </button>
    </form>

    <div class="divider">or</div>
    <a href="register.php" class="btn btn-ghost" style="width:100%; justify-content:center; font-size:14px;">
      Create New Account
    </a>

    <p style="text-align:center; font-size:12px; color:var(--text-dim); margin-top:20px;">
      Admin? Use username <code style="color:var(--gold);">admin</code> to access the control panel.
    </p>
  </div>
</div>

<script>
function validateLogin(e) {
  let valid = true;
  const user = document.getElementById('loginUser');
  const pass = document.getElementById('loginPass');
  const errU = document.getElementById('errUser');
  const errP = document.getElementById('errPass');

  if(user.value.trim() === "") {
    user.classList.add('error-border');
    errU.style.display = 'block';
    valid = false;
  }
  if(pass.value.trim() === "") {
    pass.classList.add('error-border');
    errP.style.display = 'block';
    valid = false;
  }
  if(!valid) e.preventDefault();
  return valid;
}
document.querySelectorAll('input').forEach(el => {
  el.addEventListener('input', function() {
    this.classList.remove('error-border');
    if(this.nextElementSibling?.classList.contains('field-error'))
      this.nextElementSibling.style.display = 'none';
  });
});
</script>

<?php include 'footer.php'; ?>
