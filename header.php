<?php
$pageTitle = $pageTitle ?? "Becky's Stores";
$pageDescription = $pageDescription ?? "Becky's Stores — affordable, elegant women's fashion in Lusaka, Zambia. Shop dresses, bags, bottoms and new arrivals, online or in-store.";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <meta name="description" content="<?php echo htmlspecialchars($pageDescription); ?>"/>
  <title><?php echo htmlspecialchars($pageTitle); ?> — Becky's Stores</title>
  <link rel="stylesheet" href="style.min.css"/>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

  <header class="site-header">
    <div class="logo">Becky's Stores</div>
    <button class="hamburger" id="hamburger" aria-label="Toggle menu">
      <span></span><span></span><span></span>
    </button>
    <nav>
      <ul class="nav-menu" id="navMenu">
        <li><a href="index.php">Home</a></li>
        <li><a href="new.php">New Arrivals</a></li>
        <li><a href="best.php">Best Sellers</a></li>
        <li><a href="bottoms.php">Bottoms</a></li>
        <li><a href="dress.php">Dresses</a></li>
        <li><a href="bag.php">Bags</a></li>
      </ul>
    </nav>
  </header>

  <!-- Scrolling Marquee Banner -->
  <div class="marquee-wrap">
    <div class="marquee-track">
      <span>✦ Free Shipping on Orders Over K500</span>
      <span>✦ New Arrivals Every Friday</span>
      <span>✦ Use Code BECKY30 for 30% Off Your First Order</span>
      <span>✦ Follow Us @BeckysStores</span>
      <span>✦ Fast Delivery Across Lusaka</span>
      <span>✦ Easy Returns Within 7 Days</span>
      <span>✦ Free Shipping on Orders Over K500</span>
      <span>✦ New Arrivals Every Friday</span>
      <span>✦ Use Code BECKY30 for 30% Off Your First Order</span>
      <span>✦ Follow Us @BeckysStores</span>
      <span>✦ Fast Delivery Across Lusaka</span>
      <span>✦ Easy Returns Within 7 Days</span>
    </div>
  </div>
  <script>
    document.getElementById('hamburger').addEventListener('click',function(){
      this.classList.toggle('open');
      document.getElementById('navMenu').classList.toggle('open');
    });
  </script>

