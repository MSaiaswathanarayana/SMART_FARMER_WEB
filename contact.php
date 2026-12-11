<?php include 'header.php'; ?>

<style>
.contact-grid { display: grid; grid-template-columns: 1fr 1.5fr; gap: 50px; align-items: start; }
.contact-info-item { margin-bottom: 32px; }
.contact-info-item h4 { color: var(--gold); margin-bottom: 10px; font-size: 11px; text-transform: uppercase; letter-spacing: 0.12em; }
.contact-info-item p { color: var(--text-dim); font-size: 14px; line-height: 1.8; }
.info-icon { width: 44px; height: 44px; background: rgba(201,168,76,0.1); border: 1px solid rgba(201,168,76,0.25); border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 20px; margin-bottom: 12px; }
.error-border { border-color: #ff6b6b !important; background: rgba(255,107,107,0.05) !important; }
.error-text { color: #ff6b6b; font-size: 11px; margin-top: 5px; display: none; }

@media (max-width: 768px) {
  .contact-grid { grid-template-columns: 1fr; gap: 30px; }
}
</style>

<div class="page-hero">
  <div class="container">
    <div class="section-tag">Get In Touch</div>
    <h1 class="section-title">Contact <span>Support</span></h1>
    <p style="color:var(--text-dim); margin-top:8px; font-size:15px;">We're here to help farmers succeed.</p>
  </div>
</div>

<section class="section">
  <div class="container">
    <div class="contact-grid">
      <!-- Info -->
      <div>
        <div class="contact-info-item">
          <div class="info-icon">📍</div>
          <h4>Office Address</h4>
          <p>RKU College Campus<br>Computer Science Dept.<br>Rajkot, Gujarat — 360020</p>
        </div>
        <div class="contact-info-item">
          <div class="info-icon">✉️</div>
          <h4>Email</h4>
          <p>support@smartfarmer.in</p>
        </div>
        <div class="contact-info-item">
          <div class="info-icon">📞</div>
          <h4>Phone</h4>
          <p>+91 98765 43210<br>Mon–Sat, 9AM – 6PM IST</p>
        </div>
        <div class="contact-info-item">
          <div class="info-icon">⏱</div>
          <h4>Response Time</h4>
          <p>We typically respond within 24 hours to all enquiries.</p>
        </div>
      </div>

      <!-- Form -->
      <div class="glass-card" style="border-top: 3px solid var(--gold);">
        <h3 style="font-family:'Playfair Display',serif; margin-bottom:6px;">Send us a <span style="color:var(--green-accent);">Message</span></h3>
        <p style="font-size:13px; color:var(--text-dim); margin-bottom:24px;">Fill in the form and we'll get back to you shortly.</p>

        <form id="contactForm" onsubmit="return validateContactForm(event)">
          <div style="display:grid; grid-template-columns:1fr 1fr; gap:15px;">
            <div class="form-group">
              <label>Full Name</label>
              <input type="text" id="contactName" placeholder="Your name">
              <small class="error-text" id="nameError">Please fill this field</small>
            </div>
            <div class="form-group">
              <label>Phone Number</label>
              <input type="text" id="contactPhone" placeholder="+91 XXXXX XXXXX">
              <small class="error-text" id="phoneError">Please fill this field</small>
            </div>
          </div>
          <div class="form-group">
            <label>Email Address</label>
            <input type="email" id="contactEmail" placeholder="you@email.com">
            <small class="error-text" id="emailError">Please fill this field</small>
          </div>
          <div class="form-group">
            <label>Subject</label>
            <select id="contactSubject">
              <option value="">Select Subject</option>
              <option>Crop Advisory Query</option>
              <option>Technical Support</option>
              <option>Account Issue</option>
              <option>Government Scheme Help</option>
              <option>General Enquiry</option>
            </select>
          </div>
          <div class="form-group">
            <label>Message</label>
            <textarea rows="5" id="contactMessage" placeholder="How can we help you?"></textarea>
            <small class="error-text" id="messageError">Please fill this field</small>
          </div>
          <button type="submit" class="btn btn-green" style="width:100%; justify-content:center;">
            Send Message →
          </button>
        </form>
        <div id="successMsg" style="display:none; margin-top:20px; padding:16px; background:rgba(76,175,112,0.12); border:1px solid rgba(76,175,112,0.35); border-radius:10px; color:var(--green-accent); text-align:center;">
          ✅ Message sent successfully! We'll respond within 24 hours.
        </div>
      </div>
    </div>
  </div>
</section>

<script>
function validateContactForm(event) {
  event.preventDefault();
  const fields = [
    { el: document.getElementById('contactName'),    err: document.getElementById('nameError') },
    { el: document.getElementById('contactPhone'),   err: document.getElementById('phoneError') },
    { el: document.getElementById('contactMessage'), err: document.getElementById('messageError') },
  ];
  let valid = true;
  fields.forEach(({el, err}) => {
    if(!el.value.trim()) {
      el.classList.add('error-border');
      err.style.display = 'block';
      valid = false;
    } else {
      el.classList.remove('error-border');
      err.style.display = 'none';
    }
  });
  if(valid) {
    document.getElementById('contactForm').style.display = 'none';
    document.getElementById('successMsg').style.display = 'block';
  }
  return false;
}
document.querySelectorAll('input, textarea').forEach(el => {
  el.addEventListener('input', function() {
    this.classList.remove('error-border');
    if(this.nextElementSibling?.classList.contains('error-text'))
      this.nextElementSibling.style.display = 'none';
  });
});
</script>

<?php include 'footer.php'; ?>
