<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['booked_ids'])) {
    $_SESSION['booked_ids'] = [];
}

if (!isset($_SESSION['profile'])) {
    $_SESSION['profile'] = [
        "username" => "User",
        "email" => "user@example.com",
        "member_since" => "July 25, 2026"
    ];
}

$FLIGHTS_DATABASE = [
    ["id" => 1, "from" => "egypt", "to" => "japan", "month" => "2026-07", "date_display" => "July 10, 2026 at 02:00 PM", "price" => "$850"],
    ["id" => 2, "from" => "egypt", "to" => "japan", "month" => "2026-08", "date_display" => "August 22, 2026 at 09:30 AM", "price" => "$890"],
    ["id" => 3, "from" => "egypt", "to" => "uk",    "month" => "2026-07", "date_display" => "July 15, 2026 at 11:00 AM", "price" => "$450"],
    ["id" => 4, "from" => "egypt", "to" => "uk",    "month" => "2026-09", "date_display" => "September 05, 2026 at 06:15 PM", "price" => "$420"],
    ["id" => 5, "from" => "egypt", "to" => "usa",   "month" => "2026-08", "date_display" => "August 04, 2026 at 01:45 PM", "price" => "$920"],
    ["id" => 6, "from" => "egypt", "to" => "usa",   "month" => "2026-09", "date_display" => "September 18, 2026 at 10:00 PM", "price" => "$880"],
    ["id" => 7, "from" => "saudi", "to" => "japan", "month" => "2026-07", "date_display" => "July 12, 2026 at 08:00 AM", "price" => "$810"],
    ["id" => 8, "from" => "saudi", "to" => "japan", "month" => "2026-09", "date_display" => "September 25, 2026 at 03:30 PM", "price" => "$790"],
    ["id" => 9, "from" => "saudi", "to" => "uk",    "month" => "2026-08", "date_display" => "August 14, 2026 at 05:00 PM", "price" => "$510"],
    ["id" => 10, "from" => "saudi", "to" => "uk",   "month" => "2026-09", "date_display" => "September 10, 2026 at 07:20 AM", "price" => "$490"],
    ["id" => 11, "from" => "saudi", "to" => "usa",  "month" => "2026-07", "date_display" => "July 28, 2026 at 11:30 PM", "price" => "$950"],
    ["id" => 12, "from" => "saudi", "to" => "usa",  "month" => "2026-08", "date_display" => "August 19, 2026 at 04:15 PM", "price" => "$970"],
    ["id" => 13, "from" => "uae",   "to" => "japan", "month" => "2026-07", "date_display" => "July 03, 2026 at 10:00 AM", "price" => "$780"],
    ["id" => 14, "from" => "uae",   "to" => "japan", "month" => "2026-08", "date_display" => "August 30, 2026 at 06:45 PM", "price" => "$820"],
    ["id" => 15, "from" => "uae",   "to" => "uk",    "month" => "2026-07", "date_display" => "July 20, 2026 at 02:15 PM", "price" => "$480"],
    ["id" => 16, "from" => "uae",   "to" => "uk",    "month" => "2026-09", "date_display" => "September 12, 2026 at 09:00 AM", "price" => "$460"],
    ["id" => 17, "from" => "uae",   "to" => "usa",   "month" => "2026-08", "date_display" => "August 11, 2026 at 12:30 PM", "price" => "$910"],
    ["id" => 18, "from" => "uae",   "to" => "usa",   "month" => "2026-09", "date_display" => "September 29, 2026 at 08:00 PM", "price" => "$890"]
];

$PAST_TRIPS_DATABASE = [
    ["id" => 101, "from" => "egypt", "to" => "uk", "date_display" => "May 14, 2026 at 10:00 AM", "price" => "$450", "status" => "Completed"],
    ["id" => 102, "from" => "saudi", "to" => "usa", "date_display" => "June 01, 2026 at 04:30 PM", "price" => "$920", "status" => "Cancelled"]
];
?>