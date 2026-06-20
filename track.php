<?php $pageTitle = "Track Your Order"; $pageDescription = "Track your Becky's Stores order and find answers to common delivery questions."; include 'header.php'; ?>

<section class="page-hero">
  <h1>📦 Track Your Order</h1>
  <p>Enter your order details below to see the latest status of your delivery.</p>
</section>

<div class="page-content">

  <!-- Tracking form -->
  <div class="contact-form" style="margin-bottom:2.5rem;">
    <h2 style="font-family:'Pacifico',cursive;color:#ff69b4;font-size:1.4rem;margin-bottom:1.2rem;">Enter Your Order Details</h2>
    <div id="trackResult" class="alert-success"></div>
    <form id="trackForm">
      <div class="form-row">
        <div class="form-group">
          <label>Order Number</label>
          <input type="text" id="orderNum" placeholder="e.g. BKS-20260001" required>
        </div>
        <div class="form-group">
          <label>Email or Phone Number</label>
          <input type="text" id="orderEmail" placeholder="Email or phone used at checkout" required>
        </div>
      </div>
      <button type="submit" class="btn-pink">Track Order 🔍</button>
    </form>
  </div>

  <!-- Sample status tracker (shown after "search") -->
  <div id="statusPanel" style="display:none;">
    <h2 class="section-title">Order Status</h2>
    <div class="white-card">
      <p style="font-size:0.88rem;color:#999;margin-bottom:0.3rem;">Order #BKS-20260001</p>
      <p style="font-weight:700;color:#333;margin-bottom:1.5rem;">Estimated Delivery: <span style="color:#ff69b4;">Today by 5:00 PM</span></p>

      <div class="track-status">
        <div class="track-step">
          <div class="track-dot done">✓</div>
          <span>Order Placed</span>
        </div>
        <div class="track-step">
          <div class="track-dot done">✓</div>
          <span>Payment Confirmed</span>
        </div>
        <div class="track-step">
          <div class="track-dot done">📦</div>
          <span>Packed</span>
        </div>
        <div class="track-step">
          <div class="track-dot done">🚗</div>
          <span>Out for Delivery</span>
        </div>
        <div class="track-step">
          <div class="track-dot" style="background:#ffd6ec;">🏠</div>
          <span>Delivered</span>
        </div>
      </div>
    </div>
  </div>

  <hr class="pink-divider">

  <!-- Delivery FAQ -->
  <h2 class="section-title">Delivery FAQs</h2>

  <div class="accordion-item">
    <button class="accordion-btn">How long does delivery take? <span class="icon">+</span></button>
    <div class="accordion-body">For orders within Lusaka, we typically deliver within 1-2 working hours. For areas outside Lusaka, delivery may take 1-2 business days.</div>
  </div>
  <div class="accordion-item">
    <button class="accordion-btn">What are the delivery fees? <span class="icon">+</span></button>
    <div class="accordion-body">Delivery within Lusaka is free for orders over K500. For orders under K500, a flat fee of K50 applies. Fees for outside Lusaka vary — contact us for a quote.</div>
  </div>
  <div class="accordion-item">
    <button class="accordion-btn">Can I change my delivery address after ordering? <span class="icon">+</span></button>
    <div class="accordion-body">Please contact us as soon as possible via WhatsApp if you need to change your address. We can update it before your order is dispatched.</div>
  </div>
  <div class="accordion-item">
    <button class="accordion-btn">What if I'm not home when delivery arrives? <span class="icon">+</span></button>
    <div class="accordion-body">Our delivery team will contact you by phone before arrival. If you're unavailable, we'll arrange a new delivery time at no extra charge.</div>
  </div>
  <div class="accordion-item">
    <button class="accordion-btn">My order hasn't arrived — what do I do? <span class="icon">+</span></button>
    <div class="accordion-body">If your order is past the estimated delivery date or hours, please <a href="contact.php" style="color:#ff69b4;font-weight:600;">contact us</a> with your order number and we'll investigate immediately.</div>
  </div>

</div>


<?php include 'footer.php'; ?>
