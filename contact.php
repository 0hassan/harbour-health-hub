<?php
$pageTitle       = 'Contact Us';
$pageDescription = 'Get in touch with Harbour Health Hub. Ask a question, make an enquiry or find us at 42 Wellness Way, Sydney.';
$activePage      = 'contact';
$preSubject = htmlspecialchars($_GET['subject'] ?? '', ENT_QUOTES, 'UTF-8');
require_once 'includes/header.php';
?>

<section class="page-header">
  <div class="container">
    <nav aria-label="Breadcrumb" class="breadcrumb">
      <a href="/harbour-health-hub/">Home</a> &rsaquo; Contact
    </nav>
    <h1>Contact Us</h1>
    <p>We'd love to hear from you. Send us a message or visit us at the hub.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="grid-2" style="gap:40px;align-items:start;">

      <!-- Contact form -->
      <div>
        <div class="booking-panel">
          <h3>Send Us a Message</h3>

          <div class="alert alert--success" id="contact-success" role="alert"></div>
          <div class="alert alert--error"   id="contact-error"   role="alert"></div>

          <form id="contact-form" novalidate aria-label="Contact form">

            <div class="form-group">
              <label for="contact-name">Your Name <span class="req" aria-label="required">*</span></label>
              <input type="text" class="form-control" id="contact-name" name="name" maxlength="120"
                     autocomplete="name" aria-required="true" placeholder="e.g. James Turner">
              <span class="form-error" id="name-error">Please enter your name.</span>
            </div>

            <div class="form-group">
              <label for="contact-email">Email Address <span class="req" aria-label="required">*</span></label>
              <input type="email" class="form-control" id="contact-email" name="email" maxlength="120"
                     autocomplete="email" aria-required="true" placeholder="you@example.com">
              <span class="form-error" id="cemail-error">Please enter a valid email address.</span>
            </div>

            <div class="form-group">
              <label for="contact-phone">Phone Number</label>
              <input type="tel" class="form-control" id="contact-phone" name="phone" maxlength="20"
                     autocomplete="tel" placeholder="+61 4xx xxx xxx">
              <span class="form-hint">Optional — we'll call you back if needed.</span>
            </div>

            <div class="form-group">
              <label for="contact-subject">Subject <span class="req" aria-label="required">*</span></label>
              <select class="form-control" id="contact-subject" name="subject" aria-required="true">
                <option value="">— Please select —</option>
                <option value="General Enquiry"               <?= $preSubject==='General Enquiry'?'selected':'' ?>>General Enquiry</option>
                <option value="Booking Enquiry"               <?= $preSubject==='Booking Enquiry'?'selected':'' ?>>Booking Enquiry</option>
                <option value="Standard Membership Enquiry"   <?= $preSubject==='Standard Membership Enquiry'?'selected':'' ?>>Standard Membership Enquiry</option>
                <option value="Premium Membership Enquiry"    <?= $preSubject==='Premium Membership Enquiry'?'selected':'' ?>>Premium Membership Enquiry</option>
                <option value="Custom Plan Enquiry"           <?= $preSubject==='Custom Plan Enquiry'?'selected':'' ?>>Custom Plan Enquiry</option>
                <option value="Corporate Wellbeing Enquiry"   <?= $preSubject==='Corporate Wellbeing Enquiry'?'selected':'' ?>>Corporate Wellbeing Enquiry</option>
                <option value="Feedback or Complaint">Feedback or Complaint</option>
                <option value="Other">Other</option>
              </select>
              <span class="form-error" id="subject-error">Please select a subject.</span>
            </div>

            <div class="form-group">
              <label for="contact-message">Message <span class="req" aria-label="required">*</span></label>
              <textarea class="form-control" id="contact-message" name="message" maxlength="5000"
                        rows="5" aria-required="true"
                        placeholder="Tell us how we can help…"></textarea>
              <span class="form-error" id="message-error">Please enter a message (at least 10 characters).</span>
            </div>

            <button type="submit" class="btn btn--primary btn--lg" style="width:100%;" id="contact-submit-btn">
              Send Message
            </button>
            <p style="font-size:.82rem;color:var(--mid-grey);margin-top:10px;text-align:center;">
              We aim to respond within 24 hours.
            </p>
          </form>
        </div>
      </div>

      <!-- Contact info -->
      <div>
        <div class="contact-info-card">
          <h3>Get in Touch</h3>

          <div class="contact-info-item">
            <div class="contact-info-item__icon" aria-hidden="true">📍</div>
            <div class="contact-info-item__body">
              <strong>Address</strong>
              <span>42 Wellness Way<br>Sydney NSW 2000<br>Australia</span>
            </div>
          </div>

          <div class="contact-info-item">
            <div class="contact-info-item__icon" aria-hidden="true">📞</div>
            <div class="contact-info-item__body">
              <strong>Phone</strong>
              <span><a href="tel:+61298765432" style="color:#fff;">+61 2 9876 5432</a></span>
            </div>
          </div>

          <div class="contact-info-item">
            <div class="contact-info-item__icon" aria-hidden="true">✉️</div>
            <div class="contact-info-item__body">
              <strong>Email</strong>
              <span><a href="mailto:info@harbourhealthhub.com.au" style="color:#fff;">info@harbourhealthhub.com.au</a></span>
            </div>
          </div>

          <div class="contact-info-item">
            <div class="contact-info-item__icon" aria-hidden="true">🕒</div>
            <div class="contact-info-item__body">
              <strong>Opening Hours</strong>
              <span>Mon–Fri: 7:00 am – 8:00 pm<br>Sat: 8:00 am – 5:00 pm<br>Sun: 9:00 am – 2:00 pm</span>
            </div>
          </div>
        </div>

        <!-- Direct booking CTA -->
        <div class="card mt-24" style="text-align:center;">
          <div class="card__icon" style="margin:0 auto 14px;" aria-hidden="true">📅</div>
          <h3>Ready to Book?</h3>
          <p>Skip the message queue — book your appointment directly online.</p>
          <a href="booking.php" class="btn btn--primary mt-16">Book Now</a>
        </div>
      </div>

    </div>
  </div>
</section>

<script>
// Contact form AJAX submission
(function () {
  const form   = document.getElementById('contact-form');
  const btn    = document.getElementById('contact-submit-btn');
  const success = document.getElementById('contact-success');
  const error   = document.getElementById('contact-error');

  function showAlert(el, msg) {
    el.textContent = msg;
    el.classList.add('visible');
    el.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
  }
  function hideAlerts() {
    success.classList.remove('visible');
    error.classList.remove('visible');
  }
  function fieldError(id, msg) {
    const inp = document.getElementById(id);
    const err = document.getElementById(id.replace('contact-', 'c') + '-error') ||
                document.getElementById(id.replace('contact-', '') + '-error');
    if (inp) inp.classList.add('error');
    if (err) { err.textContent = msg; err.classList.add('visible'); }
  }
  function clearErrors() {
    form.querySelectorAll('.form-control').forEach(el => el.classList.remove('error'));
    form.querySelectorAll('.form-error').forEach(el => el.classList.remove('visible'));
  }

  form.addEventListener('submit', async function (e) {
    e.preventDefault();
    hideAlerts();
    clearErrors();

    const name    = document.getElementById('contact-name').value.trim();
    const email   = document.getElementById('contact-email').value.trim();
    const subject = document.getElementById('contact-subject').value;
    const message = document.getElementById('contact-message').value.trim();
    let valid = true;

    if (!name)    { fieldError('contact-name', 'Please enter your name.'); valid = false; }
    if (!email || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
      fieldError('contact-email', 'Please enter a valid email address.'); valid = false;
    }
    if (!subject)  { fieldError('contact-subject', 'Please select a subject.'); valid = false; }
    if (message.length < 10) { fieldError('contact-message', 'Please enter a message (at least 10 characters).'); valid = false; }
    if (!valid) return;

    btn.disabled = true;
    btn.textContent = 'Sending…';

    try {
      const res = await fetch('api/contact.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
          name,
          email,
          phone:   document.getElementById('contact-phone').value.trim(),
          subject,
          message,
        }),
      });
      const data = await res.json();
      if (data.success) {
        showAlert(success, data.message);
        form.reset();
      } else {
        showAlert(error, data.error || 'Something went wrong. Please try again.');
      }
    } catch {
      showAlert(error, 'Network error. Please check your connection and try again.');
    } finally {
      btn.disabled = false;
      btn.textContent = 'Send Message';
    }
  });
})();
</script>

<?php require_once 'includes/footer.php'; ?>
