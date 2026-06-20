<?php $pageTitle = "Our Location"; $pageDescription = "Find Becky's Stores in Lusaka — visit our shop location and opening hours."; include 'header.php'; ?>

<section class="page-hero">
  <h1>📍 Find Us</h1>
  <p>Visit Becky's Stores in Lusaka — we'd love to see you in person!</p>
</section>

<div class="page-content wide">

  <!-- Info tiles -->
  <div class="info-grid">
    <div class="info-tile">
      <div class="tile-icon">🏬</div>
      <h3>Store Address</h3>
      <p>permanment house shop 149 Cairo Road<br>Lusaka, Zambia</p>
    </div>
    <div class="info-tile">
      <div class="tile-icon">🕐</div>
      <h3>Opening Hours</h3>
      <p>Mon – Fri: 8am – 6pm<br>Sat: 9am – 5pm<br>Closed</p>
    </div>
    <div class="info-tile">
      <div class="tile-icon">📱</div>
      <h3>Call or WhatsApp</h3>
      <p>+260779079308<br>+26073405067</p>
    </div>
    <div class="info-tile">
      <div class="tile-icon">🚗</div>
      <h3>Parking</h3>
      <p>Free parking available<br>outside the store.</p>
    </div>
  </div>

  <!-- Map embed -->
  <h2 class="section-title" style="margin-top:2.5rem;">We're on the Map</h2>
  <div class="map-wrap">
    <!-- Replace the src with your actual Google Maps embed link -->
    <iframe
      src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3846.2077402873333!2d28.28179660000001!3d-15.419335099999998!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x1940f35eac95253d%3A0xecb2734c7aaa83bd!2sPermanent%20House%2C%20Lusaka!5e0!3m2!1sen!2szm!4v1774725409632!5m2!1sen!2szm"
      allowfullscreen=""
      loading="lazy"
      referrerpolicy="no-referrer-when-downgrade">
    </iframe>
  </div>
  <p style="font-size:0.8rem;color:#aaa;margin-top:0.5rem;text-align:center;">📌 Tip: Replace the map embed link with your exact store location from Google Maps.</p>

  <hr class="pink-divider">

  <!-- Delivery zones -->
  <h2 class="section-title">Delivery Coverage</h2>
  <div class="badge-grid">
    <div class="badge-card">
      <div class="badge-icon">🏙️</div>
      <h3>Lusaka City</h3>
      <p>Same-day or next-day delivery. Free over K500.</p>
    </div>
    <div class="badge-card">
      <div class="badge-icon">🌆</div>
      <h3>Lusaka Suburbs</h3>
      <p>1–2 hours delivery to all major suburbs.</p>
    </div>
    <div class="badge-card">
      <div class="badge-icon">🌍</div>
      <h3>Other Provinces</h3>
      <p>1–2 days delivery. Contact us for rates.</p>
    </div>
    <div class="badge-card">
      <div class="badge-icon">📦</div>
      <h3>Click & Collect</h3>
      <p>Order online & pick up in-store. No delivery fee!</p>
    </div>
  </div>

  <hr class="pink-divider">

  <div class="pink-card" style="text-align:center;">
    <h2>Still Have Questions?</h2>
    <p>Can't find us or need directions? Don't hesitate to reach out!</p>
    <a href="contact.php" class="btn-pink" style="margin-top:1.2rem;display:inline-block;">Contact Us 💬</a>
  </div>

</div>

<?php include 'footer.php'; ?>
