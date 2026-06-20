<?php
$pageTitle = "Contact Us"; $pageDescription = "Get in touch with Becky's Stores — WhatsApp, email, or visit us in Lusaka, Zambia.";

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  require 'db.php';
  $name    = htmlspecialchars($_POST['name']);
  $email   = htmlspecialchars($_POST['email']);
  $subject = htmlspecialchars($_POST['subject']);
  $message = htmlspecialchars($_POST['message']);
  $stmt = $conn->prepare("INSERT INTO contact_messages (name,email,subject,message) VALUES (?,?,?,?)");
  $stmt->bind_param("ssss",$name,$email,$subject,$message);
  $stmt->execute(); $stmt->close();
  echo json_encode(["success" => true, "msg" => "Thank you $name! We'll get back to you within 24 hours. 💕"]);
  exit;
}

include 'header.php';
?>

<section class="page-hero">
  <h1>💬 Contact Us</h1>
  <p>We'd love to hear from you! Reach out and we'll respond as soon as possible.</p>
</section>

<div class="page-content wide">

  <!-- Quick contact tiles -->
  <div class="info-grid" style="margin-bottom:3rem;">
    <div class="info-tile">
      <div class="tile-icon">📱</div>
      <h3>WhatsApp</h3>
      <p>Chat with us directly for quick responses.<br><strong>+260779079308</strong></p>
    </div>
    <div class="info-tile">
      <div class="tile-icon">📧</div>
      <h3>Email</h3>
      <p>Send us a detailed message.<br><strong>namposyarabecca@gmail.com</strong></p>
    </div>
    <div class="info-tile">
      <div class="tile-icon">📍</div>
      <h3>Visit Us</h3>
      <p>Find us in Lusaka.<br><a href="location.php" style="color:#ff69b4;font-weight:600;">See Location →</a></p>
    </div>
    <div class="info-tile">
      <div class="tile-icon">🕐</div>
      <h3>Hours</h3>
      <p>Mon – Sat: 8am – 6pm<br>sunday:closed</p>
    </div>
  </div>

  <!-- Contact form -->
  <h2 class="section-title">Send Us a Message</h2>
  <div class="contact-form">
    <div id="successMsg" class="alert-success"></div>
    <form id="contactForm">
      <div class="form-row">
        <div class="form-group">
          <label>Your Name</label>
          <input type="text" name="name" placeholder="Full name" required>
        </div>
        <div class="form-group">
          <label>Email Address</label>
          <input type="email" name="email" placeholder="you@example.com" required>
        </div>
      </div>
      <div class="form-group">
        <label>Subject</label>
        <select name="subject">
          <option value="">Select a topic...</option>
          <option>Order Enquiry</option>
          <option>Returns & Refunds</option>
          <option>Product Question</option>
          <option>Ambassador Program</option>
          <option>Other</option>
        </select>
      </div>
      <div class="form-group">
        <label>Message</label>
        <textarea name="message" placeholder="How can we help you?" required></textarea>
      </div>
      <button type="submit" class="btn-pink">Send Message ✦</button>
    </form>
  </div>

</div>


<?php include 'footer.php'; ?>
