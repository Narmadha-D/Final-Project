<?php
include 'config.php';

$keyword = isset($_GET['keyword']) ? trim($_GET['keyword']) : '';
$service = isset($_GET['service']) ? trim($_GET['service']) : '';
$location = isset($_GET['location']) ? trim($_GET['location']) : '';

// Build query
$query = "SELECT * FROM providers WHERE is_approved = 1";
$params = array();
$types = "";

if(!empty($service)) {
    $query .= " AND service_type = ?";
    $params[] = $service;
    $types .= "s";
}

if(!empty($keyword)) {
    $query .= " AND (name LIKE ? OR description LIKE ?)";
    $search_term = "%$keyword%";
    $params[] = $search_term;
    $params[] = $search_term;
    $types .= "ss";
}

if(!empty($location)) {
    $query .= " AND location LIKE ?";
    $params[] = "%$location%";
    $types .= "s";
}

$query .= " ORDER BY name ASC";

$stmt = $conn->prepare($query);
if(!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Results - Vellore Service Finder</title>
    <link rel="stylesheet" href="css/main.css">
    <link rel="stylesheet" href="css/search.css">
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
            <!-- SEARCH HEADER -->
            <div class="search-header">
                <h1>Search Results</h1>
                <p>
                    <?php 
                    if(!empty($service)) {
                        echo "Showing results for: <strong>" . htmlspecialchars($service) . "</strong>";
                    } elseif(!empty($keyword)) {
                        echo "Showing results for: <strong>" . htmlspecialchars($keyword) . "</strong>";
                    } else {
                        echo "All Available Providers";
                    }
                    ?>
                </p>
            </div>

            <!-- SEARCH FILTERS -->
            <div class="search-filters">
                <form method="GET" class="filter-form">
                    <div class="filter-group">
                        <input type="text" name="keyword" placeholder="Search by name or description" 
                               value="<?php echo htmlspecialchars($keyword); ?>">
                    </div>
                    <div class="filter-group">
                        <select name="location">
                            <option value="">All Locations</option>
                            <option value="Vellore" <?php if($location == 'Vellore') echo 'selected'; ?>>Vellore</option>
                            <option value="Katpadi" <?php if($location == 'Katpadi') echo 'selected'; ?>>Katpadi</option>
                            <option value="Aani" <?php if($location == 'Aani') echo 'selected'; ?>>Aani</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary">Filter</button>
                </form>
            </div>

            <!-- PROVIDERS LIST -->
            <?php if($result->num_rows > 0): ?>
                <div class="providers-list">
                    <?php
                    while($provider = $result->fetch_assoc()):
                        // Get average rating
                        $rating_query = "SELECT AVG(rating) as avg_rating, COUNT(*) as total_reviews FROM reviews WHERE provider_id = ?";
                        $rating_stmt = $conn->prepare($rating_query);
                        $rating_stmt->bind_param("i", $provider['id']);
                        $rating_stmt->execute();
                        $rating_result = $rating_stmt->get_result();
                        $rating_data = $rating_result->fetch_assoc();
                        $avg_rating = $rating_data['avg_rating'] ? round($rating_data['avg_rating'], 1) : 0;
                        $total_reviews = $rating_data['total_reviews'];
                    ?>
                        <div class="provider-item">
                            <div class="provider-details">
                                <h3><?php echo htmlspecialchars($provider['name']); ?></h3>
                                <p class="service-badge"><?php echo htmlspecialchars($provider['service_type']); ?></p>
                                <div class="provider-meta">
                                    <span><i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($provider['location']); ?></span>
                                    <span><i class="fas fa-briefcase"></i> <?php echo $provider['experience']; ?> years experience</span>
                                </div>
                                <p class="description"><?php echo htmlspecialchars($provider['description']); ?></p>
                            </div>
                            <div class="provider-actions">
                                <div class="rating-section">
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
                                    <span class="rating-text"><?php echo $avg_rating; ?> (<?php echo $total_reviews; ?> reviews)</span>
                                </div>
                                <div class="button-group">
                                    <a href="provider-profile.php?id=<?php echo $provider['id']; ?>" class="btn btn-secondary btn-small">View Profile</a>
                                    <?php if(isset($_SESSION['customer_id'])): ?>
                                        <a href="booking.php?provider_id=<?php echo $provider['id']; ?>" class="btn btn-primary btn-small">Book Now</a>
                                    <?php else: ?>
                                        <a href="login-customer.php" class="btn btn-primary btn-small">Book Now</a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
            <?php else: ?>
                <div class="no-results">
                    <i class="fas fa-search"></i>
                    <h2>No Providers Found</h2>
                    <p>Try adjusting your search criteria</p>
                    <a href="services.php" class="btn btn-primary">Browse All Services</a>
                </div>
            <?php endif; ?>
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

    <script src="js/main.js"></script>
</body>
</html>