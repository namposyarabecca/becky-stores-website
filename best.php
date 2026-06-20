<?php
$message = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    require 'db.php';
    $email = htmlspecialchars($_POST["email"]);
    $stmt = $conn->prepare("INSERT IGNORE INTO newsletter (email) VALUES (?)");
    $stmt->bind_param("s",$email);
    $stmt->execute(); $stmt->close();
    $message = "Thank you for signing up, " . $email . "!";
}
$pageTitle = "Best Sellers"; $pageDescription = "Shop Becky's Stores' best-selling women's fashion pieces — customer favourites in dresses, bags, and more.";
include 'header.php';
?>
  <section class="photo-gallery">
    <h1>BEST SELLERS IN OUR STORE!!!</h1>
    <div class="gallery-grid">
      <div class="gallery-item"><img src="be1.jpg" alt="Style 1"><p>best seller</p></div>
      <div class="gallery-item"><img src="be2.jpg" alt="Style 2"><p>best seller</p></div>
      <div class="gallery-item"><img src="be3.jpg" alt="Style 3"><p>best seller</p></div>
      <div class="gallery-item"><img src="be4.jpg" alt="Style 4"><p>best seller</p></div>
      <div class="gallery-item"><img src="be5.jpg" alt="Style 5"><p>best seller</p></div>
      <div class="gallery-item"><img src="be6.jpg" alt="Style 6"><p>best seller</p></div>
      <div class="gallery-item"><img src="be7.jpg" alt="Style 7"><p>best seller</p></div>
      <div class="gallery-item"><img src="be8.jpg" alt="Style 8"><p>best seller</p></div>
    </div>
  </section>
  <div class="promo-banner">
    <h2>Shop Our Best Deals on Sale</h2>
    <p>Whether you're updating your wardrobe or refreshing your style, our best sellers collection is curated just for you. Discover stylish and affordable pieces that our customers love most at Becky's Stores.</p>
  </div>
  <section class="newsletter">
    <h2>Get 30% Off Your First Order</h2>
    <p>Sign up to get early access to new arrivals and exclusive sales.</p>
    <form class="newsletter-form" method="POST" action="">
      <input type="email" name="email" placeholder="Enter your email" required>
      <button type="submit">Sign Up</button>
    </form>
    <?php if (!empty($message)): ?><p class="success"><?php echo $message; ?></p><?php endif; ?>
  </section>
<?php include 'footer.php'; ?>