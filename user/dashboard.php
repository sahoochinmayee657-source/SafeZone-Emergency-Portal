<?php
session_start();

require_once '../config/db.php';

// Check admin authentication
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

// Admin email
$adminEmail = $_SESSION['admin_email'] ?? 'Administrator';

// Initialize dashboard statistics
$totalShelters = 0;
$totalUsers = 0;
$totalAlerts = 0;
$totalCapacity = 0;
$availableSeats = 0;
$occupiedSeats = 0;

// Total shelters
$result = $conn->query("SELECT COUNT(*) AS total FROM shelters");
if ($result) {
    $totalShelters = (int)$result->fetch_assoc()['total'];
}

// Total registered users
$result = $conn->query("SELECT COUNT(*) AS total FROM users");
if ($result) {
    $totalUsers = (int)$result->fetch_assoc()['total'];
}

// Total emergency alerts
$result = $conn->query("SELECT COUNT(*) AS total FROM alerts");
if ($result) {
    $totalAlerts = (int)$result->fetch_assoc()['total'];
}

// Total capacity
$result = $conn->query("
    SELECT
        COALESCE(SUM(total_capacity), 0) AS capacity,
        COALESCE(SUM(current_occupancy), 0) AS occupied
    FROM shelters
");

if ($result) {
    $data = $result->fetch_assoc();
    $totalCapacity = (int)$data['capacity'];
    $occupiedSeats = (int)$data['occupied'];
    $availableSeats = max(0, $totalCapacity - $occupiedSeats);
}

// Recent shelters
$recentShelters = $conn->query("
    SELECT *
    FROM shelters
    ORDER BY shelter_id DESC
    LIMIT 6
");

// Latest alerts
$latestAlerts = $conn->query("
    SELECT *
    FROM alerts
    ORDER BY created_at DESC
    LIMIT 5
");
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Admin Dashboard | SafeZone</title>

<style>

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}

body {
    background: #f2f5f9;
    color: #26384d;
}

/* SIDEBAR */

.sidebar {
    width: 250px;
    height: 100vh;
    background: #173e5e;
    position: fixed;
    top: 0;
    left: 0;
    padding: 25px 18px;
    overflow-y: auto;
}

.logo {
    text-align: center;
    font-size: 28px;
    font-weight: bold;
    color: white;
    margin-bottom: 40px;
}

.logo span {
    color: #ef7768;
}

.sidebar-title {
    color: #b9cad8;
    font-size: 12px;
    letter-spacing: 1px;
    margin: 20px 10px 15px;
}

.sidebar a {
    display: block;
    color: white;
    text-decoration: none;
    padding: 14px;
    margin-bottom: 8px;
    border-radius: 7px;
    font-size: 14px;
    transition: 0.3s;
}

.sidebar a:hover,
.sidebar a.active {
    background: #2d5b7d;
}

/* MAIN */

.main {
    margin-left: 250px;
    padding: 30px;
}

/* TOPBAR */

.topbar {
    background: white;
    padding: 22px 25px;
    border-radius: 10px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.04);
    margin-bottom: 30px;
}

.topbar h1 {
    color: #173e5e;
    font-size: 26px;
}

.admin-info {
    color: #64748b;
    font-size: 14px;
}

/* WELCOME */

.welcome {
    margin-bottom: 25px;
}

.welcome h2 {
    color: #173e5e;
    margin-bottom: 8px;
}

.welcome p {
    color: #718096;
    font-size: 14px;
}

/* STATISTICS */

.stats {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
    gap: 20px;
    margin-bottom: 30px;
}

.stat-card {
    background: white;
    padding: 23px;
    border-radius: 10px;
    border-left: 5px solid #ef7768;
    box-shadow: 0 3px 12px rgba(0,0,0,0.04);
}

.stat-icon {
    font-size: 28px;
    margin-bottom: 15px;
}

.stat-card p {
    color: #718096;
    font-size: 14px;
    margin-bottom: 12px;
}

.stat-card h2 {
    font-size: 30px;
    color: #173e5e;
}

/* CONTENT GRID */

.content-grid {
    display: grid;
    grid-template-columns: 1fr;
    gap: 25px;
}

/* TABLE */

.panel {
    background: white;
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0 3px 12px rgba(0,0,0,0.04);
    overflow-x: auto;
}

.panel h2 {
    color: #173e5e;
    font-size: 21px;
    margin-bottom: 20px;
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 650px;
}

th {
    background: #173e5e;
    color: white;
    text-align: left;
    padding: 14px;
    font-size: 13px;
}

td {
    padding: 14px;
    border-bottom: 1px solid #e8edf2;
    font-size: 14px;
}

tr:hover {
    background: #f7f9fc;
}

.badge {
    display: inline-block;
    padding: 6px 11px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: bold;
}

.available {
    background: #d9f5e3;
    color: #187642;
}

.full {
    background: #ffe0e0;
    color: #b52b2b;
}

.alert-item {
    padding: 15px 0;
    border-bottom: 1px solid #e8edf2;
}

.alert-item:last-child {
    border-bottom: none;
}

.alert-item h3 {
    color: #173e5e;
    font-size: 16px;
    margin-bottom: 7px;
}

.alert-item p {
    color: #718096;
    font-size: 13px;
    line-height: 1.5;
}

.alert-district {
    color: #e36e60;
    font-size: 12px;
    margin-top: 7px;
    font-weight: bold;
}

.empty {
    color: #8491a1;
    padding: 15px 0;
}

/* FOOTER */

.footer {
    text-align: center;
    color: #8491a1;
    font-size: 13px;
    margin-top: 30px;
}

/* RESPONSIVE */

@media(max-width: 850px) {

    .sidebar {
        position: relative;
        width: 100%;
        height: auto;
    }

    .logo {
        margin-bottom: 15px;
    }

    .sidebar a {
        display: inline-block;
        margin: 3px;
        padding: 10px;
    }

    .main {
        margin-left: 0;
        padding: 18px;
    }

    .topbar {
        align-items: flex-start;
        flex-direction: column;
    }
}

</style>

</head>

<body>

<!-- SIDEBAR -->

<aside class="sidebar">

    <div class="logo">
        Safe<span>Zone</span>
    </div>

    <p class="sidebar-title">ADMINISTRATION</p>

    <a href="dashboard.php" class="active">
        🏠 Dashboard
    </a>

    <a href="add_shelter.php">
        ➕ Add Shelter
    </a>

    <a href="manage_shelters.php">
        🏢 Manage Shelters
    </a>

    <a href="manage_alerts.php">
        🚨 Manage Alerts
    </a>

    <a href="../index.php">
        🌐 View Website
    </a>

    <a href="../logout.php">
        🚪 Logout
    </a>

</aside>

<!-- MAIN CONTENT -->

<main class="main">

    <!-- TOPBAR -->

    <div class="topbar">

        <h1>Admin Dashboard</h1>

        <div class="admin-info">
            Administrator: <?php echo htmlspecialchars($adminEmail); ?>
        </div>

    </div>

    <!-- WELCOME -->

    <div class="welcome">

        <h2>Welcome to SafeZone Administration</h2>

        <p>
            Monitor emergency shelters, registered users,
            available capacity and disaster alerts.
        </p>

    </div>

    <!-- STATISTICS -->

    <div class="stats">

        <div class="stat-card">
            <div class="stat-icon">🏠</div>
            <p>Total Shelters</p>
            <h2><?php echo $totalShelters; ?></h2>
        </div>

        <div class="stat-card">
            <div class="stat-icon">👥</div>
            <p>Registered Users</p>
            <h2><?php echo $totalUsers; ?></h2>
        </div>

        <div class="stat-card">
            <div class="stat-icon">🚨</div>
            <p>Emergency Alerts</p>
            <h2><?php echo $totalAlerts; ?></h2>
        </div>

        <div class="stat-card">
            <div class="stat-icon">🛏️</div>
            <p>Total Capacity</p>
            <h2><?php echo $totalCapacity; ?></h2>
        </div>

        <div class="stat-card">
            <div class="stat-icon">✅</div>
            <p>Available Seats</p>
            <h2><?php echo $availableSeats; ?></h2>
        </div>

        <div class="stat-card">
            <div class="stat-icon">👤</div>
            <p>Occupied Seats</p>
            <h2><?php echo $occupiedSeats; ?></h2>
        </div>

    </div>

    <!-- RECENT SHELTERS -->

    <div class="content-grid">

        <section class="panel">

            <h2>Recently Added Shelters</h2>

            <table>

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Shelter Name</th>
                        <th>District</th>
                        <th>Capacity</th>
                        <th>Occupancy</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>

                <?php if ($recentShelters && $recentShelters->num_rows > 0): ?>

                    <?php while ($shelter = $recentShelters->fetch_assoc()): ?>

                        <?php
                        $capacity = (int)$shelter['total_capacity'];
                        $occupancy = (int)$shelter['current_occupancy'];
                        $available = $capacity - $occupancy;
                        ?>

                        <tr>

                            <td>
                                <?php echo (int)$shelter['shelter_id']; ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($shelter['shelter_name']); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($shelter['district']); ?>
                            </td>

                            <td>
                                <?php echo $capacity; ?>
                            </td>

                            <td>
                                <?php echo $occupancy; ?>
                            </td>

                            <td>

                                <?php if ($available > 0): ?>

                                    <span class="badge available">
                                        Available
                                    </span>

                                <?php else: ?>

                                    <span class="badge full">
                                        Full
                                    </span>

                                <?php endif; ?>

                            </td>

                        </tr>

                    <?php endwhile; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="6" class="empty">
                            No shelters have been added yet.
                        </td>
                    </tr>

                <?php endif; ?>

                </tbody>

            </table>

        </section>

        <!-- LATEST ALERTS -->

        <section class="panel">

            <h2>Latest Emergency Alerts</h2>

            <?php if ($latestAlerts && $latestAlerts->num_rows > 0): ?>

                <?php while ($alert = $latestAlerts->fetch_assoc()): ?>

                    <div class="alert-item">

                        <h3>
                            <?php echo htmlspecialchars($alert['title']); ?>
                        </h3>

                        <p>
                            <?php echo htmlspecialchars($alert['description']); ?>
                        </p>

                        <div class="alert-district">
                            <?php echo htmlspecialchars($alert['alert_type']); ?>
                            -
                            <?php echo htmlspecialchars($alert['district']); ?>
                        </div>

                    </div>

                <?php endwhile; ?>

            <?php else: ?>

                <p class="empty">
                    No emergency alerts available.
                </p>

            <?php endif; ?>

        </section>

    </div>

    <!-- FOOTER -->

    <div class="footer">
        © 2026 SafeZone | Emergency Shelter and Evacuation Portal
    </div>

</main>

</body>
</html>