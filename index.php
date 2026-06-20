<?php
$message = "";
if ($_SERVER["REQUEST_METHOD"] == "POST")
{
    require 'db.php';
    $email = htmlspecialchars($_POST["email"]);
    $stmt = $conn->prepare("INSERT IGNORE INTO newsletter (email) VALUES (?)");
    $stmt->bind_param("s",$email);
    $stmt->execute(); $stmt->close();
    $message = "Thank you for signing up, " . $email . "!";
}
$pageTitle = "Home"; $pageDescription = "Shop Becky's Stores for affordable, elegant women's fashion in Lusaka — dresses, bags, bottoms and new arrivals. Sign up for 30% off your first order.";
include 'header.php';
?>
    <section class="photo-gallery">
  <h1>New Arrival &nbsp; 30% Discount &nbsp; Clearance Sale &nbsp; Explore Our Collection</h1>
  <div class="gallery-grid">
    <div class="gallery-item"><img src="images/pix1.jpg" alt="Style 1"><p>Top &amp; Skirts</p></div>
    <div class="gallery-item"><img src="images/pix2.jpg" alt="Style 2"><p>Suits</p></div>
    <div class="gallery-item"><img src="images/pix3.jpg" alt="Style 3"><p>Pants</p></div>
    <div class="gallery-item"><img src="images/pix4.jpg" alt="Style 4"><p>Hand Bag</p></div>
    <div class="gallery-item"><img src="images/pix5.jpg" alt="Style 5"><p>Jacket Suit</p></div>
    <div class="gallery-item"><img src="images/pix6.jpg" alt="Style 6"><p>Turtleneck</p></div>
    <div class="gallery-item"><img src="images/pix7.jpg" alt="Style 7"><p>Poloneck</p></div>
    <div class="gallery-item"><img src="images/pix8.jpg" alt="Style 8"><p>Dinner Dress</p></div>
    <div class="gallery-item"><img src="images/pix9.jpg" alt="Style 9"><p>Style 9</p></div>
    <div class="gallery-item"><img src="images/pix10.jpg" alt="Style 10"><p>Style 10</p></div>
    <div class="gallery-item"><img src="images/pix11.jpg" alt="Style 11"><p>Style 11</p></div>
    <div class="gallery-item"><img src="images/pix12.jpg" alt="Style 12"><p>Style 12</p></div>
    <div class="gallery-item"><img src="images/pix13.jpg" alt="Style 13"><p>Style 13</p></div>
    <div class="gallery-item"><img src="images/pix14.jpg" alt="Style 14"><p>Style 14</p></div>
    <div class="gallery-item"><img src="images/pix15.jpg" alt="Style 15"><p>Style 15</p></div>
    <div class="gallery-item"><img src="images/pix16.jpg" alt="Style 16"><p>Style 16</p></div>
    <div class="gallery-item"><img src="images/pix17.jpg" alt="Style 17"><p>Style 17</p></div>
    <div class="gallery-item"><img src="images/pix18.jpg" alt="Style 18"><p>Style 18</p></div>
    <div class="gallery-item"><img src="images/pix19.jpg" alt="Style 19"><p>Style 19</p></div>
    <div class="gallery-item"><img src="images/pix20.jpg" alt="Style 20"><p>Style 20</p></div>
  </div>
</section>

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