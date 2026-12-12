<?php
require_once 'config/db.php';

// Fetch total number of shelters
$total_query = "SELECT COUNT(*) AS total FROM shelters";
$total_result = mysqli_query($conn, $total_query);
$total_shelters = 0;

if ($total_result) {
    $total_data = mysqli_fetch_assoc($total_result);
    $total_shelters = $total_data['total'];
}

// Fetch available shelters
$available_query = "SELECT COUNT(*) AS available
                    FROM shelters
                    WHERE current_occupancy < total_capacity";

$available_result = mysqli_query($conn, $available_query);
$available_shelters = 0;

if ($available_result) {
    $available_data = mysqli_fetch_assoc($available_result);
    $available_shelters = $available_data['available'];
}

// Fetch total shelter capacity
$capacity_query = "SELECT SUM(total_capacity) AS capacity FROM shelters";
$capacity_result = mysqli_query($conn, $capacity_query);
$total_capacity = 0;

if ($capacity_result) {
    $capacity_data = mysqli_fetch_assoc($capacity_result);
    $total_capacity = $capacity_data['capacity'] ?? 0;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>About Us | SafeZone</title>

    <link rel="stylesheet" href="CSS/style.css">
</head>

<body>

<!-- NAVIGATION BAR -->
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
        <a href="register.php">Register</a></a>
</ul>
    </nav>
</header>


<!-- ABOUT HERO SECTION -->
<section class="about-hero">

    <div class="about-hero-content">

        <span>ABOUT SAFEZONE</span>

        <h1>Your Safety,<br>Our Priority.</h1>

        <p>
            SafeZone is an Emergency Shelter and Evacuation
            Map Portal designed to help people during floods
            and cyclones by providing shelter information,
            medical facilities and emergency assistance.
        </p>

        <a href="user/find_shelter.php" class="primary-btn">
            Find a Shelter →
        </a>

    </div>

</section>


<!-- ABOUT INTRODUCTION -->
<section class="about-intro">

    <div class="about-intro-content">

        <div class="about-image">

            <div class="about-image-icon">🛡️</div>

            <h3>Safety First</h3>

            <p>Building safer and prepared communities.</p>

        </div>

        <div class="about-text">

            <span>WHO WE ARE</span>

            <h2>About Our Portal</h2>

            <p>
                SafeZone is a web-based disaster management
                portal developed to provide important
                information during natural disasters such
                as floods and cyclones.
            </p>

            <p>
                Our platform helps people locate nearby
                emergency shelters, check shelter occupancy,
                access food and medical supply information
                and explore evacuation routes.
            </p>

            <p>
                The main objective is to make emergency
                information accessible and help people
                make informed decisions during critical
                situations.
            </p>

        </div>

    </div>

</section>


<!-- LIVE STATISTICS FROM DATABASE -->
<section class="about-stats">

    <div class="section-heading">

        <span>OUR PORTAL STATISTICS</span>

        <h2>SafeZone at a Glance</h2>

        <p>Information retrieved from our shelter database.</p>

    </div>

    <div class="stats-container">

        <div class="stats-card">

            <h2><?php echo $total_shelters; ?></h2>

            <p>Registered Shelters</p>

        </div>

        <div class="stats-card">

            <h2><?php echo $available_shelters; ?></h2>

            <p>Available Shelters</p>

        </div>

        <div class="stats-card">

            <h2><?php echo $total_capacity; ?></h2>

            <p>Total Shelter Capacity</p>

        </div>

    </div>

</section>


<!-- MISSION AND VISION -->
<section class="mission-section">

    <div class="section-heading">

        <span>OUR PURPOSE</span>

        <h2>Mission & Vision</h2>

    </div>

    <div class="mission-container">

        <div class="mission-card">

            <div class="mission-icon">🎯</div>

            <h3>Our Mission</h3>

            <p>
                To provide accessible emergency shelter
                information, medical resources, food
                availability and evacuation assistance
                to people affected by natural disasters.
            </p>

        </div>

        <div class="mission-card">

            <div class="mission-icon">🌍</div>

            <h3>Our Vision</h3>

            <p>
                To create safer communities through
                technology, disaster awareness and
                better access to emergency information.
            </p>

        </div>

    </div>

</section>


<!-- OUR OBJECTIVES -->
<section class="objectives-section">

    <div class="section-heading">

        <span>WHAT WE DO</span>

        <h2>Our Main Objectives</h2>

    </div>

    <div class="objectives-container">

        <div class="objective-box">
            <span>01</span>
            <h3>Find Emergency Shelters</h3>
            <p>
                Help users locate nearby flood and
                cyclone emergency shelters.
            </p>
        </div>

        <div class="objective-box">
            <span>02</span>
            <h3>Live Shelter Occupancy</h3>
            <p>
                Display the latest reported occupancy
                and available shelter capacity.
            </p>
        </div>

        <div class="objective-box">
            <span>03</span>
            <h3>Medical Facilities</h3>
            <p>
                Provide information about medical
                facilities and essential medicines.
            </p>
        </div>

        <div class="objective-box">
            <span>04</span>
            <h3>Food & Water Supplies</h3>
            <p>
                Display available food packets
                and drinking water information.
            </p>
        </div>

        <div class="objective-box">
            <span>05</span>
            <h3>Evacuation Routes</h3>
            <p>
                Help users access verified evacuation
                routes and shelter locations.
            </p