<?php
session_start();
require_once '../config/db.php';

// Check admin login
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

$message = "";
$message_type = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $shelter_name = trim($_POST['shelter_name']);
    $district = trim($_POST['district']);
    $total_capacity = (int) $_POST['total_capacity'];
    $current_occupancy = (int) $_POST['current_occupancy'];

    // Validate form
    if (
        empty($shelter_name) ||
        empty($district) ||
        $total_capacity <= 0 ||
        $current_occupancy < 0
    ) {
        $message = "Please enter valid shelter details.";
        $message_type = "error";

    } elseif ($current_occupancy > $total_capacity) {

        $message = "Current occupancy cannot exceed total capacity.";
        $message_type = "error";

    } else {

        // Insert shelter into database
        $stmt = $conn->prepare(
            "INSERT INTO shelters
            (shelter_name, district, total_capacity, current_occupancy)
            VALUES (?, ?, ?, ?)"
        );

        $stmt->bind_param(
            "ssii",
            $shelter_name,
            $district,
            $total_capacity,
            $current_occupancy
        );

        if ($stmt->execute()) {
            $message = "Shelter added successfully!";
            $message_type = "success";
        } else {
            $message = "Unable to add shelter. Please try again.";
            $message_type = "error";
        }

        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Add Shelter | SafeZone Admin</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f2f5f9;
            color: #263445;
        }

        .navbar {
            background: #142d4e;
            color: white;
            padding: 20px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .navbar h2 {
            font-size: 23px;
        }

        .navbar a {
            color: white;
            text-decoration: none;
            margin-left: 20px;
            font-size: 14px;
        }

        .container {
            max-width: 650px;
            margin: 45px auto;
            padding: 0 20px;
        }

        .form-box {
            background: white;
            padding: 35px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        }

        .form-box h1 {
            color: #142d4e;
            margin-bottom: 10px;
            font-size: 27px;
        }

        .form-box p {
            color: #777;
            margin-bottom: 25px;
            line-height: 1.5;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #263445;
        }

        input {
            width: 100%;
            padding: 13px;
            border: 1px solid #ccd3dc;
            border-radius: 6px;
            font-size: 15px;
            outline: none;
        }

        input:focus {
            border-color: #2474b5;
        }

        button {
            width: 100%;
            padding: 14px;
            background: #1769aa;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            cursor: pointer;
            margin-top: 5px;
        }

        button:hover {
            background: #105487;
        }

        .message {
            padding: 13px;
            margin-bottom: 20px;
            border-radius: 6px;
            font-size: 14px;
        }

        .success {
            background: #d8f3df;
            color: #176b32;
        }

        .error {
            background: #ffe0e0;
            color: #a32121;
        }

        .back-link {
            display: inline-block;
            margin-top: 22px;
            color: #1769aa;
            text-decoration: none;
            font-weight: bold;
        }

        .back-link:hover {
            text-decoration: underline;
        }

        footer {
            text-align: center;
            padding: 20px;
            color: #777;
            font-size: 13px;
        }

        @media (max-width: 600px) {
            .navbar {
                padding: 18px;
                flex-direction: column;
                gap: 12px;
            }

            .navbar a {
                margin: 0 7px;
            }

            .form-box {
                padding: 25px 20px;
            }
        }
    </style>
</head>

<body>

    <div class="navbar">
        <h2>SafeZone Admin</h2>

        <div>
            <a href="dashboard.php">Dashboard</a>
            <a href="../logout.php">Logout</a>
        </div>
    </div>

    <div class="container">

        <div class="form-box">

            <h1>Add New Shelter</h1>

            <p>
                Enter the details below to register a new emergency shelter
                in the SafeZone portal.
            </p>

            <?php if (!empty($message)): ?>
                <div class="message <?php echo $message_type; ?>">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="">

                <div class="form-group">
                    <label for="shelter_name">Shelter Name</label>
                    <input
                        type="text"
                        id="shelter_name"
                        name="shelter_name"
                        placeholder="Enter shelter name"
                        value="<?php echo htmlspecialchars($_POST['shelter_name'] ?? ''); ?>"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="district">District</label>
                    <input
                        type="text"
                        id="district"
                        name="district"
                        placeholder="Enter district name"
                        value="<?php echo htmlspecialchars($_POST['district'] ?? ''); ?>"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="total_capacity">Total Capacity</label>
                    <input
                        type="number"
                        id="total_capacity"
                        name="total_capacity"
                        placeholder="Enter total capacity"
                        min="1"
                        value="<?php echo htmlspecialchars($_POST['total_capacity'] ?? ''); ?>"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="current_occupancy">Current Occupancy</label>
                    <input
                        type="number"
                        id="current_occupancy"
                        name="current_occupancy"
                        placeholder="Enter current number of people"
                        min="0"
                        value="<?php echo htmlspecialchars($_POST['current_occupancy'] ?? '0'); ?>"
                        required
                    >
                </div>

                <button type="submit">Add Shelter</button>

            </form>

            <a href="dashboard.php" class="back-link">
                ← Back to Dashboard
            </a>

        </div>

    </div>

    <footer>
        &copy; 2026 SafeZone | Emergency Shelter and Evacuation Portal
    </footer>

</body>
</html>