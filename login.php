<?php

session_start();

require_once 'config/db.php';

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {

        $error = "Please enter your email and password.";

    } else {

        // Check user in database
        $stmt = $conn->prepare(
            "SELECT * FROM users WHERE email = ? LIMIT 1"
        );

        if ($stmt) {

            $stmt->bind_param("s", $email);
            $stmt->execute();

            $result = $stmt->get_result();

            if ($result && $result->num_rows == 1) {

                $user = $result->fetch_assoc();

                // Verify password
                if (password_verify($password, $user['password'])) {

                    // Store user information in session
                    session_regenerate_id(true);

                    $_SESSION['user_id'] = $user['user_id'];
                    $_SESSION['user_name'] = $user['name'];
                    $_SESSION['user_email'] = $user['email'];

                    // Redirect after successful login
                    header("Location: index.php");
                    exit();

                } else {

                    $error = "Incorrect email or password.";

                }

            } else {

                $error = "Incorrect email or password.";

            }

            $stmt->close();

        } else {

            $error = "Something went wrong. Please try again.";

        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login | SafeZone</title>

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

        .login-navbar {
            background: #102a43;
            padding: 18px 8%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .login-logo {
            color: white;
            font-size: 26px;
            font-weight: bold;
            letter-spacing: 1px;
        }

        .login-logo span {
            color: #ef6b6b;
        }

        .login-navbar a {
            color: white;
            text-decoration: none;
        }

        .login-container {
            min-height: 85vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 40px 20px;
        }

        .login-box {
            background: white;
            width: 100%;
            max-width: 430px;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 5px 25px rgba(0,0,0,0.08);
        }

        .login-icon {
            width: 65px;
            height: 65px;
            background: #eaf1f8;
            color: #102a43;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
            margin: 0 auto 20px;
        }

        .login-box h2 {
            text-align: center;
            font-size: 28px;
            margin-bottom: 10px;
            color: #102a43;
        }

        .login-description {
            text-align: center;
            color: #718096;
            font-size: 14px;
            margin-bottom: 30px;
            line-height: 1.6;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            font-size: 14px;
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

        .login-button {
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
        }

        .login-button:hover {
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

        .register-link {
            text-align: center;
            margin-top: 25px;
            font-size: 14px;
            color: #64748b;
        }

        .register-link a {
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

        .back-home a:hover,
        .register-link a:hover {
            text-decoration: underline;
        }

        @media (max-width: 480px) {

            .login-box {
                padding: 28px 22px;
            }

        }

    </style>

</head>

<body>

<!-- NAVBAR -->

<header class="login-navbar">

    <a href="index.php" class="login-logo">
        Safe<span>Zone</span>
    </a>

    <a href="index.php">Home</a>

</header>


<!-- LOGIN SECTION -->

<section class="login-container">

    <div class="login-box">

        <div class="login-icon">
            🛡️
        </div>

        <h2>Welcome Back</h2>

        <p class="login-description">
            Login to SafeZone to access emergency
            shelter and evacuation information.
        </p>


        <?php if (!empty($error)): ?>

            <div class="error-message">
                <?php echo htmlspecialchars($error); ?>
            </div>

        <?php endif; ?>


        <form action="" method="POST">

            <div class="form-group">

                <label for="email">Email Address</label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="Enter your email address"
                    value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"
                    required
                >

            </div>


            <div class="form-group">

                <label for="password">Password</label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Enter your password"
                    required
                >

            </div>


            <button type="submit" class="login-button">
                Login to SafeZone
            </button>

        </form>


        <div class="register-link">

            Don't have an account?

            <a href="register.php">Create Account</a>

        </div>


        <div class="back-home">

            <a href="index.php">← Back to Home</a>

        </div>

    </div>

</section>

</body>
</html>
