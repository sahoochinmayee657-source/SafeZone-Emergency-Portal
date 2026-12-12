<?php

session_start();

require_once 'config/db.php';

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Get form data
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Check empty fields
    if (
        empty($name) ||
        empty($email) ||
        empty($phone) ||
        empty($password) ||
        empty($confirm_password)
    ) {

        $error = "Please fill in all fields.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $error = "Please enter a valid email address.";

    } elseif (!preg_match("/^[0-9]{10,15}$/", $phone)) {

        $error = "Please enter a valid phone number.";

    } elseif (strlen($password) < 8) {

        $error = "Password must contain at least 8 characters.";

    } elseif ($password !== $confirm_password) {

        $error = "Passwords do not match.";

    } else {

        // Check whether email already exists
        $check = $conn->prepare(
            "SELECT user_id FROM users WHERE email = ? LIMIT 1"
        );

        if ($check) {

            $check->bind_param("s", $email);
            $check->execute();

            $result = $check->get_result();

            if ($result->num_rows > 0) {

                $error = "This email is already registered.";

            } else {

                // Hash password before saving
                $hashed_password = password_hash(
                    $password,
                    PASSWORD_DEFAULT
                );

                // Insert new user
                $stmt = $conn->prepare(
                    "INSERT INTO users (name, email, phone, password)
                     VALUES (?, ?, ?, ?)"
                );

                if ($stmt) {

                    $stmt->bind_param(
                        "ssss",
                        $name,
                        $email,
                        $phone,
                        $hashed_password
                    );

                    if ($stmt->execute()) {

                        header("Location: login.php?registered=1");
                        exit();

                    } else {

                        $error = "Registration failed. Please try again.";

                    }

                    $stmt->close();

                } else {

                    $error = "Database error. Please try again.";

                }

            }

            $check->close();

        } else {

            $error = "Unable to check email. Please try again.";

        }

    }

}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Register | SafeZone</title>

    <link rel="stylesheet" href="CSS/style.css">

    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f3f6fa;
            color: #243447;
        }

        .register-navbar {
            background: #102a43;
            padding: 18px 8%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .register-logo {
            color: white;
            font-size: 26px;
            font-weight: bold;
            text-decoration: none;
            letter-spacing: 1px;
        }

        .register-logo span {
            color: #ef6b6b;
        }

        .register-navbar a.home-link {
            color: white;
            text-decoration: none;
        }

        .register-container {
            min-height: 90vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 40px 20px;
        }

        .register-box {
            background: white;
            width: 100%;
            max-width: 470px;
            padding: 38px;
            border-radius: 12px;
            box-shadow: 0 5px 25px rgba(0,0,0,0.08);
        }

        .register-icon {
            width: 65px;
            height: 65px;
            background: #eaf1f8;
            color: #102a43;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 30px;
            margin: 0 auto 18px;
        }

        .register-box h2 {
            text-align: center;
            color: #102a43;
            font-size: 28px;
            margin-bottom: 10px;
        }

        .register-description {
            text-align: center;
            color: #718096;
            font-size: 14px;
            margin-bottom: 25px;
            line-height: 1.6;
        }

        .form-group {
            margin-bottom: 17px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-size: 14px;
            font-weight: 600;
            color: #334155;
        }

        .form-group input {
            width: 100%;
            padding: 13px;
            border: 1px solid #d6dee8;
            border-radius: 6px;
            outline: none;
            font-size: 15px;
        }

        .form-group input:focus {
            border-color: #2878a8;
            box-shadow: 0 0 0 2px rgba(40,120,168,0.1);
        }

        .register-button {
            width: 100%;
            padding: 14px;
            background: #102a43;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
            margin-top: 8px;
        }

        .register-button:hover {
            background: #1d496b;
        }

        .error-message {
            background: #ffe8e8;
            color: #b42318;
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 20px;
            font-size: 14px;
            text-align: center;
        }

        .login-link {
            text-align: center;
            margin-top: 22px;
            font-size: 14px;
            color: #64748b;
        }

        .login-link a {
            color: #176b9b;
            text-decoration: none;
            font-weight: bold;
        }

        .back-home {
            text-align: center;
            margin-top: 18px;
        }

        .back-home a {
            color: #526579;
            text-decoration: none;
            font-size: 14px;
        }

        .login-link a:hover,
        .back-home a:hover {
            text-decoration: underline;
        }

        @media (max-width: 480px) {

            .register-box {
                padding: 28px 22px;
            }

        }

    </style>

</head>

<body>

<!-- NAVBAR -->

<header class="register-navbar">

    <a href="index.php" class="register-logo">
        Safe<span>Zone</span>
    </a>

    <a href="index.php" class="home-link">
        Home
    </a>

</header>


<!-- REGISTRATION SECTION -->

<section class="register-container">

    <div class="register-box">

        <div class="register-icon">
            🛡️
        </div>

        <h2>Create Account</h2>

        <p class="register-description">
            Join SafeZone to access emergency shelter
            and evacuation information.
        </p>


        <!-- ERROR MESSAGE -->

        <?php if (!empty($error)): ?>

            <div class="error-message">
                <?php echo htmlspecialchars($error); ?>
            </div>

        <?php endif; ?>


        <!-- REGISTRATION FORM -->

        <form action="" method="POST">

            <div class="form-group">

                <label for="name">Full Name</label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    placeholder="Enter your full name"
                    value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>"
                    maxlength="100"
                    required
                >

            </div>


            <div class="form-group">

                <label for="email">Email Address</label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="Enter your email address"
                    value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"
                    maxlength="100"
                    required
                >

            </div>


            <div class="form-group">

                <label for="phone">Phone Number</label>

                <input
                    type="tel"
                    id="phone"
                    name="phone"
                    placeholder="Enter your phone number"
                    value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>"
                    pattern="[0-9]{10,15}"
                    maxlength="15"
                    required
                >

            </div>


            <div class="form-group">

                <label for="password">Password</label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Create a password"
                    minlength="8"
                    required
                >

            </div>


            <div class="form-group">

                <label for="confirm_password">Confirm Password</label>

                <input
                    type="password"
                    id="confirm_password"
                    name="confirm_password"
                    placeholder="Confirm your password"
                    minlength="8"
                    required
                >

            </div>


            <button type="submit" class="register-button">
                Create Account
            </button>

        </form>


        <div class="login-link">

            Already have an account?

            <a href="login.php">Login Here</a>

        </div>


        <div class="back-home">

            <a href="index.php">
                ← Back to Home
            </a>

        </div>

    </div>

</section>

</body>
</html>
