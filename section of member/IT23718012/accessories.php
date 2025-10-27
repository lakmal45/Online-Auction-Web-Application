<?php
include 'db.php'; 

$sortOrder = "Name"; 
if (isset($_GET['sort'])) {
    if ($_GET['sort'] == 'price') {
        $sortOrder = "StartPrice"; 
    }
}

$sql = "SELECT AccessoryID, Name, Brand, ItemCondition, Color, Description, StartPrice, BidPrice, ImagePath FROM laptop_accessories ORDER BY $sortOrder ASC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Accessories Page</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" />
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
          <a href="index_b.php">Home</a>
          <a href="phones.php">Shop</a>
          <a href="about_b.html">About</a>
          <a href="contact_b.html">Contact</a>
        </nav>

        <!-- Categories Dropdown -->
        <div class="dropdown categories">
          <div class="dropdown-button">
            <i class="fas fa-bars"></i>
            <span>Categories</span>
            <i class="fas fa-angle-down"></i>
          </div>
          <div class="dropdown-menu">
            <a href="phones.php">Mobile Phones</a>
            <a href="laptops.php">Laptops</a>
            <a href="watches.php">Watches</a>
            <a href="cameras.php">Cameras</a>
            <a href="speakers.php">Speakers</a>
            <a href="accessories.php">Accessories</a>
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

    <!-- Button Section Start -->
    <div class="nav1-links">
      <a href="phones.php" class="btn_nav">Phones</a>
      <a href="laptops.php" class="btn_nav">Laptops</a>
      <a href="watches.php" class="btn_nav">Watches</a>
      <a href="cameras.php" class="btn_nav">Cameras</a>
      <a href="speakers.php" class="btn_nav">Speakers</a>
      <a href="accessories.php" class="btn_nav active-button">Accessories</a>
    </div>
    <!-- Button Section End -->

    <br /><br>

    <!-- Sorting Dropdown Start -->
    <div class="dropdown-container">
      <button class="dropdown-toggle" onclick="toggleDropdown()"> Sorting </button>
      <div class="dropdown-menu-sort" id="dropdownMenuSort">
        <a class="dropdown-item-sort" href="gaccessories.php?sort=name">Name</a>
        <a class="dropdown-item-sort" href="gaccessories.php?sort=price">Price</a>
      </div>
    </div>
    <!-- Sorting Dropdown End -->

    <div class="container">
      <div class="row">
        <?php
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                // Display each accessory
                $imagePath = !empty($row["ImagePath"]) ? htmlspecialchars($row["ImagePath"]) : 'img/default-placeholder.png';
                echo '
                <div class="col">
                    <div class="product-item">
                        <div class="product-img">
                            <img class="img-fluid" src="' . $imagePath . '" alt="Product Image">
                        </div>
                        <div class="product-details">
                            <a class="product-name" href="accessories_detail_buyer.php?id=' . $row["AccessoryID"] . '">' . htmlspecialchars($row["Name"]) . '</a>
                            <div class="product-price">
                                <h5>$' . htmlspecialchars($row["StartPrice"]) . '</h5>
                                <h6 class="discount-price"><del>$' . htmlspecialchars($row["BidPrice"]) . '</del></h6>
                            </div>
                            <div class="product-rating">
                                <small class="fa fa-star"></small>
                                <small class="fa fa-star"></small>
                                <small class="fa fa-star"></small>
                                <small class="fa fa-star"></small>
                                <small class="fa fa-star"></small>
                                <small>(99)</small>
                            </div>
                        </div>
                    </div>
                </div>';
            }
        } else {
            echo '<p>No products found.</p>';
        }
        $conn->close();
        ?>
      </div>
    </div>
    <!-- Shop End -->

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
              <a href="index_b.php"><i class="fa fa-angle-right"></i> Home</a>
            </li>
            <li>
              <a href="phones.php"
                ><i class="fa fa-angle-right"></i> Our Shop</a
              >
            </li>
            <li>
              <a href="contact_b.html"
                ><i class="fa fa-angle-right"></i> Contact Us</a
              >
            </li>
          </ul>
        </div>
        <div class="footer-col">
          <h5 class="footer-title">My Account</h5>
          <ul class="footer-links">
            <li>
              <a href="index_b.php"><i class="fa fa-angle-right"></i> Home</a>
            </li>
            <li>
              <a href="phones.php"
                ><i class="fa fa-angle-right"></i> Our Shop</a
              >
            </li>
            <li>
              <a href="contact_b.html"
                ><i class="fa fa-angle-right"></i> Contact Us</a
              >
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
  </body>
</html>
