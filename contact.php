<?php
include 'config.php';

$error = '';
$success = '';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $message = trim($_POST['message']);

    if(empty($name) || empty($email) || empty($message)) {
        $error = "Please fill all fields";
    } else {
        // Insert contact message
        $insert_query = "INSERT INTO contact_messages (name, email, message) VALUES (?, ?, ?)";
        $insert_stmt = $conn->prepare($insert_query);
        $insert_stmt->bind_param("sss", $name, $email, $message);

        if($insert_stmt->execute()) {
            $success = "Thank you for contacting us! We'll get back to you soon.";
        } else {
            $error = "Failed to send message. Please try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact - Vellore Service Finder</title>
    <link rel="stylesheet" href="css/main.css">
    <link rel="stylesheet" href="css/contact.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <!-- HEADER -->
    <header class="header">
        <div class="header-container">
            <a href="index.php" class="logo">
                <i class="fas fa-tools"></i>
                Vellore Service Finder
            </a>
            <nav>
                <ul class="nav-menu">
                    <li><a href="index.php">Home</a></li>
                    <li><a href="services.php">Services</a></li>
                    <li><a href="contact.php">Contact</a></li>
                    <?php if(isset($_SESSION['customer_id'])): ?>
                        <li><a href="customer/dashboard.php">My Bookings</a></li>
                        <li><a href="logout.php" class="btn-login" style="padding: 8px 15px;">Logout</a></li>
                    <?php else: ?>
                        <li><a href="login-customer.php" class="btn-login">Login</a></li>
                    <?php endif; ?>
                </ul>
            </nav>
        </div>
    </header>

    <!-- MAIN CONTENT -->
    <div class="content">
        <div class="container">
            <!-- PAGE HEADER -->
            <div class="contact-header">
                <h1>Contact Us</h1>
                <p>Have questions? We'd love to hear from you. Send us a message!</p>
            </div>

            <div class="contact-wrapper">
                <!-- CONTACT INFO -->
                <div class="contact-info">
                    <h2>Get In Touch</h2>
                    <div class="info-items">
                        <div class="info-item">
                            <div class="icon">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>
                            <div>
                                <h3>Location</h3>
                                <p>Vellore, Tamil Nadu, India</p>
                            </div>
                        </div>
                        <div class="info-item">
                            <div class="icon">
                                <i class="fas fa-phone"></i>
                            </div>
                            <div>
                                <h3>Phone</h3>
                                <p>+91-9876-543-210</p>
                            </div>
                        </div>
                        <div class="info-item">
                            <div class="icon">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <div>
                                <h3>Email</h3>
                                <p>info@velloreservices.com</p>
                            </div>
                        </div>
                        <div class="info-item">
                            <div class="icon">
                                <i class="fas fa-clock"></i>
                            </div>
                            <div>
                                <h3>Business Hours</h3>
                                <p>Mon - Sun: 9:00 AM - 9:00 PM</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- CONTACT FORM -->
                <div class="contact-form-wrapper">
                    <h2>Send Us a Message</h2>

                    <?php if($error): ?>
                        <div class="error-message">
                            <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                        </div>
                    <?php endif; ?>

                    <?php if($success): ?>
                        <div class="success-message">
                            <i class="fas fa-check-circle"></i> <?php echo $success; ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST" class="contact-form">
                        <div class="form-group">
                            <label for="name">Your Name</label>
                            <input type="text" id="name" name="name" required placeholder="Full name">
                        </div>

                        <div class="form-group">
                            <label for="email">Your Email</label>
                            <input type="email" id="email" name="email" required placeholder="email@example.com">
                        </div>

                        <div class="form-group">
                            <label for="message">Message</label>
                            <textarea id="message" name="message" required rows="5" 
                                      placeholder="Tell us how we can help..."></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary btn-block">
                            <i class="fas fa-paper-plane"></i> Send Message
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- FOOTER -->
    <footer class="footer">
        <div class="footer-container">
            <div class="footer-content">
                <div class="footer-section">
                    <h4>About Us</h4>
                    <p>Vellore Service Finder connects you with trusted local service providers.</p>
                </div>
                <div class="footer-section">
                    <h4>Quick Links</h4>
                    <ul>
                        <li><a href="index.php">Home</a></li>
                        <li><a href="services.php">Services</a></li>
                        <li><a href="contact.php">Contact</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h4>Contact</h4>
                    <p>Email: info@velloreservices.com</p>
                    <p>Phone: +91-9876-543-210</p>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy;<b>2026 Vellore Service Finder. All rights reserved.</b></p>
            </div>
        </div>
    </footer>

    <script src="js/main.js"></script>
</body>
</html>