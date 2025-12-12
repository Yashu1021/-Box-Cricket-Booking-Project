<?php
include_once("include_files/config.php");

if (!isset($_GET['ground_id']) || !isset($_GET['date'])) {
    echo json_encode([]);
    exit();
}

$ground_id = intval($_GET['ground_id']);
$date = $_GET['date'];

$bookedSlots = [];
$qry = "SELECT slot_start, slot_end FROM bookings 
        WHERE ground_id = $ground_id 
        AND DATE(slot_start) = '$date'";
$result = mysqli_query($conn, $qry);

while($row = mysqli_fetch_assoc($result)){
    $start = date("G", strtotime($row['slot_start'])); // e.g. 20
    $end   = date("G", strtotime($row['slot_end']));   // e.g. 22
    $bookedSlots[] = $start . "_" . $end;              // → "20_22"
}

echo json_encode($bookedSlots);
?>