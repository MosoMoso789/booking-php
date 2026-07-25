<?php
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['username']) && !empty(trim($_POST['username']))) {
        $_SESSION['profile']['username'] = trim($_POST['username']);
    }
    if (isset($_POST['email']) && !empty(trim($_POST['email']))) {
        $_SESSION['profile']['email'] = trim($_POST['email']);
    }
}

$profile = $_SESSION['profile'];
$booked_count = count($_SESSION['booked_ids']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile</title>
    <link rel="stylesheet" href="static/style.css">
</head>
<body>

    <header class="top-bar">
        <h2>My Profile</h2>
    </header>

    <div class="profile-container">
        <div class="avatar-section">
            <img src="static/images/avatar.png" alt="Avatar" class="avatar-img">
        </div>

        <section class="section-card">
            <h3>Personal Info</h3>
            
            <form action="profile.php" method="POST" class="info-form">
                <div class="input-row">
                    <label>Username:</label>
                    <input type="text" name="username" value="<?= htmlspecialchars($profile['username']) ?>" placeholder="type ur username">
                    <button type="submit" class="save-btn">Save</button>
                </div>
            </form>

            <form action="profile.php" method="POST" class="info-form">
                <div class="input-row">
                    <label>Email Address:</label>
                    <div class="input-with-icon">
                        <input type="email" name="email" value="<?= htmlspecialchars($profile['email']) ?>" placeholder="type ur email address">
                        <img src="static/images/email_icon.png" alt="Email" class="field-icon">
                    </div>
                    <button type="submit" class="save-btn">Save</button>
                </div>
            </form>
        </section>

        <section class="section-card">
            <h3>Stats</h3>
            
            <div class="stat-row">
                <p>Member since: <strong><?= $profile['member_since'] ?></strong></p>
                <img src="static/images/calender_icon.png" alt="Calendar" class="stat-icon">
            </div>

            <div class="stat-row">
                <p>Total trips / Booked trips</p>
                <div class="counter-box"><?= $booked_count ?></div>
                <img src="static/images/plane_icon.png" alt="Plane" class="stat-icon">
            </div>
        </section>

        <div class="logout-container">
            <button class="logout-btn">
                Log out
                <img src="static/images/logout_icon.png" alt="Logout" class="logout-icon">
            </button>
        </div>
    </div>

    <nav class="bottom-nav">
        <a href="index.php" class="nav-item">
            <img src="static/images/home.png" alt="Home" class="nav-icon">
            <p>Home</p>
        </a>
        <a href="profile.php" class="nav-item active">
            <img src="static/images/profile.png" alt="Profile" class="nav-icon">
            <p>Profile</p>
        </a>
        <a href="settings.php" class="nav-item">
            <img src="static/images/settings_icon.png" alt="Settings" class="nav-icon">
            <p>Settings</p>
        </a>
        <a href="history.php" class="nav-item">
            <img src="static/images/history.png" alt="History" class="nav-icon">
            <p>History</p>
        </a>
    </nav>

    <script>
        if (localStorage.getItem("theme") === "dark") {
            document.body.classList.add("dark-mode");
        }
    </script>
</body>
</html>