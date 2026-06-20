<?php
if($_SERVER['REQUEST_METHOD']=='POST' && isset($_POST['email'])){
  require 'db.php';
  $email=htmlspecialchars($_POST['email']);
  $stmt=$conn->prepare('INSERT IGNORE INTO newsletter (email) VALUES (?)');
  $stmt->bind_param('s',$email);
  $stmt->execute(); $stmt->close();
}
$pageTitle = "Bottoms"; $pageDescription = "Shop our boutique collection of women's bottoms — trousers, skirts and more at Becky's Stores, Lusaka."; include 'header.php'; ?>
  <section class="photo-gallery">
    <h1>Boutique Women's Bottoms</h1>
    <div class="gallery-grid">
      <div class="gallery-item"><img src="bo1.jpg" alt="Style 1"><p>k190</p></div>
      <div class="gallery-item"><img src="bo2.jpg" alt="Style 2"><p>k190</p></div>
      <div class="gallery-item"><img src="bo3.jpg" alt="Style 3"><p>k190</p></div>
      <div class="gallery-item"><img src="be2.jpg" alt="Style 4"><p>k190</p></div>
      <div class="gallery-item"><img src="bo5.jpg" alt="Style 5"><p>k190</p></div>
      <div class="gallery-item"><img src="bo4.jpg" alt="Style 6"><p>k250</p></div>
      <div class="gallery-item"><img src="bo1.jpg" alt="Style 7"><p>k350</p></div>
      <div class="gallery-item"><img src="be6.jpg" alt="Style 8"><p>k350</p></div>
    </div>
  </section>
  <div class="promo-banner">
    <h2>Boutique Women's Bottoms</h2>
    <p>Any great outfit starts from the bottom up. We offer stylish women's bottoms at Becky's Stores — from classic jeans to colorful skorts and leggings. Start shopping now to create cool new looks with stylish jeans, leggings, shorts and more.</p>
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