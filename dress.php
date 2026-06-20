<?php
if($_SERVER['REQUEST_METHOD']=='POST' && isset($_POST['email'])){
  require 'db.php';
  $email=htmlspecialchars($_POST['email']);
  $stmt=$conn->prepare('INSERT IGNORE INTO newsletter (email) VALUES (?)');
  $stmt->bind_param('s',$email);
  $stmt->execute(); $stmt->close();
}
$pageTitle = "Dresses"; $pageDescription = "Shop dinner, office, church, party and casual dresses at Becky's Stores — elegant women's fashion in Lusaka."; include 'header.php'; ?>
  <section class="photo-gallery">
    <h1>* dinner dress &nbsp; office dress &nbsp; church dress &nbsp; party dress &nbsp; casual dress *</h1>
    <div class="gallery-grid">
      <div class="gallery-item"><img src="dr1.jpg" alt="Style 1"><p>k190</p></div>
      <div class="gallery-item"><img src="dr2.jpg" alt="Style 2"><p>k190</p></div>
      <div class="gallery-item"><img src="dr3.jpg" alt="Style 3"><p>k190</p></div>
      <div class="gallery-item"><img src="dr6.jpg" alt="Style 4"><p>k190</p></div>
      <div class="gallery-item"><img src="dr10.jpg" alt="Style 5"><p>k190</p></div>
      <div class="gallery-item"><img src="dr8.jpg" alt="Style 6"><p>k250</p></div>
      <div class="gallery-item"><img src="dr7.jpg" alt="Style 7"><p>k350</p></div>
      <div class="gallery-item"><img src="dr5.jpg" alt="Style 8"><p>k350</p></div>
      <div class="gallery-item"><img src="dr4.jpg" alt="Style 9"><p>k350</p></div>
      <div class="gallery-item"><img src="dr9.jpg" alt="Style 10"><p>k350</p></div>
      <div class="gallery-item"><img src="pix8.jpg" alt="Style 11"><p>k350</p></div>
      <div class="gallery-item"><img src="pix15.jpg" alt="Style 12"><p>k350</p></div>
    </div>
  </section>
  <div class="promo-banner">
    <h2>DRESS WITH ELEGANCE</h2>
    <p>Our BECKY dress collection is top selling for a reason! Shop our collection for trendy and timeless looks that feel fresh, flirty and fun. Whether you're looking for a wedding guest dress, a date-night dress, or something for a casual occasion — we have maxi, midi, slip dresses, and gorgeous minis.</p>
  </div>
  <section class="newsletter">
    <h2>Get 30% Off Your First Order</h2>
    <p>Sign up to get early access to new arrivals and exclusive sales.</p>
    <form class="newsletter-form" method="POST" action="">
      <input type="email" name="email" placeholder="Enter your email" required>
      <button type="submit">Sign Up</button>
    </form>
  </section>
<?php include 'footer.php'; ?>