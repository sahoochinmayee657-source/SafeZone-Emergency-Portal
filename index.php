<?php

require_once 'config/db.php';

// Fetch shelter information
$shelters = $conn->query("
    SELECT * FROM shelters
    ORDER BY shelter_id DESC
    LIMIT 6
");

// Fetch latest emergency alerts
$alerts = $conn->query("
    SELECT * FROM alerts
    ORDER BY created_at DESC
    LIMIT 3
");

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>SafeZone | Emergency Shelter Portal</title>

    <link rel="stylesheet" href="CSS/style.css">

</head>

<body>

<!-- NAVBAR -->

<header>

    <nav class="navbar">

        <div class="logo">
            Safe<span>Zone</span>
        </div>

        <ul class="nav-links">
            <a href="index.php">Home</a>
            <a href="about.php">About</a>
            <a href="user/find_shelter.php">Find Shelter</a>
            <a href="user/evacuation_map.php">Evacuation Map</a>
            <a href="user/medical_support.php">Medical Support</a>
            <a href="user/supplies.php">Food & Water</a>
            <a href="login.php">Login</a>
            <a href="register.php" class="register-btn">Register</a>
        </ul>

    </nav>

</header>


<!-- HERO SECTION -->

<section class="hero">

    <div class="hero-content">

        <span class="hero-label">
            EMERGENCY RESPONSE & DISASTER MANAGEMENT
        </span>

        <h1>
            Your Safety,<br>
            Our <span>Priority.</span>
        </h1>

        <p>
            Find nearby emergency shelters, check live availability,
            access medical and food supplies, and discover safer
            evacuation routes during floods and cyclones.
        </p>

        <div class="hero-buttons">

            <a href="user/find_shelter.php" class="primary-btn">
                Find Emergency Shelter →
            </a>

            <a href="user/evacuation_map.php" class="secondary-btn">
                Explore Map
            </a>

        </div>

    </div>


    <div class="hero-card">

        <div class="shield-icon">🛡️</div>

        <h3>Stay Safe. Stay Prepared.</h3>

        <p>
            Get important emergency information
            and locate available shelters.
        </p>

        <div class="hero-card-info">

            <span>Emergency Assistance</span>

            <strong>Available Information</strong>

        </div>

    </div>

</section>


<!-- FEATURES SECTION -->

<section class="features section">

    <div class="section-heading">

        <span>OUR SERVICES</span>

        <h2>Emergency Support Services</h2>

        <p>
            Everything you need to stay informed and safe
            during natural disasters.
        </p>

    </div>


    <div class="feature-container">

        <div class="feature-box">

            <div class="feature-icon">🏠</div>

            <h3>Find Shelter</h3>

            <p>
                Locate nearby flood and cyclone emergency shelters.
            </p>

            <a href="user/find_shelter.php">Explore →</a>

        </div>


        <div class="feature-box">

            <div class="feature-icon">📍</div>

            <h3>Evacuation Map</h3>

            <p>
                Explore shelter locations and verified evacuation routes.
            </p>

            <a href="user/evacuation_map.php">View Map →</a>

        </div>


        <div class="feature-box">

            <div class="feature-icon">🏥</div>

            <h3>Medical Support</h3>

            <p>
                Check available medical facilities and essential medicines.
            </p>

            <a href="user/find_shelter.php">View Details →</a>

        </div>


        <div class="feature-box">

            <div class="feature-icon">🍱</div>

            <h3>Food & Water</h3>

            <p>
                Find information about food packets and drinking water.
            </p>

            <a href="user/find_shelter.php">View Supplies →</a>

        </div>

    </div>

</section>


<!-- SHELTER SECTION -->

<section class="shelter-section section">

    <div