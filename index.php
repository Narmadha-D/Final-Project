<?php
include 'config.php';

// Get all services count
$services_query = "SELECT DISTINCT service_type FROM providers ORDER BY service_type";
$services_result = $conn->query($services_query);

// Get featured providers
$featured_query = "SELECT * FROM providers WHERE is_approved = 1 LIMIT 6";
$featured_result = $conn->query($featured_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vellore Service Finder - Find Local Services</title>
    <link rel="stylesheet" href="css/main.css">
    <link rel="stylesheet" href="css/home.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <!-- HEADER -->
    <header class="header">
        <div class="header-container">
            <a href="index.php" class="logo">
                <i class="fas fa-tools"></i>
                <b>Vellore Service Finder</b>
            </a>
            <nav>
                <ul class="nav-menu">
                    <li><a href="index.php">Home</a></li>
                    <li><a href="services.php">Services</a></li>
                    <li><a href="contact.php">Contact</a></li>
                    <?php if(isset($_SESSION['customer_id'])): ?>
                        <li><a href="customer/dashboard.php">My Bookings</a></li>
                        <li><a href="logout.php" class="btn-login" style="padding: 8px 15px;">Logout</a></li>
                    <?php elseif(isset($_SESSION['provider_id'])): ?>
                        <li><a href="provider/dashboard.php">My Jobs</a></li>
                        <li><a href="logout.php" class="btn-login" style="padding: 8px 15px;">Logout</a></li>
                    <?php elseif(isset($_SESSION['admin_id'])): ?>
                        <li><a href="admin/dashboard.php">Admin Panel</a></li>
                        <li><a href="logout.php" class="btn-login" style="padding: 8px 15px;">Logout</a></li>
                    <?php else: ?>
                        <li><a href="login-customer.php" class="btn-login">Login</a></li>
                        <li><a href="register-customer.php" class="btn-register">Register</a></li>
                    <?php endif; ?>
                </ul>
            </nav>
        </div>
    </header>

    <!-- MAIN CONTENT -->
    <div class="content">
        <!-- HERO SECTION -->
        <section class="hero">
            <div class="hero-content">
                <h1><b>Find & Book Services in Vellore</b></h1>
                <p><b>Professional local service providers at your fingertips</b></p>
                
                <!-- SEARCH BAR -->
                <form action="search.php" method="GET" class="search-form">
                    <div class="search-container">
                        <input type="text" name="keyword" placeholder="Search for services..." class="search-input">
                        <button type="submit" class="btn btn-primary search-btn">
                            <i class="fas fa-search"></i> Search
                        </button>
                    </div>
                </form>
            </div>
        </section>

        <!-- SERVICES SECTION -->
        <section class="services-section">
            <div class="container">
                <h2>Browse Services</h2>
                <p class="section-subtitle">Choose from our wide range of local services</p>
                
                <div class="services-grid">
                    <?php
                    $service_icons = [
                        'Plumbing' => 'fa-wrench',
                        'Electrician' => 'fa-lightbulb',
                        'AC Repair' => 'fa-snowflake',
                        'Home Cleaning' => 'fa-broom',
                        'Beauty Service' => 'fa-spa',
                        'Car Repair' => 'fa-car',
                        'Computer Repair' => 'fa-laptop',
                        'Laundry Service' => 'fa-shirt',
                        'Painting Service' => 'fa-paint-brush',
                        'Gardening Service' => 'fa-leaf',
                        'Carpenter Service' => 'fa-hammer',
                        'Mobile Repair' => 'fa-mobile-alt',
                        'Appliance Repair' => 'fa-tools',
                        'CCTV Installation' => 'fa-camera',
                        'Water Tank Cleaning' => 'fa-water',
                        'Pet Care Service' => 'fa-paw',
                        'Fitness Trainer' => 'fa-dumbbell',
                        'Photography Service' => 'fa-camera-retro',
                        'Interior Design Service' => 'fa-couch',
                        'Pest Control Service' => 'fa-bug'
                    ];

                    if($services_result->num_rows > 0):
                        while($service = $services_result->fetch_assoc()):
                            $icon = $service_icons[$service['service_type']] ?? 'fa-star';
                    ?>
                            <a href="search.php?service=<?php echo urlencode($service['service_type']); ?>" class="service-card">
                                <div class="service-icon">
                                    <i class="fas <?php echo $icon; ?>"></i>
                                </div>
                                <h3><?php echo $service['service_type']; ?></h3>
                                <span class="arrow"><i class="fas fa-arrow-right"></i></span>
                            </a>
                    <?php 
                        endwhile;
                    endif;
                    ?>
                </div>
            </div>
        </section>

      
        <!-- HOW IT WORKS -->
        <section class="how-it-works">
            <div class="container">
                <h2>How It Works</h2>
                <div class="grid grid-4">
                    <div class="step-card">
                        <div class="step-number">1</div>
                        <h3>Search Services</h3>
                        <p>Find the service you need in your area</p>
                    </div>
                    <div class="step-card">
                        <div class="step-number">2</div>
                        <h3>View Profiles</h3>
                        <p>Check provider details and reviews</p>
                    </div>
                    <div class="step-card">
                        <div class="step-number">3</div>
                        <h3>Book Service</h3>
                        <p>Select date and time for your service</p>
                    </div>
                    <div class="step-card">
                        <div class="step-number">4</div>
                        <h3>Leave Reviews</h3>
                        <p>Rate and review the service received</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- CTA SECTION -->
        <section class="cta-section">
            <div class="container">
                <div class="cta-content">
                    <h2>Are you a Service Provider?</h2>
                    <p>Join thousands of professionals earning on our platform</p>
                    <a href="register-provider.php" class="btn btn-primary" style="font-size: 16px; padding: 12px 30px;">Register as Provider</a>
                </div>
            </div>
        </section>
    </div>

    <!-- FOOTER -->
    <footer class="footer">
        <div class="footer-container">
            <div class="footer-content">
                <div class="footer-section">
                    <h4>About Us</h4>
                    <p>Vellore Service Finder connects you with trusted local service providers for all your needs.</p>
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
                    <h4>Services</h4>
                    <ul>
                        <li><a href="search.php?service=Plumbing">Plumbing</a></li>
                        <li><a href="search.php?service=Electrician">Electrician</a></li>
                        <li><a href="search.php?service=Home Cleaning">Home Cleaning</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h4>Contact</h4>
                    <p>Email: info@velloreservices.com</p>
                    <p>Phone: +91-9876-543-210</p>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2026 Vellore Service Finder. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="js/main.js"></script>
</body>
</html>