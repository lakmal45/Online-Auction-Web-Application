<?php
include 'db.php'; 
session_start();

if (isset($_GET['delete']) && isset($_GET['type'])) {
    $deleteID = intval($_GET['delete']);
    $tableType = $_GET['type'];

    // Check for the correct table to delete the record from
    switch ($tableType) {
        case 'phone':
            $deleteSql = "DELETE FROM phones WHERE PhoneID = ?";
            break;
        case 'laptop':
            $deleteSql = "DELETE FROM laptops WHERE LaptopID = ?";
            break;
        case 'watch':
            $deleteSql = "DELETE FROM watches WHERE WatchID = ?";
            break;
        case 'speaker':
            $deleteSql = "DELETE FROM speakers WHERE SpeakerID = ?";
            break;
        case 'camera':
            $deleteSql = "DELETE FROM cameras WHERE CameraID = ?";
            break;
        case 'accessory':
            $deleteSql = "DELETE FROM laptop_accessories WHERE AccessoryID = ?";
            break;
        case 'seller':
            $deleteSql = "DELETE FROM sellers WHERE SellerID = ?";
            break;
        case 'user':
            $deleteSql = "DELETE FROM users WHERE id = ?";
            break;
        default:
            die("Invalid table type.");
    }

    $stmt = $conn->prepare($deleteSql);
    $stmt->bind_param("i", $deleteID);

    if ($stmt->execute()) {
        echo "<script>alert('Record deleted successfully!'); window.location.href='admin.php';</script>";
        exit();
    } else {
        echo "<script>alert('Error deleting record.'); window.location.href='admin.php';</script>";
        exit();
    }
}

if (isset($_POST['update_phone_price'])) {
    $phoneID = intval($_POST['PhoneID']);
    $startPrice = floatval($_POST['StartPrice']);

    $updateSql = "UPDATE phones SET StartPrice = ? WHERE PhoneID = ?";
    $stmt = $conn->prepare($updateSql);
    $stmt->bind_param("di", $startPrice, $phoneID);

    if ($stmt->execute()) {
        echo "<script>alert('Start price updated successfully!'); window.location.href='admin.php';</script>";
    } else {
        echo "<script>alert('Error updating start price.'); window.location.href='admin.php';</script>";
    }
}

// Fetch details from all tables
$phonesResult = $conn->query("SELECT * FROM phones");
$laptopsResult = $conn->query("SELECT * FROM laptops");
$watchesResult = $conn->query("SELECT * FROM watches");
$speakersResult = $conn->query("SELECT * FROM speakers");
$camerasResult = $conn->query("SELECT * FROM cameras");
$accessoriesResult = $conn->query("SELECT * FROM laptop_accessories");
$sellersResult = $conn->query("SELECT * FROM sellers");
$usersResult = $conn->query("SELECT * FROM users");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Page</title>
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
    <h2 class="text-center">Phones Table</h2>
    <table class="custom-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Brand</th>
                    <th>Condition</th>
                    <th>Color</th>
                    <th>Time Range</th>
                    <th>Start Price</th>
                    <th>Seller ID</th>
                    <th>Delete</th>
                    <th>Update Start Price</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($phone = $phonesResult->fetch_assoc()) { ?>
                    <tr>
                        <td><?php echo $phone['PhoneID']; ?></td>
                        <td><?php echo $phone['Name']; ?></td>
                        <td><?php echo $phone['Brand']; ?></td>
                        <td><?php echo $phone['ItemCondition']; ?></td>
                        <td><?php echo $phone['Color']; ?></td>
                        <td><?php echo $phone['TimeRange']; ?></td>

                        <!-- Form for updating StartPrice -->
                        <form method="POST" action="admin.php">
                            <input type="hidden" name="PhoneID" value="<?php echo $phone['PhoneID']; ?>">
                            <td><input type="number" step="0.01" name="StartPrice" value="<?php echo $phone['StartPrice']; ?>" required></td>
                            <td><?php echo $phone['SellerID']; ?></td>
                            <td>
                                <a href="admin.php?delete=<?php echo $phone['PhoneID']; ?>&type=phone" class="btn-delete" onclick="return confirm('Are you sure?')">Delete</a>
                            </td>
                            <td><button type="submit" name="update_phone_price" class="btn-update">Update</button></td>
                        </form>
                    </tr>
                <?php } ?>
            </tbody>
        </table>

        <!-- Laptops Table -->
        <h2 class="text-center">Laptops Table</h2>
        <table class="custom-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Brand</th>
                    <th>Condition</th>
                    <th>Color</th>
                    <th>Time Range</th>
                    <th>Start Price</th>
                    <th>Bid Price</th>
                    <th>Seller ID</th>
                    <th>Delete</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($laptop = $laptopsResult->fetch_assoc()) { ?>
                    <tr>
                        <td><?php echo $laptop['LaptopID']; ?></td>
                        <td><?php echo $laptop['Name']; ?></td>
                        <td><?php echo $laptop['Brand']; ?></td>
                        <td><?php echo $laptop['ItemCondition']; ?></td>
                        <td><?php echo $laptop['Color']; ?></td>
                        <td><?php echo $laptop['TimeRange']; ?></td>
                        <td><?php echo $laptop['StartPrice']; ?></td>
                        <td><?php echo $laptop['BidPrice']; ?></td>
                        <td><?php echo $laptop['SellerID']; ?></td>
                        <td><a
                            href="admin.php?delete=<?php echo $laptop['LaptopID']; ?>&type=laptop"
                            class="btn-delete"
                            onclick="return confirm('Are you sure?')"
                            >Delete</a
                        ></td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>

        <!-- Watches Table -->
        <h2 class="text-center">Watches Table</h2>
        <table class="custom-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Brand</th>
                    <th>Condition</th>
                    <th>Color</th>
                    <th>Time Range</th>
                    <th>Start Price</th>
                    <th>Bid Price</th>
                    <th>Seller ID</th>
                    <th>Delete</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($watch = $watchesResult->fetch_assoc()) { ?>
                    <tr>
                        <td><?php echo $watch['WatchID']; ?></td>
                        <td><?php echo $watch['Name']; ?></td>
                        <td><?php echo $watch['Brand']; ?></td>
                        <td><?php echo $watch['ItemCondition']; ?></td>
                        <td><?php echo $watch['Color']; ?></td>
                        <td><?php echo $watch['TimeRange']; ?></td>
                        <td><?php echo $watch['StartPrice']; ?></td>
                        <td><?php echo $watch['BidPrice']; ?></td>
                        <td><?php echo $watch['SellerID']; ?></td>
                        <td><a
                            href="admin.php?delete=<?php echo $watch['WatchID']; ?>&type=watch"
                            class="btn-delete"
                            onclick="return confirm('Are you sure?')"
                            >Delete</a
                        ></td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>

        <!-- Speakers Table -->
        <h2 class="text-center">Speakers Table</h2>
        <table class="custom-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Brand</th>
                    <th>Condition</th>
                    <th>Color</th>
                    <th>Time Range</th>
                    <th>Start Price</th>
                    <th>Bid Price</th>
                    <th>Seller ID</th>
                    <th>Delete</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($speaker = $speakersResult->fetch_assoc()) { ?>
                    <tr>
                        <td><?php echo $speaker['SpeakerID']; ?></td>
                        <td><?php echo $speaker['Name']; ?></td>
                        <td><?php echo $speaker['Brand']; ?></td>
                        <td><?php echo $speaker['ItemCondition']; ?></td>
                        <td><?php echo $speaker['Color']; ?></td>
                        <td><?php echo $speaker['TimeRange']; ?></td>
                        <td><?php echo $speaker['StartPrice']; ?></td>
                        <td><?php echo $speaker['BidPrice']; ?></td>
                        <td><?php echo $speaker['SellerID']; ?></td>
                        <td><a
                            href="admin.php?delete=<?php echo $speaker['SpeakerID']; ?>&type=speaker"
                            class="btn-delete"
                            onclick="return confirm('Are you sure?')"
                            >Delete</a
                        ></td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>

        <!-- Cameras Table -->
        <h2 class="text-center">Cameras Table</h2>
        <table class="custom-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Brand</th>
                    <th>Condition</th>
                    <th>Color</th>
                    <th>Time Range</th>
                    <th>Start Price</th>
                    <th>Bid Price</th>
                    <th>Seller ID</th>
                    <th>Delete</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($camera = $camerasResult->fetch_assoc()) { ?>
                    <tr>
                        <td><?php echo $camera['CameraID']; ?></td>
                        <td><?php echo $camera['Name']; ?></td>
                        <td><?php echo $camera['Brand']; ?></td>
                        <td><?php echo $camera['ItemCondition']; ?></td>
                        <td><?php echo $camera['Color']; ?></td>
                        <td><?php echo $camera['TimeRange']; ?></td>
                        <td><?php echo $camera['StartPrice']; ?></td>
                        <td><?php echo $camera['BidPrice']; ?></td>
                        <td><?php echo $camera['SellerID']; ?></td>
                        <td><a
                            href="admin.php?delete=<?php echo $camera['CameraID']; ?>&type=camera"
                            class="btn-delete"
                            onclick="return confirm('Are you sure?')"
                            >Delete</a
                        ></td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>

        <!-- Accessories Table -->
        <h2 class="text-center">Accessories Table</h2>
        <table class="custom-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Brand</th>
                    <th>Condition</th>
                    <th>Color</th>
                    <th>Time Range</th>
                    <th>Start Price</th>
                    <th>Bid Price</th>
                    <th>Seller ID</th>
                    <th>Delete</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($accessory = $accessoriesResult->fetch_assoc()) { ?>
                    <tr>
                        <td><?php echo $accessory['AccessoryID']; ?></td>
                        <td><?php echo $accessory['Name']; ?></td>
                        <td><?php echo $accessory['Brand']; ?></td>
                        <td><?php echo $accessory['ItemCondition']; ?></td>
                        <td><?php echo $accessory['Color']; ?></td>
                        <td><?php echo $accessory['TimeRange']; ?></td>
                        <td><?php echo $accessory['StartPrice']; ?></td>
                        <td><?php echo $accessory['BidPrice']; ?></td>
                        <td><?php echo $accessory['SellerID']; ?></td>
                        <td><a
                            href="admin.php?delete=<?php echo $accessory['AccessoryID']; ?>&type=accessory"
                            class="btn-delete"
                            onclick="return confirm('Are you sure?')"
                            >Delete</a
                        ></td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>

        <!-- Sellers Table -->
        <h2 class="text-center">Sellers Table</h2>
        <table class="custom-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Address</th>
                    <th>Delete</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($seller = $sellersResult->fetch_assoc()) { ?>
                    <tr>
                        <td><?php echo $seller['SellerID']; ?></td>
                        <td><?php echo $seller['Username']; ?></td>
                        <td><?php echo $seller['Email']; ?></td>
                        <td><?php echo $seller['Address']; ?></td>
                        <td><a
                            href="admin.php?delete=<?php echo $seller['SellerID']; ?>&type=seller"
                            class="btn-delete"
                            onclick="return confirm('Are you sure?')"
                            >Delete</a
                        ></td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>

        <!-- Users Table -->
        <h2 class="text-center">Users Table</h2>
        <table class="custom-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Delete</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($user = $usersResult->fetch_assoc()) { ?>
                    <tr>
                        <td><?php echo $user['id']; ?></td>
                        <td><?php echo $user['username']; ?></td>
                        <td><?php echo $user['email']; ?></td>
                        <td><a
                            href="admin.php?delete=<?php echo $user['id']; ?>&type=user"
                            class="btn-delete"
                            onclick="return confirm('Are you sure?')"
                            >Delete</a
                        ></td>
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
