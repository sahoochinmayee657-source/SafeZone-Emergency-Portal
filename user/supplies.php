
<?php
require_once '../config/db.php';

$supplies = [
    [
        'icon' => '🍚',
        'title' => 'Food Supplies',
        'items' => [
            'Rice and dry food',
            'Biscuits and packaged snacks',
            'Ready-to-eat food packets',
            'Canned food',
            'Energy bars'
        ]
    ],
    [
        'icon' => '💧',
        'title' => 'Drinking Water',
        'items' => [
            'Sealed drinking water bottles',
            'Water storage containers',
            'Water purification tablets',
            'Water purification filters',
            'ORS packets'
        ]
    ],
    [
        'icon' => '🩹',
        'title' => 'Medical Supplies',
        'items' => [
            'First-aid kit',
            'Bandages and cotton',
            'Antiseptic solution',
            'Disposable gloves',
            'Prescribed medicines'
        ]
    ],
    [
        'icon' => '🧼',
        'title' => 'Hygiene Supplies',
        'items' => [
            'Soap and handwash',
            'Toothbrush and toothpaste',
            'Sanitary pads',
            'Wet wipes',
            'Towels and tissues'
        ]
    ],
    [
        'icon' => '🔦',
        'title' => 'Emergency Essentials',
        'items' => [
            'Torch and extra batteries',
            'Power bank',
            'Emergency whistle',
            'Battery-powered radio',
            'Important documents in waterproof bags'
        ]
    ],
    [
        'icon' => '🧥',
        'title' => 'Clothing and Bedding',
        'items' => [
            'Extra clothes',
            'Blankets',
            'Raincoats',
            'Bedsheets',
            'Waterproof footwear'
        ]
    ]
];
?>

<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Food & Water Supplies | SafeZone</title>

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
    background: white;
    padding: 18px 6%;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.07);
}

.logo {
    color: #193957;
    font-size: 26px;
    font-weight: bold;
}

.logo span {
    color: #e45d52;
}

.navbar nav {
    display: flex;
    flex-wrap: wrap;
    gap: 18px;
    align-items: center;
}

.navbar nav a {
    text-decoration: none;
    color: #193957;
    font-weight: 600;
    font-size: 14px;
}

.navbar nav a:hover,
.navbar nav a.active {
    color: #e45d52;
}

/* HERO */

.hero {
    background: linear-gradient(120deg, #153858, #205a7d);
    color: white;
    padding: 65px 8%;
}

.hero-content {
    max-width: 850px;
}

.hero small {
    color: #ffb5a8;
    font-weight: bold;
    letter-spacing: 2px;
}

.hero h1 {
    font-size: 40px;
    margin: 18px 0;
}

.hero p {
    line-height: 1.8;
    font-size: 16px;
    max-width: 750px;
}

.hero-btn {
    display: inline-block;
    background: #e45d52;
    color: white;
    padding: 13px 22px;
    border-radius: 6px;
    text-decoration: none;
    margin-top: 22px;
    font-weight: bold;
}

.hero-btn:hover {
    background: #c7473e;
}

/* MAIN */

.container {
    width: 88%;
    max-width: 1200px;
    margin: 45px auto;
}

.section-heading {
    text-align: center;
    margin-bottom: 30px;
}

.section-heading h2 {
    color: #193957;
    font-size: 29px;
    margin-bottom: 12px;
}

.section-heading p {
    color: #68788a;
    line-height: 1.6;
}

/* SUPPLY CARDS */

.supply-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(270px, 1fr));
    gap: 22px;
}

.supply-card {
    background: white;
    padding: 25px;
    border-radius: 10px;
    border-top: 4px solid #159b91;
    box-shadow: 0 3px 12px rgba(0,0,0,0.06);
    transition: 0.3s;
}

.supply-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 7px 18px rgba(0,0,0,0.10);
}

.supply-icon {
    font-size: 35px;
    margin-bottom: 15px;
}

.supply-card h3 {
    color: #193957;
    font-size: 20px;
    margin-bottom: 15px;
}

.supply-card ul {
    list-style: none;
}

.supply-card li {
    color: #586b7d;
    padding: 9px 0;
    border-bottom: 1px solid #edf0f4;
    font-size: 14px;
}

.supply-card li::before {
    content: "✓";
    color: #159b91;
    font-weight: bold;
    margin-right: 9px;
}

/* CHECKLIST */

.checklist {
    background: white;
    padding: 28px;
    border-radius: 10px;
    margin-top: 45px;
    box-shadow: 0 3px 12px rgba(0,0,0,0.06);
}

.checklist h2 {
    color: #193957;
    margin-bottom: 12px;
}

.checklist p {
    color: #68788a;
    margin-bottom: 15px;
}

.checklist label {
    display: block;
    padding: 12px;
    border-bottom: 1px solid #edf0f4;
    cursor: pointer;
}

.checklist input {
    margin-right: 10px;
    accent-color: #159b91;
}

.progress-text {
    margin-top: 18px;
    font-weight: bold;
    color: #159b91;
}

/* NOTICE */

.notice {
    background: #fff4e5;
    border-left: 5px solid #e6a13b;
    padding: 20px;
    margin-top: 30px;
    border-radius: 7px;
    line-height: 1.7;
    font-size: 14px;
}

.notice strong {
    color: #9b5b10;
}

/* BUTTONS */

.action-buttons {
    text-align: center;
    margin: 35px 0;
}

.action-buttons a {
    display: inline-block;
    text-decoration: none;
    padding: 13px 22px;
    margin: 7px;
    border-radius: 6px;
    background: #193957;
    color: white;
    font-weight: bold;
}

.action-buttons a:hover {
    background: #159b91;
}

/* FOOTER */

footer {
    background: #102c4e;
    color: white;
    text-align: center;
    padding: 24px;
    margin-top: 40px;
    font-size: 14px;
}

@media(max-width: 650px) {

    .navbar {
        flex-direction: column;
    }

    .navbar nav {
        justify-content: center;
        gap: 12px;
    }

    .hero h1 {
        font-size: 30px;
    }

    .container {
        width: 92%;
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
        <a href="supplies.php" class="active">Food & Water</a>
    </nav>

</header>


<!-- HERO SECTION -->

<section class="hero">

    <div class="hero-content">

        <small>EMERGENCY PREPAREDNESS</small>

        <h1>Food & Water Supplies</h1>

        <p>
            Access important information about essential food,
            clean drinking water, medical supplies and emergency
            necessities during floods, cyclones and other disasters.
            Being prepared can help protect you and your family.
        </p>

        <a href="find_shelter.php" class="hero-btn">
            Find Emergency Shelter →
        </a>

    </div>

</section>


<main class="container">

    <!-- SUPPLY CATEGORIES -->

    <section class="section-heading">

        <h2>Essential Emergency Supplies</h2>

        <p>
            Know what supplies you should keep ready during an emergency.
        </p>

    </section>


    <section class="supply-grid">

        <?php foreach ($supplies as $supply): ?>

            <div class="supply-card">

                <div class="supply-icon">
                    <?php echo $supply['icon']; ?>
                </div>

                <h3>
                    <?php echo htmlspecialchars($supply['title']); ?>
                </h3>

                <ul>

                    <?php foreach ($supply['items'] as $item): ?>

                        <li>
                            <?php echo htmlspecialchars($item); ?>
                        </li>

                    <?php endforeach; ?>

                </ul>

            </div>

        <?php endforeach; ?>

    </section>


    <!-- CHECKLIST -->

    <section class="checklist">

        <h2>Emergency Packing Checklist</h2>

        <p>
            Tick the items you have already prepared.
        </p>

        <div id="checklistItems">

            <?php
            $checklistItems = [
                'Drinking water',
                'Dry food and biscuits',
                'First-aid kit',
                'Required medicines',
                'Torch and batteries',
                'Power bank',
                'Extra clothes',
                'Blanket',
                'Soap and hygiene products',
                'Important documents'
            ];
            ?>

            <?php foreach ($checklistItems as $index => $item): ?>

                <label>
                    <input
                        type="checkbox"
                        class="supply-checkbox"
                    >

                    <?php echo htmlspecialchars($item); ?>
                </label>

            <?php endforeach; ?>

        </div>

        <div class="progress-text" id="progressText">
            0 of <?php echo count($checklistItems); ?> items prepared.
        </div>

    </section>


    <!-- SAFETY NOTICE -->

    <div class="notice">

        <strong>Important Safety Guidance</strong>

        <p>
            Store drinking water in clean, covered containers.
            Use sealed food packets whenever possible. Do not consume
            food or water that may have been contaminated by floodwater.
            Follow instructions from local health and disaster-management
            authorities regarding safe food and water.
        </p>

    </div>


    <!-- NAVIGATION BUTTONS -->

    <div class="action-buttons">

        <a href="find_shelter.php">
            Find a Shelter
        </a>

        <a href="medical_support.php">
            Medical Support
        </a>

        <a href="evacuation_map.php">
            View Evacuation Map
        </a>

    </div>

</main>


<!-- FOOTER -->

<footer>

    <p>
        &copy; <?php echo date('Y'); ?> SafeZone Emergency Shelter Portal.
        Stay Safe, Stay Prepared.
    </p>

</footer>


<!-- CHECKLIST JAVASCRIPT -->

<script>

const checkboxes = document.querySelectorAll('.supply-checkbox');

const progressText = document.getElementById('progressText');

function updateChecklist() {

    let completed = 0;

    checkboxes.forEach(function(checkbox) {

        if (checkbox.checked) {
            completed++;
        }

    });

    progressText.textContent =
        completed + ' of ' + checkboxes.length + ' items prepared.';

}

checkboxes.forEach(function(checkbox) {

    checkbox.addEventListener('change', updateChecklist);

});

</script>

</body>
</html>
