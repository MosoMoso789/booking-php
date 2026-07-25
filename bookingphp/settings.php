<?php
require_once 'db.php';
$booked_count = count($_SESSION['booked_ids']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings</title>
    <link rel="stylesheet" href="static/style.css">
</head>
<body>

    <header class="top-bar header-with-icon">
        <h2>Settings</h2>
        <img src="static/images/settings_icon.png" alt="Settings" class="title-icon">
    </header>

    <div class="settings-container">
        <section class="section-card">
            <div class="card-header">
                <img src="static/images/bell.png" alt="Bell" class="section-icon">
                <h3>Notification Preferences</h3>
            </div>
            
            <div class="notification-box">
                <p>You have booked <strong><?= $booked_count ?></strong> flight(s).</p>
                <a href="index.php" class="nav-btn">View Available Destinations</a>
            </div>
        </section>

        <section class="section-card">
            <h3>App Preferences</h3>

            <div class="setting-row">
                <div class="row-label">
                    <span>Currency</span>
                    <select class="settings-select">
                        <option value="USD">USD ($)</option>
                        <option value="EGP">EGP (£)</option>
                        <option value="SAR">SAR (ر.س)</option>
                    </select>
                </div>
                <img src="static/images/coin.png" alt="Coin" class="setting-icon">
            </div>

            <div class="setting-row">
                <div class="row-label">
                    <span>Language</span>
                    <select class="settings-select">
                        <option value="EN">English</option>
                        <option value="AR">Arabic</option>
                    </select>
                </div>
                <img src="static/images/letter.png" alt="Letter" class="setting-icon">
            </div>

            <div class="setting-row">
                <div class="row-label">
                    <span>Dark mode / Light mode switch</span>
                    <label class="switch">
                        <input type="checkbox" id="darkModeToggle" onclick="toggleDarkMode()">
                        <span class="slider round"></span>
                    </label>
                </div>
                <img src="static/images/moon.png" alt="Moon" class="setting-icon">
            </div>
        </section>

        <section class="section-card">
            <div class="card-header">
                <h3>Security & Privacy</h3>
            </div>

            <div class="setting-row security-row">
                <img src="static/images/lock.png" alt="Lock" class="setting-icon">
                <label>Change Password:</label>
                <input type="password" id="newPass" placeholder="type new pass" class="pass-input">
                <button class="save-btn" onclick="savePassword()">Save</button>
            </div>
        </section>
    </div>

    <nav class="bottom-nav">
        <a href="index.php" class="nav-item">
            <img src="static/images/home.png" alt="Home" class="nav-icon">
            <p>Home</p>
        </a>
        <a href="profile.php" class="nav-item">
            <img src="static/images/profile.png" alt="Profile" class="nav-icon">
            <p>Profile</p>
        </a>
        <a href="settings.php" class="nav-item active">
            <img src="static/images/settings_icon.png" alt="Settings" class="nav-icon">
            <p>Settings</p>
        </a>
        <a href="history.php" class="nav-item">
            <img src="static/images/history.png" alt="History" class="nav-icon">
            <p>History</p>
        </a>
    </nav>

    <script>
        function toggleDarkMode() {
            document.body.classList.toggle("dark-mode");
            const isDark = document.body.classList.contains("dark-mode");
            localStorage.setItem("theme", isDark ? "dark" : "light");
        }

        if (localStorage.getItem("theme") === "dark") {
            document.body.classList.add("dark-mode");
            const toggle = document.getElementById("darkModeToggle");
            if (toggle) toggle.checked = true;
        }

        function savePassword() {
            const pass = document.getElementById("newPass").value;
            if (pass.trim() !== "") {
                alert("Password updated successfully!");
                document.getElementById("newPass").value = "";
            } else {
                alert("Please enter a new password first.");
            }
        }
    </script>

</body>
</html>