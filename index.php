<?php
$pageTitle       = 'Home';
$pageDescription = 'Harbour Health Hub — Affordable community wellness services in Sydney. Book physiotherapy, counselling, fitness classes and more.';
$activePage      = 'home';
require_once 'includes/header.php';
?>

<!-- Hero Section -->
<section class="hero" aria-label="Welcome to Harbour Health Hub">
  <div class="container">
    <div class="hero__inner">
      <div class="hero__content">
        <div class="hero__tag" aria-label="Sydney community wellness centre">
          <span aria-hidden="true">🌿</span> Sydney Community Wellness
        </div>
        <h1>Your Health. Your Community. Your Hub.</h1>
        <p class="hero__sub">
          Affordable wellness services for office workers, families and older adults in Sydney.
          Book online in seconds — no phone calls, no double bookings.
        </p>
        <div class="hero__actions">
          <a href="booking.php" class="btn btn--white btn--lg">Book a Session</a>
          <a href="services.php" class="btn btn--outline btn--lg" style="border-color:rgba(255,255,255,.6);color:#fff;">View Services</a>
        </div>
      </div>
      <div class="hero__visual" aria-hidden="true">
        <div class="hero__stat-card">
          <strong>500+</strong>
          <span>Members &amp; growing</span>
        </div>
        <div class="hero__stat-card">
          <strong>10+</strong>
          <span>Services available</span>
        </div>
        <div class="hero__stat-card">
          <strong>WCAG AA</strong>
          <span>Fully accessible site</span>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Services Overview -->
<section class="section" id="services" aria-labelledby="services-heading">
  <div class="container">
    <div class="section__header">
      <h2 id="services-heading">What We Offer</h2>
      <p>From one-on-one consultations to group fitness classes, we have something for everyone.</p>
    </div>
    <div class="grid-3">
      <div class="card">
        <div class="card__icon" aria-hidden="true">🩺</div>
        <h3>Health Consultations</h3>
        <p>General health checks, physiotherapy and nutrition advice from qualified practitioners.</p>
        <a href="services.php#consultations" class="mt-16" style="display:inline-block;font-weight:600;color:var(--teal);">Learn more →</a>
      </div>
      <div class="card">
        <div class="card__icon" aria-hidden="true">🧠</div>
        <h3>Mental Wellbeing</h3>
        <p>Counselling, stress management workshops and guided meditation sessions.</p>
        <a href="services.php#mental" class="mt-16" style="display:inline-block;font-weight:600;color:var(--teal);">Learn more →</a>
      </div>
      <div class="card">
        <div class="card__icon" aria-hidden="true">🧘</div>
        <h3>Fitness Classes</h3>
        <p>Yoga, pilates and low-impact cardio classes for all fitness levels.</p>
        <a href="services.php#fitness" class="mt-16" style="display:inline-block;font-weight:600;color:var(--teal);">Learn more →</a>
      </div>
      <div class="card">
        <div class="card__icon" aria-hidden="true">❤️</div>
        <h3>Health Checks</h3>
        <p>Blood pressure, BMI and basic health screenings with no waiting list.</p>
        <a href="services.php#checks" class="mt-16" style="display:inline-block;font-weight:600;color:var(--teal);">Learn more →</a>
      </div>
      <div class="card">
        <div class="card__icon" aria-hidden="true">🏢</div>
        <h3>Corporate Wellbeing</h3>
        <p>Tailored programmes for businesses wanting to invest in their team's health.</p>
        <a href="services.php#corporate" class="mt-16" style="display:inline-block;font-weight:600;color:var(--teal);">Learn more →</a>
      </div>
      <div class="card">
        <div class="card__icon" aria-hidden="true">📚</div>
        <h3>Online Resources</h3>
        <p>Self-help guides, videos and online resources available to all members.</p>
        <a href="services.php#resources" class="mt-16" style="display:inline-block;font-weight:600;color:var(--teal);">Learn more →</a>
      </div>
    </div>
  </div>
</section>

<!-- Membership Snapshot -->
<section class="section section--grey" aria-labelledby="membership-heading">
  <div class="container">
    <div class="section__header">
      <h2 id="membership-heading">Membership Options</h2>
      <p>Choose the plan that suits your lifestyle. Upgrade or change any time.</p>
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
          <li>Limited group session access</li>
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
          <li>Up to 6 fitness classes/month</li>
          <li>Standard booking for consultations</li>
          <li>Access to online resources</li>
        </ul>
        <a href="booking.php" class="btn btn--primary" style="width:100%;">Get Started</a>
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
          <li>Discount on workshops</li>
        </ul>
        <a href="booking.php" class="btn btn--navy" style="width:100%;">Go Premium</a>
      </div>
    </div>
  </div>
</section>

<!-- Testimonials -->
<section class="section" aria-labelledby="testimonials-heading">
  <div class="container">
    <div class="section__header">
      <h2 id="testimonials-heading">What Our Members Say</h2>
    </div>
    <div class="grid-3">
      <div class="testimonial">
        <p class="testimonial__quote">The online booking is so easy. I used to have to call and sometimes wait on hold — now I book my physio in under a minute.</p>
        <div class="testimonial__author">Sarah M.</div>
        <div class="testimonial__role">Office Worker, Sydney CBD</div>
      </div>
      <div class="testimonial">
        <p class="testimonial__quote">My whole family uses the hub now. The yoga classes are brilliant and the staff are incredibly welcoming to older adults.</p>
        <div class="testimonial__author">James &amp; Carol T.</div>
        <div class="testimonial__role">Premium Members</div>
      </div>
      <div class="testimonial">
        <p class="testimonial__quote">The mental wellbeing counselling has been life-changing. I really appreciate having access to it affordably in my community.</p>
        <div class="testimonial__author">Priya L.</div>
        <div class="testimonial__role">Standard Member</div>
      </div>
    </div>
  </div>
</section>

<!-- CTA Strip -->
<section class="cta-strip" aria-labelledby="cta-heading">
  <div class="container">
    <h2 id="cta-heading">Ready to Start Your Wellness Journey?</h2>
    <p>Join hundreds of Sydney locals already improving their health at Harbour Health Hub.</p>
    <div class="cta-strip__actions">
      <a href="booking.php" class="btn btn--white btn--lg">Book a Session</a>
      <a href="contact.php" class="btn btn--outline btn--lg" style="border-color:rgba(255,255,255,.6);color:#fff;">Get in Touch</a>
    </div>
  </div>
</section>

<?php require_once 'includes/footer.php'; ?>
