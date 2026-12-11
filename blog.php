<?php 
include 'header.php'; 
$msg = "";

if(isset($_POST['post_comment']) && $isLoggedIn) {
    $parent_id = $_POST['parent_id'] ?? '0'; 
    $title     = trim($_POST['post_title'] ?? 'Reply');
    $category  = $_POST['category'] ?? 'General';
    $content   = str_replace(["\r","\n","|"], " ", trim($_POST['comment_text']));
    $user      = $_SESSION['user'];
    
    $bad_words = ['badword1','abuse','18+','adult','sex','violence'];
    $flagged   = false;
    foreach($bad_words as $word){
        if(stripos($content, $word) !== false){ $flagged = true; break; }
    }
    $status = ($parent_id === '0') ? ($flagged ? "Flagged" : "Pending") : "Approved";
    $entry  = date("Y-m-d H:i")."|$user|$title|$category|$content|$status|0|0|$parent_id".PHP_EOL;
    file_put_contents("comments.txt", $entry, FILE_APPEND);
    $msg = ($parent_id === '0') ? "✅ Post submitted for admin review!" : "✅ Reply added!";
}

$main_posts = [];
$replies    = [];

if(file_exists("comments.txt")){
    $lines = file("comments.txt", FILE_IGNORE_NEW_LINES);
    foreach($lines as $line){
        $d = explode("|", $line);
        if(!isset($d[5])) continue;
        $p_date = $d[0] ?? date("Y-m-d H:i");
        $p_user = $d[1] ?? 'Guest';
        $p_text = $d[4] ?? '';
        $post_id = md5($p_date.$p_user.$p_text);
        $p_id   = trim($d[8] ?? '0');

        $post_data = [
            'id'       => $post_id,
            'date'     => $p_date,
            'user'     => $p_user,
            'title'    => $d[2] ?? 'Untitled',
            'cat'      => $d[3] ?? 'General',
            'text'     => $p_text,
            'status'   => $d[5],
            'likes'    => isset($d[6]) ? (int)$d[6] : 0,
            'dislikes' => isset($d[7]) ? (int)$d[7] : 0
        ];

        if($p_id === '0'){
            if($post_data['status'] == "Approved") $main_posts[$post_id] = $post_data;
        } else {
            $replies[$p_id][] = $post_data;
        }
    }
}

$sort = $_GET['sort'] ?? 'newest';
if($sort=='newest') uasort($main_posts, fn($a,$b) => strtotime($b['date']) - strtotime($a['date']));
if($sort=='oldest') uasort($main_posts, fn($a,$b) => strtotime($a['date']) - strtotime($b['date']));
if($sort=='popular') uasort($main_posts, fn($a,$b) => $b['likes'] - $a['likes']);
?>

<style>
.blog-layout { display: grid; grid-template-columns: 1.2fr 0.8fr; gap: 30px; }
.feed-container { max-height: 800px; overflow-y: auto; padding-right: 6px; }
.feed-container::-webkit-scrollbar { width: 4px; }
.feed-container::-webkit-scrollbar-thumb { background: var(--green-mid); border-radius: 4px; }

.post-card {
  background: rgba(255,255,255,0.05);
  border: 1px solid rgba(255,255,255,0.1);
  border-radius: 16px; padding: 22px; margin-bottom: 18px;
  backdrop-filter: blur(10px);
  transition: all 0.3s;
}
.post-card:hover { border-color: rgba(77,175,112,0.3); box-shadow: 0 8px 24px rgba(0,0,0,0.3); }

.reply-box {
  margin-left: 40px; margin-top: 10px;
  padding: 12px; background: rgba(0,0,0,0.2);
  border-left: 3px solid var(--gold);
  border-radius: 0 8px 8px 0;
}
.interaction-bar {
  display: flex; gap: 12px; margin-top: 15px;
  border-top: 1px solid rgba(255,255,255,0.08); padding-top: 14px;
  flex-wrap: wrap;
}
.action-btn {
  background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1);
  color: #aaa; cursor: pointer; display: flex; align-items: center;
  gap: 6px; font-size: 13px; padding: 6px 12px; border-radius: 20px;
  transition: all 0.2s;
}
.action-btn:hover { color: var(--cream); background: rgba(255,255,255,0.1); border-color: rgba(255,255,255,0.2); }
.content-text {
  font-size: 14px; line-height: 1.6; color: #ccc;
  display: -webkit-box; -webkit-line-clamp: 3;
  -webkit-box-orient: vertical; overflow: hidden; transition: all 0.3s;
}
.content-text.expanded { -webkit-line-clamp: unset; display: block; }

.sort-bar a {
  color: var(--text-dim); text-decoration: none; font-size: 13px;
  padding: 6px 14px; border-radius: 20px; border: 1px solid transparent; transition: 0.2s;
}
.sort-bar a:hover, .sort-bar a.active {
  color: var(--gold); border-color: rgba(201,168,76,0.4); background: rgba(201,168,76,0.08);
}
.input-error { border: 2px solid #ff4d4d !important; background: rgba(255,77,77,0.05)!important; }
.error-text { color: #ff4d4d; font-size: 11px; margin-top: -8px; margin-bottom: 10px; display: none; }

@media (max-width: 768px) {
  .blog-layout { grid-template-columns: 1fr; }
  .feed-container { max-height: none; }
  .reply-box { margin-left: 16px; }
}
</style>

<div class="page-hero">
  <div class="container" style="text-align:center; padding-top:50px;">
    <div class="section-tag">Farmer Community</div>
    <h1 class="section-title">Field <span>Insights</span></h1>
    <p style="color:var(--text-dim); margin-top:10px; font-size:15px;">Share experiences, ask questions, and learn from fellow farmers.</p>
  </div>
</div>

<section class="section">
  <div class="container">
    <?php if($msg): ?>
      <div style="padding:12px 16px; background:rgba(76,175,112,0.12); border:1px solid rgba(76,175,112,0.35); border-radius:10px; color:var(--green-accent); margin-bottom:20px;"><?php echo $msg; ?></div>
    <?php endif; ?>

    <div class="blog-layout">
      <!-- FEED -->
      <div>
        <div class="sort-bar" style="display:flex; gap:8px; margin-bottom:20px; flex-wrap:wrap;">
          <a href="?sort=newest" class="<?php echo $sort=='newest'?'active':''; ?>">⏱ Newest</a>
          <a href="?sort=popular" class="<?php echo $sort=='popular'?'active':''; ?>">🔥 Popular</a>
          <a href="?sort=oldest" class="<?php echo $sort=='oldest'?'active':''; ?>">📅 Oldest</a>
        </div>

        <div class="feed-container">
          <?php if(empty($main_posts)): ?>
            <div class="post-card" style="text-align:center; padding:50px 20px;">
              <div style="font-size:48px; margin-bottom:16px;">🌱</div>
              <p style="color:var(--text-dim);">No approved discussions yet. Be the first!</p>
            </div>
          <?php else: ?>
            <?php foreach($main_posts as $post_id => $p): ?>
            <div class="post-card">
              <div style="display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:14px; gap:10px;">
                <div style="display:flex; align-items:center; gap:12px;">
                  <div style="width:38px; height:38px; background:linear-gradient(135deg,var(--green-mid),var(--green-bright)); border-radius:50%; display:flex; align-items:center; justify-content:center; font-weight:bold; color:white; font-size:15px; flex-shrink:0;">
                    <?php echo strtoupper(substr($p['user'],0,1)); ?>
                  </div>
                  <div>
                    <h4 style="font-size:14px; margin:0; color:var(--cream);"><?php echo htmlspecialchars($p['user']); ?></h4>
                    <small style="color:#888;"><?php echo date("M d, Y", strtotime($p['date'])); ?></small>
                  </div>
                </div>
                <span style="background:rgba(201,168,76,0.1); color:var(--gold); padding:4px 10px; border-radius:12px; font-size:10px; white-space:nowrap; flex-shrink:0;"><?php echo htmlspecialchars($p['cat']); ?></span>
              </div>

              <h3 style="margin-bottom:8px; font-size:16px;"><?php echo htmlspecialchars($p['title']); ?></h3>
              <p class="content-text" id="text-<?php echo $p['id']; ?>"><?php echo htmlspecialchars($p['text']); ?></p>
              <span style="color:var(--gold); cursor:pointer; font-size:12px; margin-top:4px; display:inline-block;" onclick="toggleReadMore(this,'text-<?php echo $p['id']; ?>')">Read More</span>

              <div class="interaction-bar">
                <button class="action-btn">👍 <?php echo $p['likes']; ?></button>
                <button class="action-btn">👎 <?php echo $p['dislikes']; ?></button>
                <button class="action-btn" onclick="toggleReply('reply-box-<?php echo $p['id']; ?>')">💬 Reply</button>
              </div>

              <?php if(isset($replies[$post_id])): ?>
                <div style="margin-top:12px;">
                  <?php foreach($replies[$post_id] as $rep): ?>
                    <div class="reply-box">
                      <span style="font-size:12px; color:var(--gold); font-weight:bold;">@<?php echo htmlspecialchars($rep['user']); ?></span>
                      <p style="font-size:13px; margin:5px 0; color:var(--text-dim);"><?php echo htmlspecialchars($rep['text']); ?></p>
                    </div>
                  <?php endforeach; ?>
                </div>
              <?php endif; ?>

              <div id="reply-box-<?php echo $p['id']; ?>" style="display:none; margin-top:14px; padding-left:20px;">
                <?php if($isLoggedIn): ?>
                  <form method="POST" style="display:flex; gap:8px; flex-wrap:wrap;">
                    <input type="hidden" name="parent_id" value="<?php echo $p['id']; ?>">
                    <input type="text" name="comment_text" placeholder="Write a reply..." required style="flex:1; min-width:180px; padding:8px 12px; border-radius:8px;">
                    <button type="submit" name="post_comment" style="background:var(--green-bright); color:white; border:none; padding:8px 16px; border-radius:8px; cursor:pointer; font-size:13px; font-weight:600; white-space:nowrap;">Post Reply</button>
                  </form>
                <?php else: ?>
                  <p style="font-size:12px; color:var(--gold);">👉 <a href="login.php" style="color:var(--gold);">Login</a> to reply.</p>
                <?php endif; ?>
              </div>
            </div>
            <?php endforeach; ?>
          <?php endif; ?>
        </div>
      </div>

      <!-- SIDEBAR: Post Form -->
      <div>
        <div style="background:rgba(255,255,255,0.05); padding:28px; border-radius:16px; border:1px solid rgba(255,255,255,0.1); position:sticky; top:90px;">
          <h3 style="margin-bottom:6px; font-family:'Playfair Display',serif;">Join the <span style="color:var(--green-accent);">Conversation</span></h3>
          <p style="font-size:13px; color:var(--text-dim); margin-bottom:20px;">Share tips, ask questions, or post success stories.</p>

          <form method="POST" onsubmit="return validateForm(event)">
            <div class="form-group">
              <label>Post Title</label>
              <input type="text" name="post_title" id="post_title" placeholder="Enter a descriptive title">
              <div id="err_title" class="error-text">Please fill the title</div>
            </div>

            <div class="form-group">
              <label>Category</label>
              <select name="category">
                <option>General Advice</option>
                <option>Market Insights</option>
                <option>Success Story</option>
                <option>Crop Problem</option>
                <option>Weather Alert</option>
              </select>
            </div>

            <div class="form-group">
              <label>Your Content</label>
              <textarea name="comment_text" id="comment_text" rows="5" placeholder="Share your farming experience, insight, or question..."></textarea>
              <div id="err_content" class="error-text">Please write your content</div>
            </div>

            <?php if($isLoggedIn): ?>
              <button type="submit" name="post_comment" style="width:100%; padding:13px; background:linear-gradient(135deg,var(--green-bright),var(--green-accent)); border:none; color:white; cursor:pointer; border-radius:10px; font-weight:600; font-size:14px;">
                Submit for Review →
              </button>
              <p style="font-size:11px; color:var(--text-dim); margin-top:8px; text-align:center;">Posts are reviewed by admin before publishing.</p>
            <?php else: ?>
              <a href="login.php" style="display:block; text-align:center; padding:13px; background:var(--gold); color:var(--green-deep); border-radius:10px; font-weight:700; text-decoration:none;">
                🔑 Login to Post
              </a>
            <?php endif; ?>
          </form>
        </div>

        <!-- Stats Card -->
        <div style="background:rgba(255,255,255,0.03); padding:20px; border-radius:14px; border:1px solid rgba(255,255,255,0.08); margin-top:20px;">
          <h4 style="color:var(--gold); margin-bottom:14px; font-size:13px; text-transform:uppercase; letter-spacing:0.1em;">Community Stats</h4>
          <div style="display:grid; grid-template-columns:1fr 1fr; gap:12px;">
            <div style="text-align:center; padding:12px; background:rgba(76,175,112,0.08); border-radius:10px;">
              <div style="font-size:22px; font-weight:900; color:var(--green-accent);"><?php echo count($main_posts); ?></div>
              <div style="font-size:11px; color:var(--text-dim);">Discussions</div>
            </div>
            <div style="text-align:center; padding:12px; background:rgba(201,168,76,0.08); border-radius:10px;">
              <div style="font-size:22px; font-weight:900; color:var(--gold);"><?php echo array_sum(array_map('count', $replies)); ?></div>
              <div style="font-size:11px; color:var(--text-dim);">Replies</div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<script>
function validateForm(e) {
  let valid = true;
  const title = document.getElementById('post_title');
  const content = document.getElementById('comment_text');
  if(!title.value.trim()) {
    title.classList.add('input-error');
    document.getElementById('err_title').style.display = 'block';
    valid = false;
  }
  if(!content.value.trim()) {
    content.classList.add('input-error');
    document.getElementById('err_content').style.display = 'block';
    valid = false;
  }
  return valid;
}
function toggleReadMore(btn, id) {
  const p = document.getElementById(id);
  if(p.classList.toggle('expanded')) btn.innerText = "Show Less";
  else btn.innerText = "Read More";
}
function toggleReply(id) {
  const el = document.getElementById(id);
  el.style.display = el.style.display === 'block' ? 'none' : 'block';
}
</script>

<?php include 'footer.php'; ?>
