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

// Add new alert
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_alert'])) {

    $alert_type = trim($_POST['alert_type']);
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $district = trim($_POST['district']);

    if (empty($alert_type) || empty($title) || empty($description) || empty($district)) {

        $message = "Please fill in all fields.";
        $message_type = "error";

    } else {

        $stmt = $conn->prepare(
            "INSERT INTO alerts (alert_type, title, description, district)
             VALUES (?, ?, ?, ?)"
        );

        $stmt->bind_param(
            "ssss",
            $alert_type,
            $title,
            $description,
            $district
        );

        if ($stmt->execute()) {
            $stmt->close();
            header("Location: manage_alerts.php?success=added");
            exit();
        } else {
            $message = "Unable to add alert. Please try again.";
            $message_type = "error";
            $stmt->close();
        }
    }
}

// Delete alert
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['delete_alert'])) {

    $alert_id = (int) $_POST['alert_id'];

    if ($alert_id > 0) {

        $stmt = $conn->prepare(
            "DELETE FROM alerts WHERE alert_id = ?"
        );

        $stmt->bind_param("i", $alert_id);

        if ($stmt->execute() && $stmt->affected_rows > 0) {
            $stmt->close();
            header("Location: manage_alerts.php?success=deleted");
            exit();
        } else {
            $message = "Alert could not be deleted.";
            $message_type = "error";
            $stmt->close();
        }
    }
}

// Success messages
if (isset($_GET['success'])) {

    if ($_GET['success'] == "added") {
        $message = "Emergency alert added successfully!";
        $message_type = "success";
    } elseif ($_GET['success'] == "deleted") {
        $message = "Emergency alert deleted successfully!";
        $message_type = "success";
    }
}

// Fetch all alerts
$alerts = $conn->query(
    "SELECT * FROM alerts ORDER BY created_at DESC"
);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manage Alerts | SafeZone Admin</title>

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

        .sidebar {
            width: 240px;
            height: 100vh;
            background: #142d4e;
            position: fixed;
            top: 0;
            left: 0;
            padding: 25px 15px;
        }

        .sidebar h2 {
            color: white;
            text-align: center;
            margin-bottom: 35px;
        }

        .sidebar a {
            display: block;
            color: #dce6f1;
            text-decoration: none;
            padding: 14px 15px;
            margin-bottom: 8px;
            border-radius: 6px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #2474b5;
            color: white;
        }

        .main {
            margin-left: 240px;
            padding: 30px;
        }

        .topbar {
            background: white;
            padding: 20px 25px;
            border-radius: 8px;
            margin-bottom: 30px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }

        .topbar h1 {
            color: #142d4e;
        }

        .form-section,
        .table-section {
            background: white;
            padding: 25px;
            border-radius: 9px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.05);
            margin-bottom: 30px;
        }

        h2 {
            color: #142d4e;
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
        }

        input,
        select,
        textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccd3dc;
            border-radius: 5px;
            font-size: 15px;
        }

        textarea {
            resize: vertical;
            min-height: 100px;
        }

        input:focus,
        select:focus,
        textarea:focus {
            outline: none;
            border-color: #2474b5;
        }

        .add-btn {
            background: #1769aa;
            color: white;
            border: none;
            padding: 13px 22px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 15px;
        }

        .add-btn:hover {
            background: #105487;
        }

        .delete-btn {
            background: #dc3545;
            color: white;
            border: none;
            padding: 8px 13px;
            border-radius: 4px;
            cursor: pointer;
        }

        .delete-btn:hover {
            background: #b52a37;
        }

        .message {
            padding: 13px;
            border-radius: 5px;
            margin-bottom: 20px;
        }

        .success {
            background: #d8f3df;
            color: #176b32;
        }

        .error {
            background: #ffe0e0;
            color: #a32121;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 700px;
        }

        th,
        td {
            padding: 14px;
            text-align: left;
            border-bottom: 1px solid #e5e9ef;
        }

        th {
            background: #edf3f9;
            color: #142d4e;
        }

        td {
            color: #555;
        }

        .alert-type {
            color: #c0392b;
            font-weight: bold;
        }

        .empty {
            color: #777;
            padding: 15px 0;
        }

        footer {
            text-align: center;
            color: #888;
            padding: 20px;
            font-size: 13px;
        }

        @media (max-width: 650px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
            }

            .sidebar h2 {
                margin-bottom: 15px;
            }

            .main {
                margin-left: 0;
                padding: 15px;
            }
        }
    </style>
</head>

<body>

    <!-- Sidebar -->
    <div class="sidebar">

        <h2>SafeZone Admin</h2>

        <a href="dashboard.php">Dashboard</a>
        <a href="add_shelter.php">Add Shelter</a>
        <a href="manage_shelters.php">Manage Shelters</a>
        <a href="manage_alerts.php" class="active">Manage Alerts</a>
        <a href="../index.php">View Website</a>
        <a href="../logout.php">Logout</a>

    </div>

    <!-- Main Content -->
    <div class="main">

        <div class="topbar">
            <h1>Manage Emergency Alerts</h1>
        </div>

        <?php if (!empty($message)): ?>
            <div class="message <?php echo $message_type; ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>

        <!-- Add Alert Form -->
        <div class="form-section">

            <h2>Add New Emergency Alert</h2>

            <form method="POST" action="">

                <div class="form-group">
                    <label for="alert_type">Alert Type</label>

                    <select name="alert_type" id="alert_type" required>
                        <option value="">Select Alert Type</option>
                        <option value="Flood">Flood</option>
                        <option value="Cyclone">Cyclone</option>
                        <option value="Heavy Rainfall">Heavy Rainfall</option>
                        <