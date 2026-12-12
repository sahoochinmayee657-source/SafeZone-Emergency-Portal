<?php
session_start();
require_once '../config/db.php';

// Check admin login
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

// Fetch dashboard statistics
$shelter_result = $conn->query("SELECT COUNT(*) AS total FROM shelters");
$total_shelters = $shelter_result ? $shelter_result->fetch_assoc()['total'] : 0;

$user_result = $conn->query("SELECT COUNT(*) AS total FROM users");
$total_users = $user_result ? $user_result->fetch_assoc()['total'] : 0;

$alert_result = $conn->query("SELECT COUNT(*) AS total FROM alerts");
$total_alerts = $alert_result ? $alert_result->fetch_assoc()['total'] : 0;

// Fetch total shelter capacity
$capacity_result = $conn->query("SELECT SUM(total_capacity) AS capacity FROM shelters");
$total_capacity = $capacity_result ? ($capacity_result->fetch_assoc()['capacity'] ?? 0) : 0;

// Fetch latest shelters
$latest_shelters = $conn->query(
    "SELECT * FROM shelters ORDER BY shelter_id DESC LIMIT 5"
);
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
            font-size: 15px;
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
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            margin-bottom: 30px;
        }

        .topbar h1 {
            color: #142d4e;
            font-size: 25px;
        }

        .admin-name {
            color: #1769aa;
            font-weight: bold;
        }

        .welcome {
            margin-bottom: 25px;
        }

        .welcome h2 {
            color: #142d4e;
            margin-bottom: 8px;
        }

        .welcome p {
            color: #777;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 35px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 9px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.05);
            border-left: 5px solid #2474b5;
        }

        .card h3 {
            color: #777;
            font-size: 15px;
            margin-bottom: 15px;
        }

        .card h1 {
            color: #142d4e;
            font-size: 30px;
        }

        .section {
            background: white;
            padding: 25px;
            border-radius: 9px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.05);
            margin-bottom: 30px;
            overflow-x: auto;
        }

        .section h2 {
            color: #142d4e;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 500px;
        }

        th, td {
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

        .status {
            color: #16803c;
            font-weight: bold;
        }

        .action-btn {
            display: inline-block;
            background: #1769aa;
            color: white;
            text-decoration: none;
            padding: 11px 18px;
            border-radius: 5px;
            margin-bottom: 10px;
            font-size: 14px;
        }

        .action-btn:hover {
            background: #105487;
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

        @media (max-width: 1000px) {
            .cards {
                grid-template-columns: repeat(2, 1fr);
            }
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

            .cards {
                grid-template-columns: 1fr;
            }

            .topbar {
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
            }
        }
    </style>
</head>

<body>

    <!-- Sidebar -->
    <div class="sidebar">

        <h2>SafeZone Admin</h2>

        <a href="dashboard.php" class="active">Dashboard</a>
        <a href="add_shelter.php">Add Shelter</a>
        <a href="manage_shelters.php">Manage Shelters</a>
        <a href="manage_alerts.php">Manage Alerts</a>
        <a href="../index.php">View Website</a>
        <a href="../logout.php">Logout</a>

    </div>

    <!-- Main Content -->
    <div class="main">

        <div class="topbar">

            <h1>Admin Dashboard</h1>

            <span class="admin-name">