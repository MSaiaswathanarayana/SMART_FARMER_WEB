<?php 
include 'header.php'; 
if(!$isAdmin){ header("Location: login.php"); exit(); }

$msg = "";

if(isset($_POST['admin_action'])) {
    $action = $_POST['action_type'];
    
    if($action == 'approve_comment') {
        $ti = $_POST['target_id'];
        $comments = file("comments.txt");
        if(isset($comments[$ti])){
            $cd = explode("|", trim($comments[$ti]));
            $cd[5] = 'Approved';
            $comments[$ti] = implode("|", $cd) . PHP_EOL;
            file_put_contents("comments.txt", implode("", $comments));
            $msg = "✅ Comment Approved!";
        }
    }
    if($action == 'delete_comment') {
        $ti = $_POST['target_id'];
        $comments = file("comments.txt");
        if(isset($comments[$ti])){
            unset($comments[$ti]);
            file_put_contents("comments.txt", implode("", $comments));
            $msg = "🗑 Comment Deleted.";
        }
    }
    if($action == 'admin_reply') {
        $reply_text = htmlspecialchars(trim($_POST['reply_content']));
        $new_reply  = date("Y-m-d H:i")."|Admin|Reply|Admin Reply|$reply_text|Approved|1".PHP_EOL;
        file_put_contents("comments.txt", $new_reply, FILE_APPEND);
        $msg = "📌 Admin Reply Added!";
    }
    if($action == 'toggle_block') {
        $target    = $_POST['target_user'];
        $block_file = "blocked_users.txt";
        $blocked   = file_exists($block_file) ? file($block_file, FILE_IGNORE_NEW_LINES) : [];
        if(in_array($target, $blocked)){
            $blocked = array_diff($blocked, [$target]);
            $msg = "✅ User $target Unblocked.";
        } else {
            $blocked[] = $target;
            $msg = "🚫 User $target Blocked.";
        }
        $blocked = array_filter($blocked);
        file_put_contents($block_file, implode(PHP_EOL, $blocked) . PHP_EOL);
    }
    if($action == 'add_user_manual'){
        $nu = trim($_POST['new_u'])."|".trim($_POST['new_e'])."|password123|".trim($_POST['new_p'])."|default.png||||\n";
        file_put_contents("users.txt", $nu, FILE_APPEND);
        $msg = "✅ New User Added!";
    }
    if($action == 'add_comment_manual'){
        $nc = date("Y-m-d H:i")."|Admin|General|Manual|".htmlspecialchars(trim($_POST['comm_txt']))."|Approved|0\n";
        file_put_contents("comments.txt", $nc, FILE_APPEND);
        $msg = "✅ Comment posted directly!";
    }
}

// Stats
$totalUsers    = file_exists("users.txt")    ? count(file("users.txt"))    : 0;
$totalComments = file_exists("comments.txt") ? count(file("comments.txt")) : 0;
$totalLogs     = file_exists("logs.txt")     ? count(file("logs.txt"))     : 0;
$totalBlocked  = file_exists("blocked_users.txt") ? count(array_filter(file("blocked_users.txt", FILE_IGNORE_NEW_LINES))) : 0;
?>

<style>
.admin-stats { display: grid; grid-template-columns: repeat(4, 1fr); gap: 18px; margin-bottom: 32px; }
.stat-card { background: rgba(255,255,255,0.05); border: 1px solid var(--glass-border); border-radius: 14px; padding: 22px; text-align: center; transition: 0.3s; }
.stat-card:hover { transform: translateY(-3px); border-color: rgba(76,175,112,0.3); }
.stat-card .val { font-size: 36px; font-weight: 900; font-family: 'Playfair Display', serif; }
.stat-card .lbl { font-size: 12px; color: var(--text-dim); text-transform: uppercase; letter-spacing: 0.1em; margin-top: 4px; }

.admin-table { border-collapse: collapse; width: 100%; }
.admin-table th { background: rgba(45,138,78,0.2); color: var(--gold); border: 1px solid rgba(255,255,255,0.08); padding: 12px 14px; text-align: left; font-size: 12px; text-transform: uppercase; letter-spacing: 0.08em; }
.admin-table td { border: 1px solid rgba(255,255,255,0.07); padding: 10px 14px; font-size: 13px; vertical-align: middle; }
.admin-table tr:hover td { background: rgba(201,168,76,0.05); }

.history-box { display: none; }
.user-row { cursor: pointer; }
.user-row td { transition: 0.2s; }
.user-row:hover td { color: var(--cream); }

.action-form { display: inline; }
.mini-btn { font-size: 11px; padding: 4px 10px; border-radius: 4px; border: none; cursor: pointer; font-weight: 600; }
.btn-approve { background: rgba(76,175,112,0.2); color: var(--green-accent); border: 1px solid rgba(76,175,112,0.3); }
.btn-delete  { background: rgba(255,107,107,0.2); color: #ff6b6b; border: 1px solid rgba(255,107,107,0.3); }
.btn-block   { background: rgba(255,107,107,0.1); color: #ff6b6b; border: 1px solid rgba(255,107,107,0.3); }
.btn-unblock { background: rgba(76,175,112,0.15); color: var(--green-accent); border: 1px solid rgba(76,175,112,0.3); }
.btn-gold-sm { background: var(--gold); color: var(--green-deep); border: none; }

.table-wrap { overflow-x: auto; border-radius: 12px; border: 1px solid var(--glass-border); background: rgba(0,0,0,0.2); }
.section-h { font-family: 'Playfair Display', serif; font-size: 20px; margin-bottom: 16px; }

.add-panel { display: none; background: rgba(0,0,0,0.3); padding: 18px; border-radius: 10px; margin-bottom: 16px; border: 1px solid var(--gold); }
.add-panel input { padding: 8px 12px; background: #111; border: 1px solid #333; color: white; border-radius: 6px; font-size: 13px; font-family: 'DM Sans', sans-serif; }

@media (max-width: 768px) {
  .admin-stats { grid-template-columns: 1fr 1fr; }
}
@media (max-width: 480px) {
  .admin-stats { grid-template-columns: 1fr 1fr; gap: 12px; }
  .admin-table { font-size: 12px; }
}
</style>

<div class="page-hero">
  <div class="container">
    <div class="section-tag">Master Control</div>
    <h1 class="section-title">Admin <span>Dashboard</span></h1>
    <?php if($msg): ?>
      <div style="margin-top:12px; display:inline-block; padding:10px 20px; background:rgba(76,175,112,0.12); border:1px solid rgba(76,175,112,0.3); border-radius:8px; color:var(--green-accent); font-size:14px;"><?php echo $msg; ?></div>
    <?php endif; ?>
  </div>
</div>

<section class="section">
  <div class="container">

    <!-- Stats -->
    <div class="admin-stats">
      <div class="stat-card">
        <div class="val" style="color:var(--green-accent);"><?php echo $totalUsers; ?></div>
        <div class="lbl">Total Users</div>
      </div>
      <div class="stat-card">
        <div class="val" style="color:var(--gold);"><?php echo $totalComments; ?></div>
        <div class="lbl">Posts</div>
      </div>
      <div class="stat-card">
        <div class="val" style="color:#5ba3f5;"><?php echo $totalLogs; ?></div>
        <div class="lbl">Log Entries</div>
      </div>
      <div class="stat-card">
        <div class="val" style="color:#ff6b6b;"><?php echo $totalBlocked; ?></div>
        <div class="lbl">Blocked</div>
      </div>
    </div>

    <!-- Users Table -->
    <div class="glass-card" style="margin-bottom:28px;">
      <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:18px; flex-wrap:wrap; gap:12px;">
        <h3 class="section-h">👥 Farmers Directory</h3>
        <button onclick="document.getElementById('addUserPanel').style.display=document.getElementById('addUserPanel').style.display==='block'?'none':'block'" class="btn btn-green" style="padding:8px 16px; font-size:13px; border:none;">+ Add User</button>
      </div>

      <div class="add-panel" id="addUserPanel">
        <form method="POST" style="display:flex; gap:10px; flex-wrap:wrap; align-items:flex-end;">
          <input type="hidden" name="admin_action" value="1">
          <input type="hidden" name="action_type" value="add_user_manual">
          <input type="text" name="new_u" placeholder="Username" required style="width:130px;">
          <input type="email" name="new_e" placeholder="Email" required style="width:180px;">
          <input type="text" name="new_p" placeholder="Phone" style="width:130px;">
          <button type="submit" class="mini-btn btn-gold-sm" style="padding:8px 16px;">Save</button>
          <button type="button" onclick="document.getElementById('addUserPanel').style.display='none'" style="background:none; border:none; color:var(--text-dim); cursor:pointer; font-size:13px;">Cancel</button>
        </form>
      </div>

      <?php
      $blocked_list = file_exists("blocked_users.txt") ? array_filter(file("blocked_users.txt", FILE_IGNORE_NEW_LINES)) : [];
      ?>
      <div class="table-wrap">
        <table class="admin-table">
          <thead>
            <tr><th>Username</th><th>Email</th><th>Phone</th><th>Action</th></tr>
          </thead>
          <tbody>
          <?php
          if(file_exists("users.txt")){
            foreach(file("users.txt") as $u){
              $d = explode("|", trim($u));
              $uname = $d[0] ?? '';
              if(in_array($uname, $blocked_list)) continue;
              echo "<tr class='user-row' onclick='toggleHistory(\"hist-$uname\")'>";
              echo "<td><strong>👤 ".htmlspecialchars($uname)."</strong></td>";
              echo "<td>".htmlspecialchars($d[1]??'')."</td>";
              echo "<td>".htmlspecialchars($d[3]??'')."</td>";
              echo "<td><form method='POST' class='action-form'><input type='hidden' name='admin_action' value='1'><input type='hidden' name='action_type' value='toggle_block'><input type='hidden' name='target_user' value='".htmlspecialchars($uname)."'><button type='submit' class='mini-btn btn-block'>Block</button></form></td>";
              echo "</tr>";
              echo "<tr id='hist-$uname' class='history-box'><td colspan='4' style='background:#051a0f; padding:16px; border:1px dashed var(--gold);'><strong style='color:var(--gold);'>Activity: $uname</strong><div style='margin-top:8px; font-size:12px; color:var(--text-dim); max-height:120px; overflow-y:auto;'>";
              if(file_exists("logs.txt")){
                foreach(file("logs.txt") as $l){
                  if(strpos($l, "| $uname |") !== false) echo "<div>".htmlspecialchars(trim($l))."</div>";
                }
              }
              echo "</div></td></tr>";
            }
          }
          ?>
          </tbody>
        </table>
      </div>

      <!-- Blocked -->
      <?php if(!empty($blocked_list)): ?>
      <div style="margin-top:30px; border-top:2px solid #500; padding-top:20px;">
        <h4 style="color:#ff6b6b; margin-bottom:14px; font-family:'Playfair Display',serif;">🚫 Blocked Users</h4>
        <div class="table-wrap">
          <table class="admin-table">
            <thead style="background:rgba(80,0,0,0.4);">
              <tr><th>Username</th><th>Status</th><th>Action</th></tr>
            </thead>
            <tbody>
            <?php foreach($blocked_list as $b_user): if(empty($b_user)) continue; ?>
              <tr>
                <td><strong>🚫 <?php echo htmlspecialchars($b_user); ?></strong></td>
                <td><span style="color:#ff6b6b;">Restricted</span></td>
                <td>
                  <form method="POST" class="action-form">
                    <input type="hidden" name="admin_action" value="1">
                    <input type="hidden" name="action_type" value="toggle_block">
                    <input type="hidden" name="target_user" value="<?php echo htmlspecialchars($b_user); ?>">
                    <button type="submit" class="mini-btn btn-unblock">Unblock</button>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
      <?php endif; ?>
    </div>

    <!-- Comment Moderation -->
    <div class="glass-card">
      <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:18px; flex-wrap:wrap; gap:12px;">
        <h3 class="section-h" style="color:#ff6b6b; margin:0;">📝 Comment Moderation</h3>
      </div>

      <div class="add-panel" style="display:flex;">
        <form method="POST" style="display:flex; gap:10px; width:100%; flex-wrap:wrap; align-items:flex-end;">
          <input type="hidden" name="admin_action" value="1">
          <input type="hidden" name="action_type" value="add_comment_manual">
          <label style="margin:0; color:var(--gold);">Direct Post:</label>
          <input type="text" name="comm_txt" placeholder="Write post content..." required style="flex:1; min-width:200px;">
          <button type="submit" class="mini-btn btn-gold-sm" style="padding:8px 16px;">Post</button>
        </form>
      </div>

      <div class="table-wrap" style="margin-top:16px;">
        <table class="admin-table">
          <thead style="background:rgba(80,20,20,0.4);">
            <tr><th>User</th><th>Content</th><th>Status</th><th>Actions</th></tr>
          </thead>
          <tbody>
          <?php
          if(file_exists("comments.txt")){
            $comments = file("comments.txt");
            foreach($comments as $index => $c){
              $cd = explode("|", trim($c));
              if(count($cd)<5) continue;
              $status   = $cd[5] ?? 'Pending';
              $isPinned = ($cd[6]??0) == 1;
              $rowStyle = $isPinned ? "border-left:4px solid var(--gold);" : "";
              echo "<tr style='$rowStyle'>";
              echo "<td><strong>".htmlspecialchars($cd[1])."</strong><br><small style='color:#666;'>".htmlspecialchars($cd[0])."</small></td>";
              echo "<td>".($isPinned?"<span style='color:var(--gold);'>📌 Admin: </span>":"").htmlspecialchars(substr($cd[4],0,80))."</td>";
              echo "<td><span style='color:".($status=='Approved'?'var(--green-accent)':'#ff9800')."'>$status</span></td>";
              echo "<td><div style='display:flex; flex-direction:column; gap:5px; min-width:90px;'>";
              if($status != 'Approved'){
                echo "<form method='POST' class='action-form'><input type='hidden' name='admin_action' value='1'><input type='hidden' name='action_type' value='approve_comment'><input type='hidden' name='target_id' value='$index'><button type='submit' class='mini-btn btn-approve' style='width:100%;'>Approve</button></form>";
              }
              echo "<form method='POST' class='action-form' onsubmit=\"return confirm('Delete this?');\"><input type='hidden' name='admin_action' value='1'><input type='hidden' name='action_type' value='delete_comment'><input type='hidden' name='target_id' value='$index'><button type='submit' class='mini-btn btn-delete' style='width:100%;'>Delete</button></form>";
              echo "<form method='POST' class='action-form' style='display:flex; gap:3px;'><input type='text' name='reply_content' placeholder='Reply...' required style='font-size:11px; width:80px; background:#000; border:1px solid #333; color:white; padding:4px; border-radius:4px;'><input type='hidden' name='admin_action' value='1'><input type='hidden' name='action_type' value='admin_reply'><button type='submit' class='mini-btn btn-gold-sm' style='padding:4px 8px; font-size:10px;'>📌</button></form>";
              echo "</div></td></tr>";
            }
          }
          ?>
          </tbody>
        </table>
      </div>
    </div>

  </div>
</section>

<script>
function toggleHistory(id) {
  const el = document.getElementById(id);
  el.style.display = el.style.display === 'table-row' ? 'none' : 'table-row';
}
</script>

<?php include 'footer.php'; ?>
