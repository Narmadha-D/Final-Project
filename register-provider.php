<?php
include 'config.php';

$error = '';
$success = '';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $service_type = trim($_POST['service_type']);
    $location = trim($_POST['location']);
    $experience = trim($_POST['experience']);
    $description = trim($_POST['description']);
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);
    $latitude = trim($_POST['latitude']);
    $longitude = trim($_POST['longitude']);

    // Validation
    if(empty($name) || empty($email) || empty($phone) || empty($service_type) || 
       empty($location) || empty($experience) || empty($password) || empty($latitude) || empty($longitude)) {
        $error = "Please fill all fields including location";
    } elseif(strlen($phone) != 10 || !is_numeric($phone)) {
        $error = "Phone number must be 10 digits";
    } elseif($password != $confirm_password) {
        $error = "Passwords do not match";
    } elseif(strlen($password) < 6) {
        $error = "Password must be at least 6 characters";
    } else {
        // Check if email already exists
        $check_query = "SELECT id FROM providers WHERE email = ?";
        $check_stmt = $conn->prepare($check_query);
        $check_stmt->bind_param("s", $email);
        $check_stmt->execute();
        $check_result = $check_stmt->get_result();

        if($check_result->num_rows > 0) {
            $error = "Email already registered";
        } else {
            // Hash password
            $hashed_password = md5($password);

            // Insert into database
            $insert_query = "INSERT INTO providers (name, email, phone, service_type, location, experience, description, password, latitude, longitude) 
                            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
            $insert_stmt = $conn->prepare($insert_query);
            $insert_stmt->bind_param("sssssissdd", $name, $email, $phone, $service_type, 
                                     $location, $experience, $description, $hashed_password, $latitude, $longitude);

            if($insert_stmt->execute()) {
                $success = "Registration successful! Admin approval pending. Redirecting to login...";
                header("refresh:2;url=login-provider.php");
            } else {
                $error = "Registration failed. Please try again.";
            }
        }
    }
}

// Vellore area coordinates
$vellore_lat = 12.9689;
$vellore_lng = 79.1288;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Provider Registration - Vellore Service Finder</title>
    <link rel="stylesheet" href="css/main.css">
    <link rel="stylesheet" href="css/auth.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <style>
        body{
    background: linear-gradient(135deg, #ff7e5f, #2b6cb0);
    min-height:100vh;
}
        #map {
            height: 300px;
            width: 100%;
            border-radius: 8px;
            margin-bottom: 20px;
            border: 2px solid var(--border-color);
        }
        .map-note {
            font-size: 12px;
            color: var(--text-light);
            margin-bottom: 10px;
        }
        .content{
           display:flex;
           justify-content:center;
        }

        .auth-wrapper{
           margin:auto;
        }
        .auth-card{
    background: #ffffff;
}
        
    </style>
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
                </ul>
            </nav>
        </div>
    </header>

    <!-- MAIN CONTENT -->
    <div class="content">
        <div class="container">
            <div class="auth-wrapper" style="max-width: 600px;">
                <div class="auth-card">
                    <div class="auth-header">
                        <h1>Provider Registration</h1>
                        <p>Register to offer your services</p>
                    </div>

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

                    <form method="POST" class="auth-form">
                        <div class="form-group">
                            <label for="name">Business/Full Name</label>
                            <input type="text" id="name" name="name" required placeholder="Enter your name">
                        </div>

                        <div class="form-group">
                            <label for="email">Email Address</label>
                            <input type="email" id="email" name="email" required placeholder="Enter your email">
                        </div>

                        <div class="form-group">
                            <label for="phone">Phone Number</label>
                            <input type="tel" id="phone" name="phone" required placeholder="10 digit mobile number">
                        </div>

                        <div class="form-group">
                            <label for="service_type">Service Type</label>
                            <select id="service_type" name="service_type" required>
                                <option value="">Select a service</option>
                                <option value="Plumbing">Plumbing</option>
                                <option value="Electrician">Electrician</option>
                                <option value="AC Repair">AC Repair</option>
                                <option value="Home Cleaning">Home Cleaning</option>
                                <option value="Beauty Service">Beauty Service</option>
                                <option value="Car Repair">Car Repair</option>
                                <option value="Computer Repair">Computer Repair</option>
                                <option value="Laundry Service">Laundry Service</option>
                                <option value="Painting Service">Painting Service</option>
                                <option value="Gardening Service">Gardening Service</option>
                                <option value="Carpenter Service">Carpenter Service</option>
                                <option value="Mobile Repair">Mobile Repair</option>
                                <option value="Appliance Repair">Appliance Repair</option>
                                <option value="CCTV Installation">CCTV Installation</option>
                                <option value="Water Tank Cleaning">Water Tank Cleaning</option>
                                <option value="Pet Care Service">Pet Care Service</option>
                                <option value="Fitness Trainer">Fitness Trainer</option>
                                <option value="Photography Service">Photography Service</option>
                                <option value="Interior Design Service">Interior Design Service</option>
                                <option value="Pest Control Service">Pest Control Service</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="location">Location (Vellore area)</label>
                            <input type="text" id="location" name="location" required placeholder="E.g., Vellore, Katpadi, Aani">
                        </div>

                        <div class="form-group">
                            <label for="experience">Experience (Years)</label>
                            <input type="number" id="experience" name="experience" required min="0" placeholder="Years of experience">
                        </div>

                        <div class="form-group">
                            <label>Location on Map</label>
                            <p class="map-note">Click on the map to mark your service location</p>
                            <div id="map"></div>
                            <input type="hidden" id="latitude" name="latitude" value="">
                            <input type="hidden" id="longitude" name="longitude" value="">
                            <small style="color: var(--text-light);" id="location-info">Click on map to select location</small>
                        </div>

                        <div class="form-group">
                            <label for="description">Service Description</label>
                            <textarea id="description" name="description" required placeholder="Describe your services in detail"></textarea>
                        </div>

                        <div class="form-group">
                            <label for="password">Password</label>
                            <input type="password" id="password" name="password" required placeholder="At least 6 characters">
                        </div>

                        <div class="form-group">
                            <label for="confirm_password">Confirm Password</label>
                            <input type="password" id="confirm_password" name="confirm_password" required placeholder="Confirm your password">
                        </div>

                        <button type="submit" class="btn btn-primary btn-block">Register</button>
                    </form>

                    <div class="auth-divider">
                        <span>Already have an account?</span>
                    </div>

                    <a href="login-provider.php" class="btn btn-secondary btn-block"><center>Login</center></a>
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
        let map = L.map('map').setView([<?php echo $vellore_lat; ?>, <?php echo $vellore_lng; ?>], 13);
        let marker;

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors',
            maxZoom: 19
        }).addTo(map);

        // Click on map to set location
        map.on('click', function(e) {
            let lat = e.latlng.lat;
            let lng = e.latlng.lng;

            document.getElementById('latitude').value = lat.toFixed(4);
            document.getElementById('longitude').value = lng.toFixed(4);

            if(marker) {
                map.removeLayer(marker);
            }

            marker = L.marker([lat, lng]).addTo(map);
            document.getElementById('location-info').textContent = `Location: ${lat.toFixed(4)}, ${lng.toFixed(4)}`;
        });

        // Set default marker at Vellore
        marker = L.marker([<?php echo $vellore_lat; ?>, <?php echo $vellore_lng; ?>]).addTo(map);
        document.getElementById('latitude').value = '<?php echo $vellore_lat; ?>';
        document.getElementById('longitude').value = '<?php echo $vellore_lng; ?>';
    </script>

    <script src="js/main.js"></script>
</body>
</html>