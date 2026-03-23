<?php
include 'config.php';

if(!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$provider_id = intval($_GET['id']);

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

// Get reviews
$reviews_query = "SELECT r.*, c.name as customer_name FROM reviews r 
                  JOIN customers c ON r.customer_id = c.id 
                  WHERE r.provider_id = ? 
                  ORDER BY r.created_at DESC LIMIT 10";
$reviews_stmt = $conn->prepare($reviews_query);
$reviews_stmt->bind_param("i", $provider_id);
$reviews_stmt->execute();
$reviews_result = $reviews_stmt->get_result();

// Get ratings stats
$rating_query = "SELECT AVG(rating) as avg_rating, COUNT(*) as total_reviews FROM reviews WHERE provider_id = ?";
$rating_stmt = $conn->prepare($rating_query);
$rating_stmt->bind_param("i", $provider_id);
$rating_stmt->execute();
$rating_data = $rating_stmt->get_result()->fetch_assoc();
$avg_rating = $rating_data['avg_rating'] ? round($rating_data['avg_rating'], 1) : 0;
$total_reviews = $rating_data['total_reviews'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($provider['name']); ?> - Vellore Service Finder</title>
    <link rel="stylesheet" href="css/main.css">
    <link rel="stylesheet" href="css/profile.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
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
            <!-- PROVIDER HEADER -->
            <div class="provider-header">
                <div class="provider-info-main">
                    <h1><?php echo htmlspecialchars($provider['name']); ?></h1>
                    <p class="service-type"><?php echo htmlspecialchars($provider['service_type']); ?></p>
                    <div class="rating-display">
                        <div class="rating">
                            <?php
                            for($i = 1; $i <= 5; $i++) {
                                if($i <= $avg_rating) {
                                    echo '<i class="fas fa-star"></i>';
                                } else {
                                    echo '<i class="far fa-star"></i>';
                                }
                            }
                            ?>
                        </div>
                        <span><?php echo $avg_rating; ?> out of 5 (<?php echo $total_reviews; ?> reviews)</span>
                    </div>
                </div>
                <?php if(isset($_SESSION['customer_id'])): ?>
                    <a href="booking.php?provider_id=<?php echo $provider['id']; ?>" class="btn btn-primary btn-large">
                        <i class="fas fa-calendar-check"></i> Book Now
                    </a>
                <?php else: ?>
                    <a href="login-customer.php" class="btn btn-primary btn-large">
                        <i class="fas fa-calendar-check"></i> Book Now
                    </a>
                <?php endif; ?>
            </div>

            <!-- DETAILS GRID -->
            <div class="details-grid">
                <!-- MAIN INFO -->
                <div class="main-column">
                    <!-- ABOUT SECTION -->
                    <div class="section">
                        <h2>About</h2>
                        <div class="about-details">
                            <div class="detail-item">
                                <span class="label"><i class="fas fa-briefcase"></i> Experience</span>
                                <span class="value"><?php echo $provider['experience']; ?> years</span>
                            </div>
                            <div class="detail-item">
                                <span class="label"><i class="fas fa-map-marker-alt"></i> Location</span>
                                <span class="value"><?php echo htmlspecialchars($provider['location']); ?></span>
                            </div>
                            <div class="detail-item">
                                <span class="label"><i class="fas fa-phone"></i> Contact</span>
                                <span class="value"><?php echo htmlspecialchars($provider['phone']); ?></span>
                            </div>
                            <div class="detail-item">
                                <span class="label"><i class="fas fa-envelope"></i> Email</span>
                                <span class="value"><?php echo htmlspecialchars($provider['email']); ?></span>
                            </div>
                        </div>
                    </div>

                    <!-- DESCRIPTION SECTION -->
                    <div class="section">
                        <h2>Service Description</h2>
                        <p><?php echo nl2br(htmlspecialchars($provider['description'])); ?></p>
                    </div>

                    <!-- MAP SECTION -->
                    <div class="section">
                        <h2>Service Location</h2>
                        <div id="map"></div>
                    </div>

                    <!-- REVIEWS SECTION -->
                    <div class="section">
                        <h2>Reviews (<?php echo $total_reviews; ?>)</h2>
                        <?php if($reviews_result->num_rows > 0): ?>
                        <div class="reviews-list">
                        <?php while($review = $reviews_result->fetch_assoc()): ?>
                        <div class="review-item">
                        <div class="review-header">
                        <div>
                        <h4><?php echo htmlspecialchars($review['customer_name']); ?></h4>
                        <div class="review-rating">
                        <?php
                        for($i = 1; $i <= 5; $i++) {
                        if($i <= $review['rating']) {
                        echo '<i class="fas fa-star"></i>';
                        } else {
                        echo '<i class="far fa-star"></i>';
                        }
                        }
                        ?>
                        </div>
                        </div>
                        <span class="review-date"><?php echo date('M d, Y', strtotime($review['created_at'])); ?></span>
                        </div>
                        <p class="review-comment"><?php echo nl2br(htmlspecialchars($review['comment'])); ?></p>
                        </div>
                        <?php endwhile; ?>
                        </div>
                        <?php else: ?>
                        <p class="no-reviews">No reviews yet. Be the first to review this provider!</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- FOOTER -->
    <footer class="footer">
        <div class="footer-container">
            <div class="footer-bottom">
                <p>&copy; 2026 Vellore Service Finder. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        // Initialize map
        let map = L.map('map').setView([<?php echo $provider['latitude']; ?>, <?php echo $provider['longitude']; ?>], 15);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors',
            maxZoom: 19
        }).addTo(map);

        // Add marker
        L.marker([<?php echo $provider['latitude']; ?>, <?php echo $provider['longitude']; ?>])
            .addTo(map)
            .bindPopup('<b><?php echo htmlspecialchars($provider['name']); ?></b><br><?php echo htmlspecialchars($provider['location']); ?>');
    </script>

    <script src="js/main.js"></script>
</body>
</html>