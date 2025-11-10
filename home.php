<?php
// Start session
session_start();

// Redirect to login page if the user is not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Packed Drinking Water</title>
    <link href="styles.css" rel="stylesheet">
    </link>
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css"
    />
  </head>

  <body>
    <div class="navbar">
      <a href="#">
        <img src="logo.jpg" alt="Logo" class="logo" />
      </a>
      <a href="#about">About</a>
      <a href="#social">Contact</a>
      <a href="#faq">FAQ's</a>
      <a href="#delivery-info">Where You Can Deliver?</a>

      <!-- Cart with Icon and Text -->
      <a href="cartv.php" class="cart-icon">
        <i class="fas fa-shopping-cart"></i> Cart
      </a>

      <!-- User dropdown if logged in -->
    <div class="user-dropdown">
    <img src="profile.png" alt="Profile Icon" class="profile-icon" id="profileBtn2" />
    <div class="dropdown-content" id="dropdownMenuPhp">
        <a href="profile.php">Profile</a>
        <a href="userchange.php">Change Password</a>
        <a href="orderd.php">Order Details</a>
        <a href="logout.php">Logout</a>
    </div>
  </div>
</div>

    <div class="banner" style="background-image: url('back.jpg')">
      <div class="title-container">
        <h1 class="title">MOUNT WATER</h1>
        <p class="subtitle">
          Packed Drinking Water<br />Stay hydrated, Stay safe
        </p>
      </div>
    </div>

    <div class="banner-container">
      <div class="mySlides fade">
        <img src="x.jpg" alt="Banner 1" />
      </div>
      <div class="mySlides fade">
        <img src="xy.jpg" alt="Banner 2" />
      </div>
      <div class="mySlides fade">
        <img src="xyz.jpg" alt="Banner 3" />
      </div>
    </div>

    <br />

    <div class="dot-container" style="text-align: center">
      <span class="dot"></span>
      <span class="dot"></span>
      <span class="dot"></span>
    </div>

    <div class="container">
    <h1>Purified Mount Packaged Water</h1>
        <div class="products grid-layout">
            <!-- 1L Product -->
            <div class="product" data-id="1">
                <div class="image-container">
                    <img src="images/1L.webp" alt="1L Bottle" />
                </div>
                <h2>1L Packaged Water</h2>
                <p>Pure and safe drinking water in a convenient 1L bottle.(12)</p>
                <p class="price">₹240.00</p>
                <button class="add-to-cart">Add to Cart</button>
            </div>

            <!-- 2L Product -->
            <div class="product" data-id="2">
                <div class="image-container">
                    <img src="images/2L.webp" alt="2L Bottle" />
                </div>
                <h2>2L Packaged Water</h2>
                <p>Extra hydration with our 2L premium bottled water.(9)</p>
                <p class="price">₹270.00</p>
                <button class="add-to-cart">Add to Cart</button>
            </div>

            <!-- 5L Product -->
            <div class="product" data-id="3">
                <div class="image-container">
                    <img src="images/5L.webp" alt="5L Bottle" />
                </div>
                <h2>5L Packaged Water</h2>
                <p>Perfect for families and group outings.</p>
                <p class="price">₹70.00</p>
                <button class="add-to-cart">Add to Cart</button>
            </div>

            <!-- 10L Product -->
            <div class="product" data-id="4">
                <div class="image-container">
                    <img src="images/10L.webp" alt="10L Can" />
                </div>
                <h2>10L Packaged Water</h2>
                <p>Ideal for home and office use.</p>
                <p class="price">₹110.00</p>
                <button class="add-to-cart">Add to Cart</button>
            </div>

            <!-- 25L Product -->
            <div class="product" data-id="5">
                <div class="image-container">
                    <img src="images/25L.webp" alt="25L Can" />
                </div>
                <h2>25L Packaged Water</h2>
                <p>Bulk water supply for large gatherings and events.</p>
                <p class="price">₹250.00</p>
                <button class="add-to-cart">Add to Cart</button>
            </div>

            <!-- 500ml Product -->
            <div class="product" data-id="6">
                <div class="image-container">
                    <img src="images/0.5L.webp" alt="500ml Bottle" />
                </div>
                <h2>500ml Packaged Water</h2>
                <p>Easy to carry and perfect for travel.(24)</p>
                <p class="price">₹240.00</p>
                <button class="add-to-cart">Add to Cart</button>
            </div>
        </div>
</div>

<div class="container">
  <h1>Premium Mount Packaged Water</h1>
  <div class="products">

    <div class="product" data-id="8">
      <div class="image-container">
        <img src="images/0.5LP.png" alt="0.5L premium water" />
      </div>
      <h2>500ml Premium Packaged Water</h2>
      <p>Compact and handy — ideal for travel, kids, and quick refreshment on the go.</p>
      <p class="price">₹40.00</p>
      <button class="add-to-cart">Add to Cart</button>
    </div>

    <div class="product" data-id="9">
      <div class="image-container">
        <img src="images/0.75LP.png" alt="0.75L premium water" />
      </div>
      <h2>750ml Premium Packaged Water</h2>
      <p>Balanced size for daily use — great for travel, office, or staying hydrated throughout the day.</p>
      <p class="price">₹60.00</p>
      <button class="add-to-cart">Add to Cart</button>
    </div>

    <div class="product" data-id="10">
      <div class="image-container">
        <img src="images/1LP.png" alt="1L premium water" />
      </div>
      <h2>1L Premium Packaged Water</h2>
      <p>Our most popular size — perfect for work, gym, or everyday hydration needs.</p>
      <p class="price">₹80.00</p>
      <button class="add-to-cart">Add to Cart</button>
    </div>

    <div class="product" data-id="11">
      <div class="image-container">
        <img src="images/2LP.png" alt="2L premium water" />
      </div>
      <h2>2L Premium Packaged Water</h2>
      <p>Ideal for long journeys and outdoor activities — ensures lasting hydration anytime, anywhere.</p>
      <p class="price">₹160.00</p>
      <button class="add-to-cart">Add to Cart</button>
    </div>

  </div>
</div>

<div class="container1">
  <div class="left-section">
      <img src="images/tank.webp" alt="Water Tank">
  </div>
  <div class="product1" data-id="7">
      <h2>Normal Water Tank</h2>
    <p>Affordable and durable water storage solution.</p>
    <p class="price">₹1000.00</p>
      <button class="add-to-cart">ADD TO CART</button>
  </div>
</div>

<div
      class="unified-background"
      style="
        background-image: url('cover.jpg');
        background-size: cover;
        background-position: center;
        background-attachment: fixed;
        opacity: 0.5;
      "
    >
      <section class="about-us" id="about">
        <h2>About Us</h2>
        <p>
          We provide the purest and healthiest packed drinking water to keep you
          hydrated on the go. Our products are rigorously tested and certified
          to meet the highest standards of quality.
        </p>
      </section>
      <section class="social-media" id="social">
        <h2>Contact Us</h2>
        <ul>
          <li><a href="https://www.linkedin.com">Connect on LinkedIn</a></li>
          <li><a href="https://www.twitter.com">Follow us on Twitter</a></li>
          <li><a href="https://www.facebook.com">Like us on Facebook</a></li>
        </ul>
      </section>
    </div>
    
      <!-- FAQ Section -->
      <section class="faq-container" id="faq">
        <h2>FAQs</h2>
        <div class="faq">
          <h3>Where do you deliver?</h3>
          <div class="answer">
            <p>We deliver in major cities and towns nationwide.</p>
          </div>
        </div>
        <div class="faq">
          <h3>Is the water certified?</h3>
          <div class="answer">
            <p>
              Yes, our water is certified by national and international
              standards.
            </p>
          </div>
        </div>
      </section>
    </div>

    <div class="slider-container" id="sliderContainer">
      <button class="arrow left" id="leftArrow">&#10094;</button>
      <div class="card-wrapper" id="cardWrapper">
  <div class="card">
    <img src="images/1L.webp" alt="Card 1" />
    <h3>1. The Health Risks of <br />Drinking Water While Standing</h3>
    <p>
      Drinking water while standing may lead to indigestion and joint damage. <br />
      Sit down and drink slowly for better health and hydration benefits.
    </p>
  </div>

  <div class="card">
    <img src="images/1L.webp" alt="Card 2" />
    <h3>2. Why You Should Stay Hydrated</h3>
    <p>
      Water boosts energy, improves skin health, and supports digestion. <br />
      Aim to drink at least 2–3 liters daily for overall well-being.
    </p>
  </div>

  <div class="card">
    <img src="images/1L.webp" alt="Card 3" />
    <h3>3. Benefits of Drinking Warm Water</h3>
    <p>
      Warm water aids digestion, detoxifies the body, and relieves cramps. <br />
      Start your day with a glass for optimal health benefits.
    </p>
  </div>

  <div class="card">
    <img src="images/1L.webp" alt="Card 4" />
    <h3>4. Why Choose Filtered Water?</h3>
    <p>
      Filtered water removes harmful contaminants, ensuring clean, safe hydration. <br />
      Choose our water bottles for purity and taste you can trust.
    </p>
  </div>

  <!-- New Cards Below -->

  <div class="card">
    <img src="images/1L.webp" alt="Card 5" />
    <h3>5. How Much Water Do You Need Daily?</h3>
    <p>
      The average adult needs 8–10 glasses of water per day. <br />
      Listen to your body and hydrate frequently to stay healthy.
    </p>
  </div>

  <div class="card">
    <img src="images/1L.webp" alt="Card 6" />
    <h3>6. Cold vs Warm Water: What to Drink?</h3>
    <p>
      Cold water refreshes, while warm water soothes digestion. <br />
      Choose based on your activity, weather, and body needs.
    </p>
  </div>

  <div class="card">
    <img src="images/1L.webp" alt="Card 7" />
    <h3>7. Carry Water, Stay Refreshed</h3>
    <p>
      Always carry a water bottle to avoid dehydration. <br />
      Our 1L bottles are convenient for school, office, or travel.
    </p>
  </div>

  <div class="card">
    <img src="images/1L.webp" alt="Card 8" />
    <h3>8. Order Clean Water in a Click</h3>
    <p>
      Get pure, mineral-rich water delivered to your doorstep. <br />
      Order now from our Mount Water and stay worry-free!
    </p>
  </div>
</div>

      <button class="arrow right" id="rightArrow">&#10095;</button>
    </div>

    <a href="#" class="scroll-to-top" id="scrollToTopBtn">&#8679;</a>

    <footer>
      <p>&copy; 2024 Packed Drinking Water. All rights reserved.</p>
      <div class="delivery-info" id="delivery-info">
        <h3>Where We Deliver</h3>
        <p>
          We are pleased to inform you that our delivery services are available
          all over India. No matter where you are, we can reach you with ease.
          From the largest cities to the smallest towns, we ensure prompt and
          reliable service. Our network is designed to cover every corner of the
          country. Rest assured, wherever you need us, we’ll be there to
          deliver!
        </p>
      </div>
    </footer>

    <script src="home.js"></script>
  </body>
</html>