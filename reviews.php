<?php
$pageTitle = "Reviews"; $pageDescription = "Read real customer reviews of Becky's Stores — see what our community says about our fashion and service.";

// Save review
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['review_name'])) {
  require 'db.php';
  $name   = htmlspecialchars($_POST['review_name']);
  $rating = intval($_POST['rating']);
  $item   = htmlspecialchars($_POST['item']);
  $review = htmlspecialchars($_POST['review']);
  $stmt = $conn->prepare("INSERT INTO reviews (name,item,rating,review) VALUES (?,?,?,?)");
  $stmt->bind_param("ssis",$name,$item,$rating,$review);
  $stmt->execute(); $stmt->close();
  echo json_encode(["success" => true]);
  exit;
}

// Load reviews from DB
$reviews = [];
require 'db.php';
$result = $conn->query("SELECT * FROM reviews ORDER BY submitted_at DESC");
if($result){ while($row=$result->fetch_assoc()) $reviews[]=$row; }

include 'header.php';
?>

<section class="page-hero">
  <h1>⭐ Customer Reviews</h1>
  <p>Real stories from our amazing community. We love hearing from you!</p>
</section>

<div class="page-content wide">

  <!-- Stats row -->
  <div class="badge-grid" style="margin-bottom:3rem;">
    <div class="badge-card">
      <div class="badge-icon">⭐</div>
      <h3>4.9 / 5</h3>
      <p>Average rating from our customers</p>
    </div>
    <div class="badge-card">
      <div class="badge-icon">💬</div>
      <h3>500+ Reviews</h3>
      <p>Across our website and social media</p>
    </div>
    <div class="badge-card">
      <div class="badge-icon">🔁</div>
      <h3>95% Return Rate</h3>
      <p>Customers who shop with us again</p>
    </div>
    <div class="badge-card">
      <div class="badge-icon">🚀</div>
      <h3>Fast Delivery</h3>
      <p>Highly rated for speed and packaging</p>
    </div>
  </div>

  <div style="display:grid;grid-template-columns:1fr 1.2fr;gap:3rem;align-items:start;">

    <!-- Leave a review -->
    <div>
      <h2 class="section-title">Leave a Review</h2>
      <div class="contact-form">
        <div id="reviewSuccess" class="alert-success"></div>
        <form id="reviewForm">
          <div class="form-group">
            <label>Your Name</label>
            <input type="text" name="review_name" placeholder="Your name" required>
          </div>
          <div class="form-group">
            <label>Item Purchased</label>
            <input type="text" name="item" placeholder="e.g. Pink Floral Dress">
          </div>
          <div class="form-group">
            <label>Rating</label>
            <select name="rating">
              <option value="5">⭐⭐⭐⭐⭐ Excellent</option>
              <option value="4">⭐⭐⭐⭐ Very Good</option>
              <option value="3">⭐⭐⭐ Good</option>
              <option value="2">⭐⭐ Fair</option>
              <option value="1">⭐ Poor</option>
            </select>
          </div>
          <div class="form-group">
            <label>Your Review</label>
            <textarea name="review" placeholder="Tell us about your experience..." required></textarea>
          </div>
          <button type="submit" class="btn-pink">Submit Review ✦</button>
        </form>
      </div>
    </div>

    <!-- Reviews display -->
    <div>
      <h2 class="section-title">What Customers Say</h2>

      <!-- Static sample reviews -->
      <div class="review-card">
        <div class="reviewer">Chanda M. <span class="stars">★★★★★</span></div>
        <p style="font-size:0.8rem;color:#bbb;margin-bottom:0.4rem;">Floral Midi Dress · March 2026</p>
        <p>Absolutely in love with my dress! The quality is amazing and it arrived so fast. Becky's never disappoints! 💕</p>
      </div>
      <div class="review-card">
        <div class="reviewer">Namwila K. <span class="stars">★★★★★</span></div>
        <p style="font-size:0.8rem;color:#bbb;margin-bottom:0.4rem;">Leather Handbag · February 2026</p>
        <p>The bag is even more gorgeous in person. Great value for money and the packaging was so cute. Will definitely order again!</p>
      </div>
      <div class="review-card">
        <div class="reviewer">Mwape T. <span class="stars">★★★★★</span></div>
        <p style="font-size:0.8rem;color:#bbb;margin-bottom:0.4rem;">Bodycon Dress · January 2026</p>
        <p>I wore this to an event and got so many compliments. Thank you Becky's! You always have the best outfits 🔥</p>
      </div>

      <!-- Dynamic reviews from file -->
      <?php foreach ($reviews as $r): ?>
      <div class="review-card">
        <div class="reviewer">
          <?php echo htmlspecialchars($r['name']); ?>
          <span class="stars"><?php echo str_repeat('★', $r['rating']) . str_repeat('☆', 5 - $r['rating']); ?></span>
        </div>
        <p style="font-size:0.8rem;color:#bbb;margin-bottom:0.4rem;">
          <?php echo htmlspecialchars($r['item']); ?> · <?php echo htmlspecialchars($r['submitted_at']); ?>
        </p>
        <p><?php echo nl2br(htmlspecialchars($r['review'])); ?></p>
      </div>
      <?php endforeach; ?>
    </div>
  </div>

</div>


<?php include 'footer.php'; ?>
