<?php
require_once '../config/db.php';

// Fetch shelter statistics
$stats_query = $conn->query("
    SELECT
        COUNT(*) AS total_shelters,
        COALESCE(SUM(total_capacity), 0) AS total_capacity,
        COALESCE(SUM(current_occupancy), 0) AS occupied
    FROM shelters
");

$stats = $stats_query ? $stats_query->fetch_assoc() : [];

$total_shelters = (int)($stats['total_shelters'] ?? 0);
$total_capacity = (int)($stats['total_capacity'] ?? 0);
$occupied = (int)($stats['occupied'] ?? 0);
$available = max(0, $total_capacity - $occupied);

// Fetch all shelters
$shelters = $conn->query("
    SELECT *
    FROM shelters
    ORDER BY shelter_id DESC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Find Emergency Shelter | SafeZone</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    background: #f2f6f9;
    color: #263746;
}

/* NAVBAR */

.navbar {
    background: #102c46;
    padding: 17px 6%;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.logo {
    color: white;
    font-size: 27px;
    font-weight: bold;
    text-decoration: none;
}

.logo span {
    color: #ff7777;
}

.nav-links {
    display: flex;
    gap: 25px;
}

.nav-links a {
    color: white;
    text-decoration: none;
    font-size: 15px;
}

.nav-links a:hover {
    color: #ff8585;
}

/* PAGE HEADER */

.page-header {
    background: #204c67;
    color: white;
    text-align: center;
    padding: 55px 20px;
}

.page-header h1 {
    font-size: 36px;
    margin-bottom: 12px;
}

.page-header p {
    color: #e1edf5;
    font-size: 16px;
}

/* MAIN CONTAINER */

.container {
    max-width: 1250px;
    margin: auto;
    padding: 40px 25px;
}

/* STATISTICS */

.stats-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 20px;
    margin-bottom: 35px;
}

.stat-card {
    background: white;
    padding: 25px;
    border-radius: 10px;
    border-left: 5px solid #204c67;
    box-shadow: 0 3px 12px rgba(0,0,0,0.05);
}

.stat-card p {
    color: #778492;
    margin-bottom: 10px;
}

.stat-card h2 {
    font-size: 29px;
    color: #173b55;
}

/* SEARCH */

.search-box {
    background: white;
    padding: 28px;
    border-radius: 10px;
    margin-bottom: 35px;
    box-shadow: 0 3px 12px rgba(0,0,0,0.04);
}

.search-box h2 {
    color: #173b55;
    margin-bottom: 18px;
}

.search-wrapper {
    display: flex;
    gap: 12px;
}

.search-wrapper input {
    width: 100%;
    padding: 15px;
    border: 1px solid #d5dde4;
    border-radius: 7px;
    font-size: 15px;
    outline: none;
}

.search-wrapper input:focus {
    border-color: #204c67;
}

.search-wrapper button {
    background: #204c67;
    color: white;
    border: none;
    padding: 0 25px;
    border-radius: 7px;
    cursor: pointer;
    font-size: 15px;
}

.search-wrapper button:hover {
    background: #16384f;
}

/* SECTION HEADING */

.section-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 22px;
}

.section-heading h2 {
    color: #173b55;
    font-size: 25px;
}

/* SHELTER CARDS */

.shelter-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 25px;
}

.shelter-card {
    background: white;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 4px 15px rgba(0,0,0,0.06);
    border: 1px solid #e5ebef;
    transition: 0.3s;
}

.shelter-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 9px 22px rgba(0,0,0,0.09);
}

.card-top {
    background: #204c67;
    color: white;
    padding: 20px 25px;
}

.card-top h3 {
    font-size: 21px;
    margin-bottom: 5px;
}

.card-top p {
    color: #dce9f1;
    font-size: 14px;
}

.card-body {
    padding: 25px;
}

.shelter-info {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 12px;
    margin-bottom: 22px;
}

.info-box {
    background: #f2f6f9;
    padding: 15px 8px;
    text-align: center;
    border-radius: 7px;
}

.info-box strong {
    display: block;
    color: #173b55;
    font-size: 21px;
}

.info-box span {
    color: #778492;
    font-size: 12px;
}

/* OCCUPANCY */

.occupancy-heading {
    display: flex;
    justify-content: space-between;
    margin-bottom: 9px;
    font-size: 14px;
}

.progress {
    width: 100%;
    height: 10px;
    background: #e6edf1;
    border-radius: 20px;
    overflow: hidden;
    margin-bottom: 18px;
}

.progress-bar {
    height: 100%;
    background: #35a477;
    border-radius: 20px;
}

.progress-bar.high {
    background: #e5a23d;
}

.progress-bar.full {
    background: #dc5555;
}

/* STATUS */

.status {
    display: inline-block;
    padding: 6px 13px;
    border-radius: 20px;
    background: #e3f5eb;
    color: #25804f;
    font-size: 12px;
    font-weight: bold;
}

.status.full {
    background: #ffe6e6;
    color: #bd3939;
}

/* BUTTONS */

.card-buttons {
    display: flex;
    gap: 10px;
    margin-top: 20px;
    flex-wrap: wrap;
}

.card-buttons a {
    text-decoration: none;
    padding: 11px 15px;
    border-radius: 6px;
    font-size: 13px;
    font-weight: bold;
    text-align: center;
}

.details-btn {
    background: #204c67;
    color: white;
}

.directions-btn {
    background: #fff0ef;
    color: #c64e4e;
}

.card-buttons a:hover {
    opacity: 0.85;
}

/* EMPTY RESULT */

.no-result {
    background: white;
    padding: 40px;
    text-align: center;
    border-radius: 10px;
    color: #778492;
    grid-column: 1 / -1;
}

/* NOTICE */

.notice {
    background: #fff8e9;
    border-left: 5px solid #e3a43c;
    padding: 20px;
    margin-top: 40px;
    border-radius: 7px;
    color: #765b29;
}

.notice h3 {
    margin-bottom: 7px;
}

/* FOOTER */

footer {
    background: #102c46;
    color: white;
    text-align: center;
    padding: 25px;
    margin-top: 40px;
}

footer p {
    color: #cbd5df;
    font-size: 14px;
}

/* RESPONSIVE */

@media(max-width: 850px) {
    .stats-grid {
        grid-template-columns: repeat(2, 1fr);
    }

    .shelter-grid {
        grid-template-columns: 1fr;
    }
}

@media(max-width: 600px) {
    .navbar {
        flex-direction: column;
        gap: 15px;
    }

    .nav-links {
        flex-wrap: wrap;
        justify-content: center;
        gap: 14px;
    }

    .page-header h1 {
        font-size: 28px;
    }

    .stats-grid {
        grid-template-columns: 1fr 1fr;
    }

    .search-wrapper {
        flex-direction: column;
    }

    .search-wrapper button {
        padding: 13px;
    }

    .shelter-info {
        grid-template-columns: 1fr;
    }

    .section-heading {
        flex-direction: column;
        align-items: flex-start;
        gap: 10px;
    }
}
</style>
</head>

<body>

<!-- NAVBAR -->

<nav class="navbar">

    <a href="../index.php" class="logo">
        Safe<span>Zone</span>
    </a>

    <div class="nav-links">
        <a href="../index.php">Home</a>
        <a href="../about.php">About</a>
        <a href="find_shelter.php">Find Shelter</a>
        <a href="evacuation_map.php">Evacuation Map</a>
        <a href="../login.php">Login</a>
    </div>

</nav>

<!-- PAGE HEADER -->

<header class="page-header">

    <h1>Find Emergency Shelter</h1>

    <p>
        Locate registered emergency shelters and check their availability.
    </p>

</header>

<main class="container">

    <!-- STATISTICS -->

    <section class="stats-grid">

        <div class="stat-card">
            <p>Total Shelters</p>
            <h2><?php echo $total_shelters; ?></h2>
        </div>

        <div class="stat-card">
            <p>Total Capacity</p>
            <h2><?php echo $total_capacity; ?></h2>
        </div>

        <div class="stat-card">
            <p>Occupied Seats</p>
            <h2><?php echo $occupied; ?></h2>
        </div>

        <div class="stat-card">
            <p>Available Seats</p>
            <h2><?php echo $available; ?></h2>
        </div>

    </section>

    <!-- SEARCH -->

    <section class="search-box">

        <h2>Search for a Shelter</h2>

        <div class="search-wrapper">

            <input
                type="text"
                id="shelterSearch"
                placeholder="Enter shelter name or district..."
                onkeyup="searchShelters()"
            >

            <button type="button" onclick="searchShelters()">
                Search
            </button>

        </div>

    </section>

    <!-- SHELTER LIST -->

    <section>

        <div class="section-heading">

            <h2>Registered Emergency Shelters</h2>

            <span id="resultCount">
                <?php echo $total_shelters; ?> Shelters Found
            </span>

        </div>

        <div class="shelter-grid" id="shelterGrid">

            <?php if ($shelters && $shelters->num_rows > 0): ?>

                <?php while ($shelter = $shelters->fetch_assoc()): ?>

                    <?php
                    $capacity = (int)$shelter['total_capacity'];
                    $occupancy = (int)$shelter['current_occupancy'];

                    $seats = max(0, $capacity - $occupancy);

                    $percentage = $capacity > 0
                        ? min(100, round(($occupancy / $capacity) * 100))
                        : 0;

                    $full = ($seats <= 0);

                    $progress_class = '';

                    if ($percentage >= 100) {
                        $progress_class = 'full';
                    } elseif ($percentage >= 80) {
                        $progress_class = 'high';
                    }
                    ?>

                    <article class="shelter-card">

                        <div class="card-top">

                            <h3>
                                <?php echo htmlspecialchars($shelter['shelter_name']); ?>
                            </h3>

                            <p>
                                📍 <?php echo htmlspecialchars($shelter['district']); ?>
                            </p>

                        </div>

                        <div class="card-body">

                            <div class="shelter-info">

                                <div class="info-box">
                                    <strong><?php echo $capacity; ?></strong>
                                    <span>Total Capacity</span>
                                </div>

                                <div class="info-box">
                                    <strong><?php echo $occupancy; ?></strong>
                                    <span>Occupied</span>
                                </div>

                                <div class="info-box">
                                    <strong><?php echo $seats; ?></strong>
                                    <span>Available</span>
                                </div>

                            </div>

                            <div class="occupancy-heading">
                                <span>Occupancy Level</span>
                                <strong><?php echo $percentage; ?>%</strong>
                            </div>

                            <div class="progress">

                                <div
                                    class="progress-bar <?php echo $progress_class; ?>"
                                    style="width: <?php echo $percentage; ?>%;"
                                ></div>

                            </div>

                            <span class="status <?php echo $full ? 'full' : ''; ?>">
                                <?php echo $full ? 'Currently Full' : 'Seats Available'; ?>
                            </span>

                            <div class="card-buttons">

                                <a
                                    href="shelter_details.php?id=<?php echo (int)$shelter['shelter_id']; ?>"
                                    class="details-btn"
                                >
                                    View Details
                                </a>

                                <?php if (
                                    !empty($shelter['latitude']) &&
                                    !empty($shelter['longitude'])
                                ): ?>

                                    <a
                                        href="https://www.google.com/maps/dir/?api=1&destination=<?php echo urlencode($shelter['latitude'] . ',' . $shelter['longitude']); ?>"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="directions-btn"
                                    >
                                        Get Directions
                                    </a>

                                <?php endif; ?>

                            </div>

                        </div>

                    </article>

                <?php endwhile; ?>

            <?php else: ?>

                <div class="no-result">
                    <h3>No Shelters Registered</h3>
                    <p>There are currently no emergency shelters available in the database.</p>
                </div>

            <?php endif; ?>

        </div>

        <div class="no-result" id="noSearchResult"
             style="display:none; margin-top:20px;">

            No matching shelters found. Try another shelter name or district.

        </div>

    </section>

    <!-- EMERGENCY NOTICE -->

    <section class="notice">

        <h3>Important Emergency Notice</h3>

        <p>
            Shelter availability may change during an emergency.
            Contact local disaster-management authorities to confirm
            shelter availability before travelling.
            Always follow official evacuation instructions.
        </p>

    </section>

</main>

<!-- FOOTER -->

<footer>

    <h3>SafeZone</h3>

    <p>Emergency Shelter and Evacuation Information Portal</p>

    <p style="margin-top:10px;">
        &copy; <?php echo date('Y'); ?> SafeZone. All Rights Reserved.
    </p>

</footer>

<!-- SEARCH SCRIPT -->

<script>
function searchShelters() {

    const input = document.getElementById("shelterSearch");
    const filter = input.value.toLowerCase().trim();

    const cards = document.querySelectorAll(".shelter-card");

    let visibleCount = 0;

    cards.forEach(function(card) {

        const text = card.innerText.toLowerCase();

        if (text.includes(filter)) {
            card.style.display = "";
            visibleCount++;
        } else {
            card.style.display = "none";
        }

    });

    document.getElementById("resultCount").innerText =
        visibleCount + " Shelters Found";

    document.getElementById("noSearchResult").style.display =
        visibleCount === 0 ? "block" : "none";
}
</script>

</body>
</html>