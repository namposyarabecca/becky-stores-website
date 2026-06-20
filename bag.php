<?php
if($_SERVER['REQUEST_METHOD']=='POST' && isset($_POST['email']))
{
  require 'db.php';
  $email=htmlspecialchars($_POST['email']);
  $stmt=$conn->prepare('INSERT IGNORE INTO newsletter (email) VALUES (?)');
  $stmt->bind_param('s',$email);
  $stmt->execute();
  $stmt->close();
}
$pageTitle = "Bags"; $pageDescription = "Shop stylish women's handbags at Becky's Stores — quality bags to match every outfit."; include 'header.php'; ?>
  <section class="photo-gallery">
    <h1>• Gucci • Prada • Louis Vuitton • Chanel • Hermès • Dior • Balenciaga • Versace</h1>
    <div class="gallery-grid">
      <div class="gallery-item"><img src="bag1.jpg" alt="Bag 1"><p>k200</p></div>
      <div class="gallery-item"><img src="bag2.jpg" alt="Bag 2"><p>k200</p></div>
      <div class="gallery-item"><img src="bag3.jpg" alt="Bag 3"><p>k250</p></div>
      <div class="gallery-item"><img src="bag8.jpg" alt="Bag 4"><p>k200</p></div>
      <div class="gallery-item"><img src="bag4.jpg" alt="Bag 5"><p>k400</p></div>
      <div class="gallery-item"><img src="bag5.jpg" alt="Bag 6"><p>k200</p></div>
      <div class="gallery-item"><img src="bag6.jpg" alt="Bag 7"><p>k200</p></div>
      <div class="gallery-item"><img src="bag7.jpg" alt="Bag 8"><p>k200</p></div>
    </div>
  </section>
  <div class="promo-banner">
    <h2>Becky's Bags — Style in Every Strap!</h2>
    <p>At Becky's Bags, we believe a handbag is more than an accessory — it's a statement of confidence, elegance, and individuality. Each piece is thoughtfully designed to blend fashion with function, empowering women to carry their world in style.</p>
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