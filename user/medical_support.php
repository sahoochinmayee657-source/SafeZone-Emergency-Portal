<?php
require_once '../config/db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Medical Support | SafeZone</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    background: #f4f7fa;
    color: #263746;
    line-height: 1.6;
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
    gap: 22px;
    flex-wrap: wrap;
}

.nav-links a {
    color: white;
    text-decoration: none;
    font-size: 14px;
}

.nav-links a:hover {
    color: #ff9999;
}

/* HERO */
.hero {
    background: linear-gradient(120deg, #173d59, #28708a);
    color: white;
    padding: 75px 8%;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 30px;
}

.hero-content {
    max-width: 650px;
}

.hero h1 {
    font-size: 42px;
    margin-bottom: 15px;
}

.hero h1 span {
    color: #ff9999;
}

.hero p {
    color: #e3edf3;
    font-size: 17px;
    margin-bottom: 25px;
}

.hero-btn {
    display: inline-block;
    background: #ed6868;
    color: white;
    text-decoration: none;
    padding: 13px 24px;
    border-radius: 6px;
    font-weight: bold;
}

.hero-btn:hover {
    background: #d84d4d;
}

.hero-icon {
    font-size: 110px;
    background: rgba(255,255,255,0.12);
    border-radius: 50%;
    width: 200px;
    height: 200px;
    display: flex;
    align-items: center;
    justify-content: center;
}

/* COMMON SECTIONS */
.contact-section,
.first-aid-section,
.health-section {
    padding: 55px 8%;
}

.section-heading {
    text-align: center;
    margin-bottom: 35px;
}

.section-heading h2 {
    color: #173d59;
    font-size: 30px;
    margin-bottom: 8px;
}

.section-heading p {
    color: #718096;
}

/* EMERGENCY CONTACTS */
.contact-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 22px;
}

.contact-card {
    background: white;
    text-align: center;
    padding: 30px 20px;
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.05);
    border-top: 5px solid #e76565;
}

.contact-icon {
    font-size: 42px;
    margin-bottom: 12px;
}

.contact-card h3 {
    color: #173d59;
    margin-bottom: 8px;
}

.contact-card p {
    color: #718096;
    font-size: 14px;
    margin-bottom: 15px;
}

.phone {
    display: inline-block;
    background: #e85f5f;
    color: white;
    text-decoration: none;
    padding: 10px 25px;
    border-radius: 6px;
    font-size: 18px;
    font-weight: bold;
}

.phone:hover {
    background: #c94545;
}

/* MEDICAL SERVICES */
.services-section {
    padding: 55px 8%;
    background: white;
}

.services-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 22px;
}

.service-card {
    padding: 28px;
    background: #f4f7fa;
    border-radius: 10px;
    border-left: 5px solid #28708a;
    transition: 0.3s;
}

.service-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 7px 20px rgba(0,0,0,0.07);
}

.service-card .icon {
    font-size: 36px;
    margin-bottom: 12px;
}

.service-card h3 {
    color: #173d59;
    margin-bottom: 10px;
}

.service-card p {
    color: #718096;
    font-size: 14px;
}

/* FIRST AID */
.first-aid-container {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 35px;
    align-items: center;
}

.first-aid-content h2 {
    color: #173d59;
    font-size: 30px;
    margin-bottom: 18px;
}

.first-aid-content p {
    color: #718096;
    margin-bottom: 18px;
}

.first-aid-list {
    list-style: none;
}

.first-aid-list li {
    background: white;
    padding: 13px 16px;
    margin-bottom: 10px;
    border-radius: 7px;
    border-left: 4px solid #35a477;
}

.first-aid-box {
    background: #173d59;
    color: white;
    padding: 35px;
    border-radius: 12px;
}

.first-aid-box h3 {
    font-size: 25px;
    margin-bottom: 15px;
}

.first-aid-box p {
    color: #dce8f0;
    margin-bottom: 12px;
}

/* SPECIAL CARE */
.special-section {
    padding: 55px 8%;
    background: white;
}

.special-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 18px;
}

.special-card {
    background: #f3f7fa;
    padding: 25px 18px;
    text-align: center;
    border-radius: 10px;
}

.special-card .icon {
    font-size: 40px;
    margin-bottom: 12px;
}

.special-card h3 {
    color: #173d59;
    margin-bottom: 8px;
    font-size: 17px;
}

.special-card p {
    color: #718096;
    font-size: 13px;
}

/* HEALTH GUIDANCE */
.health-box {
    max-width: 950px;
    margin: auto;
    background: #e9f4f7;
    padding: 35px;
    border-radius: 12px;
}

.health-box h2 {
    color: #173d59;
    margin-bottom: 20px;
}

.health-list {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 15px;
}

.health-item {
    background: white;
    padding: 15px;
    border-radius: 7px;
}

/* WARNING */
.warning {
    margin: 0 8% 55px;
    padding: 25px;
    background: #fff1e9;
    border-left: 5px solid #e76565;
    border-radius: 8px;
}

.warning h3 {
    color: #b74444;
    margin-bottom: 8px;
}

.warning p {
    color: #795b51;
}

/* FOOTER */
footer {
    background: #102c46;
    color: white;
    text-align: center;
    padding: 30px;
}

footer p {
    color: #cbd5df;
    font-size: 14px;
}

footer a {
    color: #ff9999;
    text-decoration: none;
}

/* RESPONSIVE */
@media(max-width: 900px) {
    .contact-grid,
    .services-grid {
        grid-template-columns: repeat(2, 1fr);
    }

    .special-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media(max-width: 600px) {
    .navbar {
        flex-direction: column;
        gap: 15px;
    }

    .nav-links {
        justify-content: center;
        gap: 14px;
    }

    .hero {
        flex-direction: column;
        text-align: center;
        padding: 50px 7%;
    }

    .hero h1 {
        font-size: 32px;
    }

    .hero-icon {
        width: 120px;
        height: 120px;
        font-size: 65px;
    }

    .contact-grid,
    .services-grid,
    .special-grid,
    .first-aid-container,
    .health-list {
        grid-template-columns: 1fr;
    }

    .contact-section,
    .services-section,
    .first-aid-section,
    .special-section,
    .health-section {
        padding: 40px 6%;
    }

    .warning {
        margin: 0 6% 40px;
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
        <a href="medical_support.php">Medical Support</a>
        <a href="supplies.php">Food & Water</a>
    </div>

</nav>

<!-- HERO SECTION -->
<section class="hero">

    <div class="hero-content">

        <h1>
            Emergency <span>Medical Support</span>
        </h1>

        <p>
            Health and medical assistance information for people
            affected by floods, cyclones and other natural disasters.
            Find emergency contacts, first-aid guidance and essential
            health precautions.
        </p>

        <a href="#emergency-contacts" class="hero-btn">
            Emergency Contacts →
        </a>

    </div>

    <div class="hero-icon">🏥</div>

</section>

<!-- EMERGENCY CONTACTS -->
<section class="contact-section" id="emergency-contacts">

    <div class="section-heading">
        <h2>Emergency Contact Numbers</h2>
        <p>Use these emergency contacts when immediate assistance is needed.</p>
    </div>

    <div class="contact-grid">

        <div class="contact-card">
            <div class="contact-icon">🚨</div>
            <h3>National Emergency</h3>
            <p>For emergency assistance in India.</p>
            <a href="tel:112" class="phone">112</a>
        </div>

        <div class="contact-card">
            <div class="contact-icon">🚑</div>
            <h3>Ambulance Service</h3>
            <p>For urgent medical transportation. Availability may vary by location.</p>
            <a href="tel:108" class="phone">108</a>
        </div>

        <div class="contact-card">
            <div class="contact-icon">🏥</div>
            <h3>Nearest Hospital</h3>
            <p>Find a nearby government hospital or medical facility.</p>
            <a href="https://www.google.com/maps/search/government+hospital+near+me"
               target="_blank" rel="noopener noreferrer" class="phone">
                Find Hospital
            </a>
        </div>

    </div>
</section>

<!-- MEDICAL SERVICES -->
<section class="services-section">

    <div class="section-heading">
        <h2>Medical Assistance Services</h2>
        <p>Important medical support services during emergency situations.</p>
    </div>

    <div class="services-grid">

        <div class="service-card">
            <div class="icon">🩺</div>
            <h3>Basic Health Checkup</h3>
            <p>Medical professionals can assess health conditions and identify people who need further treatment.</p>
        </div>

        <div class="service-card">
            <div class="icon">💊</div>
            <h3>Medicine Assistance</h3>
            <p>Keep essential prescribed medicines and prescriptions available during emergency evacuation.</p>
        </div>

        <div class="service-card">
            <div class="icon">🩹</div>
            <h3>First Aid Support</h3>
            <p>Basic first-aid assistance may help with minor injuries while professional medical help is arranged.</p>
        </div>

        <div class="service-card">
            <div class="icon">🚑</div>
            <h3>Emergency Transportation</h3>
            <p>Contact emergency services when someone needs urgent transportation to a medical facility.</p>
        </div>

        <div class="service-card">
            <div class="icon">🧼</div>
            <h3>Health and Hygiene</h3>
            <p>Maintain personal hygiene and use safe drinking water to reduce the risk of illness.</p>
        </div>

        <div class="service-card">
            <div class="icon">❤️</div>
            <h3>Emotional Support</h3>
            <p>Provide a calm and supportive environment for people experiencing distress after a disaster.</p>
        </div>

    </div>
</section>

<!-- FIRST AID -->
<section class="first-aid-section">

    <div class="first-aid-container">

        <div class="first-aid-content">

            <h2>Basic Emergency First-Aid Kit</h2>

            <p>
                A small first-aid kit can help you prepare for minor
                injuries during evacuation and emergency situations.
            </p>

            <ul class="first-aid-list">
                <li>✓ Sterile gauze and bandages</li>
                <li>✓ Adhesive bandages</li>
                <li>✓ Antiseptic wipes</li>
                <li>✓ Disposable gloves</li>
                <li>✓ Digital thermometer</li>
                <li>✓ Regular prescribed medicines</li>
                <li>✓ Emergency medical information</li>
            </ul>

        </div>

        <div class="first-aid-box">

            <h3>First-Aid Reminder</h3>

            <p>Keep your first-aid kit in a waterproof bag.</p>
            <p>Check the expiry dates of medicines and supplies regularly.</p>
            <p>Do not give medicines to another person without appropriate medical advice.</p>
            <p>For serious injuries or medical emergencies, contact emergency services immediately.</p>

        </div>

    </div>
</section>

<!-- SPECIAL CARE -->
<section class="special-section">

    <div class="section-heading">
        <h2>Special Medical Care</h2>
        <p>Some people may require additional medical assistance during disasters.</p>
    </div>

    <div class="special-grid">

        <div class="special-card">
            <div class="icon">👶</div>
            <h3>Children & Infants</h3>
            <p>Keep essential medicines, baby food and clean supplies available.</p>
        </div>

        <div class="special-card">
            <div class="icon">🤰</div>
            <h3>Pregnant Women</h3>
            <p>Keep medical records and contact details of healthcare providers.</p>
        </div>

        <div class="special-card">
            <div class="icon">👵</div>
            <h3>Elderly People</h3>
            <p>Ensure access to regular medicines, mobility aids and medical records.</p>
        </div>

        <div class="special-card">
            <div class="icon">♿</div>
            <h3>People with Disabilities</h3>
            <p>Arrange accessible transportation and necessary assistive devices.</p>
        </div>

    </div>
</section>

<!-- HEALTH AND HYGIENE -->
<section class="health-section">

    <div class="health-box">

        <h2>Health and Hygiene During Disasters</h2>

        <div class="health-list">

            <div class="health-item">💧 Drink safe or treated water.</div>
            <div class="health-item">🧼 Wash hands regularly with soap.</div>
            <div class="health-item">🍲 Eat properly stored and safe food.</div>
            <div class="health-item">🦟 Protect yourself from mosquitoes.</div>
            <div class="health-item">🩹 Clean and cover minor wounds.</div>
            <div class="health-item">💊 Continue prescribed medicines as directed.</div>

        </div>

    </div>
</section>

<!-- MEDICAL WARNING -->
<section class="warning">

    <h3>Important Medical Notice</h3>

    <p>
        This page provides general emergency preparedness information.
        It does not replace professional medical advice, diagnosis or treatment.
        In case of a medical emergency, contact emergency services or visit
        the nearest medical facility. Follow instructions from qualified
        healthcare professionals and local authorities.
    </p>

</section>

<!-- FOOTER -->
<footer>

    <h3>SafeZone</h3>

    <p>Emergency Shelter and Evacuation Information Portal</p>

    <p style="margin-top:10px;">
        &copy; <?php echo date('Y'); ?> SafeZone. All Rights Reserved.
    </p>

    <p style="margin-top:10px;">
        <a href="find_shelter.php">Find Shelter</a> |
        <a href="evacuation_map.php">Evacuation Map</a> |
        <a href="supplies.php">Food & Water</a>
    </p>

</footer>

</body>
</html>