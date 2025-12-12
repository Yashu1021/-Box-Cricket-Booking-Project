<?php
// booking-success.php
$name      = $_GET['name']      ?? '';
$whatsapp  = $_GET['whatsapp']  ?? '';
$ground_id = $_GET['ground_id'] ?? '';
$ground    = $_GET['ground']    ?? '';
$price     = $_GET['price']     ?? '';
$date      = $_GET['date']      ?? '';
$time      = $_GET['time']      ?? '';

if (!$name || !$ground || !$date) {
    echo "<h3>⚠ Invalid or missing booking details.</h3>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Booking Confirmation</title>
</head>
<body>
    <div class="container">
        <h2>✅ Booking Confirmed!</h2>
        <p><b>Name:</b> <?= htmlspecialchars($name) ?></p>
        <p><b>WhatsApp:</b> <?= htmlspecialchars($whatsapp) ?></p>
        <p><b>Ground:</b> <?= htmlspecialchars($ground) ?></p>
        <p><b>Ground ID:</b> <?= htmlspecialchars($ground_id) ?></p>
        <p><b>Date:</b> <?= htmlspecialchars($date) ?></p>
        <p><b>Time Slot:</b> <?= htmlspecialchars($time) ?></p>
        <p><b>Price:</b> ₹<?= htmlspecialchars($price) ?> / hr</p>
    </div>
    <style>
    body {
    font-family: Arial, sans-serif;
    background: #f8f8f8;
    margin: 0;
    padding: 40px;
    color: #000; /* default text color black */
}

.container {
    background: #fff;
    border-radius: 12px;
    padding: 30px;
    max-width: 600px;
    margin: auto;
    box-shadow: 0 0 15px rgba(0,0,0,0.1);
    color: #000; /* ensure container text is black */
}

h2 {
    color: #28a745;
    text-align: center;
}

p {
    font-size: 16px;
    margin: 10px 0;
    line-height: 1.5;
    color: #000; /* force paragraph text black */
}

    .btn {
        display: inline-block;
        background: #28a745;
        color: #fff;
        padding: 10px 20px;
        border-radius: 6px;
        text-decoration: none;
        margin-top: 20px;
    }
    .btn:hover {
        background: #218838;
    }
</style>
</body>
</html>
