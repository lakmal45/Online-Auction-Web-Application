<?php
include 'db.php';

$id = 0;
$name = '';
$email = '';
$subject = '';
$message = '';
$update = false;

if (isset($_POST['save'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $subject = $_POST['subject'];
    $message = $_POST['message'];

    $sql = "INSERT INTO contact (name, email, subject, message) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssss", $name, $email, $subject, $message);

    if ($stmt->execute()) {
        echo "<script>alert('Message saved successfully!');</script>";
    } else {
        echo "<script>alert('Error: " . $stmt->error . "');</script>";
    }
}

if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $update = true;
    $result = $conn->query("SELECT * FROM contact WHERE id=$id");

    if ($result->num_rows) {
        $row = $result->fetch_assoc();
        $name = $row['name'];
        $email = $row['email'];
        $subject = $row['subject'];
        $message = $row['message'];
    }
}

if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $subject = $_POST['subject'];
    $message = $_POST['message'];

    $sql = "UPDATE contact SET name=?, email=?, subject=?, message=? WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssi", $name, $email, $subject, $message, $id);

    if ($stmt->execute()) {
        echo "<script>alert('Message updated successfully!');</script>";
    } else {
        echo "<script>alert('Error: " . $stmt->error . "');</script>";
    }
}

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM contact WHERE id=$id");
    echo "<script>alert('Message deleted successfully!');</script>";
}

$result = $conn->query("SELECT * FROM contact");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Contact Management</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" />
    <link rel="icon" type="image/x-icon" href="img/bidzone-logo.jpg" />
    <link rel="stylesheet" href="css/styles.css" />
    <link rel="stylesheet" href="css/contact.css" />
</head>

<body>
    <!-- Navbar Start -->
    <div class="navbar">
        <div class="logo">
            <a href="#">
                <span class="brand-primary">BID</span>
                <span class="brand-secondary">ZONE</span>
            </a>
        </div>

        <nav class="nav-links">
            <a href="index.html">Home</a>
            <a href="gphones.php">Shop</a>
            <a href="about.html">About</a>
            <a href="contact.php">Contact</a>
        </nav>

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
    <!-- Navbar End -->

    <div class="container">
        <h2><?php echo $update ? 'Edit' : 'Add'; ?> Contact Message</h2>

        <!-- Form for Creating and Updating Messages -->
        <form method="POST" action="contact.php">
            <input type="hidden" name="id" value="<?php echo $id; ?>">
            <div>
                <label>Name</label>
                <input type="text" name="name" value="<?php echo $name; ?>" required>
            </div>
            <div>
                <label>Email</label>
                <input type="email" name="email" value="<?php echo $email; ?>" required>
            </div>
            <div>
                <label>Subject</label>
                <input type="text" name="subject" value="<?php echo $subject; ?>" required>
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
        <h2>Contact Messages</h2>
        <table class="tbl">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Subject</th>
                    <th>Message</th>
                    <th>Edit</th>
                    <th>Delete</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()) { ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo $row['name']; ?></td>
                        <td><?php echo $row['email']; ?></td>
                        <td><?php echo $row['subject']; ?></td>
                        <td><?php echo $row['message']; ?></td>
                        <td>
                            <a href="contact.php?edit=<?php echo $row['id']; ?>" class="btn-edit">Edit</a>
                        </td>
                        <td>
                            <a href="contact.php?delete=<?php echo $row['id']; ?>" class="btn-delete" onclick="return confirm('Are you sure?')">Delete</a>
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
                <p>Online auction system is a web-based platform where sellers sell their products and buyers bid for the items they want to buy.</p>
                <p><i class="fa fa-map-marker-alt"></i> 123, Jayasiri Road, Malabe</p>
                <p><i class="fa fa-envelope"></i> bidzone@gmail.com</p>
                <p><i class="fa fa-phone-alt"></i> 0771239876</p>
            </div>
            <div class="footer-col">
                <h5 class="footer-title">Quick Shop</h5>
                <ul>
                    <li><a href="index.html"><i class="fa fa-angle-right"></i> Home</a></li>
                    <li><a href="gphones.php"><i class="fa fa-angle-right"></i> Our Shop</a></li>
                    <li><a href="contact.php"><i class="fa fa-angle-right"></i> Contact Us</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h5 class="footer-title">My Account</h5>
                <ul>
                    <li><a href="index.html"><i class="fa fa-angle-right"></i> Home</a></li>
                    <li><a href="gphones.php"><i class="fa fa-angle-right"></i> Our Shop</a></li>
                    <li><a href="contact.php"><i class="fa fa-angle-right"></i> Contact Us</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h5 class="footer-title">Newsletter</h5>
                <p>Subscribe to our newsletter for the latest updates.</p>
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
</body>

</html>
