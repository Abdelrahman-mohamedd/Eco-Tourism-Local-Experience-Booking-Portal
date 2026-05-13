<?php
require_once '../controller/check_auth.php';
include_once 'navbar.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>TerraNova | Contact Us</title>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;0,900;1,400;1,700&family=DM+Sans:wght@300;400;500;600;700&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
      <link rel="stylesheet" href="../assets/css/contact.css">

</head>
<body>

  <section class="contact-hero">
    <div class="hero-bg-radial"></div>
    <div class="hero-dots"></div>
    <div class="contact-hero-inner">
      <div class="hero-label">Get in Touch</div>
      <h1 class="hero-title">We'd love to<br>hear from <em>you</em></h1>
      <p class="hero-desc">Questions about a tour, becoming a guide, or just want to say hello — we're a real team of real humans and we respond within 24 hours.</p>
      <div class="hero-tabs">
        <button class="hero-tab active" onclick="switchTab(this,'general')">💬 General Inquiry</button>
        <button class="hero-tab" onclick="switchTab(this,'booking')">🎫 Booking Support</button>
        <button class="hero-tab" onclick="switchTab(this,'guide')">🧭 Guide Application</button>
        <button class="hero-tab" onclick="switchTab(this,'press')">📰 Press & Media</button>
      </div>
    </div>
  </section>

  <!-- CONTACT BODY -->
  <div class="contact-body">
    <div class="contact-inner">
      <div class="contact-layout">

        <!-- LEFT: Info + FAQ -->
        <div class="contact-info-section">

          <div class="info-card fade-up">
            <div class="info-card-top">
              <div class="info-icon">📧</div>
              <div class="info-title">Email Us</div>
            </div>
            <div class="info-detail">
              <a href="mailto:hello@terranova.eco" class="info-link">hello@terranova.eco</a><br>
              For booking support: <a href="mailto:support@terranova.eco" class="info-link">support@terranova.eco</a>
            </div>
            <div class="response-badge"><span class="pulse"></span> Avg. response: 4–8 hours</div>
          </div>

          <div class="info-card fade-up">
            <div class="info-card-top">
              <div class="info-icon">📞</div>
              <div class="info-title">Call or WhatsApp</div>
            </div>
            <div class="info-detail">
              <a href="tel:+15550123456" class="info-link">+1 (555) 012-3456</a><br>
              Mon – Fri, 9am – 6pm EST
            </div>
          </div>

          <div class="info-card fade-up">
            <div class="info-card-top">
              <div class="info-icon">🧭</div>
              <div class="info-title">Become a Guide</div>
            </div>
            <div class="info-detail">
              Interested in listing your tours on TerraNova? We'd love to meet you. Applications reviewed within 5 business days.
            </div>
            <div style="margin-top:8px">
              <a href="#" class="info-link" style="font-size:13px">Start your application →</a>
            </div>
          </div>

          <div class="faq-section fade-up">
            <div class="faq-title">Frequently Asked</div>

            <div class="faq-item">
              <div class="faq-q" onclick="toggleFaq(this)">
                How do I cancel or reschedule a booking?
                <span class="faq-arrow">▼</span>
              </div>
              <div class="faq-a">You can manage your bookings from the Profile page. Cancellations are free up to 72 hours before departure. After that, a 20% fee applies. Rescheduling is always free.</div>
            </div>

            <div class="faq-item">
              <div class="faq-q" onclick="toggleFaq(this)">
                How does the Eco Score work?
                <span class="faq-arrow">▼</span>
              </div>
              <div class="faq-a">The Eco Score is a composite metric calculated from group size limits, carbon footprint per traveler, local sourcing of materials, and community benefit ratios. Guides are re-evaluated every 6 months.</div>
            </div>

            <div class="faq-item">
              <div class="faq-q" onclick="toggleFaq(this)">
                Are payments secure?
                <span class="faq-arrow">▼</span>
              </div>
              <div class="faq-a">Yes. All payments are processed via Stripe with 3D Secure authentication. We never store card details on our servers.</div>
            </div>

            <div class="faq-item">
              <div class="faq-q" onclick="toggleFaq(this)">
                Can I become a guide if I'm not certified yet?
                <span class="faq-arrow">▼</span>
              </div>
              <div class="faq-a">You can apply and we'll guide you through the certification process. We partner with accredited eco-tourism bodies in 47 countries to help new guides get certified.</div>
            </div>

            <div class="faq-item">
              <div class="faq-q" onclick="toggleFaq(this)">
                Do you offer group or corporate travel?
                <span class="faq-arrow">▼</span>
              </div>
              <div class="faq-a">Absolutely. We have a dedicated corporate partnerships team. Email corporate@terranova.eco for custom itineraries, team retreats, and CSR travel programs.</div>
            </div>
          </div>

        </div>

        <!-- RIGHT: Form -->
        <div class="contact-form-wrapper fade-up">
          <div id="formContent">
            <div class="form-header">
              <h3 id="formTitle">Send us a message</h3>
              <p id="formSubtitle">We read every message and respond personally.</p>
            </div>

            <div>
              <span class="chip-label">Topic</span>
              <div class="topic-chips" id="topicChips">
                <button class="chip active" onclick="selectChip(this)">General</button>
                <button class="chip" onclick="selectChip(this)">Booking Help</button>
                <button class="chip" onclick="selectChip(this)">Guide Inquiry</button>
                <button class="chip" onclick="selectChip(this)">Technical Issue</button>
                <button class="chip" onclick="selectChip(this)">Feedback</button>
                <button class="chip" onclick="selectChip(this)">Other</button>
              </div>
            </div>

            <div class="form-row">
              <div class="form-group">
                <label>First Name</label>
                <input type="text" placeholder="Amara" id="firstName">
              </div>
              <div class="form-group">
                <label>Last Name</label>
                <input type="text" placeholder="Osei" id="lastName">
              </div>
            </div>

            <div class="form-group">
              <label>Email Address</label>
              <input type="email" placeholder="your@email.com" id="email">
            </div>

            <div class="form-group" id="bookingRefGroup" style="display:none">
              <label>Booking Reference (optional)</label>
              <input type="text" placeholder="TN-2026-XXXXX" id="bookingRef">
            </div>

            <div class="form-group">
              <label>Message</label>
              <textarea placeholder="Tell us what's on your mind..." id="message"></textarea>
            </div>

            <button class="submit-btn" onclick="submitForm()">
              Send Message 🌿
            </button>
            <p class="form-note">🔒 Your information is never shared with third parties.</p>
          </div>

          <div class="form-success" id="formSuccess">
            <div class="success-icon">🌱</div>
            <div class="success-title">Message received!</div>
            <div class="success-desc">We'll get back to you within 24 hours. In the meantime, explore our tours.</div>
            <a href="tours.php" style="margin-top:1rem; padding:10px 24px; background:var(--green-accent); color:#fff; border-radius:8px; font-size:13px; font-weight:500; text-decoration:none;">Browse Tours →</a>
          </div>
        </div>

      </div>
    </div>
  </div>

  <!-- OFFICES STRIP -->
  <div class="map-strip">
    <div class="map-strip-inner">
      <div class="map-strip-text">
        <h3>We're global, but local at heart</h3>
        <p>Our team is spread across the world — just like our guides.</p>
      </div>
      <div class="office-grid">
        <div class="office-pill"><span class="office-flag">🇨🇷</span><div><div class="office-name">San José</div><div class="office-city">Headquarters</div></div></div>
        <div class="office-pill"><span class="office-flag">🇷🇼</span><div><div class="office-name">Kigali</div><div class="office-city">Africa Hub</div></div></div>
        <div class="office-pill"><span class="office-flag">🇵🇹</span><div><div class="office-name">Lisbon</div><div class="office-city">Europe Hub</div></div></div>
        <div class="office-pill"><span class="office-flag">🇮🇳</span><div><div class="office-name">Kerala</div><div class="office-city">Asia Hub</div></div></div>
      </div>
    </div>
  </div>

  <!-- FOOTER -->
  <?php include "../views/footer.php"; ?>

  <script>
    // Scroll animations
    const observer = new IntersectionObserver((entries) => {
      entries.forEach(e => { if (e.isIntersecting) e.target.classList.add('visible'); });
    }, { threshold: 0.1 });
    document.querySelectorAll('.fade-up').forEach(el => observer.observe(el));

    // Tab switching
    function switchTab(btn, type) {
      document.querySelectorAll('.hero-tab').forEach(t => t.classList.remove('active'));
      btn.classList.add('active');
      const titles = {
        general: ['Send us a message', 'We read every message and respond personally.'],
        booking: ['Booking Support', 'Share your booking reference and we\'ll sort it out fast.'],
        guide: ['Guide Application', 'Tell us about yourself and your eco-expertise.'],
        press: ['Press & Media', 'For interviews, partnerships, and media kits.']
      };
      document.getElementById('formTitle').textContent = titles[type][0];
      document.getElementById('formSubtitle').textContent = titles[type][1];
      document.getElementById('bookingRefGroup').style.display = type === 'booking' ? 'block' : 'none';
    }

    // Chip selection
    function selectChip(chip) {
      document.querySelectorAll('#topicChips .chip').forEach(c => c.classList.remove('active'));
      chip.classList.add('active');
    }

    // FAQ toggle
    function toggleFaq(el) {
      const item = el.parentElement;
      const isOpen = item.classList.contains('open');
      document.querySelectorAll('.faq-item').forEach(i => i.classList.remove('open'));
      if (!isOpen) item.classList.add('open');
    }

    // Form submission
    function submitForm() {
      const email = document.getElementById('email').value;
      const message = document.getElementById('message').value;
      if (!email || !message) {
        alert('Please fill in your email and message.');
        return;
      }
      document.getElementById('formContent').style.display = 'none';
      document.getElementById('formSuccess').classList.add('show');
    }
  </script>

</body>
</html>