<?php
require_once 'db.php';

$active_flights = [];
foreach ($FLIGHTS_DATABASE as $f) {
    if (in_array($f['id'], $_SESSION['booked_ids'])) {
        $active_flights[] = $f;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Travel History</title>
    <link rel="stylesheet" href="static/style.css">
</head>
<body>

    <header class="top-bar header-with-icon">
        <h2>Travel History</h2>
        <img src="static/images/history.png" alt="History" class="title-icon">
    </header>

    <div class="history-container">
        <section class="section-card">
            <div class="filter-pills">
                <button class="pill-btn active" onclick="filterHistory('all', this)">All History</button>
                <button class="pill-btn" onclick="filterHistory('booked', this)">Active Booked</button>
                <button class="pill-btn" onclick="filterHistory('past', this)">Past / Cancelled</button>
            </div>
        </section>

        <section class="results-container">
            <h3 id="filter-title">All Travel History</h3>
            
            <div class="flight-list">
                <?php foreach ($active_flights as $flight): ?>
                    <div class="flight-card history-card booked-card" data-category="booked">
                        <div class="flight-info">
                            <p class="route"><strong><?= strtoupper($flight['from']) ?> &rarr; <?= strtoupper($flight['to']) ?></strong></p>
                            <p class="time"><?= $flight['date_display'] ?></p>
                            <span class="badge badge-booked">Active Booking</span>
                        </div>
                        <div class="flight-action">
                            <span class="price"><?= $flight['price'] ?></span>
                            <button class="cancel-mini-btn" onclick="cancelFromHistory(<?= $flight['id'] ?>)">Cancel</button>
                        </div>
                    </div>
                <?php endforeach; ?>

                <?php foreach ($PAST_TRIPS_DATABASE as $trip): ?>
                    <div class="flight-card history-card past-card" data-category="past">
                        <div class="flight-info">
                            <p class="route"><strong><?= strtoupper($trip['from']) ?> &rarr; <?= strtoupper($trip['to']) ?></strong></p>
                            <p class="time"><?= $trip['date_display'] ?></p>
                            <span class="badge <?= $trip['status'] === 'Completed' ? 'badge-completed' : 'badge-cancelled' ?>">
                                <?= $trip['status'] ?>
                            </span>
                        </div>
                        <div class="flight-action">
                            <span class="price"><?= $trip['price'] ?></span>
                        </div>
                    </div>
                <?php endforeach; ?>

                <div id="empty-state" class="empty-box" style="display: none;">
                    <p>No flights found for this filter selection.</p>
                </div>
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
        <a href="settings.php" class="nav-item">
            <img src="static/images/settings_icon.png" alt="Settings" class="nav-icon">
            <p>Settings</p>
        </a>
        <a href="history.php" class="nav-item active">
            <img src="static/images/history.png" alt="History" class="nav-icon">
            <p>History</p>
        </a>
    </nav>

    <script>
        if (localStorage.getItem("theme") === "dark") {
            document.body.classList.add("dark-mode");
        }

        function filterHistory(category, btnElement) {
            document.querySelectorAll('.pill-btn').forEach(btn => btn.classList.remove('active'));
            btnElement.classList.add('active');

            const bookedCards = document.querySelectorAll('.booked-card');
            const pastCards = document.querySelectorAll('.past-card');
            const title = document.getElementById('filter-title');
            let visibleCount = 0;

            if (category === 'all') {
                title.innerText = "All Travel History";
                bookedCards.forEach(c => { c.style.display = 'flex'; visibleCount++; });
                pastCards.forEach(c => { c.style.display = 'flex'; visibleCount++; });
            } else if (category === 'booked') {
                title.innerText = "Active Bookings";
                bookedCards.forEach(c => { c.style.display = 'flex'; visibleCount++; });
                pastCards.forEach(c => { c.style.display = 'none'; });
            } else if (category === 'past') {
                title.innerText = "Past & Cancelled Trips";
                bookedCards.forEach(c => { c.style.display = 'none'; });
                pastCards.forEach(c => { c.style.display = 'flex'; visibleCount++; });
            }

            const emptyState = document.getElementById('empty-state');
            emptyState.style.display = visibleCount === 0 ? 'block' : 'none';
        }

        function cancelFromHistory(flightId) {
            if (confirm("Are you sure you want to cancel this booking?")) {
                const formData = new FormData();
                formData.append('flight_id', flightId);

                fetch('toggle.php', { method: 'POST', body: formData })
                .then(response => response.json())
                .then(() => {
                    location.reload();
                });
            }
        }
    </script>

</body>
</html>