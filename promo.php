<?php $pageTitle = "Promotions"; $pageDescription = "Current promotions and discounts at Becky's Stores — don't miss our latest fashion deals."; include 'header.php'; ?>

<section class="page-hero">
  <h1>🎀 Promotions</h1>
  <p>Exclusive deals, discount codes, and limited-time offers — just for you!</p>
</section>

<div class="page-content wide">

  <!-- Hero promo -->
  <div class="promo-banner-card">
    <div class="promo-badge">Limited Time Offer</div>
    <h2>30% Off Your First Order</h2>
    <p>New to Becky's Stores? Welcome! Use this code at checkout.</p>
    <div class="promo-code-box">BECKY30</div><br>
    <a href="new.php" class="btn-pink" style="background:white;color:#ff1493;">Shop Now</a>
  </div>

  <!-- Current deals grid -->
  <h2 class="section-title">Current Deals</h2>

  <div class="badge-grid">
    <div class="badge-card">
      <div class="badge-icon">👗</div>
      <h3>New Arrivals</h3>
      <p>20% off all new arrivals every Friday. Be first in line!</p>
    </div>
    <div class="badge-card">
      <div class="badge-icon">👜</div>
      <h3>Bags & Accessories</h3>
      <p>Buy 2 bags, get 1 at 50% off. Mix & match styles.</p>
    </div>
    <div class="badge-card">
      <div class="badge-icon">💌</div>
      <h3>Newsletter Bonus</h3>
      <p>Sign up to our newsletter and get K100 off your next order.</p>
    </div>
    <div class="badge-card">
      <div class="badge-icon">🎂</div>
      <h3>Birthday Treat</h3>
      <p>Get a special birthday discount every year — just register your date!</p>
    </div>
    <div class="badge-card">
      <div class="badge-icon">📦</div>
      <h3>Free Shipping</h3>
      <p>Free delivery on all orders over K500 within Lusaka.</p>
    </div>
    <div class="badge-card">
      <div class="badge-icon">🤝</div>
      <h3>Refer a Friend</h3>
      <p>Refer a friend and both of you get K150 store credit.</p>
    </div>
  </div>

  <hr class="pink-divider">

  <!-- How to redeem -->
  <h2 class="section-title">How to Redeem a Promo Code</h2>
  <div class="steps">
    <div class="step">
      <div class="step-num">1</div>
      <div class="step-body">
        <h3>Browse & Add to Cart</h3>
        <p>Pick your favourite items and add them to your shopping cart.</p>
      </div>
    </div>
    <div class="step">
      <div class="step-num">2</div>
      <div class="step-body">
        <h3>Proceed to Checkout</h3>
        <p>Click checkout when you're ready to place your order.</p>
      </div>
    </div>
    <div class="step">
      <div class="step-num">3</div>
      <div class="step-body">
        <h3>Enter Your Code</h3>
        <p>Type your promo code in the "Discount Code" box and click Apply.</p>
      </div>
    </div>
    <div class="step">
      <div class="step-num">4</div>
      <div class="step-body">
        <h3>Enjoy Your Savings!</h3>
        <p>Your discount will be automatically applied to your total. Happy shopping! 🎉</p>
      </div>
    </div>
  </div>

  <hr class="pink-divider">

  <div class="pink-card">
    <h3>Terms & Conditions</h3>
    <ul>
      <li>Promo codes cannot be combined with other offers unless stated.</li>
      <li>Each code is valid for a single use per customer unless otherwise stated.</li>
      <li>Becky's Stores reserves the right to end any promotion without prior notice.</li>
      <li>Codes are non-transferable and have no cash value.</li>
    </ul>
  </div>

</div>

<?php include 'footer.php'; ?>
