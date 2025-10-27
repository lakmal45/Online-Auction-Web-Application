<?php
include 'db.php'; 

$productID = isset($_GET['id']) ? intval($_GET['id']) : 0;

$sql = "SELECT Name, Brand, ItemCondition, Color, Description, StartPrice, BidPrice, ImagePath, TimeRange FROM laptops WHERE LaptopID = ?";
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

$message = "";

// Handle Buy Now functionality
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['buyNow'])) {
    $buyNowPrice = $product['StartPrice'];
    $productName = $product['Name'];
    
    // Insert the purchase into the purchases table
    $purchaseSql = "INSERT INTO purchases (ProductName, PurchasePrice) VALUES (?, ?)";
    $purchaseStmt = $conn->prepare($purchaseSql);
    $purchaseStmt->bind_param("sd", $productName, $buyNowPrice);

    if ($purchaseStmt->execute()) {
        echo "<script>alert('Product purchased successfully!');</script>";
    } else {
        echo "<script>alert('Error purchasing product.');</script>";
    }
}

// Handle bid update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['bidPrice'])) {
    $newBidPrice = isset($_POST['bidPrice']) ? floatval($_POST['bidPrice']) : 0;

    if ($newBidPrice > $product['BidPrice']) {
        $updateSql = "UPDATE laptops SET BidPrice = ? WHERE LaptopID = ?";
        $updateStmt = $conn->prepare($updateSql);
        $updateStmt->bind_param("di", $newBidPrice, $productID);
        if ($updateStmt->execute()) {
            $product['BidPrice'] = $newBidPrice;
            $message = "Bid updated successfully!";
        } else {
            $message = "Error updating bid price!";
        }
    } else {
        $message = "Your bid must be higher than the current bid price!";
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Laptop Details</title>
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

    <!-- Back Button -->
    <div class="container-fluid pb-3">
        <button onclick="window.location.href='laptops.php';" class="btn btn-back btn-secondary">
            <i class="fas fa-arrow-left"></i>Back
        </button>
    </div>

    <!-- End of back button -->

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
                <h5 class="buyPrice">Bid price: $<?= $product['BidPrice']; ?></h5>
                <h6 id="timer" class="timer text-danger"></h6>

                <!-- Bid Form -->
                <form method="post" action="">
                    <div style="margin-bottom: 16px; padding-top: 8px; display: flex; align-items: center;">
                        <input
                            type="number"
                            name="bidPrice"
                            placeholder="Enter Bid Price"
                            style="margin-right: 8px; padding: 8px; width: 150px; border: 1px solid #ccc; border-radius: 4px;"
                            min="0"
                            step="0.01"
                            required
                        />
                        <button type="submit" style="padding: 8px 16px; background-color: #f0ad4e; border: none; border-radius: 4px; cursor: pointer;">
                            Bid
                        </button>
                    </div>
                </form>

                <!-- Buy Now Button Form -->
                <form method="post" action="">
                    <input type="hidden" name="buyNow" value="1">
                    <button type="submit" style="padding: 8px 16px; background-color: green; color: white; border: none; border-radius: 4px; cursor: pointer;">
                        Buy Now
                    </button>
                </form>
                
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
                    <p>Eos no lorem eirmod diam diam, eos elitr et gubergren diam sea. Consetetur vero aliquyam invidunt duo dolores et duo sit...</p>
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
                    Online auction system is basically a web-based application where sellers sell their products and buyers bid for the products they want to buy.
                </p>
                <br /><br />
                <p><i class="fa fa-map-marker-alt"></i>123, Jayasiri Road, Malabe</p>
                <p><i class="fa fa-envelope"></i>bidzone@gmail.com</p>
                <p><i class="fa fa-phone-alt"></i>0771239876</p>
            </div>
            <div class="footer-col">
                <h5 class="footer-title">Quick Shop</h5>
                <ul class="footer-links">
                    <li><a href="index_b.php"><i class="fa fa-angle-right"></i> Home</a></li>
                    <li><a href="phones.php"><i class="fa fa-angle-right"></i> Our Shop</a></li>
                    <li><a href="contact_b.html"><i class="fa fa-angle-right"></i> Contact Us</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h5 class="footer-title">My Account</h5>
                <ul class="footer-links">
                    <li><a href="index_b.php"><i class="fa fa-angle-right"></i> Home</a></li>
                    <li><a href="phones.php"><i class="fa fa-angle-right"></i> Our Shop</a></li>
                    <li><a href="contact_b.html"><i class="fa fa-angle-right"></i> Contact Us</a></li>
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

        const auctionEndTime = new Date().getTime() + <?= isset($product['TimeRange']) && is_numeric($product['TimeRange']) ? $product['TimeRange'] * 3600000 : 0; ?>;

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
