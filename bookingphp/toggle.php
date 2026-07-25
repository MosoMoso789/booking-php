<?php
require_once 'db.php';

if (isset($_POST['flight_id'])) {
    $id = (int)$_POST['flight_id'];
    
    if (in_array($id, $_SESSION['booked_ids'])) {
        $_SESSION['booked_ids'] = array_diff($_SESSION['booked_ids'], [$id]);
        $status = "unbooked";
    } else {
        $_SESSION['booked_ids'][] = $id;
        $status = "booked";
    }
    
    $_SESSION['booked_ids'] = array_values($_SESSION['booked_ids']);
    
    header('Content-Type: application/json');
    echo json_encode(["status" => $status, "total_booked" => count($_SESSION['booked_ids'])]);
    exit;
}
?>