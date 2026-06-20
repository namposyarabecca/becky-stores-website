<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>About Us Becky's Stores</title>
  <style>
    body
     {
      margin: 0;
      font-family: 'Segoe UI', Arial, sans-serif;
      line-height: 1.6;
      color: #333;
      background: #fff;
    }
    a { text-decoration: none; color: inherit; }
    ul { list-style: none; padding: 0; margin: 0; }

  
    .site-header 
    {
      background: #ff4f8a;
      color: #fff;
      padding: 15px 30px;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    .site-header .logo 
    {
      font-size: 1.6rem;
      font-weight: bold;
      letter-spacing: 1px;
    }
    .nav-menu 
    {
      display: flex;
      gap: 20px;
    }
    .nav-menu li a 
    {
      color: #fff;
      font-weight: bold;
      transition: opacity 0.3s;
    }
    .nav-menu li a:hover { opacity: 0.7; }
    .nav-menu li a.active { text-decoration: underline; }

    
    .about-hero 
    {
      background: url('beck.jpg') center/cover no-repeat;
      padding: 100px 20px;
      text-align: center;
      color: #fff;
      position: relative;
    }
    .about-hero::after 
    {
      content: "";
      position: absolute;
      top:0; left:0; right:0; bottom:0;
      background: rgba(0,0,0,0.4);
    }
    .about-hero h1, .about-hero p 
    {
      position: relative;
      z-index: 1;
    }
    .about-hero h1 
    {
      font-size: 2.5rem;
      margin-bottom: 10px;
    }
    .about-hero p 
    {
      max-width: 700px;
      margin: 0 auto;
      font-size: 1.2rem;
    }

    
    .about-section 
    {
      padding: 60px 20px;
    }
    .about-section.alt 
    {
      background: #fafafa;
    }
    .container {
      max-width: 1100px;
      margin: 0 auto;
    }

    
    .about-grid 
    {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 32px;
      align-items: start;
    }
    .about-text h2 
    {
      font-size: 2rem;
      margin-bottom: 12px;
      color: #ff4f8a;
    }
    .about-text p 
    {
      color: #444;
      line-height: 1.7;
      margin-bottom: 14px;
    }
    .story-images 
    {
      display: flex;
      gap: 10px;
      flex-wrap: wrap;
    }
    .story-images img 
    {
      width: 32%;
      border-radius: 10px;
      box-shadow: 0 6px 20px rgba(0,0,0,0.15);
    }

    
    .reviews 
    {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
      gap: 20px;
    }
    .review 
    {
      background: #fff;
      border: 1px solid #eee;
      border-radius: 12px;
      padding: 25px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.08);
      transition: transform 0.3s;
    }
    .review:hover { transform: translateY(-5px); }
    .review::before 
    {
      content: "★";
      color: #ff4f8a;
      font-size: 1.5rem;
      margin-right: 8px;
    }

    
    .careers-grid 
    {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 30px;
      align-items: center;
    }
    .careers-list li
     {
      background: #fff;
      border: 1px solid #eee;
      border-radius: 10px;
      padding: 20px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.08);
      font-weight: 500;
      transition: transform 0.3s;
      margin-bottom: 10px;
    }
    .careers-list li:hover { transform: scale(1.03); }
    .career-images 
    {
      display: flex;
      gap: 10px;
      flex-wrap: wrap;
    }
    .career-images img 
    {
      width: 48%;
      border-radius: 10px;
      box-shadow: 0 6px 20px rgba(0,0,0,0.15);
    }

    
    .site-footer 
    {
      background: #222;
      color: #fff;
      padding: 40px 20px;
    }
    .footer-columns 
    {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 20px;
      margin-bottom: 20px;
    }
    .footer-column h3 { margin-bottom: 10px; }
    .footer-column a { color: #ccc; }
    .footer-social { text-align: center; margin-bottom: 20px; }
    .footer-social img { width: 28px; margin: 0 8px; }
    .footer-note { text-align: center; font-size: 0.9rem; color: #aaa; }

    @media (max-width: 900px) {
      .about-grid, .careers-grid { grid-template-columns: 1fr; }
      .story-images img { width: 100%; }
      .career-images img { width: 100%; margin-bottom: 10px; }
      .about-hero { padding: 60px 20px; }
    }
  </style>
</head>
<body>

  
  <header class="site-header">
    <div class="logo">Becky's Stores</div>
    <nav>
      <ul class="nav-menu">
        <li><a href="index.html">Home</a></li>
        <li><a href="new.html">New Arrivals</a></li>
        <li><a href="best.html">Best Sellers</a></li>
        <li><a href="bottoms.html">Bottoms</a></li>
        <li><a href="dress.htm">Dresses</a></li>
        <li><a href="bag.html">Bags</a></li>
        <li><a href="about.html" class="active">About Us</a></li>
      </ul>
    </nav>
  </header>

  
  
<section class="about-hero">
    <h1>About Becky’s Stores</h1>
    <p>Curated fashion for women who love confidence, color, and effortless style.</p>
  </section>
  
  <section class="about-section">
    <div class="container">
      <div class="about-grid">
        <div class="about-text">
          <h2>Our Story</h2>
          <p>Becky’s Stores began as a dream shared from home.In 2017 we started selling fashion pieces online through Facebook reaching women who wanted confidence color and style in their everyday lives For seven years our boutique lived online a small but vibrant community built on trust love of fashion and serving each customer with care.</p>
          <p>In 2024 that dream grew into reality when we opened our first physical shop in lusaka What started as an online store has blossomed into a brand that celebrates confidence, beautyand elegance  Every collection we design carries the same spirit that guided us from the beginning fashion that empowers women and tells their story.</p>
          <p>It has been a journey full of confidence, color, and love of fashion but most importantly, a journey of serving our customers, who inspire us every day.</p>
        </div>
        <div class="story-images">
          <img src="store.jpg" alt="Store front">
          <img src="pix2.jpg" alt="Fashion display">
          <img src="pix3.jpg" alt="Customer shopping">
        </div>
      </div>
    </div>
  </section>
    
  <section class="about-section alt">
    <div class="container">
      <h2 style="color:#ff4f8a;">Customer Reviews</h2>
      <div class="reviews">
        <div class="review">“The fit is perfect and the fabric feels luxe—my new go-to dress.”</div>
        <div class="review">“Love the bags—stylish and practical. I get compliments every time.”</div>
        <div class="review">“Fast shipping, easy returns, and beautiful packaging. Boutique experience!”</div>
      </div>
    </div>
  </section>

  
  <section class="about-section">
    <div class="container">
      <h2 style="color:#ff4f8a;">Careers at Becky’s Stores</h2>
      <p>We’re always looking for passionate, creative individuals to join our team. Explore opportunities below:</p>
      
      <div class="careers-grid">
        <!-- Career text list -->
        <ul class="careers-list">
          <li>Fashion Stylist — Help customers find their perfect look</li>
          <li> Content Creator — Showcase our collections online</li>
          <li> Product Designer — Shape the future of Becky’s Bags</li>
          <li> Logistics Coordinator — Ensure smooth deliveries worldwide</li>
        </ul>

        
        <div class="career-images">
          <img src="pix5.jpg" alt="Team working in fashion studio">
          <img src="pix6.jpg" alt="Creative designer at work">
        </div>
      </div>

      <p style="margin-top:20px;">Interested? Send your CV to <strong>careers@beckysstores.com</strong></p>
    </div>
  </section>

  
  <footer class="site-footer">
    <div class="footer-columns">
      <div class="footer-column">
        <h3>Quick Links</h3>
        <ul>
          <li><a href="#">Promotions</a></li>
          <li><a href="#">Gift Cards</a></li>
          <li><a href="#">Live Shopping</a></li>
          <li><a href="#">Giveaway Terms</a></li>
        </ul>
      </div>
      <div class="footer-column">
        <h3>Customer Care</h3>
        <ul>
          <li><a href="#">Contact Us</a></li>
          <li><a href="#">Track Your Order</a></li>
          <li><a href="#">Returns Portal</a></li>
          <li><a href="#">Returns Policy</a></li>
          <li><a href="#">Shipping Policy</a></li>
          <li><a href="#">Size Guide</a></li>
        </ul>
      </div>
      <div class="footer-column">
        <h3>About</h3>
        <ul>
          <li><a href="#">Our Story</a></li>
          <li><a href="#">Reviews</a></li>
          <li><a href="#">Careers</a></li>
          <li><a href="#">Blog</a></li>
        </ul>
      </div>
      <div class="footer-column">
        <h3>Legal</h3>
        <ul>
          <li><a href="#">Accessibility Statement</a></li>
          <li><a href="#">Privacy Policy</a></li>
          <li><a href="#">Terms of Service</a></li>
        </ul>
      </div>
    </div>

    <div class="footer-social">
      <a href="#"><img src="facebook-icon.png" alt="Facebook"></a>
      <a href="#"><img src="instagram-icon.png" alt="Instagram"></a>
      <a href="#"><img src="tiktok-icon.png" alt="TikTok"></a>
    </div>

    <p class="footer-note">&copy; 2026 Becky’s Stores. All rights reserved.</p>
  </footer>
</body>
</html>