<?php
require_once 'db.php';

$selected_from  = isset($_GET['from']) ? trim(strtolower($_GET['from'])) : '';
$selected_to    = isset($_GET['to']) ? trim(strtolower($_GET['to'])) : '';
$selected_month = isset($_GET['month']) ? trim($_GET['month']) : '';

$matching_flights = [];
foreach ($FLIGHTS_DATABASE as $flight) {
    $matches_from  = empty($selected_from) || $flight['from'] === $selected_from;
    $matches_to    = empty($selected_to) || $flight['to'] === $selected_to;
    $matches_month = empty($selected_month) || $flight['month'] === $selected_month;

    if ($matches_from && $matches_to && $matches_month) {
        $matching_flights[] = $flight;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Flight Booking</title>
    <link rel="stylesheet" href="static/style.css">
</head>
<body>

    <header class="top-bar">
        <h2>Flight Search</h2>
    </header>

    <section class="search-card">
        <form action="index.php" method="GET">
            <div class="input-group">
                <label for="from">From:</label>
                <select id="from" name="from">
                    <option value="">Select Origin</option>
                    <option value="egypt" <?= $selected_from === 'egypt' ? 'selected' : '' ?>>Egypt</option>
                    <option value="saudi" <?= $selected_from === 'saudi' ? 'selected' : '' ?>>Saudi Arabia</option>
                    <option value="uae" <?= $selected_from === 'uae' ? 'selected' : '' ?>>UAE</option>
                </select>
            </div>

            <div class="input-group">
                <label for="to">To:</label>
                <select id="to" name="to">
                    <option value="">Select Destination</option>
                    <option value="japan" <?= $selected_to === 'japan' ? 'selected' : '' ?>>Japan</option>
                    <option value="uk" <?= $selected_to === 'uk' ? 'selected' : '' ?>>UK</option>
                    <option value="usa" <?= $selected_to === 'usa' ? 'selected' : '' ?>>USA</option>
                </select>
            </div>

            <div class="input-group">
                <label for="month">Month:</label>
                <input type="month" id="month" name="month" min="2026-07" max="2026-09" value="<?= htmlspecialchars($selected_month) ?>">
            </div>

            <button type="submit" class="search-btn">
                Search Flights
                <img src="static/images/search_icon.png" alt="Search" class="btn-icon">
            </button>
        </form>
    </section>

    <section class="results-container">
        <h3>Available Flights</h3>
        <div class="flight-list">
            <?php if (!empty($matching_flights)): ?>
                <?php foreach ($matching_flights as $flight): ?>
                    <?php $is_booked = in_array($flight['id'], $_SESSION['booked_ids']); ?>
                    <div 
                        id="flight-card-<?= $flight['id'] ?>"
                        class="flight-card clickable <?= $is_booked ? 'booked' : '' ?>" 
                        onclick="toggleBooking(<?= $flight['id'] ?>, '<?= strtoupper($flight['from']) ?>', '<?= strtoupper($flight['to']) ?>', '<?= $flight['date_display'] ?>')"
                    >
                        <div class="flight-info">
                            <p class="route"><strong><?= strtoupper($flight['from']) ?> &rarr; <?= strtoupper($flight['to']) ?></strong></p>
                            <p class="time">Available flight: <strong><?= $flight['date_display'] ?></strong></p>
                        </div>
                        <div class="flight-action">
                            <span class="price"><?= $flight['price'] ?></span>
                            <small id="status-text-<?= $flight['id'] ?>" class="book-hint">
                                <?= $is_booked ? 'Booked (Click to cancel)' : 'Click to book' ?>
                            </small>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>No flights found matching your search criteria.</p>
            <?php endif; ?>
        </div>
    </section>

    <nav class="bottom-nav">
        <a href="index.php" class="nav-item active">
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
        <a href="history.php" class="nav-item">
            <img src="static/images/history.png" alt="History" class="nav-icon">
            <p>History</p>
        </a>
    </nav>

    <script>
        function toggleBooking(flightId, from, to, dateDisplay) {
            const formData = new FormData();
            formData.append('flight_id', flightId);

            fetch('toggle.php', { method: 'POST', body: formData })
            .then(response => response.json())
            .then(data => {
                const card = document.getElementById('flight-card-' + flightId);
                const statusText = document.getElementById('status-text-' + flightId);

                if (data.status === 'booked') {
                    card.classList.add('booked');
                    statusText.innerText = 'Booked (Click to cancel)';
                    alert("Your flight from " + from + " to " + to + " on " + dateDisplay + " has been booked!");
                } else {
                    card.classList.remove('booked');
                    statusText.innerText = 'Click to book';
                    alert("Your flight from " + from + " to " + to + " on " + dateDisplay + " has been cancelled.");
                }
            });
        }

        if (localStorage.getItem("theme") === "dark") {
            document.body.classList.add("dark-mode");
        }
    </script>
</body>
</html>