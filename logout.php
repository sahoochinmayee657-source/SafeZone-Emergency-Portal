<?php

session_start();

// Clear all session variables
$_SESSION = array();

// Delete session cookie
if (ini_get("session.use_cookies")) {

    $params = session_get_cookie_params();

    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params["path"],
        $params["domain"],
        $params["secure"],
        $params["httponly"]
    );

}

// Destroy the session
session_destroy();

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Logout | SafeZone</title>

    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f3f6fa;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .logout-container {
            background: white;
            width: 90%;
            max-width: 420px;
            padding: 45px 30px;
            text-align: center;
            border-radius: 12px;
            box-shadow: 0 5px 25px rgba(0,0,0,0.08);
        }

        .logout-icon {
            font-size: 55px;
            margin-bottom: 20px;
        }

        h2 {
            color: #102a43;
            font-size: 27px;
            margin-bottom: 12px;
        }

        p {
            color: #64748b;
            font-size: 15px;
            line-height: 1.6;
            margin-bottom: 25px;
        }

        .home-btn {
            display: inline-block;
            background: #102a43;
            color: white;
            padding: 13px 28px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: bold;
            transition: 0.3s;
        }

        .home-btn:hover {
            background: #1d496b;
        }

        .logo {
            margin-top: 25px;
            font-size: 22px;
            font-weight: bold;
            color: #102a43;
        }

        .logo span {
            color: #ef6b6b;
        }

    </style>

</head>

<body>

    <div class="logout-container">

        <div class="logout-icon">🛡️</div>

        <h2>You Have Logged Out!</h2>

        <p>
            Thank you for using SafeZone.
            Your session has been securely ended.
            Stay safe and stay prepared!
        </p>

        <a href="index.php" class="home-btn">
            Back to Home
        </a>

        <div class="logo">
            Safe<span>Zone</span>
        </div>

    </div>

</body>

</html>
