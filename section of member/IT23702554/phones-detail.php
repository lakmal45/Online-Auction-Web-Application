<?php
include 'db.php'; 

$productID = isset($_GET['id']) ? intval($_GET['id']) : 0;

$sql = "SELECT Name, Brand, ItemCondition, Color, Description, StartPrice, BidPrice, ImagePath, TimeRange FROM phones WHERE PhoneID = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $productID);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $product = $result->fetch_assoc();
} else {
    echo "Product not found!";
    exit;
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Phones Details Page</title>
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css"
    />
    <link rel="icon" type="image/x-icon" href="img/bidzone-logo.jpg" />
    <link rel="stylesheet" href="css/styles.css" />
  </head>
  <body>
    <!-- Navbar Start -->
    <div>
      <div class="navbar">
        <div class="logo">
          <a href="#">
            <span class="brand-primary">BID</span>
            <span class="brand-secondary">ZONE</span>
          </a>
        </div>

        <!-- Navigation Links -->
        <nav class="nav-links">
          <a href="index.html">Home</a>
          <a href="gphones.php">Shop</a>
          <a href="about.html">About</a>
          <a href="contact.php">Contact</a>
        </nav>

        <!-- Categories Dropdown -->
        <div class="dropdown categories">
          <div class="dropdown-button">
            <i class="fas fa-bars"></i>
            <span>Categories</span>
            <i class="fas fa-angle-down"></i>
          </div>
          <div class="dropdown-menu">
            <a href="gphones.php">Mobile Phones</a>
            <a href="glaptops.php">Laptops</a>
            <a href="gwatches.php">Watches</a>
            <a href="gcamera.php">Cameras</a>
            <a href="gspeakers.php">Speakers</a>
            <a href="gaccessories.php">Accessories</a>
          </div>
        </div>

        <!-- Account Dropdown -->
        <div class="dropdown account">
          <div class="account-button">
            My Account <i class="fas fa-angle-down"></i>
          </div>
          <div class="dropdown-menu">
            <a href="register.html">Buyer Register</a>
            <a href="login.html">Buyer Login</a>
            <a href="register_s.html">Seller Register</a>
            <a href="login_s.html">Seller Login</a>
            <a href="register_a.html">Admin Register</a>
            <a href="login_a.html">Admin Login</a>
            <a href="register_p.html">Processor Register</a>
            <a href="login_p.html">Processor Login</a>
          </div>
        </div>
      </div>
    </div>
    <!-- Navbar End -->

    <br>

    <!-- Back Button -->
    <div class="container-fluid pb-3">
        <button onclick="window.location.href='gphones.php';" class="btn btn-back btn-secondary">
            <i class="fas fa-arrow-left"></i>Back
        </button>
    </div>

    <!-- Product Detail Start -->
    <div class="container-details">
      <div class="product-detail">
        <div class="product-image">
          <img
            src="<?= $product['ImagePath']; ?>"
            alt="<?= $product['Name']; ?>"
          />
        </div>

        <div class="product-info-details">
          <h2><?= $product['Name']; ?></h2>
          <h4>Brand : <?= $product['Brand']; ?></h4>
          <div class="rating">
            <div class="stars">
              <span class="fa fa-star"></span>
              <span class="fa fa-star"></span>
              <span class="fa fa-star"></span>
              <span class="fa fa-star-half-alt"></span>
              <span class="fa fa-star"></span>
            </div>
            <small>(99 Reviews)</small>
          </div>
          <h5 class="buyPrice">Buy now price : $<?= $product['StartPrice']; ?></h5>
          <div class="data">
            <p>Condition : <?= $product['ItemCondition']; ?></p>
            <p>Color : <?= $product['Color']; ?></p>
            <p>Description : <?= $product['Description']; ?></p>
          </div>
          <h6 id="timer" class="timer text-danger"></h6>
          <h6 class="txtlogin">Please login</h6>
        </div>
      </div>

      <!-- Tabs Section -->
      <div class="tabs-container">
        <div class="tabs">
          <button class="tab-btn active" onclick="showTab('tab1')">Description</button>
          <button class="tab-btn" onclick="showTab('tab2')">Information</button>
          <button class="tab-btn" onclick="showTab('tab3')">Reviews (0)</button>
        </div>

        <div class="tab-content">
          <div class="tab-pane" id="tab1">
            <h4>Product Description</h4>
            <p><?= $product['Description']; ?></p>
            <p>
              Eos no lorem eirmod diam diam, eos elitr et gubergren diam sea.
              Consetetur vero aliquyam invidunt duo dolores et duo sit. Vero diam ea
              vero et dolore rebum...
            </p>
          </div>
          <div class="tab-pane hidden" id="tab2">
            <h4>Additional Information</h4>
            <p>Additional product information goes here.</p>
          </div>
          <div class="tab-pane hidden" id="tab3">
            <h4>Reviews</h4>
            <p>No reviews yet.</p>
          </div>
        </div>
      </div>
    </div>

    <!-- Footer Start -->
    <div class="footer-container">
      <div class="footer-content">
        <div class="footer-col">
          <h5 class="footer-title">Get In Touch</h5>
          <p>
            Online auction system is basically a web-based application where
            sellers sell their products and buyers bid for the products they
            want to buy.
          </p>
          <br /><br />
          <p><i class="fa fa-map-marker-alt"></i>123, Jayasiri Road, Malabe</p>
          <p><i class="fa fa-envelope"></i>bidzone@gmail.com</p>
          <p><i class="fa fa-phone-alt"></i>0771239876</p>
        </div>
        <div class="footer-col">
          <h5 class="footer-title">Quick Shop</h5>
          <ul class="footer-links">
            <li>
              <a href="index.html"><i class="fa fa-angle-right"></i> Home</a>
            </li>
            <li>
              <a href="gphones.php"><i class="fa fa-angle-right"></i> Our Shop</a>
            </li>
            <li>
              <a href="contact.php"><i class="fa fa-angle-right"></i> Contact Us</a>
            </li>
          </ul>
        </div>
        <div class="footer-col">
          <h5 class="footer-title">My Account</h5>
          <ul class="footer-links">
            <li>
              <a href="index.html"><i class="fa fa-angle-right"></i> Home</a>
            </li>
            <li>
              <a href="gphones.php"><i class="fa fa-angle-right"></i> Our Shop</a>
            </li>
            <li>
              <a href="contact.php"><i class="fa fa-angle-right"></i> Contact Us</a>
            </li>
          </ul>
        </div>
        <div class="footer-col">
          <h5 class="footer-title">Newsletter</h5>
          <p>Getting users to complete a signup form is no easy task</p>
          <h6 class="footer-title">Follow Us</h6>
          <div class="social-icons">
            <a href="#" class="social-btn"
              ><i class="fab fa-twitter fa-2x"></i
            ></a>
            <a href="#" class="social-btn"
              ><i class="fab fa-facebook-f fa-2x"></i
            ></a>
            <a href="#" class="social-btn"
              ><i class="fab fa-linkedin-in fa-2x"></i
            ></a>
            <a href="#" class="social-btn"
              ><i class="fab fa-instagram fa-2x"></i
            ></a>
          </div>
        </div>
      </div>
      <div class="footer-bottom">
        <p>Powered By WE_Group_07</p>
        <img
          src="img/payments.png"
          alt="Payment Methods"
          class="footer-payments"
        />
      </div>
    </div>
    <!-- Footer End -->

    <!-- Template Javascript -->
    <script src="js/script.js"></script>

    <!-- Script for Tab Functionality -->
    <script>
      function showTab(tabId) {
        var tabs = document.querySelectorAll('.tab-pane');
        var buttons = document.querySelectorAll('.tab-btn');
        tabs.forEach(tab => tab.classList.add('hidden'));
        buttons.forEach(btn => btn.classList.remove('active'));
        document.getElementById(tabId).classList.remove('hidden');
        event.target.classList.add('active');
      }
    
        const auctionEndTime = new Date().getTime() + <?= $product['TimeRange'] * 3600000; ?>;

        const timerInterval = setInterval(() => {
            const now = new Date().getTime();
            const distance = auctionEndTime - now;

            const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((distance % (1000 * 60)) / 1000);

            document.getElementById('timer').innerHTML = `Auction ends in: ${hours}h ${minutes}m ${seconds}s`;

            if (distance < 0) {
                clearInterval(timerInterval);
                document.getElementById('timer').innerHTML = "Auction has ended!";
            }
        }, 1000);
    </script>
</body>
</html>
