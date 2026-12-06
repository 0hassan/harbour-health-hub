<?php
$pageTitle       = 'Services & Membership';
$pageDescription = 'Explore all services at Harbour Health Hub — physiotherapy, counselling, fitness classes, health checks and more. View membership options.';
$activePage      = 'services';
require_once 'includes/header.php';
?>

<section class="page-header">
  <div class="container">
    <nav aria-label="Breadcrumb" class="breadcrumb">
      <a href="/harbour-health-hub/">Home</a> &rsaquo; Services
    </nav>
    <h1>Services &amp; Membership</h1>
    <p>Everything we offer to support your physical and mental wellbeing.</p>
  </div>
</section>

<!-- Clinical Services -->
<section class="section" id="consultations" aria-labelledby="clinical-heading">
  <div class="container">
    <div class="section__header">
      <h2 id="clinical-heading">Clinical &amp; Health Services</h2>
      <p>One-on-one appointments with qualified practitioners. All bookable online.</p>
    </div>
    <div class="grid-2">
      <div class="service-item">
        <div class="service-item__icon" aria-hidden="true">🩺</div>
        <div class="service-item__body">
          <h3>General Health Consultation</h3>
          <p>A comprehensive review of your overall health with one of our qualified practitioners. Ideal for annual check-ups or when you have concerns.</p>
        </div>
      </div>
      <div class="service-item" id="physiotherapy">
        <div class="service-item__icon" aria-hidden="true">💪</div>
        <div class="service-item__body">
          <h3>Physiotherapy</h3>
          <p>Assessment and treatment of musculoskeletal conditions, sports injuries and rehabilitation programmes tailored to your needs.</p>
        </div>
      </div>
      <div class="service-item" id="mental">
        <div class="service-item__icon" aria-hidden="true">🧠</div>
        <div class="service-item__body">
          <h3>Mental Wellbeing Counselling</h3>
          <p>Confidential, supportive counselling sessions to help with anxiety, stress, low mood or life transitions. Available in-person and online.</p>
        </div>
      </div>
      <div class="service-item">
        <div class="service-item__icon" aria-hidden="true">🥗</div>
        <div class="service-item__body">
          <h3>Nutrition Advice</h3>
          <p>Personalised nutritional guidance from an accredited dietitian. Covers weight management, sports nutrition, gut health and more.</p>
        </div>
      </div>
      <div class="service-item" id="checks">
        <div class="service-item__icon" aria-hidden="true">❤️</div>
        <div class="service-item__body">
          <h3>Health Checks</h3>
          <p>Quick health screenings including blood pressure, BMI, basic blood tests and cardiovascular risk assessments. Walk-ins welcome.</p>
        </div>
      </div>
    </div>
    <div class="text-centre mt-40">
      <a href="booking.php" class="btn btn--primary btn--lg">Book a Clinical Appointment</a>
    </div>
  </div>
</section>

<!-- Fitness Classes -->
<section class="section section--grey" id="fitness" aria-labelledby="fitness-heading">
  <div class="container">
    <div class="section__header">
      <h2 id="fitness-heading">Fitness Classes</h2>
      <p>Group classes for all ages and fitness levels. Standard and Premium members can pre-book their spots.</p>
    </div>
    <div class="grid-3">
      <div class="card">
        <div class="card__icon" aria-hidden="true">🧘</div>
        <h3>Yoga</h3>
        <p>Gentle to intermediate yoga sessions focusing on flexibility, strength and mindfulness. All equipment provided.</p>
      </div>
      <div class="card">
        <div class="card__icon" aria-hidden="true">🤸</div>
        <h3>Pilates</h3>
        <p>Core-focused pilates classes suitable for rehabilitation, posture improvement and general strength building.</p>
      </div>
      <div class="card">
        <div class="card__icon" aria-hidden="true">🚶</div>
        <h3>Low-Impact Cardio</h3>
        <p>Heart-healthy cardio workouts designed to be gentle on joints — ideal for older adults or those returning after injury.</p>
      </div>
    </div>
    <div class="text-centre mt-40">
      <a href="booking.php?service=Yoga+Class" class="btn btn--primary">Book a Class</a>
    </div>
  </div>
</section>

<!-- Workshops & Special -->
<section class="section" id="workshops" aria-labelledby="workshops-heading">
  <div class="container">
    <div class="section__header">
      <h2 id="workshops-heading">Workshops &amp; Special Sessions</h2>
    </div>
    <div class="grid-2">
      <div class="service-item">
        <div class="service-item__icon" aria-hidden="true">😮‍💨</div>
        <div class="service-item__body">
          <h3>Stress Management Workshops</h3>
          <p>Half-day group workshops teaching practical techniques for managing stress in daily life — from breathing to time management strategies.</p>
        </div>
      </div>
      <div class="service-item">
        <div class="service-item__icon" aria-hidden="true">🧘‍♂️</div>
        <div class="service-item__body">
          <h3>Group Meditation Sessions</h3>
          <p>Guided mindfulness and meditation sessions in a calm, welcoming environment. No experience needed.</p>
        </div>
      </div>
      <div class="service-item" id="corporate">
        <div class="service-item__icon" aria-hidden="true">🏢</div>
        <div class="service-item__body">
          <h3>Corporate Wellbeing Sessions</h3>
          <p>On-site or hub-based wellbeing programmes for businesses. We work with HR teams to create bespoke plans for teams of any size.</p>
        </div>
      </div>
      <div class="service-item" id="resources">
        <div class="service-item__icon" aria-hidden="true">📚</div>
        <div class="service-item__body">
          <h3>Online Resources &amp; Self-Help Guides</h3>
          <p>A library of digital wellness resources available 24/7 to Standard and Premium members.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Membership Full -->
<section class="section section--grey" id="membership" aria-labelledby="membership-full-heading">
  <div class="container">
    <div class="section__header">
      <h2 id="membership-full-heading">Membership Plans</h2>
      <p>Flexible options to suit every lifestyle and budget. Cancel or upgrade any time.</p>
    </div>
    <div class="membership-cards">
      <div class="membership-card">
        <h3>Pay As You Go</h3>
        <div class="membership-card__price">
          <strong>From $45</strong>
          <span>/ session</span>
        </div>
        <ul class="membership-card__features">
          <li>Book individual sessions</li>
          <li>No long-term commitment</li>
          <li>Limited access to group sessions</li>
          <li>Pay per session at current rate</li>
        </ul>
        <a href="booking.php" class="btn btn--outline" style="width:100%;">Book a Session</a>
      </div>
      <div class="membership-card membership-card--featured">
        <div class="membership-badge">Most Popular</div>
        <h3>Standard Membership</h3>
        <div class="membership-card__price">
          <strong>$89</strong>
          <span>/ month</span>
        </div>
        <ul class="membership-card__features">
          <li>Up to 6 fitness classes per month</li>
          <li>Standard booking for consultations</li>
          <li>Access to online resources</li>
          <li>Member newsletter &amp; updates</li>
        </ul>
        <a href="contact.php?subject=Standard+Membership+Enquiry" class="btn btn--primary" style="width:100%;">Join Standard</a>
      </div>
      <div class="membership-card">
        <h3>Premium Membership</h3>
        <div class="membership-card__price">
          <strong>$149</strong>
          <span>/ month</span>
        </div>
        <ul class="membership-card__features">
          <li>Unlimited fitness classes</li>
          <li>Priority booking for consultations</li>
          <li>Monthly wellbeing check</li>
          <li>Discount on all workshops</li>
          <li>Access to online resources</li>
        </ul>
        <a href="contact.php?subject=Premium+Membership+Enquiry" class="btn btn--navy" style="width:100%;">Join Premium</a>
      </div>
    </div>

    <!-- Custom Plans -->
    <div class="card mt-40" style="max-width:700px;margin-left:auto;margin-right:auto;text-align:center;">
      <div class="card__icon" aria-hidden="true" style="margin:0 auto 16px;">🤝</div>
      <h3>Custom Plans</h3>
      <p>Available for companies, schools and people with additional support needs. <a href="contact.php">Contact us</a> to arrange a custom plan tailored to your requirements.</p>
    </div>
  </div>
</section>

<section class="cta-strip" aria-labelledby="services-cta">
  <div class="container">
    <h2 id="services-cta">Not Sure Which Service Is Right for You?</h2>
    <p>Get in touch and one of our team will help you find the best fit.</p>
    <div class="cta-strip__actions">
      <a href="booking.php" class="btn btn--white btn--lg">Book Now</a>
      <a href="contact.php" class="btn btn--outline btn--lg" style="border-color:rgba(255,255,255,.6);color:#fff;">Ask Us a Question</a>
    </div>
  </div>
</section>

<?php require_once 'includes/footer.php'; ?>
