<?php include 'header.php'; ?>

<style>
/* ─── HERO ─── */
.hero { /* mobile: see @media */
  min-height: 88vh;
  display: flex;
  align-items: center;
  position: relative;
  overflow: hidden;
  padding: 60px;
}

.hero-bg {
  position: absolute;
  inset: 0;
  background:
    radial-gradient(ellipse 70% 80% at 10% 50%, rgba(45,138,78,0.18) 0%, transparent 70%),
    radial-gradient(ellipse 50% 60% at 90% 20%, rgba(201,168,76,0.08) 0%, transparent 60%);
  z-index: 0;
}

.hero-grain {
  position: absolute;
  inset: 0;
  background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)' opacity='0.04'/%3E%3C/svg%3E");
  opacity: 0.5;
  z-index: 0;
}

.hero-content {
  position: relative;
  z-index: 2;
  max-width: 680px;
}

.hero-tag {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  font-size: 11px;
  text-transform: uppercase;
  letter-spacing: 0.18em;
  color: var(--gold);
  border: 1px solid rgba(201,168,76,0.3);
  padding: 6px 14px;
  border-radius: 20px;
  background: rgba(201,168,76,0.08);
  margin-bottom: 24px;
  animation: fadeUp 0.6s ease both;
}

.hero h1 {
  font-family: 'Playfair Display', serif;
  font-size: clamp(48px, 6vw, 82px);
  font-weight: 900;
  line-height: 1.05;
  color: var(--cream);
  margin-bottom: 24px;
  animation: fadeUp 0.6s 0.1s ease both;
}

.hero h1 em {
  font-style: normal;
  color: var(--green-accent);
  display: block;
}

.hero p {
  font-size: 18px;
  color: var(--text-dim);
  line-height: 1.7;
  margin-bottom: 36px;
  max-width: 520px;
  animation: fadeUp 0.6s 0.2s ease both;
}

.hero-btns {
  display: flex;
  gap: 14px;
  flex-wrap: wrap;
  animation: fadeUp 0.6s 0.3s ease both;
}

.hero-stats {
  display: flex;
  gap: 40px;
  margin-top: 60px;
  animation: fadeUp 0.6s 0.4s ease both;
}

.stat-item h3 {
  font-family: 'Playfair Display', serif;
  font-size: 36px;
  color: var(--green-accent);
  font-weight: 700;
}

.stat-item p {
  font-size: 12px;
  color: var(--text-dim);
  text-transform: uppercase;
  letter-spacing: 0.08em;
  margin: 0;
}

.hero-visual {
  position: absolute;
  right: 60px;
  top: 50%;
  transform: translateY(-50%);
  z-index: 1;
  animation: floatIn 0.8s 0.3s ease both;
}

.hero-orb {
  width: 420px;
  height: 420px;
  border-radius: 50%;
  background: radial-gradient(circle at 35% 35%,
    rgba(77,175,112,0.25) 0%,
    rgba(45,138,78,0.15) 40%,
    rgba(10,46,26,0.05) 70%,
    transparent 100%);
  border: 1px solid rgba(77,175,112,0.2);
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 160px;
  filter: drop-shadow(0 0 60px rgba(77,175,112,0.3));
  animation: pulse 4s ease-in-out infinite;
}

/* ─── FEATURE CARDS ─── */
.features {
  padding: 80px 60px;
  background: rgba(0,0,0,0.2);
  border-top: 1px solid var(--glass-border);
  border-bottom: 1px solid var(--glass-border);
}

.features-grid {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 24px;
  margin-top: 50px;
}

.feature-card {
  background: var(--glass);
  border: 1px solid var(--glass-border);
  border-radius: 16px;
  padding: 28px 24px;
  transition: all 0.3s ease;
  position: relative;
  overflow: hidden;
  cursor: pointer; /* Pointer add chesa bava */
}

.feature-card::before {
  content: '';
  position: absolute;
  top: 0; left: 0; right: 0;
  height: 2px;
  background: linear-gradient(90deg, transparent, var(--green-accent), transparent);
  transform: scaleX(0);
  transition: transform 0.4s ease;
}

.feature-card:hover::before { transform: scaleX(1); }
.feature-card:hover {
  transform: translateY(-6px);
  border-color: rgba(77,175,112,0.3);
  background: rgba(255,255,255,0.09);
  box-shadow: 0 10px 30px rgba(0,0,0,0.3);
}

.feature-icon {
  font-size: 36px;
  margin-bottom: 16px;
  display: block;
}

.feature-card h3 {
  font-family: 'Playfair Display', serif;
  font-size: 18px;
  color: var(--cream);
  margin-bottom: 10px;
}

.feature-card p {
  font-size: 13px;
  color: var(--text-dim);
  line-height: 1.6;
}

/* ─── CROPS ADVISOR ─── */
.crop-section {
  padding: 80px 60px;
}

.season-tabs {
  display: flex;
  gap: 10px;
  margin: 30px 0 20px;
}

.tab-btn {
  padding: 10px 28px;
  border: 1px solid var(--glass-border);
  border-radius: 8px;
  background: transparent;
  color: var(--text-dim);
  font-family: 'DM Sans', sans-serif;
  font-size: 14px;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.25s;
  letter-spacing: 0.04em;
}

.tab-btn:hover,
.tab-btn.active {
  background: linear-gradient(135deg, var(--green-bright), var(--green-accent));
  color: white;
  border-color: transparent;
  box-shadow: 0 4px 15px rgba(45,138,78,0.35);
}

.crop-table-wrap {
  overflow-x: auto;
  border-radius: 12px;
  border: 1px solid var(--glass-border);
  background: rgba(0,0,0,0.3);
}

table {
  width: 100%;
  border-collapse: collapse;
}

thead th {
  background: rgba(45,138,78,0.25);
  padding: 14px 16px;
  text-align: left;
  font-size: 11px;
  text-transform: uppercase;
  letter-spacing: 0.1em;
  color: var(--green-accent);
  border-bottom: 1px solid var(--glass-border);
}

tbody tr {
  border-bottom: 1px solid var(--glass-border);
  transition: background 0.2s;
}

tbody tr:hover { background: rgba(255,255,255,0.04); }
tbody tr:last-child { border-bottom: none; }

tbody td {
  padding: 13px 16px;
  font-size: 14px;
  color: var(--text-light);
}

.water-high { color: #5ba3f5; }
.water-med  { color: #a5d6a7; }
.water-low  { color: #c8e6c9; }

.profit-badge {
  background: rgba(77,175,112,0.15);
  color: var(--green-accent);
  padding: 3px 10px;
  border-radius: 20px;
  font-size: 12px;
  font-weight: 600;
  border: 1px solid rgba(77,175,112,0.25);
}

/* ─── SCHEMES ─── */
.schemes-section {
  padding: 80px 60px;
  background: rgba(0,0,0,0.2);
  border-top: 1px solid var(--glass-border);
}

.schemes-grid {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 20px;
  margin-top: 40px;
}

.scheme-card {
  background: var(--glass);
  border: 1px solid var(--glass-border);
  border-radius: 14px;
  padding: 24px;
  display: flex;
  gap: 18px;
  align-items: flex-start;
  transition: all 0.3s;
}

.scheme-card:hover {
  border-color: rgba(201,168,76,0.4);
  transform: translateY(-3px);
}

.scheme-icon {
  width: 52px;
  height: 52px;
  border-radius: 12px;
  background: linear-gradient(135deg, rgba(201,168,76,0.2), rgba(201,168,76,0.1));
  border: 1px solid rgba(201,168,76,0.3);
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 24px;
  flex-shrink: 0;
}

.scheme-card h3 {
  font-family: 'Playfair Display', serif;
  font-size: 17px;
  color: var(--cream);
  margin-bottom: 6px;
}

.scheme-card p {
  font-size: 13px;
  color: var(--text-dim);
  line-height: 1.6;
  margin-bottom: 12px;
}

.scheme-card a {
  font-size: 12px;
  color: var(--gold);
  text-decoration: none;
  font-weight: 600;
  letter-spacing: 0.05em;
  text-transform: uppercase;
}

.scheme-card a:hover { color: var(--gold-light); }

/* ─── ANIMATIONS ─── */
@keyframes fadeUp {
  from { opacity: 0; transform: translateY(30px); }
  to   { opacity: 1; transform: translateY(0); }
}

@keyframes floatIn {
  from { opacity: 0; transform: translateY(-50%) scale(0.85); }
  to   { opacity: 1; transform: translateY(-50%) scale(1); }
}

@keyframes pulse {
  0%, 100% { transform: scale(1); filter: drop-shadow(0 0 60px rgba(77,175,112,0.3)); }
  50%       { transform: scale(1.04); filter: drop-shadow(0 0 90px rgba(77,175,112,0.5)); }
}

/* RESPONSIVE */
@media (max-width: 900px) {
  .hero { padding: 40px 24px; min-height: auto; }
  .hero-visual { display: none; }
  .hero h1 { font-size: 40px; }
  .features { padding: 50px 24px; }
  .features-grid { grid-template-columns: 1fr 1fr; gap: 14px; }
  .crop-section, .schemes-section { padding: 50px 24px; }
  .schemes-grid { grid-template-columns: 1fr; }
  .hero-stats { gap: 24px; }
}
@media (max-width: 540px) {
  .hero h1 { font-size: 30px; }
  .hero-btns { flex-direction: column; }
  .features-grid { grid-template-columns: 1fr; }
  .hero-stats { flex-wrap: wrap; gap: 16px; }
  .section-title { font-size: 26px; }
}

</style>

<section class="hero">
  <div class="hero-bg"></div>
  <div class="hero-grain"></div>

  <div class="hero-content">
    <div class="hero-tag">🏆 Award-Winning Agricultural Platform</div>

    <h1>
      Smart Farming
      <em>for Modern India</em>
    </h1>

    <p>AI-powered crop recommendations, real-time market insights, and direct access to government welfare schemes — all in one platform designed for Indian farmers.</p>

    <div class="hero-btns">
      <a href="index.php" class="btn btn-green">🌾 Crop Advisor →</a>
      <a href="register.php" class="btn btn-gold">Join Free</a>
      <a href="blog.php" class="btn btn-ghost">Community</a>
    </div>

    <div class="hero-stats">
      <div class="stat-item">
        <h3>6+</h3>
        <p>Crop Categories</p>
      </div>
      <div class="stat-item">
        <h3>3</h3>
        <p>Seasons Covered</p>
      </div>
      <div class="stat-item">
        <h3>4</h3>
        <p>Govt. Schemes</p>
      </div>
    </div>
  </div>

  <div class="hero-visual">
    <div class="hero-orb">🌾</div>
  </div>
</section>

<section class="features">
  <div class="container">
    <div class="section-tag">Platform Features</div>
    <div class="section-title">Everything a Farmer Needs,<br><span>In One Place</span></div>

    <div class="features-grid">
      <div class="feature-card" onclick="window.location.href='index.php'">
        <span class="feature-icon">🧠</span>
        <h3>Smart Crop Suggestions</h3>
        <p>Input your soil type, land size, and last crop to get personalized, profit-ranked crop recommendations.</p>
      </div>
      
      <div class="feature-card" onclick="document.querySelector('.crop-section').scrollIntoView({behavior: 'smooth'})">
        <span class="feature-icon">📊</span>
        <h3>Seasonal Crop Advisor</h3>
        <p>Explore Kharif, Rabi and Zaid crops with fertilizer, pesticide, budget and yield data.</p>
      </div>
      
      <div class="feature-card" onclick="window.location.href='blog.php'">
        <span class="feature-icon">🤝</span>
        <h3>Farmer Community</h3>
        <p>Share reviews, read experiences, and connect with other farmers across India.</p>
      </div>
      
      <div class="feature-card" onclick="document.querySelector('.schemes-section').scrollIntoView({behavior: 'smooth'})">
        <span class="feature-icon">🏛</span>
        <h3>Government Schemes</h3>
        <p>Direct links to PM Kisan, Fasal Bima, Soil Health Card, and Kisan Credit Card programs.</p>
      </div>
    </div>
  </div>
</section>

<section class="crop-section">
  <div class="container">
    <div class="section-tag">Crop Intelligence</div>
    <div class="section-title">Season-Based <span>Crop Data</span></div>

    <div class="season-tabs">
      <button class="tab-btn active" onclick="showSeason('kharif', this)">☀ Kharif</button>
      <button class="tab-btn" onclick="showSeason('rabi', this)">❄ Rabi</button>
      <button class="tab-btn" onclick="showSeason('zaid', this)">🌸 Zaid</button>
    </div>

    <div class="crop-table-wrap">
      <table>
        <thead>
          <tr>
            <th>Crop</th>
            <th>Water Need</th>
            <th>Fertilizers</th>
            <th>Pesticides</th>
            <th>Budget/Acre</th>
            <th>Yield</th>
            <th>Est. Profit</th>
          </tr>
        </thead>
        <tbody id="cropTableBody"></tbody>
      </table>
    </div>
  </div>
</section>

<section class="schemes-section">
  <div class="container">
    <div class="section-tag">Government Support</div>
    <div class="section-title">Welfare Schemes <span>for Farmers</span></div>

    <div class="schemes-grid">
      <div class="scheme-card">
        <div class="scheme-icon">💰</div>
        <div>
          <h3>PM Kisan Samman Nidhi</h3>
          <p>₹6,000 per year direct income support to eligible farmer families across India in three equal installments.</p>
          <a href="https://pmkisan.gov.in" target="_blank">Apply Now →</a>
        </div>
      </div>

      <div class="scheme-card">
        <div class="scheme-icon">🛡</div>
        <div>
          <h3>PM Fasal Bima Yojana</h3>
          <p>Comprehensive crop insurance against natural calamities, pests and diseases at very low premium rates.</p>
          <a href="https://pmfby.gov.in" target="_blank">Apply Now →</a>
        </div>
      </div>

      <div class="scheme-card">
        <div class="scheme-icon">🧪</div>
        <div>
          <h3>Soil Health Card Scheme</h3>
          <p>Free soil testing to provide farmers with a nutrient status report and fertilizer recommendations.</p>
          <a href="https://soilhealth.dac.gov.in" target="_blank">Apply Now →</a>
        </div>
      </div>

      <div class="scheme-card">
        <div class="scheme-icon">💳</div>
        <div>
          <h3>Kisan Credit Card</h3>
          <p>Flexible, revolving credit for agriculture needs at subsidized interest rates through nationalized banks.</p>
          <a href="https://www.myscheme.gov.in" target="_blank">Apply Now →</a>
        </div>
      </div>
    </div>
  </div>
</section>

<script>
const crops = {
  kharif: [
    ["🌾 Rice","High","Urea, DAP","Carbofuran","₹20,000","25 qtl","₹45,000"],
    ["🌽 Maize","Medium","NPK","Atrazine","₹12,000","30 qtl","₹35,000"],
    ["🌿 Cotton","Medium","NPK","Neem Oil","₹25,000","10 qtl","₹60,000"],
    ["🫘 Soybean","Low","DAP","Triazophos","₹10,000","12 qtl","₹28,000"],
    ["🥜 Groundnut","Low","Gypsum, DAP","Chlorpyrifos","₹15,000","15 qtl","₹40,000"],
    ["🌾 Bajra","Low","Urea","Malathion","₹8,000","10 qtl","₹20,000"],
    ["🌾 Jowar","Low","NPK","Dimethoate","₹9,000","12 qtl","₹22,000"],
  ],
  rabi: [
    ["🌾 Wheat","Medium","Urea, DAP","2,4-D","₹18,000","20 qtl","₹40,000"],
    ["🌾 Barley","Low","NPK","Glyphosate","₹12,000","18 qtl","₹30,000"],
    ["🫘 Gram","Low","DAP","Imidacloprid","₹10,000","10 qtl","₹28,000"],
    ["🌻 Mustard","Low","Urea, SSP","Dimethoate","₹11,000","8 qtl","₹26,000"],
    ["🟢 Peas","Low","DAP","Malathion","₹9,000","9 qtl","₹22,000"],
    ["🌱 Linseed","Low","NPK","Thiram","₹8,000","7 qtl","₹20,000"],
  ],
  zaid: [
    ["🍉 Watermelon","Medium","NPK","Carbendazim","₹20,000","35 qtl","₹50,000"],
    ["🍈 Muskmelon","Medium","Urea","Imidacloprid","₹18,000","30 qtl","₹45,000"],
    ["🥒 Cucumber","Medium","NPK","Neem Oil","₹15,000","25 qtl","₹38,000"],
    ["🌽 Fodder Maize","Low","Urea","Atrazine","₹10,000","40 qtl","₹25,000"],
    ["🫘 Summer Moong","Low","DAP","Triazophos","₹9,000","8 qtl","₹22,000"],
    ["🥬 Bitter Gourd","Medium","NPK","Malathion","₹16,000","20 qtl","₹42,000"],
  ]
};

const waterClass = { "High":"water-high","Medium":"water-med","Low":"water-low" };

function showSeason(season, btn) {
  document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
  btn.classList.add('active');

  const tbody = document.getElementById('cropTableBody');
  tbody.innerHTML = crops[season].map(row => `
    <tr>
      <td><strong>${row[0]}</strong></td>
      <td><span class="${waterClass[row[1]]}">${row[1]}</span></td>
      <td>${row[2]}</td>
      <td>${row[3]}</td>
      <td>${row[4]}</td>
      <td>${row[5]}</td>
      <td><span class="profit-badge">${row[6]}</span></td>
    </tr>
  `).join('');
}

showSeason('kharif', document.querySelector('.tab-btn'));
</script>

<?php include 'footer.php'; ?>