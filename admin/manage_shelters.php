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

// Delete shelter
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['delete_shelter'])) {

    $shelter_id = (int) $_POST['shelter_id'];

    $stmt = $conn->prepare("DELETE FROM shelters WHERE shelter_id = ?");
    $stmt->bind_param("i", $shelter_id);

    if ($stmt->execute() && $stmt->affected_rows > 0) {
        $stmt->close();
        header("Location: manage_shelters.php?success=deleted");
        exit();
    } else {
        $message = "Unable to delete shelter.";
        $message_type = "error";
        $stmt->close();
    }
}

// Update shelter
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_shelter'])) {

    $shelter_id = (int) $_POST['shelter_id'];
    $shelter_name = trim($_POST['shelter_name']);
    $district = trim($_POST['district']);
    $total_capacity = (int) $_POST['total_capacity'];
    $current_occupancy = (int) $_POST['current_occupancy'];

    if (
        empty($shelter_name) ||
        empty($district) ||
        $total_capacity <= 0 ||
        $current_occupancy < 0 ||
        $current_occupancy > $total_capacity
    ) {
        $message = "Please enter valid shelter details.";
        $message_type = "error";
    } else {

        $stmt = $conn->prepare(
            "UPDATE shelters
             SET shelter_name = ?,
                 district = ?,
                 total_capacity = ?,
                 current_occupancy = ?
             WHERE shelter_id = ?"
        );

        $stmt->bind_param(
            "ssiii",
            $shelter_name,
            $district,
            $total_capacity,
            $current_occupancy,
            $shelter_id
        );

        if ($stmt->execute()) {
            $stmt->close();
            header("Location: manage_shelters.php?success=updated");
            exit();
        } else {
            $message = "Unable to update shelter.";
            $message_type = "error";
            $stmt->close();
        }
    }
}

// Success messages
if (isset($_GET['success'])) {
    if ($_GET['success'] == "deleted") {
        $message = "Shelter deleted successfully!";
        $message_type = "success";
    } elseif ($_GET['success'] == "updated") {
        $message = "Shelter updated successfully!";
        $message_type = "success";
    }
}

// Search shelters
$search = trim($_GET['search'] ?? '');

if ($search !== '') {

    $stmt = $conn->prepare(
        "SELECT * FROM shelters
         WHERE shelter_name LIKE ? OR district LIKE ?
         ORDER BY shelter_id DESC"
    );

    $search_value = "%" . $search . "%";
    $stmt->bind_param("ss", $search_value, $search_value);
    $stmt->execute();

    $shelters = $stmt->get_result();

} else {

    $shelters = $conn->query(
        "SELECT * FROM shelters ORDER BY shelter_id DESC"
    );
}

// Fetch shelter for editing
$edit_shelter = null;

if (isset($_GET['edit'])) {

    $edit_id = (int) $_GET['edit'];

    $stmt = $conn->prepare(
        "SELECT * FROM shelters WHERE shelter_id = ?"
    );

    $stmt->bind_param("i", $edit_id);
    $stmt->execute();

    $edit_result = $stmt->get_result();
    $edit_shelter = $edit_result->fetch_assoc();

    $stmt->close();
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manage Shelters | SafeZone Admin</title>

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

        .section {
            background: white;
            padding: 25px;
            border-radius: 9px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.05);
            margin-bottom: 30px;
        }

        .section h2 {
            color: #142d4e;
            margin-bottom: 20px;
        }

        .search-box {
            display: flex;
            gap: 10px;
            margin-bottom: 22px;
        }

        .search-box input {
            flex: 1;
            padding: 12px;
            border: 1px solid #ccd3dc;
            border-radius: 5px;
            font-size: 15px;
        }

        .search-btn {
            background: #1769aa;
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 5px;
            cursor: pointer;
        }

        .reset-btn {
            background: #64748b;
            color: white;
            text-decoration: none;
            padding: 12px 18px;
            border-radius: 5px;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 750px;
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

        .available {
            color: #16803c;
            font-weight: bold;
        }

        .full {
            color: #dc3545;
            font-weight: bold;
        }

        .edit-btn {
            display: inline-block;
            background: #1769aa;
            color: white;
            text-decoration: none;
            padding: 8px 12px;
            border-radius: 4px;
            margin: 2px;
        }

        .delete-btn {
            background: #dc3545;
            color: white;
            border: none;
            padding: 9px 12px;
            border-radius: 4px;
            cursor: pointer;
        }

        .form-group {
            margin-bottom: 17px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
        }

        .edit-form input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccd3dc;
            border-radius: 5px;
            font-size: 15px;
        }

        .update-btn {
            background: #1769aa;
            color: white;
            border: none;
            padding: 13px 22px;
            border-radius: 5px;
            cursor: pointer;
        }

        .cancel-btn {
            display: inline-block;
            background: #64748b;
            color: white;
            text-decoration: none;
            padding: 12px 18px;
            border-radius: 5px;
            margin-left: 8px;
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

            .search-box {
                flex-direction: column;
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
        <a href="manage_shelters.php" class="active">Manage Shelters</a>
        <a href="manage_alerts.php">Manage Alerts</a>
        <a href="../index.php">View Website</a>
        <a href="../logout.php">Logout</a>

    </div>


    <!-- Main Content -->

    <div class="main">

        <div class="topbar">
            <h1>Manage Emergency Shelters</h1>
        </div>

        <?php if (!empty($message)): ?>

            <div class="message <?php echo $message_type; ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>

        <?php endif; ?>


        <!-- Edit Shelter Form -->

        <?php if ($edit_shelter): ?>

            <div class="section">

                <h2>Edit Shelter Details</h2>

                <form method="POST" class="edit-form">

                    <input
                        type="hidden"
                        name="shelter_id"
                        value="<?php echo (int)$edit_shelter['shelter_id']; ?>"
                    >

                    <div class="form-group">
                        <label>Shelter Name</label>

                        <input
                            type="text"
                            name="shelter_name"
                            value="<?php echo htmlspecialchars($edit_shelter['shelter_name']); ?>"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label>District</label>

                        <input
                            type="text"
                            name="district"
                            value="<?php echo htmlspecialchars($edit_shelter['district']); ?>"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label>Total Capacity</label>

                        <input
                            type="number"
                            name="total_capacity"
                            min="1"
                            value="<?php echo (int)$edit_shelter['total_capacity']; ?>"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label>Current Occupancy</label>

                        <input
                            type="number"
                            name="current_occupancy"
                            min="0"
                            value="<?php echo (int)$edit_shelter['current_occupancy']; ?>"
                            required
                        >
                    </div>

                    <button
                        type="submit"
                        name="update_shelter"
                        class="update-btn">
                        Update Shelter
                    </button>

                    <a href="manage_shelters.php" class="cancel-btn">
                        Cancel
                    </a>

                </form>

            </div>

        <?php endif; ?>


        <!-- Shelter List -->

        <div class="section">

            <h2>All Registered Shelters</h2>

            <!-- Search -->

            <form method="GET" class="search-box">

                <input
                    type="text"
                    name="search"
                    placeholder="Search by shelter name or district..."
                    value="<?php echo htmlspecialchars($search); ?>"
                >

                <button type="submit" class="search-btn">
                    Search
                </button>

                <a href="manage_shelters.php" class="reset-btn">
                    Reset
                </a>

            </form>


            <!-- Shelter Table -->

            <div class="table-wrapper">

                <?php if ($shelters && $shelters->num_rows > 0): ?>

                    <table>

                        <thead>

                            <tr>
                                <th>ID</th>
                                <th>Shelter Name</th>
                                <th>District</th>
                                <th>Total Capacity</th>
                                <th>Current Occupancy</th>
                                <th>Available Seats</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>

                        </thead>

                        <tbody>

                            <?php while ($shelter = $shelters->fetch_assoc()): ?>

                                <?php
                                    $available_seats =
                                        $shelter['total_capacity'] -
                                        $shelter['current_occupancy'];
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
                                        <?php echo (int)$shelter['total_capacity']; ?>
                                    </td>

                                    <td>
                                        <?php echo (int)$shelter['current_occupancy']; ?>
                                    </td>

                                    <td>
                                        <?php echo $available_seats; ?>
                                    </td>

                                    <td>

                                        <?php if ($available_seats > 0): ?>

                                            <span class="available">Available</span>

                                        <?php else: ?>

                                            <span class="full">Full</span>

                                        <?php endif; ?>

                                    </td>

                                    <td>

                                        <a
                                            href="manage_shelters.php?edit=<?php echo (int)$shelter['shelter_id']; ?>"
                                            class="edit-btn">
                                            Edit
                                        </a>

                                        <form method="POST"
                                            style="display:inline;"
                                            onsubmit="return confirm('Are you sure you want to delete this shelter?');">

                                            <input
                                                type="hidden"
                                                name="shelter_id"
                                                value="<?php echo (int)$shelter['shelter_id']; ?>"
                                            >

                                            <button
                                                type="submit"
                                                name="delete_shelter"
                                                class="delete-btn">
                                                Delete
                                            </button>

                                        </form>

                                    </td>

                                </tr>

                            <?php endwhile; ?>

                        </tbody>

                    </table>

                <?php else: ?>

                    <p class="empty">No shelters found.</p>

                <?php endif; ?>

            </div>

        </div>


        <footer>
            &copy; 2026 SafeZone | Emergency Shelter and Evacuation Portal
        </footer>

    </div>

</body>
</html>