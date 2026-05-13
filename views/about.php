<?php
require_once '../controller/check_auth.php';
include_once 'navbar.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>TerraNova | About Us</title>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;0,900;1,400;1,700&family=DM+Sans:wght@300;400;500;600;700&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/about.css">
  
</head>
<body>


  <section class="about-hero">
    <div class="hero-bg-texture"></div>
    <div class="hero-grid-lines"></div>
    <div class="about-hero-inner">
      <div class="hero-content">
        <div class="hero-label">Our Story</div>
        <h1 class="hero-title">
          We believe travel<br>should <em>heal</em> the<br>planet, not harm it.
        </h1>
        <p class="hero-desc">
          TerraNova was born from a simple belief — that the world's most extraordinary places deserve guardians, not tourists. We connect conscious travelers with certified local guides who know their ecosystems intimately.
        </p>
        <div class="hero-stats">
          <div>
            <div class="hero-stat-num">120<span>+</span></div>
            <div class="hero-stat-label">Certified Guides</div>
          </div>
          <div>
            <div class="hero-stat-num">47</div>
            <div class="hero-stat-label">Countries</div>
          </div>
          <div>
            <div class="hero-stat-num">2.8<span>k</span></div>
            <div class="hero-stat-label">Journeys Taken</div>
          </div>
        </div>
      </div>
      <div class="hero-visual">
        <div class="hero-circle-outer">
          <div class="hero-orbit-dot dot-1"></div>
          <div class="hero-orbit-dot dot-2"></div>
          <div class="hero-orbit-dot dot-3"></div>
          <div class="hero-circle-inner">
            <div class="hero-circle-emoji">🌍</div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- MISSION -->
  <section class="section mission-section">
    <div class="section-inner">
      <div class="mission-layout">
        <div class="mission-text fade-up">
          <div class="section-tag">Mission</div>
          <h2 class="section-title">Regenerative travel<br>for a <em>living planet</em></h2>
          <p>TerraNova isn't just a booking platform — it's a movement. Every tour on our platform is vetted for ecological responsibility, community benefit, and cultural respect.</p>
          <p>We believe the future of travel is regenerative: trips that restore ecosystems, empower local communities, and leave travelers transformed.</p>
          <div class="mission-pillars">
            <div class="pillar">
              <div class="pillar-icon">🌱</div>
              <div>
                <div class="pillar-title">Ecological Accountability</div>
                <div class="pillar-desc">Every guide earns an Eco Score based on real impact metrics, reviewed by our sustainability team.</div>
              </div>
            </div>
            <div class="pillar">
              <div class="pillar-icon">🤝</div>
              <div>
                <div class="pillar-title">Community First</div>
                <div class="pillar-desc">90% of booking revenue goes directly to guides and local communities — no middlemen.</div>
              </div>
            </div>
            <div class="pillar">
              <div class="pillar-icon">🔍</div>
              <div>
                <div class="pillar-title">Radical Transparency</div>
                <div class="pillar-desc">Our audit logs, eco scores, and guide certifications are publicly accessible on every listing.</div>
              </div>
            </div>
          </div>
        </div>
        <div class="mission-visual fade-up">
          <div class="mission-card-stack">
            <div class="mcard mcard-main">
              <div class="mcard-main-inner">
                <div class="mcard-emoji">🌿</div>
                <div class="mcard-label">Certified Eco Tours</div>
                <div class="mcard-sub-label">Vetted & Verified</div>
              </div>
            </div>
            <div class="mcard mcard-sub">
              <div class="mcard-sub-inner">
                <div class="mcard-sub-num">85.6</div>
                <div class="mcard-sub-text">Avg Eco Score</div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- VALUES -->
  <section class="section values-section">
    <div class="section-inner">
      <div class="fade-up">
        <div class="section-tag">Our Values</div>
        <h2 class="section-title">What we stand for</h2>
      </div>
      <div class="values-grid">
        <div class="value-card fade-up">
          <div class="value-icon">🌍</div>
          <div class="value-title">Planet Over Profit</div>
          <div class="value-desc">Every business decision is weighed against its ecological impact. If it harms the planet, we don't do it — full stop.</div>
        </div>
        <div class="value-card fade-up">
          <div class="value-icon">🧭</div>
          <div class="value-title">Authentic Experiences</div>
          <div class="value-desc">We reject tourism theater. Our guides offer genuine, unfiltered connections to their land and culture.</div>
        </div>
        <div class="value-card fade-up">
          <div class="value-icon">⚖️</div>
          <div class="value-title">Fair Economics</div>
          <div class="value-desc">Guides set their own prices. We provide the platform, they capture the value — not the other way around.</div>
        </div>
        <div class="value-card fade-up">
          <div class="value-icon">🔒</div>
          <div class="value-title">Trust & Safety</div>
          <div class="value-desc">Our RBAC-powered platform, review moderation, and strike system keep every journey safe and accountable.</div>
        </div>
        <div class="value-card fade-up">
          <div class="value-icon">♻️</div>
          <div class="value-title">Carbon Commitment</div>
          <div class="value-desc">We offset 110% of platform emissions annually and partner only with operators who meet our carbon standards.</div>
        </div>
        <div class="value-card fade-up">
          <div class="value-icon">🌐</div>
          <div class="value-title">Global Community</div>
          <div class="value-desc">47 countries, 120+ guides, one shared mission — connecting humanity to the natural world responsibly.</div>
        </div>
      </div>
    </div>
  </section>

  <!-- TEAM -->
  <section class="section team-section">
    <div class="section-inner">
      <div class="fade-up">
        <div class="section-tag">The Team</div>
        <h2 class="section-title">The humans behind<br><em>TerraNova</em></h2>
        <p class="team-intro">We're a small, remote-first team of ecologists, engineers, and explorers who believe technology should serve nature — not exploit it.</p>
      </div>
      <div class="team-grid">
        <div class="team-card fade-up">
          <div class="team-avatar">🌿</div>
          <div class="team-name">Amara Osei</div>
          <div class="team-role">CEO & Co-Founder</div>
          <div class="team-bio">Former conservation biologist turned builder. Amara has led reforestation projects across West Africa.</div>
        </div>
        <div class="team-card fade-up">
          <div class="team-avatar">🏔️</div>
          <div class="team-name">Lena Kovač</div>
          <div class="team-role">CTO & Co-Founder</div>
          <div class="team-bio">Full-stack engineer with a decade in climate tech. Built the Eco Score algorithm from scratch.</div>
        </div>
        <div class="team-card fade-up">
          <div class="team-avatar">🌊</div>
          <div class="team-name">Mateo Rivera</div>
          <div class="team-role">Head of Guides</div>
          <div class="team-bio">Marine biologist and certified dive instructor. Manages our guide vetting and certification process.</div>
        </div>
        <div class="team-card fade-up">
          <div class="team-avatar">🦋</div>
          <div class="team-name">Priya Nair</div>
          <div class="team-role">Head of Community</div>
          <div class="team-bio">Community strategist who spent 3 years building rural eco-tourism cooperatives in Kerala.</div>
        </div>
      </div>
    </div>
  </section>

  <!-- JOURNEY TIMELINE -->
  <section class="section journey-section">
    <div class="section-inner">
      <div class="fade-up">
        <div class="section-tag">Our Journey</div>
        <h2 class="section-title">From an idea to a<br><em>movement</em></h2>
      </div>
      <div class="timeline" style="max-width:600px; margin-top:3rem;">
        <div class="timeline-item fade-up">
          <div class="timeline-dot"></div>
          <div class="timeline-year">2021 — The Spark</div>
          <div class="timeline-event">Founded in a jungle hut in Costa Rica</div>
          <div class="timeline-desc">Amara and Lena met on a local ecotour that changed their lives. Three weeks later, TerraNova was a Google Doc and a dream.</div>
        </div>
        <div class="timeline-item fade-up">
          <div class="timeline-dot"></div>
          <div class="timeline-year">2022 — First Steps</div>
          <div class="timeline-event">12 guides, 3 countries, $0 in VC funding</div>
          <div class="timeline-desc">We bootstrapped the first version with 12 guides across Costa Rica, Rwanda, and Portugal. 847 travelers joined in year one.</div>
        </div>
        <div class="timeline-item fade-up">
          <div class="timeline-dot"></div>
          <div class="timeline-year">2023 — Eco Score Launch</div>
          <div class="timeline-event">The algorithm that changed everything</div>
          <div class="timeline-desc">We launched our proprietary Eco Score system — the first transparent ecological accountability metric in the travel industry.</div>
        </div>
        <div class="timeline-item fade-up">
          <div class="timeline-dot"></div>
          <div class="timeline-year">2024 — Carbon Neutral</div>
          <div class="timeline-event">First travel platform certified carbon neutral</div>
          <div class="timeline-desc">We offset 110% of all platform emissions and introduced our guide carbon pledge — now adopted by all 120+ guides.</div>
        </div>
        <div class="timeline-item fade-up">
          <div class="timeline-dot"></div>
          <div class="timeline-year">2025 — Today</div>
          <div class="timeline-event">47 countries and growing</div>
          <div class="timeline-desc">2,847 travelers, 120+ guides, and a community united by the belief that the world is worth protecting — one journey at a time.</div>
        </div>
      </div>
    </div>
  </section>

  <?php include "../views/footer.php"; ?>

  <script>
    // Fade-up on scroll
    const observer = new IntersectionObserver((entries) => {
      entries.forEach(e => { if (e.isIntersecting) e.target.classList.add('visible'); });
    }, { threshold: 0.12 });
    document.querySelectorAll('.fade-up').forEach(el => observer.observe(el));
  </script>

</body>
</html>