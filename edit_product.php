<?php
include 'db.php'; 

$productID = intval($_GET['id'] ?? 0);
$productType = $_GET['type'] ?? '';

switch ($productType) {
    case 'phones':
        $table = 'phones';
        $idField = 'PhoneID';
        break;
    case 'laptops':
        $table = 'laptops';
        $idField = 'LaptopID';
        break;
    case 'cameras':
        $table = 'cameras';
        $idField = 'CameraID';
        break;
    case 'speakers':
        $table = 'speakers';
        $idField = 'SpeakerID';
        break;
    case 'watches':
        $table = 'watches';
        $idField = 'WatchID';
        break;
    case 'laptop_accessories':
        $table = 'laptop_accessories';
        $idField = 'AccessoryID';
        break;
    default:
        echo "Invalid product type.";
        exit;
}

$sql = "SELECT Name, Brand, ItemCondition, Color, Description, StartPrice, BidPrice, ImagePath FROM $table WHERE $idField = ?";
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

//===========================================

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    $newName = $_POST['name'];
    $newBrand = $_POST['brand'];
    $newItemCondition = $_POST['itemCondition'];
    $newColor = $_POST['color'];
    $newDescription = $_POST['description'];
    $newStartPrice = floatval($_POST['startPrice']);
    $newBidPrice = floatval($_POST['bidPrice']);

    //=========  image updating =============================

    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $fileTmpPath = $_FILES['image']['tmp_name'];
        $fileName = $_FILES['image']['name'];
        $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        $allowedfileExtensions = ['jpg', 'jpeg', 'png', 'gif'];

        if (in_array($fileExtension, $allowedfileExtensions)) {
            $uploadFileDir = 'uploads/';
            $newFileName = md5(time() . $fileName) . '.' . $fileExtension;
            $dest_path = $uploadFileDir . $newFileName;

            if (move_uploaded_file($fileTmpPath, $dest_path)) {
                $imagePath = $dest_path; 
            } else {
                $message = "Error moving the uploaded file!";
            }
        } else {
            $message = "Invalid file type. Only JPG, JPEG, PNG, and GIF files are allowed.";
        }
    } else {
        
        $imagePath = $product['ImagePath'];
    }

    $updateSql = "UPDATE $table SET Name = ?, Brand = ?, ItemCondition = ?, Color = ?, Description = ?, StartPrice = ?, BidPrice = ?, ImagePath = ? WHERE $idField = ?";
    $updateStmt = $conn->prepare($updateSql);
    $updateStmt->bind_param("sssssdisi", $newName, $newBrand, $newItemCondition, $newColor, $newDescription, $newStartPrice, $newBidPrice, $imagePath, $productID);

    if ($updateStmt->execute()) {
        $message = "Product details updated successfully!";

        $product['Name'] = $newName;
        $product['Brand'] = $newBrand;
        $product['ItemCondition'] = $newItemCondition;
        $product['Color'] = $newColor;
        $product['Description'] = $newDescription;
        $product['StartPrice'] = $newStartPrice;
        $product['BidPrice'] = $newBidPrice;
        $product['ImagePath'] = $imagePath;
    } else {
        $message = "Error updating product details!";
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Seller Edit Products</title>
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

    <!-- Product Edit Section -->
    <div class="edit-product-container">
      <div class="edit-product-row">
        <!-- Product Image Section -->
        <div class="edit-product-image">
          <img src="<?php echo $product['ImagePath']; ?>">
        </div>

        <!-- Product Edit Form Section -->
        <div class="edit-product-form">
          <h4>Edit Product Details</h4>
  
          <form method="post" action="" enctype="multipart/form-data">
            <div class="form-group">
              <label for="name">Product Name:</label>
              <input type="text" id="name" name="name" value="<?php echo $product['Name']; ?>" required />
            </div>

            <div class="form-group">
              <label for="brand">Brand:</label>
              <input type="text" id="brand" name="brand" value="<?php echo $product['Brand']; ?>" required />
            </div>

            <div class="form-group">
              <label for="itemCondition">Condition:</label>
              <input type="text" id="itemCondition" name="itemCondition" value="<?php echo $product['ItemCondition']; ?>" required />
            </div>

            <div class="form-group">
              <label for="color">Color:</label>
              <input type="text" id="color" name="color" value="<?php echo $product['Color']; ?>" required />
            </div>

            <div class="form-group">
              <label for="description">Description:</label>
              <textarea id="description" name="description" rows="4" required><?php echo $product['Description']; ?></textarea>
            </div>

            <div class="form-group">
              <label for="startPrice">Buy Now Price:</label>
              <input type="number" id="startPrice" name="startPrice" value="<?php echo $product['StartPrice']; ?>" required />
            </div>

            <div class="form-group">
              <label for="bidPrice">Bid Price:</label>
              <input type="number" id="bidPrice" name="bidPrice" value="<?php echo $product['BidPrice']; ?>" required />
            </div>

            <div class="form-group">
              <label for="image">Product Image:</label>
              <input type="file" id="image" name="image" />
            </div>

            <button type="submit" class="edit-btn">Update Product</button>
          </form>

          <!-- End of Product Edit Form -->

          <!-- Display update message -->
          <?php if (!empty($message)) { ?>
            <div class="update-message"><?php echo $message; ?></div>
          <?php } ?>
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