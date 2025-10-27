<?php
include 'db.php'; 
session_start(); 

if (!isset($_SESSION['seller_id'])) {
    echo "<script>alert('Please login first.'); window.location.href='s_login.html';</script>";
    exit();
}

$seller_id = $_SESSION['seller_id'];

$sql = "
    SELECT PhoneID AS ProductID, Name, Brand, ItemCondition, StartPrice, BidPrice, ImagePath, 'phones' AS ProductType FROM phones WHERE SellerID = ?
    UNION ALL
    SELECT LaptopID AS ProductID, Name, Brand, ItemCondition, StartPrice, BidPrice, ImagePath, 'laptops' AS ProductType FROM laptops WHERE SellerID = ?
    UNION ALL
    SELECT CameraID AS ProductID, Name, Brand, ItemCondition, StartPrice, BidPrice, ImagePath, 'cameras' AS ProductType FROM cameras WHERE SellerID = ?
    UNION ALL
    SELECT SpeakerID AS ProductID, Name, Brand, ItemCondition, StartPrice, BidPrice, ImagePath, 'speakers' AS ProductType FROM speakers WHERE SellerID = ?
    UNION ALL
    SELECT WatchID AS ProductID, Name, Brand, ItemCondition, StartPrice, BidPrice, ImagePath, 'watches' AS ProductType FROM watches WHERE SellerID = ?
    UNION ALL
    SELECT AccessoryID AS ProductID, Name, Brand, ItemCondition, StartPrice, BidPrice, ImagePath, 'laptop_accessories' AS ProductType FROM laptop_accessories WHERE SellerID = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("iiiiii", $seller_id, $seller_id, $seller_id, $seller_id, $seller_id, $seller_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Seller Products</title>
    <link rel="icon" href="img/bidzone-logo.jpg" type="image/jpg" />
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
            <a href="gcameras.php">Cameras</a>
            <a href="speakers.php">Speakers</a>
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

    <!-- Product details -->
    <div class="container">
        <div class="row">
            <?php
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    $imagePath = $row["ImagePath"];
                    echo '
                    <div class="col">
                        <div class="product-item">
                            <div class="product-img" onmouseover="zoomIn(this)" onmouseout="zoomOut(this)">
                                <img class="img-fluid zoomable" id="productImage_' . $row["ProductID"] . '" src="' . $imagePath . '" alt="Product Image">
                            </div>
                            <div class="product-details">
                                <a class="product-name" href="edit_product.php?id=' . $row["ProductID"] . '&type=' . $row["ProductType"] . '">' . $row["Name"] . '</a>
                                <div class="product-price">
                                    <h5>$' . $row["StartPrice"] . '</h5>
                                    <h6 class="discount-price">$' . $row["BidPrice"] . '</h6>
                                </div>
                                <div class="product-actions">
                                    <button onclick="editProduct(' . $row["ProductID"] . ', \'' . $row["ProductType"] . '\')" class="btn-edit">Edit</button>
                                    <button onclick="deleteProduct(' . $row["ProductID"] . ', \'' . $row["ProductType"] . '\')" class="btn-delete">Delete</button>
                                </div>
                            </div>
                        </div>
                    </div>';
                }
            ?>

            <!-- Add New Product Button -->
            <div class="col">
                <div class="product-item">
                    <div class="product-img">
                        <img src="img/add.png" alt="Add Product">
                    </div>
                    <div class="product-details">
                        <button onclick="addProduct()" class="btn-add">Add Product</button>
                    </div>
                </div>
            </div>
            
            <?php
            } else {
                echo '<p class="text-center">No products found for this seller.</p>';
            }
            $stmt->close();
            $conn->close();
            ?>
        </div>
    </div>

    <!-- Product List End -->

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
              <a href="gphones.php"
                ><i class="fa fa-angle-right"></i> Our Shop</a
              >
            </li>
            <li>
              <a href="contact.php"
                ><i class="fa fa-angle-right"></i> Contact Us</a
              >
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
              <a href="gphones.php"
                ><i class="fa fa-angle-right"></i> Our Shop</a
              >
            </li>
            <li>
              <a href="contact.php"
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
    <script src="js/seller.js"></script>
</body>
</html>
