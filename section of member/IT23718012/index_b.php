<?php
include 'db.php';


$id = 0;
$email = '';
$message = '';
$update = false;

// Save new feedback
if (isset($_POST['save'])) {
    $email = $_POST['email'];
    $message = $_POST['message'];

    $sql = "INSERT INTO feedback (email, message) VALUES (?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $email, $message);

    if ($stmt->execute()) {
        echo "Feedback saved successfully!";
    } else {
        echo "Error: " . $stmt->error;
    }
}

// Edit feedback
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $update = true;
    $result = $conn->query("SELECT * FROM feedback WHERE id=$id");

    if ($result->num_rows) {
        $row = $result->fetch_assoc();
        $email = $row['email'];
        $message = $row['message'];
    }
}

// Update feedback
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $email = $_POST['email'];
    $message = $_POST['message'];

    $sql = "UPDATE feedback SET email=?, message=? WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssi", $email, $message, $id);

    if ($stmt->execute()) {
        echo "Feedback updated successfully!";
    } else {
        echo "Error: " . $stmt->error;
    }
}

// Delete feedback
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM feedback WHERE id=$id");
    echo "Feedback deleted successfully!";
}

// Fetch all feedback messages
$result = $conn->query("SELECT * FROM feedback");
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Home Page Buyer</title>
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css"
    />
    <link rel="icon" type="image/x-icon" href="img/bidzone-logo.jpg" />
    <link rel="stylesheet" href="css/styles.css" />

    <style>
      .container {
        max-width: 900px;
        margin: 20px auto;
      }

      h2 {
        text-align: center;
        color: #333;
      }

      form {
        background-color: #f9f9f9;
        padding: 20px;
        border: 1px solid #ddd;
        border-radius: 5px;
        margin-bottom: 20px;
      }

      form div {
        margin-bottom: 15px;
      }

      form label {
        font-weight: bold;
      }

      form input,
      form textarea {
        width: 100%;
        padding: 10px;
        border: 1px solid #ccc;
        border-radius: 4px;
      }

      form button {
        background-color: #4caf50;
        color: white;
        border: none;
        padding: 10px 20px;
        cursor: pointer;
        border-radius: 4px;
      }

      form button:hover {
        background-color: #45a049;
      }

      table,
      th,
      td {
        border: 1px solid #ddd;
        padding: 8px;
      }

      th {
        background-color: #f2f2f2;
        text-align: left;
      }

      a {
        color: #4caf50;
        text-decoration: none;
      }

      a:hover {
        text-decoration: underline;
      }
    </style>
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

    <br />

    <!-- Carousel Start -->
    <div class="carousel-container">
      <div class="carousel">
        <div class="carousel-slides">
          <!-- Slide 1 -->
          <div class="carousel-item active">
            <img
              src="img/carousel-1.jpg"
              alt="Laptops"
              class="carousel-image"
            />
            <div class="carousel-caption">
              <h1>Laptops</h1>
              <p>
                Laptops are portable computers that combine the functionality of
                a desktop with the convenience of mobility, featuring a built-in
                keyboard, screen, and battery.
              </p>
            </div>
          </div>

          <!-- Slide 2 -->
          <div class="carousel-item">
            <img
              src="img/carousel-2.jpg"
              alt="Cameras"
              class="carousel-image"
            />
            <div class="carousel-caption">
              <h1>Cameras</h1>
              <p>
                DSLRs, GoPros, and drone cameras are advanced imaging devices
                that cater to diverse photography and videography needs.
              </p>
            </div>
          </div>

          <!-- Slide 3 -->
          <div class="carousel-item">
            <img
              src="img/carousel-3.jpg"
              alt="Mobile Phones"
              class="carousel-image"
            />
            <div class="carousel-caption">
              <h1>Mobile Phones</h1>
              <p>
                A mobile phone is a portable communication device that allows
                users to make calls, send messages, and access the internet.
              </p>
            </div>
          </div>
        </div>

        <!-- Indicators -->
        <div class="carousel-indicators">
          <span class="indicator active" data-slide-to="0"></span>
          <span class="indicator" data-slide-to="1"></span>
          <span class="indicator" data-slide-to="2"></span>
        </div>
      </div>
    </div>
    <!-- Carousel End -->

    <!-- Featured Start -->
    <div class="featured-section">
      <div class="featured-row">
        <div class="featured-col">
          <div class="featured-item">
            <h1 class="fa fa-check text-primary"></h1>
            <h5 class="featured-title">Quality Product</h5>
          </div>
        </div>
        <div class="featured-col">
          <div class="featured-item">
            <h1 class="fa fa-shipping-fast text-primary"></h1>
            <h5 class="featured-title">Free Shipping</h5>
          </div>
        </div>
        <div class="featured-col">
          <div class="featured-item">
            <h1 class="fas fa-exchange-alt text-primary"></h1>
            <h5 class="featured-title">14-Day Return</h5>
          </div>
        </div>
        <div class="featured-col">
          <div class="featured-item">
            <h1 class="fa fa-phone-volume text-primary"></h1>
            <h5 class="featured-title">24/7 Support</h5>
          </div>
        </div>
      </div>
    </div>
    <!-- Featured End -->

    <!-- Categories Start -->
    <div class="categories-section">
      <h2 class="section-title">Categories</h2>
      <div class="categories-row">
        <div class="categories-col">
          <a class="text-decoration-none" href="phones.php">
            <div class="cat-item">
              <img class="cat-image" src="img/cat-1.jpg" alt="Mobile Phones" />
              <div class="cat-info">
                <h6>Mobile Phones</h6>
                <small class="text-body">Best Products</small>
              </div>
            </div>
          </a>
        </div>

        <div class="categories-col">
          <a class="text-decoration-none" href="laptops.php">
            <div class="cat-item">
              <img class="cat-image" src="img/cat-2.jpg" alt="Laptops" />
              <div class="cat-info">
                <h6>Laptop</h6>
                <small class="text-body">Best Products</small>
              </div>
            </div>
          </a>
        </div>

        <div class="categories-col">
          <a class="text-decoration-none" href="watches.php">
            <div class="cat-item">
              <img class="cat-image" src="img/cat-3.jpg" alt="Watches" />
              <div class="cat-info">
                <h6>Watch</h6>
                <small class="text-body">Best Products</small>
              </div>
            </div>
          </a>
        </div>

        <div class="categories-col">
          <a class="text-decoration-none" href="camera.php">
            <div class="cat-item">
              <img class="cat-image" src="img/cat-4.jpg" alt="Cameras" />
              <div class="cat-info">
                <h6>Cameras</h6>
                <small class="text-body">Best Products</small>
              </div>
            </div>
          </a>
        </div>

        <div class="categories-col">
          <a class="text-decoration-none" href="speakers.php">
            <div class="cat-item">
              <img class="cat-image" src="img/cat-5.jpg" alt="Speakers" />
              <div class="cat-info">
                <h6>Speakers</h6>
                <small class="text-body">Best Products</small>
              </div>
            </div>
          </a>
        </div>

        <div class="categories-col">
          <a class="text-decoration-none" href="accessories.php">
            <div class="cat-item">
              <img
                class="cat-image"
                src="img/cat-6.jpg"
                alt="Laptop Accessories"
              />
              <div class="cat-info">
                <h6>Laptop Accessories</h6>
                <small class="text-body">Best Products</small>
              </div>
            </div>
          </a>
        </div>
      </div>
    </div>
    <!-- Categories End -->

    <!-- Products Start -->
    <div class="products-section">
      <h2 class="section-title">Best Sell Products</h2>
      <div class="products-grid">
        <div class="product-item-1">
          <div class="product-img">
            <img src="img/product-1.jpg" alt="Sony alpha a7 iv" />
          </div>
          <div class="product-info">
            <h6>Sony alpha a7 iv</h6>
            <div class="product-price">
              <h5>$2699.00</h5>
              <h6 class="text-muted"><del>$2899.00</del></h6>
            </div>
            <div class="product-rating">
              <small class="fa fa-star text-primary"></small>
              <small class="fa fa-star text-primary"></small>
              <small class="fa fa-star text-primary"></small>
              <small class="fa fa-star text-primary"></small>
              <small class="fa fa-star text-primary"></small>
              <small>(59)</small>
            </div>
          </div>
        </div>

        <div class="product-item-1">
          <div class="product-img">
            <img src="img/2.jpg" alt="Apple 15 Pro" />
          </div>
          <div class="product-info">
            <h6>Apple 15 Pro</h6>
            <div class="product-price">
              <h5>$1000.00</h5>
              <h6 class="text-muted"><del>$1150.00</del></h6>
            </div>
            <div class="product-rating">
              <small class="fa fa-star text-primary"></small>
              <small class="fa fa-star text-primary"></small>
              <small class="fa fa-star text-primary"></small>
              <small class="fa fa-star text-primary"></small>
              <small class="fa fa-star-half-alt text-primary"></small>
              <small>(67)</small>
            </div>
          </div>
        </div>

        <div class="product-item-1">
          <div class="product-img">
            <img src="img/l2.jpg" alt="Dell XPS 13" />
          </div>
          <div class="product-info">
            <h6>Dell XPS 13</h6>
            <div class="product-price">
              <h5>$1200.00</h5>
              <h6 class="text-muted"><del>$1350.00</del></h6>
            </div>
            <div class="product-rating">
              <small class="fa fa-star text-primary"></small>
              <small class="fa fa-star text-primary"></small>
              <small class="fa fa-star text-primary"></small>
              <small class="fa fa-star-half-alt text-primary"></small>
              <small class="far fa-star text-primary"></small>
              <small>(39)</small>
            </div>
          </div>
        </div>

        <div class="product-item-1">
          <div class="product-img">
            <img src="img/s2.jpg" alt="JBL Flip 6" />
          </div>
          <div class="product-info">
            <h6>JBL Flip 6</h6>
            <div class="product-price">
              <h5>$129.00</h5>
              <h6 class="text-muted"><del>$149.00</del></h6>
            </div>
            <div class="product-rating">
              <small class="fa fa-star text-primary"></small>
              <small class="fa fa-star text-primary"></small>
              <small class="fa fa-star text-primary"></small>
              <small class="far fa-star text-primary"></small>
              <small class="far fa-star text-primary"></small>
              <small>(43)</small>
            </div>
          </div>
        </div>

        <div class="product-item-1">
          <div class="product-img">
            <img src="img/product-5.jpg" alt="DJI Phantom 4" />
          </div>
          <div class="product-info">
            <h6>DJI Phantom 4</h6>
            <div class="product-price">
              <h5>$1750.00</h5>
              <h6 class="text-muted"><del>$1886.00</del></h6>
            </div>
            <div class="product-rating">
              <small class="fa fa-star text-primary"></small>
              <small class="fa fa-star text-primary"></small>
              <small class="fa fa-star text-primary"></small>
              <small class="fa fa-star text-primary"></small>
              <small class="fa fa-star text-primary"></small>
              <small>(12)</small>
            </div>
          </div>
        </div>

        <div class="product-item-1">
          <div class="product-img">
            <img src="img/product-6.jpg" alt="Apple Watch Series 10" />
          </div>
          <div class="product-info">
            <h6>Apple Watch Series 10</h6>
            <div class="product-price">
              <h5>$365.00</h5>
              <h6 class="text-muted"><del>$385.00</del></h6>
            </div>
            <div class="product-rating">
              <small class="fa fa-star text-primary"></small>
              <small class="fa fa-star text-primary"></small>
              <small class="fa fa-star text-primary"></small>
              <small class="fa fa-star text-primary"></small>
              <small class="fa fa-star-half-alt text-primary"></small>
              <small>(27)</small>
            </div>
          </div>
        </div>

        <div class="product-item-1">
          <div class="product-img">
            <img src="img/a6.jpg" alt="Magic Keyboard" />
          </div>
          <div class="product-info">
            <h6>Magic Keyboard</h6>
            <div class="product-price">
              <h5>$185.00</h5>
              <h6 class="text-muted"><del>$200.00</del></h6>
            </div>
            <div class="product-rating">
              <small class="fa fa-star text-primary"></small>
              <small class="fa fa-star text-primary"></small>
              <small class="fa fa-star text-primary"></small>
              <small class="fa fa-star-half-alt text-primary"></small>
              <small class="far fa-star text-primary"></small>
              <small>(17)</small>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- Products End -->

    <!-- Vendor Carousel Start -->
    <div class="carousel2-container">
      <div class="carousel2-wrapper" id="vendor-carousel2">
        <div class="carousel2-item">
          <img src="img/vendor-1.jpg" alt="Vendor 1" />
        </div>
        <div class="carousel2-item">
          <img src="img/vendor-2.jpg" alt="Vendor 2" />
        </div>
        <div class="carousel2-item">
          <img src="img/vendor-3.jpg" alt="Vendor 3" />
        </div>
        <div class="carousel2-item">
          <img src="img/vendor-4.jpg" alt="Vendor 4" />
        </div>
        <div class="carousel2-item">
          <img src="img/vendor-5.jpg" alt="Vendor 5" />
        </div>
        <div class="carousel2-item">
          <img src="img/vendor-6.jpg" alt="Vendor 6" />
        </div>
        <div class="carousel2-item">
          <img src="img/vendor-7.jpg" alt="Vendor 7" />
        </div>
        <div class="carousel2-item">
          <img src="img/vendor-8.jpg" alt="Vendor 8" />
        </div>
      </div>

      <!-- Arrows for navigation -->
      <button class="carousel2-prev" onclick="prevSlide()">&#10094;</button>
      <button class="carousel2-next" onclick="nextSlide()">&#10095;</button>
    </div>
    <!-- Vendor Carousel End -->

    <div class="container">
      <h2>
        <?php echo $update ? 'Edit' : 'Add'; ?>
        Feedback For The Site
      </h2>

      <!-- Form for Creating and Updating Messages -->
      <form method="POST" action="index_b.php">
        <input type="hidden" name="id" value="<?php echo $id; ?>" />
        <div>
          <label>Email</label>
          <input
            type="email"
            name="email"
            value="<?php echo $email; ?>"
            required
          />
        </div>
        <div>
          <label>Message</label>
          <textarea name="message" required><?php echo $message; ?></textarea>
        </div>
        <?php if ($update): ?>
        <button type="submit" name="update">Update</button>
        <?php else: ?>
        <button type="submit" name="save">Save</button>
        <?php endif; ?>
      </form>

      <!-- Table to Display Records -->
      <h2>Feedback Messages</h2>
      <table class="tbl">
        <thead>
          <tr>
            <th>Email</th>
            <th>Message</th>
            <th>Edit</th>
            <th>Delete</th>
          </tr>
        </thead>
        <tbody>
          <?php while ($row = $result->fetch_assoc()) { ?>
          <tr>
            <td><?php echo $row['email']; ?></td>
            <td><?php echo $row['message']; ?></td>
            <td>
              <a
                href="index_b.php?edit=<?php echo $row['id']; ?>"
                class="btn-edit"
                >Edit</a
              >
            </td>
            <td>
              <a
                href="index_b.php?delete=<?php echo $row['id']; ?>"
                class="btn-delete"
                onclick="return confirm('Are you sure?')"
                >Delete</a
              >
            </td>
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

