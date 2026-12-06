<?php
$pageTitle       = 'Book a Session';
$pageDescription = 'Book a health consultation, fitness class or wellness session at Harbour Health Hub. Real-time availability — instant confirmation.';
$activePage      = 'booking';
// Pre-select service from query string
$preService = htmlspecialchars($_GET['service'] ?? '', ENT_QUOTES, 'UTF-8');
require_once 'includes/header.php';
?>

<section class="page-header">
  <div class="container">
    <nav aria-label="Breadcrumb" class="breadcrumb">
      <a href="/harbour-health-hub/">Home</a> &rsaquo; Book a Session
    </nav>
    <h1>Book a Session</h1>
    <p>Choose your service, pick a date and select an available slot. Instant confirmation.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="booking-layout">

      <!-- Step 1: Service & Date -->
      <div>
        <div class="booking-panel" id="step1-panel">
          <h3>Step 1 — Choose Service &amp; Date</h3>

          <div class="form-group">
            <label for="service-select">Service <span class="req" aria-label="required">*</span></label>
            <select class="form-control" id="service-select" aria-required="true">
              <option value="">— Select a service —</option>
              <optgroup label="Clinical Services">
                <option value="General Health Consultation" <?= $preService==='General Health Consultation'?'selected':'' ?>>General Health Consultation</option>
                <option value="Physiotherapy"               <?= $preService==='Physiotherapy'              ?'selected':'' ?>>Physiotherapy</option>
                <option value="Mental Wellbeing Counselling"<?= $preService==='Mental Wellbeing Counselling'?'selected':'' ?>>Mental Wellbeing Counselling</option>
                <option value="Nutrition Advice"            <?= $preService==='Nutrition Advice'           ?'selected':'' ?>>Nutrition Advice</option>
                <option value="Health Check"                <?= $preService==='Health Check'               ?'selected':'' ?>>Health Check</option>
              </optgroup>
              <optgroup label="Fitness Classes">
                <option value="Yoga Class"         <?= $preService==='Yoga Class'         ?'selected':'' ?>>Yoga Class</option>
                <option value="Pilates Class"      <?= $preService==='Pilates Class'      ?'selected':'' ?>>Pilates Class</option>
                <option value="Low-Impact Cardio"  <?= $preService==='Low-Impact Cardio'  ?'selected':'' ?>>Low-Impact Cardio</option>
              </optgroup>
              <optgroup label="Workshops &amp; Special Sessions">
                <option value="Stress Management Workshop"  <?= $preService==='Stress Management Workshop'?'selected':'' ?>>Stress Management Workshop</option>
                <option value="Group Meditation"            <?= $preService==='Group Meditation'          ?'selected':'' ?>>Group Meditation</option>
                <option value="Corporate Wellbeing Session" <?= $preService==='Corporate Wellbeing Session'?'selected':'' ?>>Corporate Wellbeing Session</option>
              </optgroup>
            </select>
          </div>

          <div class="form-group">
            <label for="booking-date">Date <span class="req" aria-label="required">*</span></label>
            <input type="date"
                   class="form-control"
                   id="booking-date"
                   aria-required="true"
                   min="<?= date('Y-m-d') ?>"
                   max="<?= date('Y-m-d', strtotime('+60 days')) ?>">
          </div>

          <button class="btn btn--primary" id="check-slots-btn" style="width:100%;" aria-controls="slot-section">
            Check Availability
          </button>
        </div>

        <!-- Slot picker -->
        <div class="booking-panel mt-24" id="slot-section" style="display:none;" aria-live="polite" aria-label="Available time slots">
          <h3>Step 2 — Pick a Time Slot</h3>
          <p id="slot-loading" role="status">Loading available slots…</p>
          <p id="slot-none" role="status">No slots available on this date for the selected service. Please try another date.</p>
          <div id="slot-list" role="list" aria-label="Available slots"></div>
        </div>
      </div>

      <!-- Step 2: Personal details form -->
      <div>
        <div class="booking-panel" id="booking-form-panel" style="display:none;">
          <h3>Step 3 — Your Details</h3>

          <div class="alert alert--success" id="booking-success" role="alert"></div>
          <div class="alert alert--error"   id="booking-error"   role="alert"></div>

          <form id="booking-form" novalidate aria-label="Booking form">
            <input type="hidden" id="selected-slot-id" name="slot_id">

            <div class="grid-2" style="gap:16px;">
              <div class="form-group">
                <label for="first-name">First Name <span class="req" aria-label="required">*</span></label>
                <input type="text" class="form-control" id="first-name" name="first_name" maxlength="60"
                       autocomplete="given-name" aria-required="true" aria-describedby="fn-error" placeholder="e.g. Sarah">
                <span class="form-error" id="fn-error" role="alert">Please enter your first name.</span>
              </div>
              <div class="form-group">
                <label for="last-name">Last Name <span class="req" aria-label="required">*</span></label>
                <input type="text" class="form-control" id="last-name" name="last_name" maxlength="60"
                       autocomplete="family-name" aria-required="true" aria-describedby="ln-error" placeholder="e.g. Mitchell">
                <span class="form-error" id="ln-error" role="alert">Please enter your last name.</span>
              </div>
            </div>

            <div class="form-group">
              <label for="email">Email Address <span class="req" aria-label="required">*</span></label>
              <input type="email" class="form-control" id="email" name="email" maxlength="120"
                     autocomplete="email" aria-required="true" aria-describedby="email-error" placeholder="you@example.com">
              <span class="form-error" id="email-error" role="alert">Please enter a valid email address.</span>
            </div>

            <div class="form-group">
              <label for="phone">Phone Number <span class="req" aria-label="required">*</span></label>
              <input type="tel" class="form-control" id="phone" name="phone" maxlength="20"
                     autocomplete="tel" aria-required="true" aria-describedby="phone-error" placeholder="+61 4xx xxx xxx">
              <span class="form-error" id="phone-error" role="alert">Please enter your phone number.</span>
            </div>

            <div class="form-group">
              <label for="membership">Membership Type</label>
              <select class="form-control" id="membership" name="membership">
                <option value="pay-as-you-go">Pay As You Go</option>
                <option value="standard">Standard Member</option>
                <option value="premium">Premium Member</option>
              </select>
            </div>

            <div class="form-group">
              <label for="notes">Additional Notes</label>
              <textarea class="form-control" id="notes" name="notes"
                        placeholder="Any relevant health information, accessibility requirements or questions…"
                        rows="3"></textarea>
              <span class="form-hint">Optional — helps us prepare for your appointment.</span>
            </div>

            <!-- Booking summary -->
            <div id="booking-summary" style="background:var(--teal-light);border-radius:var(--radius);padding:14px 16px;margin-bottom:20px;font-size:.9rem;display:none;">
              <strong>Booking summary:</strong>
              <span id="summary-service"></span> &bull;
              <span id="summary-date"></span> &bull;
              <span id="summary-time"></span>
            </div>

            <button type="submit" class="btn btn--primary btn--lg" style="width:100%;" id="submit-btn">
              Confirm Booking
            </button>
            <p style="font-size:.82rem;color:var(--mid-grey);margin-top:10px;text-align:center;">
              We'll send a confirmation to your email address.
            </p>
          </form>
        </div>
      </div>

    </div>
  </div>
</section>

<script src="js/booking.js"></script>
<?php require_once 'includes/footer.php'; ?>
