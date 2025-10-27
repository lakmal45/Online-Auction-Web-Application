<?php
include 'db.php'; 
session_start();

// Handle record deletion if delete request is made
if (isset($_GET['delete'])) {
    $deleteID = intval($_GET['delete']);

    $deleteSql = "DELETE FROM purchases WHERE PurchaseID = ?";
    $stmt = $conn->prepare($deleteSql);
    $stmt->bind_param("i", $deleteID);

    if ($stmt->execute());
}

// Handle purchase price update
if (isset($_POST['update_purchase_price'])) {
    $purchaseID = intval($_POST['PurchaseID']);
    $purchasePrice = floatval($_POST['PurchasePrice']);

    $updateSql = "UPDATE purchases SET PurchasePrice = ? WHERE PurchaseID = ?";
    $stmt = $conn->prepare($updateSql);
    $stmt->bind_param("di", $purchasePrice, $purchaseID);

    $stmt->execute();
}

$purchasesResult = $conn->query("SELECT * FROM purchases");

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Purchases Management</title>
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

    <div class="container_admin">
        <h2 class="text-center">Purchases Table</h2>
        <table class="custom-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Product Name</th>
                    <th>Purchase Price</th>
                    <th>Delete</th>
                    <th>Update Purchase Price</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($purchase = $purchasesResult->fetch_assoc()) { ?>
                    <tr>
                        <td><?php echo $purchase['PurchaseID']; ?></td>
                        <td><?php echo $purchase['ProductName']; ?></td>

                        <!-- Form for updating Purchase Price -->
                        <form method="POST" action="payment_processor.php">
                            <input type="hidden" name="PurchaseID" value="<?php echo $purchase['PurchaseID']; ?>">
                            <td><input type="number" step="0.01" name="PurchasePrice" value="<?php echo $purchase['PurchasePrice']; ?>" required></td>
                            <td>
                                <a href="payment_processor.php?delete=<?php echo $purchase['PurchaseID']; ?>" class="btn-delete" onclick="return confirm('Are you sure?')">Delete</a>
                            </td>
                            <td><button type="submit" name="update_purchase_price" class="btn-update">Update</button></td>
                        </form>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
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
          <br><br>
          <p><i class="fa fa-map-marker-alt"></i>123, Jayasiri Road, Malabe</p>
          <p><i class="fa fa-envelope"></i>bidzone@gmail.com</p>
          <p><i class="fa fa-phone-alt"></i>0771239876</p>
        </div>
        <div class="footer-col">
          <h5 class="footer-title">Quick Shop</h5>
          <ul class="footer-links">
            <li><a href="index.html"><i class="fa fa-angle-right"></i> Home</a></li>
            <li><a href="gphones.php"><i class="fa fa-angle-right"></i> Our Shop</a></li>
            <li><a href="contact.php"><i class="fa fa-angle-right"></i> Contact Us</a></li>
          </ul>
        </div>
        <div class="footer-col">
          <h5 class="footer-title">My Account</h5>
          <ul class="footer-links">
            <li><a href="index.html"><i class="fa fa-angle-right"></i> Home</a></li>
            <li><a href="gphones.php"><i class="fa fa-angle-right"></i> Our Shop</a></li>
            <li><a href="contact.php"><i class="fa fa-angle-right"></i> Contact Us</a></li>
          </ul>
        </div>
        <div class="footer-col">
          <h5 class="footer-title">Newsletter</h5>
          <p>Getting users to complete a signup form is no easy task</p>
          <h6 class="footer-title">Follow Us</h6>
            <div class="social-icons">
                <a href="#" class="social-btn"><i class="fab fa-twitter fa-2x"></i></a>
                <a href="#" class="social-btn"><i class="fab fa-facebook-f fa-2x"></i></a>
                <a href="#" class="social-btn"><i class="fab fa-linkedin-in fa-2x"></i></a>
                <a href="#" class="social-btn"><i class="fab fa-instagram fa-2x"></i></a>
            </div>
        </div>
      </div>
      <div class="footer-bottom">
        <p>Powered By WE_Group_07</p>
        <img src="img/payments.png" alt="Payment Methods" class="footer-payments" />
      </div>
    </div>
    <!-- Footer End -->

    <!-- Font Awesome for icons -->
    <script
    src="https://kit.fontawesome.com/a076d05399.js"
    crossorigin="anonymous"
    ></script>

</body>
</html>
