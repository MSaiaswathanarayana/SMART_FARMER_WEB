<?php
session_start();
include 'header.php';

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}

$currentUser = $_SESSION['user'];
$userData    = [];
$usersFile   = "users.txt";

if(file_exists($usersFile)){
    foreach(file($usersFile) as $row){
        $d = explode("|", trim($row));
        if($d[0] == $currentUser){
            $userData = [
                'username' => $d[0],
                'email'    => $d[1],
                'password' => $d[2],
                'phone'    => $d[3],
                'pic'      => (!empty($d[4])) ? $d[4] : 'default.png',
                'crop'     => $d[5] ?? '',
                'land'     => $d[6] ?? '',
                'location' => $d[7] ?? '',
                'bio'      => $d[8] ?? ''
            ];
            break;
        }
    }
}

if(isset($_POST['update_profile'])){
    $newCrop   = htmlspecialchars($_POST['crop']);
    $newLand   = htmlspecialchars($_POST['land']);
    $newLoc    = htmlspecialchars($_POST['location']);
    $newBio    = htmlspecialchars($_POST['bio']);
    $profilePic = $userData['pic'];

    if(!empty($_FILES['profile_img']['name'])){
        $targetDir = "uploads/";
        if(!is_dir($targetDir)) mkdir($targetDir);
        $fileName = time().'_'.basename($_FILES['profile_img']['name']);
        if(move_uploaded_file($_FILES['profile_img']['tmp_name'], $targetDir.$fileName)){
            $profilePic = $fileName;
        }
    }

    $newRows = [];
    foreach(file($usersFile) as $line){
        $parts = explode("|", trim($line));
        if($parts[0] == $currentUser){
            $newRows[] = "$currentUser|{$parts[1]}|{$parts[2]}|{$parts[3]}|$profilePic|$newCrop|$newLand|$newLoc|$newBio\n";
        } else {
            $newRows[] = $line;
        }
    }
    file_put_contents($usersFile, implode("", $newRows));
    header("Location: profile.php?updated=1");
    exit();
}

// Fetch user's blog posts
$userPosts = [];
if(file_exists("comments.txt")){
    foreach(file("comments.txt", FILE_IGNORE_NEW_LINES) as $line){
        $d = explode("|", $line);
        if(($d[1]??'') == $currentUser && ($d[8]??'0') === '0'){
            $userPosts[] = $d;
        }
    }
}
?>

<style>
.profile-container { display: grid; grid-template-columns: 280px 1fr; gap: 28px; margin-top: 36px; }
.profile-sidebar { background: rgba(255,255,255,0.05); border-radius: 20px; padding: 28px; border: 1px solid var(--glass-border); text-align: center; height: fit-content; position: sticky; top: 90px; }
.profile-img-wrap { position: relative; width: 110px; height: 110px; margin: 0 auto 20px; }
.profile-img-wrap img { width: 100%; height: 100%; border-radius: 50%; object-fit: cover; border: 3px solid var(--green-accent); }
.upload-label { position: absolute; bottom: 0; right: 0; background: var(--green-accent); width: 32px; height: 32px; border-radius: 50%; display: flex; align-items: center; justify-content: center; cursor: pointer; border: 2px solid var(--green-deep); font-size: 14px; }
.tab-nav { display: flex; gap: 4px; border-bottom: 1px solid var(--glass-border); margin-bottom: 24px; overflow-x: auto; }
.tab-btn { padding: 10px 18px; color: var(--text-dim); cursor: pointer; transition: 0.3s; border-bottom: 2px solid transparent; white-space: nowrap; font-size: 14px; background: none; border-top: none; border-left: none; border-right: none; font-family: 'DM Sans', sans-serif; }
.tab-btn.active { color: var(--green-accent); border-bottom: 2px solid var(--green-accent); font-weight: 600; }
.tab-content { display: none; }
.tab-content.active { display: block; animation: fadeIn 0.3s; }
.form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 18px; }
.input-box { width:100%; padding:11px 14px; background:rgba(0,0,0,0.25); border:1px solid var(--glass-border); border-radius:8px; color:white; margin-top:5px; font-family:'DM Sans',sans-serif; font-size:14px; outline:none; transition:border 0.2s; }
.input-box:focus { border-color: var(--green-accent); }
.history-card { background: rgba(255,255,255,0.04); padding: 15px; border-radius: 12px; margin-bottom: 10px; border-left: 4px solid var(--gold); }
.stat-chip { background:rgba(255,255,255,0.05); border:1px solid var(--glass-border); border-radius:10px; padding:14px; text-align:center; }

@keyframes fadeIn { from{opacity:0;transform:translateY(8px)} to{opacity:1;transform:translateY(0)} }

@media (max-width: 900px) {
  .profile-container { grid-template-columns: 1fr; }
  .profile-sidebar { position: static; }
}
@media (max-width: 480px) {
  .form-grid { grid-template-columns: 1fr; }
}
</style>

<?php if(isset($_GET['updated'])): ?>
<div style="background:rgba(76,175,112,0.12); border:1px solid rgba(76,175,112,0.35); padding:14px 24px; text-align:center; color:var(--green-accent); font-size:14px; font-weight:600;">
  ✅ Profile updated successfully!
</div>
<?php endif; ?>

<div class="container" style="padding-bottom:50px;">
  <div class="profile-container">

    <!-- Sidebar -->
    <div class="profile-sidebar">
      <div class="profile-img-wrap">
        <img src="uploads/<?php echo htmlspecialchars($userData['pic']); ?>" id="previewImg" alt="Profile" onerror="this.src='https://ui-avatars.com/api/?name=<?php echo urlencode($userData['username']); ?>&background=2d8a4e&color=fff&size=120'">
        <label class="upload-label" for="imgInput">📷</label>
      </div>

      <h3 style="color:var(--cream); margin-bottom:4px;"><?php echo htmlspecialchars($userData['username']); ?></h3>
      <p style="font-size:13px; color:var(--text-dim); margin-bottom:16px;"><?php echo htmlspecialchars($userData['email']); ?></p>

      <div style="display:grid; grid-template-columns:1fr 1fr; gap:10px; margin-bottom:18px;">
        <div class="stat-chip">
          <div style="font-size:20px; font-weight:700; color:var(--green-accent);"><?php echo count($userPosts); ?></div>
          <div style="font-size:11px; color:var(--text-dim);">Posts</div>
        </div>
        <div class="stat-chip">
          <div style="font-size:20px; font-weight:700; color:var(--gold);"><?php echo $userData['land'] ?: '—'; ?></div>
          <div style="font-size:11px; color:var(--text-dim);">Acres</div>
        </div>
      </div>

      <?php if($userData['location']): ?>
      <div style="background:rgba(0,0,0,0.2); padding:12px; border-radius:10px; font-size:13px; color:var(--text-dim); margin-bottom:14px;">
        📍 <?php echo htmlspecialchars($userData['location']); ?>
      </div>
      <?php endif; ?>

      <?php if($userData['crop']): ?>
      <div style="background:rgba(76,175,112,0.08); border:1px solid rgba(76,175,112,0.2); padding:10px; border-radius:10px; font-size:13px; color:var(--green-accent);">
        🌾 Growing: <?php echo htmlspecialchars($userData['crop']); ?>
      </div>
      <?php endif; ?>

      <div style="margin-top:16px; padding-top:16px; border-top:1px solid var(--glass-border);">
        <span style="background:rgba(76,175,112,0.12); color:var(--green-accent); padding:5px 12px; border-radius:20px; font-size:12px; font-weight:600;">✅ Active Farmer</span>
      </div>
    </div>

    <!-- Main Content -->
    <div class="glass-card">
      <div class="tab-nav">
        <button class="tab-btn active" onclick="openTab(event,'details')">📝 Details</button>
        <button class="tab-btn" onclick="openTab(event,'history')">📋 Activity</button>
        <button class="tab-btn" onclick="openTab(event,'social')">💬 My Posts</button>
        <button class="tab-btn" onclick="openTab(event,'security')">🔒 Security</button>
      </div>

      <!-- TAB: Details -->
      <div id="details" class="tab-content active">
        <form method="POST" enctype="multipart/form-data">
          <input type="file" name="profile_img" id="imgInput" style="display:none;" onchange="previewImage(this)" accept="image/*">
          <h4 style="margin-bottom:20px; color:var(--green-accent); font-size:15px;">Land & Crop Information</h4>
          <div class="form-grid">
            <div class="form-group">
              <label>Bio / Full Name</label>
              <input type="text" name="bio" class="input-box" value="<?php echo htmlspecialchars($userData['bio']); ?>" placeholder="Your short bio">
            </div>
            <div class="form-group">
              <label>Phone (Read-only)</label>
              <input type="text" class="input-box" value="<?php echo htmlspecialchars($userData['phone']); ?>" readonly style="opacity:0.5; cursor:not-allowed;">
            </div>
            <div class="form-group">
              <label>Current Crop</label>
              <input type="text" name="crop" class="input-box" value="<?php echo htmlspecialchars($userData['crop']); ?>" placeholder="e.g. Wheat, Cotton">
            </div>
            <div class="form-group">
              <label>Land Size (Acres)</label>
              <input type="number" name="land" class="input-box" value="<?php echo htmlspecialchars($userData['land']); ?>" placeholder="e.g. 5" min="0">
            </div>
            <div class="form-group" style="grid-column:span 2;">
              <label>Farm Location</label>
              <input type="text" name="location" class="input-box" value="<?php echo htmlspecialchars($userData['location']); ?>" placeholder="Village, District, State">
            </div>
          </div>
          <button type="submit" name="update_profile" class="btn btn-green" style="margin-top:24px; width:100%; justify-content:center; border:none;">
            Save Profile Changes →
          </button>
        </form>
      </div>

      <!-- TAB: Activity -->
      <div id="history" class="tab-content">
        <h4 style="margin-bottom:16px; color:var(--green-accent);">Recent Activity</h4>
        <?php
        $logs = [];
        if(file_exists("logs.txt")){
            foreach(file("logs.txt", FILE_IGNORE_NEW_LINES) as $l){
                if(strpos($l, "| $currentUser |") !== false) $logs[] = $l;
            }
            $logs = array_reverse(array_slice($logs, -10));
        }
        if(empty($logs)): ?>
          <div style="text-align:center; padding:40px; color:var(--text-dim);">No activity logged yet.</div>
        <?php else: ?>
          <?php foreach($logs as $l):
            $parts = explode(" | ", $l);
          ?>
          <div class="history-card">
            <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:8px;">
              <span style="font-size:14px; color:var(--cream);"><?php echo htmlspecialchars($parts[2] ?? ''); ?></span>
              <span style="font-size:12px; color:var(--text-dim);"><?php echo htmlspecialchars($parts[0] ?? ''); ?></span>
            </div>
          </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>

      <!-- TAB: Social -->
      <div id="social" class="tab-content">
        <h4 style="margin-bottom:16px; color:var(--green-accent);">My Community Posts</h4>
        <?php if(empty($userPosts)): ?>
          <div style="text-align:center; padding:40px; color:var(--text-dim);">
            <div style="font-size:40px; margin-bottom:12px;">🌱</div>
            <p>No posts yet. <a href="blog.php" style="color:var(--green-accent);">Join the Community →</a></p>
          </div>
        <?php else: ?>
          <?php foreach($userPosts as $p): ?>
          <div class="history-card">
            <div style="display:flex; justify-content:space-between; align-items:flex-start; gap:10px; flex-wrap:wrap;">
              <div>
                <strong style="color:var(--cream); font-size:14px;"><?php echo htmlspecialchars($p[2]??''); ?></strong>
                <p style="font-size:13px; color:var(--text-dim); margin-top:4px;"><?php echo htmlspecialchars(substr($p[4]??'',0,80)); ?>...</p>
              </div>
              <span style="font-size:11px; padding:3px 10px; border-radius:10px; background:<?php echo ($p[5]??'')=='Approved'?'rgba(76,175,112,0.15)':'rgba(255,165,0,0.15)'; ?>; color:<?php echo ($p[5]??'')=='Approved'?'var(--green-accent)':'orange'; ?>; white-space:nowrap;">
                <?php echo htmlspecialchars($p[5]??'Pending'); ?>
              </span>
            </div>
            <small style="color:#555; font-size:11px;"><?php echo $p[0]??''; ?></small>
          </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>

      <!-- TAB: Security -->
      <div id="security" class="tab-content">
        <h4 style="margin-bottom:8px; color:var(--green-accent);">Account Security</h4>
        <p style="font-size:13px; color:var(--text-dim); margin-bottom:24px;">Change your password using email OTP verification for maximum security.</p>
        <div style="background:rgba(201,168,76,0.06); border:1px solid rgba(201,168,76,0.2); border-radius:14px; padding:24px; text-align:center;">
          <div style="font-size:40px; margin-bottom:12px;">🔐</div>
          <h4 style="color:var(--cream); margin-bottom:8px;">Email OTP Verification</h4>
          <p style="font-size:13px; color:var(--text-dim); margin-bottom:20px;">
            Changing your password requires email OTP verification to keep your account safe.
          </p>
          <a href="forgot_password.php" class="btn btn-gold" style="color:var(--green-deep);">
            Change Password via OTP →
          </a>
          <div style="margin-top:20px; padding-top:20px; border-top:1px solid var(--glass-border); font-size:13px; color:var(--text-dim);">
            Your email: <strong style="color:var(--cream);"><?php echo htmlspecialchars($userData['email']); ?></strong>
          </div>
        </div>
      </div>

    </div>
  </div>
</div>

<script>
function openTab(evt, tabName) {
  document.querySelectorAll('.tab-content').forEach(t => t.classList.remove('active'));
  document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
  document.getElementById(tabName).classList.add('active');
  evt.currentTarget.classList.add('active');
}
function previewImage(input) {
  if(input.files && input.files[0]) {
    const reader = new FileReader();
    reader.onload = e => document.getElementById('previewImg').src = e.target.result;
    reader.readAsDataURL(input.files[0]);
  }
}
</script>

<?php include 'footer.php'; ?>
