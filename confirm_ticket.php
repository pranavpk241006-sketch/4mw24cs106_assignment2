<?php
function clean($value, $default = 'N/A') {
    $trimmed = trim($value ?? '');
    return $trimmed !== '' ? htmlspecialchars($trimmed, ENT_QUOTES, 'UTF-8') : $default;
}

$name     = clean($_POST['fullname'] ?? $_POST['name'] ?? '');
$email    = clean($_POST['email'] ?? '');
$phone    = clean($_POST['phone'] ?? '');
$movie    = clean($_POST['movie'] ?? '');
$showtime = clean($_POST['showtime'] ?? '06:45 PM');
$date     = clean($_POST['date'] ?? $_POST['show_date'] ?? '');
$category = clean($_POST['category'] ?? $_POST['seat_category'] ?? '');
$tickets  = max(1, intval($_POST['tickets'] ?? 1));
$requests = clean($_POST['requests'] ?? $_POST['special_requests'] ?? '', 'None');

$prices = [
    'Standard'       => 250,
    'Premium'        => 400,
    'IMAX Lounge'    => 650,
    'VIP Recliner'   => 850,
    '4DX Motion Pod' => 950,
];
$unit_price = $prices[$category] ?? 300;
$total      = $unit_price * $tickets;
$ticket_id  = 'CP-' . strtoupper(substr(md5(uniqid('', true)), 0, 6));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>CinePass Confirmed — <?php echo $ticket_id; ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@600;800&family=Space+Grotesk:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            background: radial-gradient(circle at top, #121836 0%, #050712 80%);
            color: #e8f4fc;
            font-family: 'Space Grotesk', sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            padding: 20px;
            perspective: 1000px;
        }
        .ticket {
            background: rgba(12, 18, 36, 0.92);
            border: 1px solid rgba(0, 240, 255, 0.45);
            border-radius: 14px;
            max-width: 540px;
            width: 100%;
            padding: 30px;
            box-shadow: 0 25px 60px rgba(0, 0, 0, 0.8), 0 0 35px rgba(0, 240, 255, 0.18);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .ticket:hover {
            transform: translateY(-6px) rotateX(2deg) rotateY(-2deg);
            box-shadow: 0 32px 75px rgba(0, 0, 0, 0.9), 0 0 45px rgba(157, 78, 221, 0.32);
        }
        h2 { font-family: 'Orbitron', sans-serif; color: #00ff9d; margin: 0 0 6px; text-shadow: 0 0 12px rgba(0, 255, 157, 0.4); }
        .id { font-family: 'Orbitron', sans-serif; color: #00f0ff; font-size: 0.85rem; letter-spacing: 2px; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 22px; }
        th, td { text-align: left; padding: 9px 0; border-bottom: 1px solid rgba(0, 240, 255, 0.16); font-size: 0.94rem; }
        th { color: #00f0ff; width: 42%; font-weight: 600; }
        .btn {
            display: inline-block;
            background: linear-gradient(135deg, #00f0ff, #9d4edd);
            color: #050a14;
            text-decoration: none;
            padding: 11px 18px;
            border-radius: 6px;
            border: none;
            cursor: pointer;
            font-family: 'Orbitron', sans-serif;
            font-weight: 700;
            font-size: 0.82rem;
            margin-right: 8px;
            transition: transform 0.2s;
        }
        .btn:hover { transform: translateY(-2px); }
        .btn-sec { background: #1c2745; color: #e8f4fc; }
        @media print { .btn { display: none; } body { background: #fff; color: #000; } .ticket { box-shadow: none; border-color: #000; color: #000; } h2, .id, th { color: #000; } }
    </style>
</head>
<body>
    <div class="ticket">
        <h2>Booking Confirmed!</h2>
        <div class="id">PASS ID: <?php echo $ticket_id; ?></div>
        <table>
            <tr><th>Full Name</th><td><?php echo $name; ?></td></tr>
            <tr><th>Email</th><td><?php echo $email; ?></td></tr>
            <tr><th>Phone</th><td><?php echo $phone; ?></td></tr>
            <tr><th>Movie</th><td><?php echo $movie; ?></td></tr>
            <tr><th>Show Date</th><td><?php echo $date; ?></td></tr>
            <tr><th>Showtime</th><td><?php echo $showtime; ?></td></tr>
            <tr><th>Seat Category</th><td><?php echo $category; ?></td></tr>
            <tr><th>Tickets</th><td><?php echo $tickets; ?></td></tr>
            <tr><th>Total Amount</th><td><strong>₹<?php echo $total; ?></strong></td></tr>
            <tr><th>Special Requests</th><td><?php echo $requests; ?></td></tr>
        </table>
        <button class="btn" onclick="window.print()">Print Ticket</button>
        <a class="btn btn-sec" href="booking.html">Book Another</a>
    </div>
</body>
</html>
