<?php
ob_start();
session_start();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    include_once("config.php");

    $ground_id = intval($_POST['ground_id'] ?? 0);
    $name      = mysqli_real_escape_string($conn, $_POST['name'] ?? '');
    $whatsapp  = mysqli_real_escape_string($conn, $_POST['whatsapp'] ?? '');
    $date      = $_POST['date'] ?? '';
    $time_slot = $_POST['time_slot'] ?? '';

    if (!$ground_id || !$name || !$whatsapp || !$date || !$time_slot) {
        echo "<div class='alert alert-danger'>⚠ All fields are required.</div>";
        exit;
    }

    // Time slots
    $slots = [
        "6_8"   => "6:00 AM - 8:00 AM",
        "8_10"  => "8:00 AM - 10:00 AM",
        "18_20" => "6:00 PM - 8:00 PM",
        "20_22" => "8:00 PM - 10:00 PM"
    ];

    if (!isset($slots[$time_slot])) {
        echo "<div class='alert alert-danger'>⚠ Invalid time slot selected.</div>";
        exit;
    }

    // Get ground info
    $qry = "SELECT g_nm, g_price FROM grounds WHERE g_id = $ground_id";
    $res = mysqli_query($conn, $qry);
    $ground = mysqli_fetch_assoc($res);
    if (!$ground) {
        echo "<div class='alert alert-danger'>⚠ Ground not found!</div>";
        exit;
    }

    // Slot times
    $slot_parts = explode("_", $time_slot);
    $slot_start = date("Y-m-d H:i:s", strtotime("$date {$slot_parts[0]}:00:00"));
    $slot_end   = date("Y-m-d H:i:s", strtotime("$date {$slot_parts[1]}:00:00"));

    // Check overlaps
    $check = "SELECT id FROM bookings 
              WHERE ground_id = $ground_id 
              AND ('$slot_start' < slot_end AND '$slot_end' > slot_start)";
    $check_res = mysqli_query($conn, $check);
    if (mysqli_num_rows($check_res) > 0) {
        echo "<div class='alert alert-warning'>⚠ Slot already booked! Please choose another.</div>";
        exit;
    }

    // Insert booking
    $insert = "INSERT INTO bookings (ground_id, slot_start, slot_end, user_name, user_phone, created_at)
               VALUES ($ground_id, '$slot_start', '$slot_end', '$name', '$whatsapp', NOW())";

    if (mysqli_query($conn, $insert)) {
        // ✅ Redirect to booking-success.php with details
        header("Location: booking-success.php?name=" . urlencode($name)
            . "&whatsapp=" . urlencode($whatsapp)
            . "&ground_id=" . urlencode($ground_id)
            . "&ground=" . urlencode($ground['g_nm'])
            . "&price=" . urlencode($ground['g_price'])
            . "&date=" . urlencode($date)
            . "&time=" . urlencode($slots[$time_slot]));
        exit;
    } else {
        echo "<div class='alert alert-danger'>⚠ Database insert error: " . mysqli_error($conn) . "</div>";
    }
}

ob_end_flush();
?>
