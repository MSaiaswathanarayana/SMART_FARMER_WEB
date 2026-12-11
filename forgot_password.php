<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/Exception.php';
require 'PHPMailer/PHPMailer.php';
require 'PHPMailer/SMTP.php';

ob_start();
session_start();

$msg = "";
$msg_type = ""; // "success" or "error"
$step = $_SESSION['reset_step'] ?? 1;

// ── STEP 1: Email Lookup & OTP Send ──
if (isset($_POST['check_email'])) {
    $email = trim($_POST['email']);
    $user_found = false;

    if (file_exists("users.txt")) {
        foreach (file("users.txt", FILE_IGNORE_NEW_LINES) as $u) {
            $d = explode("|", $u);
            if (($d[1] ?? '') === $email) { $user_found = true; break; }
        }
    }

    if ($user_found) {
        $otp = rand(100000, 999999);
        $_SESSION['reset_email'] = $email;
        $_SESSION['temp_code']   = $otp;
        $_SESSION['otp_time']    = time();
        $_SESSION['reset_step']  = 2;

        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'your-email@gmail.com';   // ← YOUR GMAIL
            $mail->Password   = 'xxxx xxxx xxxx xxxx';    // ← 16-digit App Password
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = 587;

            $mail->setFrom('your-email@gmail.com', 'SmartFarmer Support');
            $mail->addAddress($email);
            $mail->isHTML(true);
            $mail->Subject = '🔐 SmartFarmer — Password Reset OTP';
            $mail->Body    = "
            <div style='font-family:DM Sans,Arial,sans-serif; max-width:480px; margin:0 auto; background:#0a2e1a; color:#eef5f0; border-radius:16px; overflow:hidden;'>
              <div style='background:linear-gradient(135deg,#2d8a4e,#4caf70); padding:28px 32px; text-align:center;'>
                <h1 style='margin:0; font-size:22px; color:#fff;'>🌿 SmartFarmer</h1>
                <p style='margin:6px 0 0; font-size:13px; color:rgba(255,255,255,0.8);'>Agricultural Intelligence Platform</p>
              </div>
              <div style='padding:32px;'>
                <h2 style='color:#c9a84c; margin-top:0;'>Password Reset Request</h2>
                <p style='color:#a8c4b0; font-size:14px; line-height:1.7;'>
                  We received a request to reset the password for your SmartFarmer account. Use the verification code below:
                </p>
                <div style='text-align:center; margin:28px 0;'>
                  <div style='display:inline-block; background:rgba(201,168,76,0.15); border:2px solid #c9a84c; border-radius:12px; padding:18px 36px;'>
                    <span style='font-size:38px; font-weight:900; color:#c9a84c; letter-spacing:10px;'>$otp</span>
                  </div>
                </div>
                <p style='color:#a8c4b0; font-size:13px;'>⏱ This code expires in <strong style='color:#fff;'>10 minutes</strong>.</p>
                <p style='color:#a8c4b0; font-size:12px; margin-top:20px; border-top:1px solid rgba(255,255,255,0.1); padding-top:16px;'>
                  If you did not request this, please ignore this email. Your account is safe.
                </p>
              </div>
            </div>";

            $mail->send();
            $step = 2;
            $msg = "✅ OTP sent to <strong>$email</strong>. Please check your inbox.";
            $msg_type = "success";
        } catch (Exception $e) {
            $step = 1;
            $_SESSION['reset_step'] = 1;
            $msg = "❌ Could not send email. Check SMTP settings. (" . $mail->ErrorInfo . ")";
            $msg_type = "error";
        }
    } else {
        $msg = "❌ No account found with that email address.";
        $msg_type = "error";
    }
}

// ── STEP 2: OTP Verification ──
if (isset($_POST['verify_code'])) {
    $entered = trim($_POST['typed_code']);
    $stored  = $_SESSION['temp_code'] ?? '';
    $otp_age = time() - ($_SESSION['otp_time'] ?? 0);

    if ($otp_age > 600) {
        $msg = "❌ OTP has expired. Please request a new one.";
        $msg_type = "error";
        $_SESSION['reset_step'] = 1;
        $step = 1;
    } elseif ($entered == $stored) {
        $_SESSION['reset_step'] = 3;
        $step = 3;
        $msg = "✅ Identity verified! Now set your new password.";
        $msg_type = "success";
    } else {
        $msg = "❌ Wrong OTP. Please try again.";
        $msg_type = "error";
        $step = 2;
    }
}

// ── STEP 3: Password Update ──
if (isset($_POST['update_pw'])) {
    $email   = $_SESSION['reset_email'] ?? '';
    $new_pw  = $_POST['new_password'];
    $conf_pw = $_POST['conf_password'];

    if (strlen($new_pw) < 6) {
        $msg = "❌ Password must be at least 6 characters.";
        $msg_type = "error";
        $step = 3;
    } elseif ($new_pw !== $conf_pw) {
        $msg = "❌ Passwords do not match.";
        $msg_type = "error";
        $step = 3;
    } else {
        $users = file("users.txt", FILE_IGNORE_NEW_LINES);
        foreach ($users as $key => $u) {
            $d = explode("|", $u);
            if (($d[1] ?? '') === $email) {
                $d[2] = $new_pw;
                $users[$key] = implode("|", $d);
            }
        }
        file_put_contents("users.txt", implode(PHP_EOL, $users) . PHP_EOL);
        unset($_SESSION['reset_step'], $_SESSION['reset_email'], $_SESSION['temp_code'], $_SESSION['otp_time']);
        header("Location: login.php?msg=password_reset");
        exit();
    }
}

// ── Resend OTP ──
if (isset($_POST['resend_otp']) && isset($_SESSION['reset_email'])) {
    $_SESSION['reset_step'] = 1;
    $step = 1;
    unset($_SESSION['temp_code'], $_SESSION['otp_time']);
}

include 'header.php';
?>

<style>
.recovery-wrapper {
  min-height: 80vh;
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 40px 20px;
}
.recovery-card {
  width: 100%;
  max-width: 440px;
  background: rgba(255,255,255,0.05);
  border: 1px solid var(--glass-border);
  border-radius: 20px;
  padding: 40px;
  backdrop-filter: blur(20px);
  border-top: 3px solid var(--gold);
}
.step-indicator {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
  margin-bottom: 28px;
}
.step-dot {
  width: 32px; height: 32px;
  border-radius: 50%;
  display: flex; align-items: center; justify-content: center;
  font-size: 12px; font-weight: 700;
  border: 2px solid var(--glass-border);
  color: var(--text-dim);
  transition: all 0.3s;
}
.step-dot.active { background: var(--gold); border-color: var(--gold); color: var(--green-deep); }
.step-dot.done   { background: var(--green-accent); border-color: var(--green-accent); color: white; }
.step-line { flex: 1; height: 2px; background: var(--glass-border); border-radius: 2px; max-width: 50px; }
.step-line.done { background: var(--green-accent); }

.otp-inputs { display: flex; gap: 8px; justify-content: center; margin: 20px 0; }
.otp-inputs input {
  width: 48px; height: 56px;
  text-align: center;
  font-size: 22px; font-weight: 700;
  border-radius: 10px;
  padding: 0;
}
.alert-box {
  padding: 12px 16px;
  border-radius: 10px;
  font-size: 13px;
  margin-bottom: 20px;
  line-height: 1.5;
}
.alert-success { background: rgba(76,175,112,0.12); border: 1px solid rgba(76,175,112,0.35); color: var(--green-accent); }
.alert-error   { background: rgba(255,107,107,0.1);  border: 1px solid rgba(255,107,107,0.35); color: #ff8a8a; }

.pw-wrap { position: relative; }
.pw-wrap input { padding-right: 46px; }
.pw-eye { position:absolute; right:14px; top:50%; transform:translateY(-50%); background:none; border:none; color:var(--text-dim); cursor:pointer; font-size:16px; }
.pw-eye:hover { color: var(--green-accent); }

@media (max-width: 480px) {
  .recovery-card { padding: 28px 20px; }
  .otp-inputs input { width: 40px; height: 48px; font-size: 18px; }
}
</style>

<div class="recovery-wrapper">
  <div class="recovery-card">
    <div style="text-align:center; margin-bottom:24px;">
      <div style="font-size:36px; margin-bottom:10px;">🔐</div>
      <div class="section-tag">Account Recovery</div>
      <h2 class="section-title" style="font-size:26px; margin-top:6px;">Reset <span>Password</span></h2>
    </div>

    <!-- Step Indicator -->
    <div class="step-indicator">
      <div class="step-dot <?php echo $step>=1?'active':''; ?> <?php echo $step>1?'done':''; ?>">
        <?php echo $step>1 ? '✓' : '1'; ?>
      </div>
      <div class="step-line <?php echo $step>1?'done':''; ?>"></div>
      <div class="step-dot <?php echo $step==2?'active':($step>2?'done':''); ?>">
        <?php echo $step>2 ? '✓' : '2'; ?>
      </div>
      <div class="step-line <?php echo $step>2?'done':''; ?>"></div>
      <div class="step-dot <?php echo $step==3?'active':''; ?>">3</div>
    </div>

    <?php if($msg): ?>
      <div class="alert-box alert-<?php echo $msg_type; ?>"><?php echo $msg; ?></div>
    <?php endif; ?>

    <?php if($step == 1): ?>
      <p style="font-size:13px; color:var(--text-dim); margin-bottom:20px; text-align:center;">Enter your registered email to receive a 6-digit OTP.</p>
      <form method="POST">
        <div class="form-group">
          <label>Email Address</label>
          <input type="email" name="email" placeholder="you@email.com" required autofocus>
        </div>
        <button type="submit" name="check_email" class="btn btn-green" style="width:100%; justify-content:center;">
          Send OTP →
        </button>
      </form>
      <div style="text-align:center; margin-top:20px;">
        <a href="login.php" style="font-size:13px; color:var(--text-dim); text-decoration:none;">← Back to Login</a>
      </div>

    <?php elseif($step == 2): ?>
      <p style="font-size:13px; color:var(--text-dim); margin-bottom:4px; text-align:center;">
        OTP sent to <strong style="color:var(--cream);"><?php echo htmlspecialchars($_SESSION['reset_email']); ?></strong>
      </p>
      <p style="font-size:12px; color:#888; text-align:center; margin-bottom:16px;">⏱ Valid for 10 minutes</p>
      <form method="POST" onsubmit="return assembleOTP()">
        <div class="otp-inputs">
          <?php for($i=1;$i<=6;$i++): ?>
            <input type="text" id="otp<?php echo $i; ?>" maxlength="1" inputmode="numeric" pattern="[0-9]"
              oninput="otpMove(this, <?php echo $i; ?>)"
              onkeydown="otpBack(event, <?php echo $i; ?>)">
          <?php endfor; ?>
        </div>
        <input type="hidden" name="typed_code" id="typed_code">
        <button type="submit" name="verify_code" class="btn btn-green" style="width:100%; justify-content:center;">
          Verify OTP →
        </button>
      </form>
      <form method="POST" style="margin-top:16px; text-align:center;">
        <button type="submit" name="resend_otp" style="background:none; border:none; color:var(--gold); font-size:13px; cursor:pointer; text-decoration:underline;">
          Didn't receive? Resend OTP
        </button>
      </form>

    <?php elseif($step == 3): ?>
      <p style="font-size:13px; color:var(--text-dim); margin-bottom:20px; text-align:center;">Create a strong new password for your account.</p>
      <form method="POST" onsubmit="return validateNewPw()">
        <div class="form-group">
          <label>New Password</label>
          <div class="pw-wrap">
            <input type="password" name="new_password" id="newPw" placeholder="Min 6 characters" required minlength="6">
            <button type="button" class="pw-eye" onclick="toggleEye('newPw')">👁</button>
          </div>
        </div>
        <div class="form-group">
          <label>Confirm New Password</label>
          <div class="pw-wrap">
            <input type="password" name="conf_password" id="confPw" placeholder="Re-enter password" required>
            <button type="button" class="pw-eye" onclick="toggleEye('confPw')">👁</button>
          </div>
          <small id="pwMatchMsg" style="font-size:12px; display:none; margin-top:4px;"></small>
        </div>
        <button type="submit" name="update_pw" class="btn btn-gold" style="width:100%; justify-content:center; color:var(--green-deep);">
          🔒 Update Password →
        </button>
      </form>
    <?php endif; ?>
  </div>
</div>

<script>
function otpMove(el, num) {
  el.value = el.value.replace(/\D/g,'');
  if(el.value && num < 6) document.getElementById('otp'+(num+1)).focus();
}
function otpBack(e, num) {
  if(e.key === 'Backspace' && !document.getElementById('otp'+num).value && num > 1)
    document.getElementById('otp'+(num-1)).focus();
}
function assembleOTP() {
  let code = '';
  for(let i=1;i<=6;i++) code += document.getElementById('otp'+i).value;
  if(code.length < 6) { alert("Please enter all 6 digits."); return false; }
  document.getElementById('typed_code').value = code;
  return true;
}
function toggleEye(id) {
  const el = document.getElementById(id);
  el.type = el.type === 'password' ? 'text' : 'password';
}
function validateNewPw() {
  const p1 = document.getElementById('newPw').value;
  const p2 = document.getElementById('confPw').value;
  const msg = document.getElementById('pwMatchMsg');
  if(p1 !== p2) {
    msg.style.display = 'block';
    msg.style.color = '#ff6b6b';
    msg.textContent = '❌ Passwords do not match!';
    return false;
  }
  return true;
}
document.getElementById('confPw')?.addEventListener('input', function() {
  const p1 = document.getElementById('newPw').value;
  const msg = document.getElementById('pwMatchMsg');
  msg.style.display = 'block';
  if(this.value === p1) {
    msg.style.color = 'var(--green-accent)';
    msg.textContent = '✅ Passwords match!';
  } else {
    msg.style.color = '#ff6b6b';
    msg.textContent = '❌ Passwords do not match';
  }
});
// Auto-focus first OTP box
document.getElementById('otp1')?.focus();
</script>

<?php include 'footer.php'; ?>
