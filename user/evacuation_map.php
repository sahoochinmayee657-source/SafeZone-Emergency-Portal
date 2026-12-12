<?php
require_once '../config/db.php';

// Fetch all shelters
$sql = "SELECT * FROM shelters ORDER BY shelter_id DESC";
$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Unable to fetch shelter information: " . htmlspecialchars(mysqli_error($conn)));
}

$shelters = [];

while ($row = mysqli_fetch_assoc($result)) {
    $shelters[] = $row;
}

$totalShelters = count($shelters);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Evacuation Map | SafeZone</title>

    <!-- Leaflet Map CSS -->
    <link
        rel="stylesheet"
        href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
    >

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f4f7fb;
            color: #263445;
        }

        /* NAVBAR */

        .navbar {
            background: #102c4e;
            color: white;
            padding: 17px 6%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        .logo {
            font-size: 25px;
            font-weight: bold;
        }

        .logo span {
            color: #36c6b4;
        }

        .navbar nav {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
        }

        .navbar nav a {
            color: white;
            text-decoration: none;
            font-size: 14px;
        }

        .navbar nav a:hover {
            color: #36c6b4;
        }

        /* PAGE HEADER */

        .page-header {
            background: linear-gradient(120deg, #102c4e, #176b87);
            color: white;
            padding: 40px 6%;
        }

        .page-header h1 {
            font-size: 32px;
            margin-bottom: 12px;
        }

        .page-header p {
            line-height: 1.7;
            max-width: 750px;
        }

        /* MAIN CONTAINER */

        .container {
            width: 88%;
            max-width: 1250px;
            margin: 30px auto;
        }

        /* SEARCH SECTION */

        .search-box {
            background: white;
            padding: 22px;
            border-radius: 10px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.06);
            margin-bottom: 25px;
        }

        .search-box label {
            display: block;
            font-weight: bold;
            margin-bottom: 12px;
            color: #102c4e;
        }

        .search-input {
            width: 100%;
            padding: 14px;
            border: 1px solid #ccd6e0;
            border-radius: 7px;
            font-size: 15px;
            outline: none;
        }

        .search-input:focus {
            border-color: #159b91;
            box-shadow: 0 0 0 3px rgba(21,155,145,0.12);
        }

        .search-info {
            margin-top: 10px;
            font-size: 13px;
            color: #68788a;
        }

        /* STATISTICS */

        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 18px;
            margin-bottom: 25px;
        }

        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.05);
        }

        .stat-card h3 {
            font-size: 26px;
            color: #087e82;
            margin-bottom: 6px;
        }

        .stat-card p {
            color: #64748b;
            font-size: 14px;
        }

        /* SECTION TITLE */

        .section-title {
            font-size: 22px;
            color: #102c4e;
            margin-bottom: 17px;
        }

        /* MAP */

        #map {
            height: 450px;
            width: 100%;
            border-radius: 12px;
            border: 1px solid #dce4ec;
            z-index: 1;
            margin-bottom: 35px;
        }

        /* SHELTER LIST */

        .shelter-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(270px, 1fr));
            gap: 20px;
        }

        .shelter-card {
            background: white;
            border-radius: 10px;
            padding: 22px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.06);
            border-left: 4px solid #159b91;
            transition: 0.2s;
        }

        .shelter-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 18px rgba(0,0,0,0.09);
        }

        .shelter-card h3 {
            color: #102c4e;
            font-size: 19px;
            margin-bottom: 12px;
        }

        .shelter-card p {
            color: #596b7e;
            font-size: 14px;
            margin: 9px 0;
            line-height: 1.5;
        }

        .status {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            margin-top: 8px;
        }

        .available {
            background: #dcfce7;
            color: #166534;
        }

        .full {
            background: #fee2e2;
            color: #991b1b;
        }

        .details-btn {
            display: inline-block;
            background: #102c4e;
            color: white;
            text-decoration: none;
            padding: 10px 15px;
            border-radius: 6px;
            margin-top: 14px;
            font-size: 13px;
        }

        .details-btn:hover {
            background: #087e82;
        }

        .directions-btn {
            display: inline-block;
            background: #159b91;
            color: white;
            text-decoration: none;
            padding: 10px 15px;
            border-radius: 6px;
            margin-top: 14px;
            margin-left: 5px;
            font-size: 13px;
        }

        .directions-btn:hover {
            background: #087e82;
        }

        /* NO RESULTS */

        #noResults {
            display: none;
            background: white;
            padding: 25px;
            text-align: center;
            border-radius: 10px;
            color: #c0392b;
            margin-top: 15px;
        }

        /* NOTICE */

        .notice {
            background: #fff5e8;
            border-left: 5px solid #e89a32;
            padding: 18px;
            border-radius: 7px;
            margin-top: 30px;
            line-height: 1.7;
            font-size: 14px;
        }

        /* FOOTER */

        footer {
            background: #102c4e;
            color: white;
            text-align: center;
            padding: 23px;
            margin-top: 45px;
            font-size: 14px;
        }

        @media(max-width: 650px) {
            .navbar {
                flex-direction: column;
                align-items: flex-start;
            }

            .navbar nav {
                gap: 12px;
            }

            .page-header h1 {
                font-size: 25px;
            }

            .container {
                width: 92%;
            }

            #map {
                height: 350px;
            }
        }
    </style>

</head>

<body>

<!-- NAVBAR -->

<header class="navbar">

    <div class="logo">
        Safe<span>Zone</span>
    </div>

    <nav>
        <a href="../index.php">Home</a>
        <a href="../about.php">About</a>
        <a href="find_shelter.php">Find Shelter</a>
        <a href="evacuation_map.php">Evacuation Map</a>
        <a href="medical_support.php">Medical Support</a>
        <a href="supplies.php">Supplies</a>
    </nav>

</header>


<!-- PAGE HEADER -->

<section class="page-header">

    <h1>Emergency Shelter Map</h1>

    <p>
        Find registered emergency shelters and check their locations,
        availability and capacity. Search using a shelter name or district.
    </p>

</section>


<main class="container">

    <!-- SEARCH -->

    <section class="search-box">

        <label for="searchInput">Search Emergency Shelters</label>

        <input
            type="text"
            id="searchInput"
            class="search-input"
            placeholder="Enter shelter name or district..."
            autocomplete="off"
        >

        <p class="search-info" id="searchInfo">
            Showing <?php echo $totalShelters; ?> registered shelters.
        </p>

    </section>


    <!-- STATISTICS -->

    <section class="stats">

        <div class="stat-card">
            <h3><?php echo $totalShelters; ?></h3>
            <p>Registered Shelters</p>
        </div>

        <div class="stat-card">
            <h3 id="availableCount">
                <?php
                $availableCount = 0;

                foreach ($shelters as $s) {
                    if ((int)$s['current_occupancy'] < (int)$s['total_capacity']) {
                        $availableCount++;
                    }
                }

                echo $availableCount;
                ?>
            </h3>
            <p>Shelters With Available Seats</p>
        </div>

        <div class="stat-card">
            <h3 id="mapMarkerCount">0</h3>
            <p>Map Locations Displayed</p>
        </div>

    </section>


    <!-- MAP -->

    <h2 class="section-title">Shelter Locations on Map</h2>

    <div id="map"></div>


    <!-- SHELTER LIST -->

    <h2 class="section-title">Registered Shelter Details</h2>

    <div class="shelter-grid" id="shelterGrid">

        <?php foreach ($shelters as $shelter): ?>

            <?php
                $name = $shelter['shelter_name'] ?? '';
                $district = $shelter['district'] ?? '';

                $capacity = (int)($shelter['total_capacity'] ?? 0);
                $occupancy = (int)($shelter['current_occupancy'] ?? 0);

                $available = max(0, $capacity - $occupancy);

                $hasCoordinates =
                    isset($shelter['latitude'], $shelter['longitude']) &&
                    $shelter['latitude'] !== null &&
                    $shelter['longitude'] !== null &&
                    is_numeric($shelter['latitude']) &&
                    is_numeric($shelter['longitude']) &&
                    abs((float)$shelter['latitude']) > 0.000001 &&
                    abs((float)$shelter['longitude']) > 0.000001;

                $latitude = $hasCoordinates ? (float)$shelter['latitude'] : null;
                $longitude = $hasCoordinates ? (float)$shelter['longitude'] : null;

                $isAvailable = $available > 0;
            ?>

            <article
                class="shelter-card"

                data-name="<?php echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?>"

                data-district="<?php echo htmlspecialchars($district, ENT_QUOTES, 'UTF-8'); ?>"

                data-lat="<?php echo $hasCoordinates ? $latitude : ''; ?>"

                data-lng="<?php echo $hasCoordinates ? $longitude : ''; ?>"

                data-id="<?php echo (int)$shelter['shelter_id']; ?>"
            >

                <h3>
                    <?php echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?>
                </h3>

                <p>
                    <strong>District:</strong>
                    <?php echo htmlspecialchars($district, ENT_QUOTES, 'UTF-8'); ?>
                </p>

                <p>
                    <strong>Total Capacity:</strong>
                    <?php echo $capacity; ?>
                </p>

                <p>
                    <strong>Current Occupancy:</strong>
                    <?php echo $occupancy; ?>
                </p>

                <p>
                    <strong>Available Seats:</strong>
                    <?php echo $available; ?>
                </p>

                <?php if ($isAvailable): ?>

                    <span class="status available">
                        Seats Available
                    </span>

                <?php else: ?>

                    <span class="status full">
                        Shelter Full
                    </span>

                <?php endif; ?>


                <br>

                <a
                    href="shelter_details.php?id=<?php echo (int)$shelter['shelter_id']; ?>"
                    class="details-btn"
                >
                    View Details
                </a>


                <?php if ($hasCoordinates): ?>

                    <a
                        href="https://www.google.com/maps/dir/?api=1&destination=<?php echo $latitude; ?>,<?php echo $longitude; ?>"
                        target="_blank"
                        rel="noopener"
                        class="directions-btn"
                    >
                        Directions
                    </a>

                <?php endif; ?>

            </article>

        <?php endforeach; ?>

    </div>


    <div id="noResults">
        <h3>No shelters found!</h3>
        <p>Please try another shelter name or district.</p>
    </div>


    <!-- EMERGENCY NOTICE -->

    <div class="notice">

        <strong>Emergency Notice:</strong>

        This map displays registered shelter locations only.
        It does not show verified evacuation routes or guarantee
        road safety. During an emergency, follow instructions from
        local disaster-management authorities and emergency services.

        Do not rely on this map as your sole source of evacuation guidance.

    </div>

</main>


<!-- FOOTER -->

<footer>

    <p>
        &copy; <?php echo date('Y'); ?> SafeZone Emergency Shelter Portal.
        Stay Safe, Stay Prepared.
    </p>

</footer>


<!-- LEAFLET MAP JAVASCRIPT -->

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>


<script>

// INITIALIZE MAP

const map = L.map('map').setView([20.2961, 85.8245], 7);


// LOAD OPENSTREETMAP

L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {

    attribution: '&copy; OpenStreetMap contributors',

    maxZoom: 19

}).addTo(map);


// GET ALL SHELTER CARDS

const shelterCards = document.querySelectorAll('.shelter-card');

const searchInput = document.getElementById('searchInput');

const noResults = document.getElementById('noResults');

const searchInfo = document.getElementById('searchInfo');

const markerCount = document.getElementById('mapMarkerCount');


// STORE MAP MARKERS

const shelterMarkers = [];


// ADD SHELTER MARKERS

shelterCards.forEach(function(card) {

    const name = card.dataset.name;

    const district = card.dataset.district;

    const latitude = parseFloat(card.dataset.lat);

    const longitude = parseFloat(card.dataset.lng);

    const shelterId = card.dataset.id;

    const capacity = card.querySelectorAll('p')[1]?.textContent || '';

    const occupancy = card.querySelectorAll('p')[2]?.textContent || '';

    const available = card.querySelectorAll('p')[3]?.textContent || '';

    // Only add markers when valid coordinates exist.

    if (
        Number.isFinite(latitude) &&
        Number.isFinite(longitude) &&
        Math.abs(latitude) <= 90 &&
        Math.abs(longitude) <= 180 &&
        latitude !== 0 &&
        longitude !== 0
    ) {

        const marker = L.marker([latitude, longitude]).addTo(map);

        marker.bindPopup(`
            <div style="min-width:180px">

                <h3 style="color:#102c4e;margin-bottom:8px">
                    ${escapeHTML(name)}
                </h3>

                <p><strong>District:</strong> ${escapeHTML(district)}</p>

                <p>${escapeHTML(capacity)}</p>

                <p>${escapeHTML(occupancy)}</p>

                <p>${escapeHTML(available)}</p>

                <br>

                <a
                    href="shelter_details.php?id=${encodeURIComponent(shelterId)}"
                    style="color:#087e82;font-weight:bold"
                >
                    View Shelter Details
                </a>

            </div>
        `);

        shelterMarkers.push({
            marker: marker,
            card: card,
            name: name.toLowerCase(),
            district: district.toLowerCase()
        });

    }

});


// SHOW TOTAL MAP MARKERS

markerCount.textContent = shelterMarkers.length;


// FIT MAP TO MARKERS

if (shelterMarkers.length > 0) {

    const markerGroup = L.featureGroup(
        shelterMarkers.map(item => item.marker)
    );

    map.fitBounds(markerGroup.getBounds(), {
        padding: [35, 35],
        maxZoom: 12
    });

}


// SAFE HTML TEXT

function escapeHTML(value) {

    return String(value).replace(/[&<>"']/g, function(character) {

        const entities = {
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        };

        return entities[character];

    });

}


// SEARCH FUNCTION

searchInput.addEventListener('input', function() {

    const searchValue = this.value.trim().toLowerCase();

    let visibleCards = 0;

    let visibleMarkers = [];

    // FILTER SHELTER CARDS

    shelterCards.forEach(function(card) {

        const shelterName = (card.dataset.name || '').toLowerCase();

        const district = (card.dataset.district || '').toLowerCase();

        const matches =
            shelterName.includes(searchValue) ||
            district.includes(searchValue);

        if (matches) {

            card.style.display = '';

            visibleCards++;

        } else {

            card.style.display = 'none';

        }

    });


    // FILTER MAP MARKERS

    shelterMarkers.forEach(function(item) {

        const matches =
            item.name.includes(searchValue) ||
            item.district.includes(searchValue);

        if (matches) {

            if (!map.hasLayer(item.marker)) {
                item.marker.addTo(map);
            }

            visibleMarkers.push(item.marker);

        } else {

            if (map.hasLayer(item.marker)) {
                map.removeLayer(item.marker);
            }

        }

    });


    // UPDATE SEARCH MESSAGE

    searchInfo.textContent =
        'Showing ' + visibleCards + ' of ' + shelterCards.length +
        ' registered shelters.';


    // UPDATE MAP MARKER COUNT

    markerCount.textContent = visibleMarkers.length;


    // SHOW OR HIDE NO RESULTS MESSAGE

    noResults.style.display =
        visibleCards === 0 ? 'block' : 'none';


    // ZOOM TO MATCHING MARKERS

    if (visibleMarkers.length > 0) {

        const group = L.featureGroup(visibleMarkers);

        map.fitBounds(group.getBounds(), {
            padding: [35, 35],
            maxZoom: 13
        });

    }

});

</script>

</body>
</html>
