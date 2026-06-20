<?php
if($_SERVER['REQUEST_METHOD']=='POST' && isset($_POST['email'])){
  require 'db.php';
  $email=htmlspecialchars($_POST['email']);
  $stmt=$conn->prepare('INSERT IGNORE INTO newsletter (email) VALUES (?)');
  $stmt->bind_param('s',$email);
  $stmt->execute(); $stmt->close();
}
$pageTitle = "New Arrivals"; $pageDescription = "Discover the latest new arrivals at Becky's Stores — fresh fashion stock for women in Lusaka, Zambia, updated regularly."; include 'header.php'; ?>
  <section class="photo-gallery">
    <h1>NEW ARRIVALS NEW STOCK!!!!!!!</h1>
    <div class="gallery-grid">
      <div class="gallery-item"><img src="n1.jpg" alt="Style 1"><p>k200</p></div>
      <div class="gallery-item"><img src="n2.jpg" alt="Style 2"><p>k200</p></div>
      <div class="gallery-item"><img src="n3.jpg" alt="Style 3"><p>k250</p></div>
      <div class="gallery-item"><img src="n4.jpg" alt="Style 4"><p>k400</p></div>
      <div class="gallery-item"><img src="n6.jpg" alt="Style 5"><p>k200</p></div>
      <div class="gallery-item"><img src="n7.jpg" alt="Style 6"><p>k200</p></div>
      <div class="gallery-item"><img src="n8.jpg" alt="Style 7"><p>k200</p></div>
      <div class="gallery-item"><img src="n9.jpg" alt="Style 8"><p>k250</p></div>
      <div class="gallery-item"><img src="n10.jpg" alt="Style 9"><p>k400</p></div>
      <div class="gallery-item"><img src="n5.jpg" alt="Style 10"><p>k200</p></div>
      <div class="gallery-item"><img src="n2.jpg" alt="Style 11"><p>k200</p></div>
      <div class="gallery-item"><img src="n3.jpg" alt="Style 12"><p>k250</p></div>
    </div>
  </section>
  <div class="promo-banner">
    <h2>New Fashion Trends for Women</h2>
    <p>Our new arrivals styles are a curated collection of exciting new items that are sure to catch your attention. Find trendy pieces and be the first to own these must-have styles. We're certain you'll find something you can't live without! Between new styles, affordable prices, and 24/7 customer service, you'll love shopping with us.</p>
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