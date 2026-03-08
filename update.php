<?php
session_start();
require 'config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: dashboard.php");
    exit();
}

$id = (int) $_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM bookings WHERE id = ?");
$stmt->execute([$id]);
$booking = $stmt->fetch();

if (!$booking) {
    header("Location: dashboard.php");
    exit();
}

$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $guest_name  = trim($_POST['guest_name']);
    $room_number = trim($_POST['room_number']);
    $room_type   = trim($_POST['room_type']);
    $check_in    = trim($_POST['check_in']);
    $check_out   = trim($_POST['check_out']);
    $price       = trim($_POST['price']);

    if (empty($guest_name) || empty($room_number) || empty($room_type) || empty($check_in) || empty($check_out) || $price === '') {
        $error = "All fields are required.";
    } elseif (!is_numeric($price) || $price < 0) {
        $error = "Price must be a valid non-negative number.";
    } elseif ($check_out <= $check_in) {
        $error = "Check-out date must be after check-in date.";
    } else {
        $stmt = $pdo->prepare(
            "UPDATE bookings
             SET guest_name=?, room_number=?, room_type=?, check_in=?, check_out=?, price=?
             WHERE id=?"
        );
        $stmt->execute([$guest_name, $room_number, $room_type, $check_in, $check_out, $price, $id]);
        header("Location: dashboard.php");
        exit();
    }

    $booking['guest_name']  = $guest_name;
    $booking['room_number'] = $room_number;
    $booking['room_type']   = $room_type;
    $booking['check_in']    = $check_in;
    $booking['check_out']   = $check_out;
    $booking['price']       = $price;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Booking – Hotel System</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #fde8f0; }

        /* NAVBAR */
        .navbar {
            background: #e91e8c;
            color: #fff;
            padding: 14px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .navbar .brand { font-size: 18px; font-weight: bold; }
        .navbar a { color: #fff; text-decoration: none; font-size: 14px; }
        .navbar a:hover { text-decoration: underline; }

        .container { max-width: 620px; margin: 36px auto; padding: 0 20px; }

        .page-title { font-size: 22px; color: #880e4f; margin-bottom: 20px; font-weight: bold; }

        .card {
            background: #fff0f5;
            border-radius: 14px;
            padding: 32px;
            box-shadow: 0 2px 14px rgba(233, 30, 140, 0.12);
            border: 1px solid #f7c5d8;
        }

        label {
            display: block;
            font-size: 13px;
            font-weight: bold;
            color: #ad1457;
            margin-bottom: 5px;
        }

        input[type="text"],
        input[type="number"],
        input[type="date"],
        select {
            width: 100%;
            padding: 10px 14px;
            border: 1.5px solid #f48fb1;
            border-radius: 8px;
            font-size: 14px;
            margin-bottom: 16px;
            background: #fff8fb;
            color: #7b1f4e;
            outline: none;
            transition: border-color 0.2s;
        }

        input:focus, select:focus {
            border-color: #e91e8c;
            background: #fff;
        }

        .row { display: flex; gap: 16px; }
        .row > div { flex: 1; }

        .btn-row { display: flex; gap: 12px; margin-top: 8px; }

        .btn {
            padding: 11px 24px;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }
        .btn-update    { background: #f48fb1; color: #fff; }
        .btn-update:hover { background: #e91e8c; }
        .btn-secondary { background: #fce4ec; color: #ad1457; border: 1px solid #f48fb1; }
        .btn-secondary:hover { background: #f8bbd0; }

        .error {
            background: #fce4ec;
            color: #ad1457;
            padding: 10px 14px;
            border-radius: 8px;
            font-size: 13px;
            margin-bottom: 18px;
            border: 1px solid #f48fb1;
        }

        .edit-badge {
            display: inline-block;
            background: #fce4ec;
            color: #880e4f;
            font-size: 12px;
            padding: 4px 12px;
            border-radius: 20px;
            margin-bottom: 20px;
            border: 1px solid #f48fb1;
        }
    </style>
</head>
<body>

<div class="navbar">
    <div class="brand">🏨 Hotel del Luna</div>
    <a href="dashboard.php">← Back to Dashboard</a>
</div>

<div class="container">
    <h2 class="page-title">✏️ Edit Booking</h2>

    <div class="card">
        <span class="edit-badge">Booking ID: #<?= $id ?></span>

        <?php if ($error): ?>
            <div class="error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST">
            <label>Guest Name</label>
            <input type="text" name="guest_name"
                   value="<?= htmlspecialchars($booking['guest_name']) ?>" required>

            <div class="row">
                <div>
                    <label>Room Number</label>
                    <input type="text" name="room_number"
                           value="<?= htmlspecialchars($booking['room_number']) ?>" required>
                </div>
                <div>
                    <label>Room Type</label>
                    <select name="room_type" required>
                        <?php
                        $types = ['Single', 'Double', 'Suite', 'Deluxe'];
                        foreach ($types as $t) {
                            $sel = ($booking['room_type'] == $t) ? 'selected' : '';
                            echo "<option value='$t' $sel>$t</option>";
                        }
                        ?>
                    </select>
                </div>
            </div>

            <div class="row">
                <div>
                    <label>Check-In Date</label>
                    <input type="date" name="check_in"
                           value="<?= htmlspecialchars($booking['check_in']) ?>" required>
                </div>
                <div>
                    <label>Check-Out Date</label>
                    <input type="date" name="check_out"
                           value="<?= htmlspecialchars($booking['check_out']) ?>" required>
                </div>
            </div>

            <label>Price per Night (₱)</label>
            <input type="number" name="price"
                   value="<?= htmlspecialchars($booking['price']) ?>"
                   min="0" step="0.01" required>

            <div class="btn-row">
                <button type="submit" class="btn btn-update">Update Booking</button>
                <a href="dashboard.php" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
</body>
</html>