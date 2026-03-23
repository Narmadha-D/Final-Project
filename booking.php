<?php
include 'config.php';

// Check if customer is logged in
if(!isset($_SESSION['customer_id'])) {
    header("Location: login-customer.php");
    exit;
}

$error = '';
$success = '';

// Get provider ID from URL
$provider_id = isset($_GET['provider_id']) ? intval($_GET['provider_id']) : 0;

if($provider_id == 0) {
    header("Location: index.php");
    exit;
}

// Get provider details
$provider_query = "SELECT * FROM providers WHERE id = ? AND is_approved = 1";
$provider_stmt = $conn->prepare($provider_query);
$provider_stmt->bind_param("i", $provider_id);
$provider_stmt->execute();
$provider_result = $provider_stmt->get_result();

if($provider_result->num_rows == 0) {
    header("Location: index.php");
    exit;
}

$provider = $provider_result->fetch_assoc();

// Handle booking submission
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $service_name = trim($_POST['service_name']);
    $booking_date = trim($_POST['booking_date']);
    $booking_time = trim($_POST['booking_time']);
    $address = trim($_POST['address']);
    $phone = trim($_POST['phone']);
    $customer_id = $_SESSION['customer_id'];

    // Validation
    if(empty($service_name) || empty($booking_date) || empty($booking_time) || empty($address) || empty($phone)) {
        $error = "Please fill all fields";
    } elseif(strlen($phone) != 10 || !is_numeric($phone)) {
        $error = "Phone number must be 10 digits";
    } else {
        // Booking date should be in future
        if(strtotime($booking_date) < strtotime(date('Y-m-d'))) {
            $error = "Please select a future date";
        } else {
            // Insert booking
            $insert_query = "INSERT INTO bookings (customer_id, provider_id, service_name, booking_date, booking_time, address, status) 
                            VALUES (?, ?, ?, ?, ?, ?, 'Pending')";
            $insert_stmt = $conn->prepare($insert_query);
            $insert_stmt->bind_param("iissis", $customer_id, $provider_id, $service_name, $booking_date, $booking_time, $address);

            if($insert_stmt->execute()) {
                $success = "Booking confirmed! Provider will review and accept shortly.";
                // Redirect after 2 seconds
                header("refresh:2;url=customer/dashboard.php");
            } else {
                $error = "Booking failed. Please try again.";
            }
        }
    }
}

// Get minimum date (today)
$min_date = date('Y-m-d');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Service - Vellore Service Finder</title>
    <link rel="stylesheet" href="css/main.css">
    <link rel="stylesheet" href="css/booking.css">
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
                    <li><a href="customer/dashboard.php">My Bookings</a></li>
                    <li><a href="logout.php" class="btn-login" style="padding: 8px 15px;">Logout</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- MAIN CONTENT -->
    <div class="content">
        <div class="container">
            <div class="booking-wrapper">
                <!-- PROVIDER INFO -->
                <div class="booking-provider">
                    <h3>Service Provider</h3>
                    <div class="provider-card">
                        <h2><?php echo htmlspecialchars($provider['name']); ?></h2>
                        <p class="service"><?php echo htmlspecialchars($provider['service_type']); ?></p>
                        <div class="provider-details">
                            <div class="detail">
                                <i class="fas fa-map-marker-alt"></i>
                                <span><?php echo htmlspecialchars($provider['location']); ?></span>
                            </div>
                            <div class="detail">
                                <i class="fas fa-briefcase"></i>
                                <span><?php echo $provider['experience']; ?> years experience</span>
                            </div>
                            <div class="detail">
                                <i class="fas fa-phone"></i>
                                <span><?php echo htmlspecialchars($provider['phone']); ?></span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- BOOKING FORM -->
                <div class="booking-form-wrapper">
                    <h2>Book Service</h2>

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

                    <form method="POST" class="booking-form">
                        <div class="form-group">
                            <label for="service_name">Service Name</label>
                            <input type="text" id="service_name" name="service_name" required 
                                   value="<?php echo htmlspecialchars($provider['service_type']); ?>" 
                                   placeholder="Service you need">
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="booking_date">Preferred Date</label>
                                <input type="date" id="booking_date" name="booking_date" required 
                                       min="<?php echo $min_date; ?>">
                            </div>

                            <div class="form-group">
                                <label for="booking_time">Preferred Time</label>
                                <input type="time" id="booking_time" name="booking_time" required>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="address">Service Address</label>
                            <textarea id="address" name="address" required rows="3" 
                                      placeholder="Enter the address where service is required"></textarea>
                        </div>

                        <div class="form-group">
                            <label for="phone">Your Phone Number</label>
                            <input type="tel" id="phone" name="phone" required 
                                   value="<?php echo isset($_SESSION['customer_phone']) ? htmlspecialchars($_SESSION['customer_phone']) : ''; ?>"
                                   placeholder="10 digit mobile number">
                        </div>

                        <button type="submit" class="btn btn-primary btn-block">
                            <i class="fas fa-calendar-check"></i> Confirm Booking
                        </button>

                        <a href="provider-profile.php?id=<?php echo $provider_id; ?>" class="btn btn-secondary btn-block">
                            <i class="fas fa-arrow-left"></i> Back to Profile
                        </a>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- FOOTER -->
    <footer class="footer">
        <div class="footer-container">
            <div class="footer-bottom">
                <p>&copy;<b style="color:black"> 2026 Vellore Service Finder. All rights reserved.</b></p>
            </div>
        </div>
    </footer>

    <script src="js/main.js"></script>
</body>
</html>