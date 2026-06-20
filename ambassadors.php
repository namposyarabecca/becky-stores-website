<?php
// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    require 'db.php';
    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $socials = htmlspecialchars($_POST['socials']);
    $reason = htmlspecialchars($_POST['reason']);
    $stmt = $conn->prepare("INSERT INTO ambassadors (name,email,socials,reason) VALUES (?,?,?,?)");
    $stmt->bind_param("ssss",$name,$email,$socials,$reason);
    $stmt->execute(); $stmt->close();
    echo json_encode(["success" => true, "message" => "Thank you, $name! Your application has been received."]);
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Becky's Stores — Ambassador Program</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;1,300;1,400&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="ambassadors.min.css">
</head>
<body>

  <!-- Hero Banner -->
  <section class="hero">
    <div class="hero-content">
      <p class="hero-eyebrow">Becky's Stores</p>
      <h1 class="hero-title">Be the <em>Face</em> of Fashion</h1>
      <p class="hero-sub">Share your style. Inspire confidence. Join our vibrant ambassador family.</p>
      <a href="#apply" class="hero-cta">Apply Today</a>
    </div>
  </section>

  <!-- Ambassador Photo Grid -->
  <section class="photo-grid-section">
    <h2>Meet Our Ambassadors</h2>
    <div class="photo-grid">
      <div class="photo-item">
        <img src="aba1.jpeg" alt="Ambassador 1">
        <p>Ambassador</p>
      </div>
      <div class="photo-item">
        <img src="aba2.jpeg" alt="Ambassador 2">
        <p>Ambassador</p>
      </div>
      <div class="photo-item">
        <img src="aba3.jpeg" alt="Ambassador 3">
        <p>Ambassador</p>
      </div>
      <div class="photo-item">
        <img src="pix8.jpg" alt="Ambassador 4">
        <p>Ambassador</p>
      </div>
      <div class="photo-item">
        <img src="pix9.jpg" alt="Ambassador 5">
        <p>Ambassador</p>
      </div>
      <div class="photo-item">
        <img src="dr7.jpg" alt="Ambassador 6">
        <p>Ambassador</p>
      </div>
      <div class="photo-item">
        <img src="dr8.jpg" alt="Ambassador 7">
        <p>Ambassador</p>
      </div>
      <div class="photo-item">
        <img src="pix20.jpg" alt="Ambassador 8">
        <p>Ambassador</p>
      </div>
    </div>
  </section>

  <!-- Marquee ticker -->
  <div class="ticker-wrap">
    <div class="ticker">
      <span>✦ 10% Commission</span>
      <span>✦ Exclusive Gifts</span>
      <span>✦ Featured on Our Socials</span>
      <span>✦ Inclusive Community</span>
      <span>✦ Grow Your Brand</span>
      <span>✦ 10% Commission</span>
      <span>✦ Exclusive Gifts</span>
      <span>✦ Featured on Our Socials</span>
      <span>✦ Inclusive Community</span>
      <span>✦ Grow Your Brand</span>
    </div>
  </div>

  <!-- Perks Section -->
  <section class="perks">
    <div class="perks-header">
      <span class="section-tag">Why Join Us</span>
      <h2>More Than an Ambassador.<br><em>A Movement.</em></h2>
    </div>
    <div class="perks-grid">
      <div class="perk-card">
        <div class="perk-icon">💎</div>
        <h3>Earn as You Glow</h3>
        <p>Start at 10% commission with room to grow as your influence expands.</p>
      </div>
      <div class="perk-card">
        <div class="perk-icon">🎁</div>
        <h3>Exclusive Perks</h3>
        <p>Unlock special offers and discounts to share with your followers.</p>
      </div>
      <div class="perk-card">
        <div class="perk-icon">📸</div>
        <h3>Get Spotlighted</h3>
        <p>Your content featured across our social channels to thousands of followers.</p>
      </div>
      <div class="perk-card">
        <div class="perk-icon">🎀</div>
        <h3>Welcome Gifting</h3>
        <p>Every ambassador starts with an exclusive gift package to hit the ground running.</p>
      </div>
      <div class="perk-card">
        <div class="perk-icon">🤝</div>
        <h3>A Real Community</h3>
        <p>Connect with like-minded fashionistas in an inclusive, empowering sisterhood.</p>
      </div>
    </div>
  </section>

  <!-- Divider quote -->
  <div class="quote-band">
    <blockquote>"Fashion is about expressing who you are — and we want the world to see <em>you</em>."</blockquote>
    <cite>— Becky's Stores</cite>
  </div>

  <!-- Application Form -->
  <section class="apply-section" id="apply">
    <div class="apply-inner">
      <div class="apply-left">
        <span class="section-tag">Join the Program</span>
        <h2>Apply to Become<br>an <em>Ambassador</em></h2>
        <p>We're looking for passionate individuals who love fashion and want to empower others. Tell us why you'd be a great fit — we'd love to have you.</p>
        <ul class="apply-checklist">
          <li>✓ Open to all social platforms</li>
          <li>✓ No follower minimum required</li>
          <li>✓ Applications reviewed within 48 hrs</li>
        </ul>
      </div>

      <div class="apply-right">
        <div class="apply-form">
          <div id="successMessage" class="success-msg" style="display:none;"></div>
          <form id="ambassadorForm" action="ambassadors.php" method="POST">
            <div class="form-group">
              <label for="name">Full Name</label>
              <input type="text" id="name" name="name" placeholder="Your full name" required>
            </div>
            <div class="form-group">
              <label for="email">Email Address</label>
              <input type="email" id="email" name="email" placeholder="you@example.com" required>
            </div>
            <div class="form-group">
              <label for="socials">Social Media Handles</label>
              <input type="text" id="socials" name="socials" placeholder="@yourhandle (Instagram, TikTok, etc.)" required>
            </div>
            <div class="form-group">
              <label for="reason">Why Do You Want to Join?</label>
              <textarea id="reason" name="reason" rows="5" placeholder="Tell us about yourself and why you'd make a great Becky's ambassador..." required></textarea>
            </div>
            <button type="submit" class="submit-btn">Submit Application ✦</button>
          </form>
        </div><!-- end apply-form -->
      </div>
    </div>
  </section>

  <!-- Shared site footer -->
  <?php include 'footer.php'; ?>

  <script src="script.min.js"></script>
</body>
</html>
