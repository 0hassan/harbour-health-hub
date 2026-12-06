<?php
$pageTitle       = 'About Us';
$pageDescription = 'Learn about Harbour Health Hub — our mission, our team and our commitment to community wellness in Sydney.';
$activePage      = 'about';
require_once 'includes/header.php';
?>

<section class="page-header">
  <div class="container">
    <nav aria-label="Breadcrumb" class="breadcrumb">
      <a href="/harbour-health-hub/">Home</a> &rsaquo; About
    </nav>
    <h1>About Harbour Health Hub</h1>
    <p>Community wellness at the heart of Sydney since 2022.</p>
  </div>
</section>

<!-- Mission -->
<section class="section" aria-labelledby="mission-heading">
  <div class="container">
    <div class="grid-2" style="gap:56px;align-items:center;">
      <div>
        <h2 id="mission-heading">Our Mission</h2>
        <p>Harbour Health Hub was founded with a simple belief: that quality health and wellbeing services should be accessible to everyone in our community — regardless of age, background or budget.</p>
        <p>We recognised that many people in Sydney were struggling to access timely, affordable healthcare. Phone-based booking systems were causing missed appointments and double bookings. Social media messages went unanswered. We set out to fix that.</p>
        <p>Today, we serve office workers, families and older adults from across Sydney, offering a range of clinical, fitness and mental wellbeing services — all bookable online in seconds.</p>
        <a href="booking.php" class="btn btn--primary mt-16">Book Your First Session</a>
      </div>
      <div>
        <div class="grid-2" style="gap:16px;">
          <div class="card" style="text-align:center;">
            <div style="font-size:2.5rem;margin-bottom:8px;" aria-hidden="true">500+</div>
            <div style="font-weight:600;color:var(--navy);">Active Members</div>
          </div>
          <div class="card" style="text-align:center;">
            <div style="font-size:2.5rem;margin-bottom:8px;" aria-hidden="true">10+</div>
            <div style="font-weight:600;color:var(--navy);">Services</div>
          </div>
          <div class="card" style="text-align:center;">
            <div style="font-size:2.5rem;margin-bottom:8px;" aria-hidden="true">3</div>
            <div style="font-weight:600;color:var(--navy);">Years in Community</div>
          </div>
          <div class="card" style="text-align:center;">
            <div style="font-size:2.5rem;margin-bottom:8px;" aria-hidden="true">98%</div>
            <div style="font-weight:600;color:var(--navy);">Client Satisfaction</div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Values -->
<section class="section section--grey" aria-labelledby="values-heading">
  <div class="container">
    <div class="section__header">
      <h2 id="values-heading">Our Values</h2>
    </div>
    <div class="grid-3">
      <div class="card">
        <div class="card__icon" aria-hidden="true">🌍</div>
        <h3>Accessibility</h3>
        <p>We believe good health shouldn't depend on your postcode or your income. Our pricing is designed to be fair and our website is built to WCAG 2.1 AA accessibility standards.</p>
      </div>
      <div class="card">
        <div class="card__icon" aria-hidden="true">🤝</div>
        <h3>Community</h3>
        <p>We exist for our community. Every decision we make — from our pricing to our online booking system — is driven by what's best for the people we serve.</p>
      </div>
      <div class="card">
        <div class="card__icon" aria-hidden="true">⭐</div>
        <h3>Quality</h3>
        <p>All our practitioners are fully qualified and registered with their relevant professional bodies. We continuously review our services to ensure the highest standards.</p>
      </div>
    </div>
  </div>
</section>

<!-- Team -->
<section class="section" aria-labelledby="team-heading">
  <div class="container">
    <div class="section__header">
      <h2 id="team-heading">Meet the Team</h2>
      <p>Qualified, caring professionals dedicated to your wellbeing.</p>
    </div>
    <div class="about-team-grid">
      <div class="team-card">
        <div class="team-card__avatar" aria-hidden="true">DR</div>
        <h3>Dr. Rachel Chen</h3>
        <span>General Practitioner</span>
        <p style="font-size:.88rem;color:var(--mid-grey);margin-top:8px;">MBBS, FRACGP — 12 years of community health experience.</p>
      </div>
      <div class="team-card">
        <div class="team-card__avatar" aria-hidden="true">MP</div>
        <h3>Mark Patterson</h3>
        <span>Senior Physiotherapist</span>
        <p style="font-size:.88rem;color:var(--mid-grey);margin-top:8px;">BPhty, APAM — specialist in sports and musculoskeletal rehabilitation.</p>
      </div>
      <div class="team-card">
        <div class="team-card__avatar" aria-hidden="true">SJ</div>
        <h3>Sophia Johnson</h3>
        <span>Counsellor &amp; Therapist</span>
        <p style="font-size:.88rem;color:var(--mid-grey);margin-top:8px;">MACA — CBT and mindfulness-based therapy specialist.</p>
      </div>
      <div class="team-card">
        <div class="team-card__avatar" aria-hidden="true">KL</div>
        <h3>Karen Lim</h3>
        <span>Accredited Dietitian</span>
        <p style="font-size:.88rem;color:var(--mid-grey);margin-top:8px;">APD — nutrition advice for all life stages and health conditions.</p>
      </div>
      <div class="team-card">
        <div class="team-card__avatar" aria-hidden="true">TN</div>
        <h3>Tom Nguyen</h3>
        <span>Yoga &amp; Pilates Instructor</span>
        <p style="font-size:.88rem;color:var(--mid-grey);margin-top:8px;">Yoga Alliance 500hr — specialises in therapeutic and restorative yoga.</p>
      </div>
      <div class="team-card">
        <div class="team-card__avatar" aria-hidden="true">AW</div>
        <h3>Amy Walsh</h3>
        <span>Hub Manager</span>
        <p style="font-size:.88rem;color:var(--mid-grey);margin-top:8px;">Oversees operations and ensures the best possible experience for every member.</p>
      </div>
    </div>
  </div>
</section>

<!-- Accessibility commitment -->
<section class="section section--grey" aria-labelledby="a11y-heading">
  <div class="container" style="max-width:720px;">
    <h2 id="a11y-heading" class="text-centre">Our Accessibility Commitment</h2>
    <p>Harbour Health Hub is committed to making our website and services accessible to everyone. Our website has been designed to meet <strong>WCAG 2.1 Level AA</strong> standards, including:</p>
    <ul style="list-style:disc;padding-left:24px;color:var(--mid-grey);">
      <li>Colour contrast ratios of at least 4.5:1 for all text</li>
      <li>Full keyboard navigation support</li>
      <li>ARIA labels on all interactive elements</li>
      <li>Minimum touch target size of 44×44px</li>
      <li>Screen reader compatible markup</li>
      <li>Responsive layout for mobile, tablet and desktop</li>
    </ul>
    <p class="mt-16">If you experience any accessibility barriers, please <a href="contact.php">contact us</a> and we will respond within 24 hours.</p>
  </div>
</section>

<section class="cta-strip" aria-labelledby="about-cta">
  <div class="container">
    <h2 id="about-cta">Come and See Us</h2>
    <p>Visit Harbour Health Hub at 42 Wellness Way, Sydney — or book online today.</p>
    <div class="cta-strip__actions">
      <a href="booking.php" class="btn btn--white btn--lg">Book Now</a>
      <a href="contact.php" class="btn btn--outline btn--lg" style="border-color:rgba(255,255,255,.6);color:#fff;">Contact Us</a>
    </div>
  </div>
</section>

<?php require_once 'includes/footer.php'; ?>
