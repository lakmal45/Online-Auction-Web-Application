<?php
include 'db.php'; 
session_start();

if (!isset($_SESSION['seller_id'])) {
    echo "<script>alert('Please login first.'); window.location.href='s_login.html';</script>";
    exit();
}

$seller_id = $_SESSION['seller_id']; 
$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = $_POST['name'];
    $brand = $_POST['brand'];
    $itemCondition = $_POST['itemCondition'];
    $color = $_POST['color'];
    $description = $_POST['description'];
    $timeRange = $_POST['timeRange'];
    $startPrice = floatval($_POST['startPrice']);
    $bidPrice = floatval($_POST['bidPrice']);
    $productType = $_POST['productType']; 

    //========= image upload =================

    if (!empty($_FILES['image']['tmp_name']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $fileTmpPath = $_FILES['image']['tmp_name'];
        $fileName = $_FILES['image']['name'];
        $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif'];
        if (in_array($fileExtension, $allowedExtensions)) {
            $uploadDir = __DIR__ . '/uploads/';
            $newFileName = md5(time() . $fileName) . '.' . $fileExtension;
            $destPath = $uploadDir . $newFileName;

            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }

            if (move_uploaded_file($fileTmpPath, $destPath)) {
                $imagePath = 'uploads/' . $newFileName;

                $sql = "INSERT INTO $productType (Name, Brand, ItemCondition, Color, Description, TimeRange, StartPrice, BidPrice, ImagePath, SellerID) 
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("ssssssdssi", $name, $brand, $itemCondition, $color, $description, $timeRange, $startPrice, $bidPrice, $imagePath, $seller_id);

                $message = $stmt->execute() ? "Product added successfully!" : "Error adding product!";
            } else {
                $message = "Error moving the uploaded file!";
            }
        } else {
            $message = "Invalid file type. Only JPG, JPEG, PNG, and GIF files are allowed.";
        }
    } else {
        $message = "Please upload an image.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Seller Add Products</title>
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

    <!-- Product Add Form Start -->
    <div class="add-product-container">
      <div class="add-product-form">
        <h4 class="form-title">Add New Product</h4>
        <form method="post" action="" enctype="multipart/form-data">
          <div class="form-group">
            <label for="productType">Product Type:</label>
            <select id="productType" name="productType" required>
              <option value="phones">Phones</option>
              <option value="laptops">Laptops</option>
              <option value="cameras">Cameras</option>
              <option value="speakers">Speakers</option>
              <option value="watches">Watches</option>
              <option value="accessories">Accessories</option>
            </select>
          </div>

          <div class="form-group">
            <label for="name">Product Name:</label>
            <input type="text" id="name" name="name" required />
          </div>

          <div class="form-group">
            <label for="brand">Brand:</label>
            <input type="text" id="brand" name="brand" required />
          </div>

          <div class="form-group">
            <label for="itemCondition">Condition:</label>
            <input type="text" id="itemCondition" name="itemCondition" required />
          </div>

          <div class="form-group">
            <label for="color">Color:</label>
            <input type="text" id="color" name="color" required />
          </div>

          <div class="form-group">
            <label for="timeRange">Time Range (Days):</label>
            <input type="number" id="timeRange" name="timeRange" required />
          </div>

          <div class="form-group">
            <label for="description">Description:</label>
            <textarea id="description" name="description" rows="4" required></textarea>
          </div>

          <div class="form-group">
            <label for="startPrice">Buy Now Price:</label>
            <input type="number" id="startPrice" name="startPrice" step="0.01" required />
          </div>

          <div class="form-group">
            <label for="bidPrice">Bid Price:</label>
            <input type="number" id="bidPrice" name="bidPrice" step="0.01" required />
          </div>

          <div class="form-group">
            <label for="image">Product Image:</label>
            <input type="file" id="image" name="image" />
          </div>

          <button type="submit" class="add-btn">Add Product</button>
        </form>

        <!-- Display message -->
        <?php if (!empty($message)) { ?>
          <div class="update-message"><?php echo $message; ?></div>
        <?php } ?>
      </div>
    </div>
    <!-- Product Add Form End -->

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
</body>
</html>