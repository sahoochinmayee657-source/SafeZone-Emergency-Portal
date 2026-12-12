<?php
require_once '../config/db.php';

// Get shelter ID from URL
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: find_shelter.php");
    exit();
}

$shelter_id = (int) $_GET['id'];

// Fetch selected shelter
$stmt = $conn->prepare("SELECT * FROM shelters WHERE shelter_id = ? LIMIT 1");
$stmt->bind_param("i", $shelter_id);
$stmt->execute();

$result = $stmt->get_result();
$shelter = $result->fetch_assoc();
$stmt->close();

// If shelter does not exist
if (!$shelter) {
    header("Location: find_shelter.php");
    exit();
}

// Escape output
function safe($value) {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

// Calculate availability
$total_capacity = (int)$shelter['total_capacity'];
$current_occupancy = (int)$shelter['current_occupancy'];
$available_seats = max(0, $total_capacity - $current_occupancy);

if ($available_seats <= 0) {
    $status = "Full";
    $status_class = "full";
} elseif ($available_seats <= 10) {
    $status = "Limited Availability";
    $status_class = "limited";
} else {
    $status = "Available";
    $status_class = "available";
}

// Coordinates, if available
$latitude = $shelter['latitude'] ?? null;
$longitude = $shelter['longitude'] ?? null;

$has_coordinates = is_numeric($latitude) && is_numeric($longitude);

// Google Maps directions
$directions_url = '';

if ($has_coordinates) {
    $directions_url = "https://www.google.com/maps/dir/?api=1&destination="
        . urlencode($latitude . "," . $longitude);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Shelter Details | SafeZone</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f3f6fa;
            color: #263445;
        }

        /* Navbar */

        .navbar {
            background: #102b46;
            padding: 18px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        .logo {
            color: white;
            font-size: 25px;
            font-weight: bold;
            text-decoration: none;
        }

        .logo span {
            color: #f15b64;
        }

        .navbar a.back {
            color: white;
            text-decoration: none;
            font-size: 15px;
        }

        .navbar a.back:hover {
            color: #ff858b;
        }

        /* Main Container */

        .container {
            width: 90%;
            max-width: 1000px;
            margin: 40px auto;
        }

        .page-heading {
            margin-bottom: 25px;
        }

        .page-heading h1 {
            color: #102b46;
            font-size: 30px;
            margin-bottom: 8px;
        }

        .page-heading p {
            color: #718096;
            font-size: 15px;
        }

        /* Details Card */

        .details-card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0,0,0,0.07);
        }

        .card-header {
            background: #102b46;
            color: white;
            padding: 28px;
        }

        .card-header h2 {
            font-size: 25px;
            margin-bottom: 10px;
        }

        .card-header p {
            color: #d7e3ef;
            font-size: 15px;
        }

        .status {
            display: inline-block;
            margin-top: 15px;
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: bold;
        }

        .available {
            background: #d1fae5;
            color: #047857;
        }

        .limited {
            background: #fef3c7;
            color: #92400e;
        }

        .full {
            background: #fee2e2;
            color: #b91c1c;
        }

        /* Information Grid */

        .details-body {
            padding: 30px;
        }

        .section-title {
            font-size: 19px;
            color: #102b46;
            margin-bottom: 20px;
            border-left: 4px solid #f15b64;
            padding-left: 12px;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 18px;
            margin-bottom: 30px;
        }

        .info-box {
            background: #f7f9fc;
            padding: 20px;
            border-radius: 8px;
            border: 1px solid #e5eaf0;
        }

        .info-box h4 {
            color: #718096;
            font-size: 13px;
            margin-bottom: 10px;
            text-transform: uppercase;
        }

        .info-box p {
            color: #102b46;
            font-size: 22px;
            font-weight: bold;
        }

        /* Capacity Section */

        .capacity-section {
            margin-bottom: 30px;
        }

        .capacity-text {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 10px;
            font-size: 14px;
            color: #526174;
        }

        .progress-bar {
            height: 13px;
            background: #e5eaf0;
            border-radius: 20px;
            overflow: hidden;
        }

        .progress {
            height: 100%;
            background: #f15b64;
            border-radius: 20px;
        }

        /* Location */

        .location-box {
            background: #f7f9fc;
            padding: 22px;
            border-radius: 8px;
            border: 1px solid #e5eaf0;
            margin-bottom: 25px;
        }

        .location-box p {
            margin: 10px 0;
            color: #526174;
            line-height: 1.6;
        }

        /* Buttons */

        .buttons {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            margin-top: 25px;
        }

        .btn {
            display: inline-block;
            padding: 13px 22px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: bold;
            font-size: 14px;
            text-align: center;
            border: none;
            cursor: pointer;
        }

        .btn-primary {
            background: #102b46;
            color: white;
        }

        .btn-primary:hover {
            background: #1c456b;
        }

        .btn-danger {
            background: #f15b64;
            color: white;
        }

        .btn-danger:hover {
            background: #d9444e;
        }

        .btn-secondary {
            background: #e5eaf0;
            color: #263445;
        }

        .btn-secondary:hover {
            background: #d5dce5;
        }

        /* Notice */

        .notice {
            background: #fff7ed;
            border-left: 4px solid #f59e0b;
            padding: 16px;
            border-radius: 5px;
            color: #92400e;
            font-size: 14px;
            line-height: 1.6;
            margin-top: 25px;
        }

        /* Footer */

        footer {
            background: #102b46;
            color: #d7e3ef;
            text-align: center;
            padding: 20px;
            margin-top: 50px;
            font-size: 14px;
        }

        @media(max-width: 600px) {
            .info-grid {
                grid-template-columns: 1fr;
            }

            .navbar {
                padding: 16px 5%;
            }

            .container {
                width: 92%;
                margin-top: 25px;
            }

            .card-header,
            .details-body {
                padding: 22px;
            }

            .page-heading h1 {
                font-size: 25px;
            }

            .buttons .btn {
                width: 100%;
            }
        }
    </style>
</head>

<body>

<!-- Navbar -->

<nav class="navbar">

    <a href="../index.php" class="logo">
        Safe<span>Zone</span>
    </a>

    <a href="find_shelter.php" class="back">
        ← Back to Find Shelter
    </a>

</nav>


<!-- Main Content -->

<div class="container">

    <div class="page-heading">
        <h1>Shelter Details</h1>
        <p>View complete information about this emergency shelter.</p>
    </div>


    <div class="details-card">

        <!-- Shelter Header -->

        <div class="card-header">

            <h2><?php echo safe($shelter['shelter_name']); ?></h2>

            <p>
                District: <?php echo safe($shelter['district']); ?>
            </p>

            <span class="status <?php echo $status_class; ?>">
                <?php echo safe($status); ?>
            </span>

        </div>


        <!-- Shelter Information -->

        <div class="details-body">

            <h3 class="section-title">Shelter Information</h3>

            <div class="info-grid">

                <div class="info-box">
                    <h4>Total Capacity</h4>
                    <p><?php echo $total_capacity; ?></p>
                </div>

                <div class="info-box">
                    <h4>Current Occupancy</h4>
                    <p><?php echo $current_occupancy; ?></p>
                </div>

                <div class="info-box">
                    <h4>Available Seats</h4>
                    <p><?php echo $available_seats; ?></p>
                </div>

                <div class="info-box">
                    <h4>Availability Status</h4>
                    <p style="font-size:18px;">
                        <?php echo safe($status); ?>
                    </p>
                </div>

            </div>


            <!-- Occupancy Progress -->

            <div class="capacity-section">

                <h3 class="section-title">Shelter Occupancy</h3>

                <?php
                $percentage = ($total_capacity > 0)
                    ? min(100, ($current_occupancy / $total_capacity) * 100)
                    : 0;
                ?>

                <div class="capacity-text">
                    <span>Occupied: <?php echo $current_occupancy; ?></span>
                    <span><?php echo round($percentage); ?>% Full</span>
                </div>

                <div class="progress-bar">
                    <div class="progress"
                         style="width: <?php echo $percentage; ?>%;">
                    </div>
                </div>

            </div>


            <!-- Location Details -->

            <h3 class="section-title">Location Information</h3>

            <div class="location-box">

                <p>
                    <strong>Shelter Name:</strong>
                    <?php echo safe($shelter['shelter_name']); ?>
                </p>

                <p>
                    <strong>District:</strong>
                    <?php echo safe($shelter['district']); ?>
                </p>

                <?php if ($has_coordinates): ?>

                    <p>
                        <strong>Latitude:</strong>
                        <?php echo safe($latitude); ?>
                    </p>

                    <p>
                        <strong>Longitude:</strong>
                        <?php echo safe($longitude); ?>
                    </p>

                <?php else: ?>

                    <p>
                        Exact GPS coordinates have not been added for
                        this shelter yet.
                    </p>

                <?php endif; ?>

            </div>


            <!-- Action Buttons -->

            <div class="buttons">

                <a href="find_shelter.php" class="btn btn-primary">
                    View All Shelters
                </a>

                <?php if ($has_coordinates): ?>

                    <a href="<?php echo safe($directions_url); ?>"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="btn btn-danger">

                        Get Directions

                    </a>

                <?php endif; ?>

                <a href="../index.php" class="btn btn-secondary">
                    Back to Home
                </a>

            </div>


            <!-- Important Notice -->

            <div class="notice">

                <strong>Important Safety Notice:</strong>

                Shelter availability and occupancy information should
                be verified with the local disaster management authority
                before travelling. Always follow official evacuation
                announcements and instructions.

            </div>

        </div>

    </div>

</div>


<!-- Footer -->

<footer>
    © <?php echo date("Y"); ?> SafeZone – Emergency Shelter and Evacuation Portal.
    Stay Safe, Stay Prepared.
</footer>

</body>
</html>