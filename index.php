<?php 
include 'header.php'; 
?>

<style>
    .highlight-box { border: 2px solid var(--gold); padding: 20px; border-radius: 12px; background: rgba(201,168,76,0.1); margin-top: 20px; }
    .stat-val { font-size: 24px; font-weight: 900; color: var(--gold); display: block; }
    .subsidy-link { display: block; background: #1a5c32; color: white; padding: 10px; margin: 10px 0; border-radius: 8px; text-decoration: none; border-left: 5px solid var(--gold); transition: 0.3s; }
    .subsidy-link:hover { background: #2d8a4e; transform: translateX(10px); }
    .big-price { font-size: 22px; color: #4caf70; font-weight: bold; }

    /* Red highlight for empty fields */
    .error-border {
        border: 2px solid #ff6b6b !important;
        background: rgba(255, 107, 107, 0.05) !important;
    }
    .error-msg {
        color: #ff6b6b;
        font-size: 11px;
        display: none;
        margin-top: 4px;
    }

/* RESPONSIVE */
@media (max-width: 768px) {
  .section .container > div { grid-template-columns: 1fr !important; }
  .section .container > div > div[style*="grid-template-columns: 1fr 1fr"] { grid-template-columns: 1fr !important; }
}

</style>

<div class="page-hero">
    <div class="container">
        <div class="section-tag">Smart Agriculture AI</div>
        <h1 class="section-title">Smart <span>Crop Advisor</span></h1>
        <p style="color: var(--text-dim); margin-top: 10px;">Tailored crop planning based on your soil, water, and previous yield history.</p>
    </div>
</div>

<section class="section">
    <div class="container">
        <?php if(!$isLoggedIn): ?>
            <div class="glass-card" style="border-color: var(--gold); margin-bottom: 30px; text-align: center;">
                <p style="color: var(--gold); font-weight: 600;">⚠️ Notice: Please login to access the full Advisor & Planning tools.</p>
                <div style="margin-top: 15px;">
                    <a href="login.php" class="btn btn-green">Login to Access</a>
                </div>
            </div>
        <?php endif; ?>

        <div style="display: grid; grid-template-columns: 1.2fr 0.8fr; --advisor-grid: 1.2fr 0.8fr; gap: 30px; align-items: start;">
            
            <div class="glass-card">
                <h3 style="margin-bottom: 20px; font-family: 'Playfair Display';">Farm <span>Intelligence Input</span></h3>
                <form id="advisorForm">
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                        <div class="form-group">
                            <label>Soil Type</label>
                            <select id="soil">
                                <option value="">Select Soil</option>
                                <option value="Black">Black (High Moisture)</option>
                                <option value="Alluvial">Alluvial (Fertile)</option>
                                <option value="Red">Red (Iron Rich)</option>
                                <option value="Laterite">Laterite</option>
                            </select>
                            <small class="error-msg">Please select soil type</small>
                        </div>
                        <div class="form-group">
                            <label>Current Season</label>
                            <select id="season">
                                <option value="">Select Season</option>
                                <option value="Kharif">Kharif (June - Oct)</option>
                                <option value="Rabi">Rabi (Nov - March)</option>
                                <option value="Zaid">Zaid (March - June)</option>
                            </select>
                            <small class="error-msg">Please select season</small>
                        </div>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                        <div class="form-group">
                            <label>Water Availability</label>
                            <select id="water">
                                <option value="">Select Level</option>
                                <option value="High">High (Full Irrigation)</option>
                                <option value="Medium">Medium (Borewell/Tank)</option>
                                <option value="Low">Low (Rain-fed)</option>
                            </select>
                            <small class="error-msg">Please select water level</small>
                        </div>
                        <div class="form-group">
                            <label>Land Size (Acres)</label>
                            <input type="number" id="landSize" placeholder="Total Acres">
                            <small class="error-msg">Enter land size</small>
                        </div>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                        <div class="form-group">
                            <label>Previous Crop</label>
                            <input type="text" id="prevCrop" placeholder="e.g. Paddy">
                            <small class="error-msg">Enter previous crop</small>
                        </div>
                        <div class="form-group">
                            <label>Prev. Yield (Quintals/Acre)</label>
                            <input type="number" id="prevYield" placeholder="e.g. 25">
                            <small class="error-msg">Enter previous yield</small>
                        </div>
                    </div>

                    <button type="button" onclick="generateAdvice()" class="btn btn-gold" style="width:100%; justify-content:center;">Suggest Profitable Crop ✨</button>
                </form>
            </div>

            <div class="glass-card" style="background: rgba(201,168,76,0.05);">
                <h3 style="margin-bottom: 15px; font-family: 'Playfair Display';">Quick <span>Calculator</span></h3>
                <p style="font-size: 13px; color: var(--text-dim); margin-bottom: 20px;">Estimate costs for your own choice of crop.</p>
                <div class="form-group">
                    <label>Crop Choice</label>
                    <input type="text" id="calcCrop" placeholder="e.g. Maize">
                </div>
                <div class="form-group">
                    <label>Target Yield (Quintals)</label>
                    <input type="number" id="calcYield" placeholder="Enter amount">
                </div>
                <button class="btn btn-ghost" style="width:100%; font-size: 13px;" onclick="calculateManual()">Calculate Estimate</button>
                
                <div id="manualResult" style="display:none; margin-top:15px; padding:10px; background:#000; border-radius:8px;">
                    <p id="calcText" style="font-size:13px;"></p>
                </div>
            </div>
        </div>

        <div id="resultArea" style="display: none; margin-top: 40px;">
            <div class="glass-card" style="border-left: 5px solid var(--green-accent);">
                <div style="margin-bottom: 25px;">
                    <span class="badge-gold">AI Recommended Strategy</span>
                    <h2 id="recTitle" style="font-family: 'Playfair Display'; color: var(--gold); font-size: 32px; margin: 10px 0;"></h2>
                </div>

                <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px; margin-bottom: 25px;">
                    <div class="highlight-box">
                        <label>BUDGET PER ACRE</label>
                        <span id="resBudgetAcre" class="stat-val" style="color: #ff6b6b;"></span>
                    </div>
                    <div class="highlight-box">
                        <label>ESTIMATED PROFIT PER ACRE</label>
                        <span id="resProfitAcre" class="stat-val" style="color: #4caf70;"></span>
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 15px; margin-bottom: 25px;">
                    <div class="glass-card" style="padding: 15px; background: rgba(255,255,255,0.03);">
                        <label>💧 Water Need</label>
                        <p id="resWater" style="color: #5ba3f5; font-weight: 600;"></p>
                    </div>
                    <div class="glass-card" style="padding: 15px; background: rgba(255,255,255,0.03);">
                        <label>🧪 Pesticides (KGs)</label>
                        <p id="resPest" style="color: var(--cream); font-size: 14px;"></p>
                    </div>
                    <div class="glass-card" style="padding: 15px; background: rgba(255,255,255,0.03);">
                        <label>🌱 Seeds (KGs/Acre)</label>
                        <p id="resSeeds" style="color: var(--gold); font-weight: 600;"></p>
                    </div>
                </div>

                <div style="background: var(--green-deep); padding: 25px; border-radius: 12px; margin-top: 20px; border: 1px solid var(--gold);">
                    <h4 style="color: var(--gold); margin-bottom: 15px;">Motham Land ki Estimate (Total Land Summary)</h4>
                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <div>
                            <small style="color: var(--text-dim);">Total Budget (For all acres)</small>
                            <p id="totalBudget" class="big-price" style="color:white;"></p>
                        </div>
                        <div style="text-align: right;">
                            <small style="color: var(--text-dim);">Total Expected Profit</small>
                            <p id="totalProfit" class="big-price" style="color:var(--gold);"></p>
                        </div>
                    </div>
                </div>
                
                <p id="recDesc" style="margin-top: 25px; font-size: 15px; color: var(--text-dim); line-height: 1.8; background: rgba(0,0,0,0.2); padding: 15px; border-radius: 8px;"></p>

                <div style="margin-top: 40px; border-top: 1px solid #444; padding-top: 20px;">
                    <h3 style="color: var(--gold); font-family: 'Playfair Display';">🎁 Seed & Pesticides by Govt (With Subsidy)</h3>
                    <p style="font-size: 13px; color: var(--text-dim); margin-bottom: 15px;">Click below to get seeds and pesticides at lowest prices from Government portals:</p>
                    
                    <a href="https://seednet.gov.in/" target="_blank" class="subsidy-link">
                        <strong>1. Central Seed Net Portal (Central Govt)</strong><br>
                        <small>All India quality seeds with up to 50% subsidy for registered farmers.</small>
                    </a>
                    
                    <a href="http://www.apagrisnet.gov.in/" target="_blank" class="subsidy-link">
                        <strong>2. AP AGRISNET - Seed Distribution (AP State)</strong><br>
                        <small>Andhra Pradesh state subsidy portal for local crop varieties and fertilizers.</small>
                    </a>

                    <a href="https://pmfby.gov.in/" target="_blank" class="subsidy-link">
                        <strong>3. PM Fasal Bima & Inputs (National Portal)</strong><br>
                        <small>Access to subsidized pesticides and crop protection schemes.</small>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
// Real-time error removal
document.querySelectorAll('input, select').forEach(el => {
    el.addEventListener('input', function() {
        this.classList.remove('error-border');
        if(this.nextElementSibling && this.nextElementSibling.classList.contains('error-msg')) {
            this.nextElementSibling.style.display = 'none';
        }
    });
});

function calculateManual() {
    const crop = document.getElementById('calcCrop').value;
    const yield = document.getElementById('calcYield').value;
    if(!crop || !yield) { alert("Please enter details!"); return; }
    
    const estCost = yield * 1200;
    const estProfit = yield * 2500 - estCost;
    
    document.getElementById('manualResult').style.display = 'block';
    document.getElementById('calcText').innerHTML = `<strong>${crop} Estimate:</strong><br>Approx Cost: ₹${estCost}<br>Approx Profit: ₹${estProfit}`;
}

function generateAdvice() {
    const fields = ['soil', 'season', 'water', 'prevCrop', 'landSize', 'prevYield'];
    let isValid = true;

    // Strict Validation Logic
    fields.forEach(id => { 
        const el = document.getElementById(id);
        if(el.value.trim() === "") {
            el.classList.add('error-border');
            if(el.nextElementSibling) el.nextElementSibling.style.display = 'block';
            isValid = false;
        } else {
            el.classList.remove('error-border');
            if(el.nextElementSibling) el.nextElementSibling.style.display = 'none';
        }
    });

    if(!isValid) { 
        alert("Please fill the details highlighted in red!"); 
        return; 
    }

    const isLoggedIn = <?php echo $isLoggedIn ? 'true' : 'false'; ?>;
    if(!isLoggedIn) { window.location.href = "login.php"; return; }

    const soil = document.getElementById('soil').value;
    const water = document.getElementById('water').value;
    const land = parseFloat(document.getElementById('landSize').value);
    const pYield = parseFloat(document.getElementById('prevYield').value);

    document.getElementById('resultArea').style.display = 'block';
    
    let data = {};

    if(soil === "Black" && water === "High") {
        data = {
            title: "🌿 Sugarcane (Premium Cash Crop)",
            water: "High (Irrigated)",
            pest: "5-7 KGs (Borer Control)",
            seeds: "300 KGs (Setts) / Acre",
            budget: 45000,
            profit: 110000,
            desc: "Based on your high water availability and Black soil, Sugarcane is most profitable. Since your previous yield was " + pYield + " quintals, the soil needs Potassium support."
        };
    } else if(soil === "Alluvial" || water === "High") {
        data = {
            title: "🌾 Basmati Rice (Export Quality)",
            water: "High",
            pest: "4 KGs (Bio-Pesticides)",
            seeds: "10 KGs / Acre",
            budget: 22000,
            profit: 65000,
            desc: "Alluvial soil is highly fertile. Rice will thrive here. We recommend using Guntur-style pest management for better yield."
        };
    } else if(water === "Medium") {
        data = {
            title: "🌽 Hybrid Maize (High Yield)",
            water: "Medium",
            pest: "3 KGs",
            seeds: "8 KGs / Acre",
            budget: 15000,
            profit: 40000,
            desc: "Maize is a safe and profitable bet for medium water levels. It will restore nitrogen lost during your previous " + document.getElementById('prevCrop').value + " cycle."
        };
    } else {
        data = {
            title: "🫘 Organic Groundnut / Pulses",
            water: "Low",
            pest: "2 KGs (Neem Based)",
            seeds: "40 KGs / Acre",
            budget: 12000,
            profit: 35000,
            desc: "Low water requirements make Groundnut the best choice. It is high in profit and low in risk."
        };
    }

    document.getElementById('recTitle').innerText = data.title;
    document.getElementById('resWater').innerText = data.water;
    document.getElementById('resPest').innerText = data.pest;
    document.getElementById('resSeeds').innerText = data.seeds;
    
    document.getElementById('resBudgetAcre').innerText = "₹" + data.budget.toLocaleString();
    document.getElementById('resProfitAcre').innerText = "₹" + data.profit.toLocaleString();
    
    document.getElementById('totalBudget').innerText = "₹" + (data.budget * land).toLocaleString();
    document.getElementById('totalProfit').innerText = "₹" + (data.profit * land).toLocaleString();
    
    document.getElementById('recDesc').innerText = data.desc;

    window.scrollTo({ top: document.getElementById('resultArea').offsetTop - 50, behavior: 'smooth' });
}
</script>


<style>
@media (max-width: 800px) {
  div[style*="grid-template-columns: 1.2fr 0.8fr"] { 
    display: block !important; 
  }
  div[style*="grid-template-columns: repeat(2, 1fr)"] { 
    display: grid !important;
    grid-template-columns: 1fr !important; 
  }
  div[style*="grid-template-columns: repeat(3, 1fr)"] { 
    display: grid !important;
    grid-template-columns: 1fr 1fr !important; 
  }
}
@media (max-width: 480px) {
  div[style*="grid-template-columns: repeat(3, 1fr)"] { 
    display: grid !important;
    grid-template-columns: 1fr !important; 
  }
}
</style>
<?php include 'footer.php'; ?>