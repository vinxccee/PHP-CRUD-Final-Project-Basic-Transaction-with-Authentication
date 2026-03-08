<?php
session_start();
require 'config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$total_bookings = $pdo->query("SELECT COUNT(*) FROM bookings")->fetchColumn();
$total_revenue  = $pdo->query("SELECT SUM(price) FROM bookings")->fetchColumn();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard – Hotel System</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #fce4ec; }

        /* NAVBAR */
        .navbar {
            background: #e91e8c;
            color: #fff;
            padding: 14px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .navbar .brand { font-size: 18px; font-weight: bold; letter-spacing: 0.5px; }
        .navbar .nav-right { display: flex; align-items: center; gap: 16px; font-size: 14px; }
        .navbar a { color: #fff; text-decoration: none; }
        .navbar a:hover { text-decoration: underline; }
        .btn-logout {
            background: #ad1457;
            padding: 6px 14px;
            border-radius: 6px;
            font-size: 13px;
        }

        .container { max-width: 1100px; margin: 30px auto; padding: 0 20px; }

        /* WELCOME */
        .welcome { margin-bottom: 26px; }
        .welcome h2 { font-size: 24px; color: #880e4f; margin-bottom: 4px; }
        .welcome p  { color: #e991b5; font-size: 14px; }

        /* STATS */
        .stats { display: flex; gap: 20px; margin-bottom: 28px; flex-wrap: wrap; }
        .stat-card {
            background: #fff0f5;
            border-radius: 12px;
            padding: 24px 32px;
            flex: 1;
            min-width: 180px;
            box-shadow: 0 2px 10px rgba(233, 30, 140, 0.12);
            text-align: center;
            border-top: 4px solid #f48fb1;
        }
        .stat-card.pink2 { border-top-color: #e91e8c; }
        .stat-card .number { font-size: 36px; font-weight: bold; color: #ad1457; }
        .stat-card .label  { font-size: 13px; color: #e991b5; margin-top: 6px; }

        /* SECTION TITLE */
        .section-title { font-size: 17px; color: #880e4f; margin-bottom: 16px; font-weight: bold; }

        /* QUICK ACTIONS */
        .actions-grid { display: flex; gap: 16px; flex-wrap: wrap; margin-bottom: 36px; }
        .action-card {
            background: #fff0f5;
            border-radius: 12px;
            padding: 24px 20px;
            flex: 1;
            min-width: 180px;
            box-shadow: 0 2px 10px rgba(233, 30, 140, 0.1);
            text-decoration: none;
            color: #880e4f;
            text-align: center;
            border: 2px solid #f9a8cc;
            transition: border-color 0.2s, box-shadow 0.2s;
        }
        .action-card:hover {
            border-color: #e91e8c;
            box-shadow: 0 4px 16px rgba(233, 30, 140, 0.2);
        }
        .action-card .icon         { font-size: 30px; margin-bottom: 10px; }
        .action-card .action-title { font-size: 14px; font-weight: bold; margin-bottom: 4px; color: #ad1457; }
        .action-card .action-desc  { font-size: 12px; color: #e991b5; }

        /* TABLE */
        .table-wrap {
            background: #fff0f5;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(233, 30, 140, 0.1);
            overflow: hidden;
            margin-bottom: 12px;
            border: 1px solid #f7c5d8;
        }
        table { width: 100%; border-collapse: collapse; }
        thead { background: #e91e8c; color: #fff; }
        thead th { padding: 12px 14px; text-align: left; font-size: 13px; }
        tbody tr { border-bottom: 1px solid #fce4ec; }
        tbody tr:hover { background: #fde8f0; }
        tbody td { padding: 11px 14px; font-size: 14px; color: #7b1f4e; }

        .badge { padding: 3px 10px; border-radius: 12px; font-size: 12px; font-weight: bold; }
        .badge-single { background: #fce4ec; color: #c2185b; }
        .badge-double { background: #f8bbd0; color: #880e4f; }
        .badge-suite  { background: #ffd6e7; color: #ad1457; }
        .badge-deluxe { background: #ffb3d1; color: #6a0f33; }

        .btn-edit {
            background: #f48fb1;
            color: #fff;
            padding: 5px 12px;
            border-radius: 5px;
            font-size: 12px;
            text-decoration: none;
        }
        .btn-edit:hover { background: #e91e8c; }

        .btn-delete {
            background: #e57373;
            color: #fff;
            padding: 5px 12px;
            border-radius: 5px;
            font-size: 12px;
            text-decoration: none;
        }
        .btn-delete:hover { background: #c62828; }

        .no-records { text-align: center; padding: 40px; color: #e991b5; font-size: 15px; }

        .view-all { text-align: right; margin-top: 10px; }
        .view-all a { font-size: 13px; color: #e91e8c; text-decoration: none; font-weight: bold; }
        .view-all a:hover { text-decoration: underline; }
    </style>
</head>
<body>

<div class="navbar">
    <div class="brand">🏨 Hotel del Luna</div>
    <div class="nav-right">
        <span>Welcome, <strong><?= htmlspecialchars($_SESSION['username']) ?></strong></span>
        <a href="read.php">All Bookings</a>
        <a href="create.php">+ Add Booking</a>
        <a href="logout.php" class="btn-logout">Logout</a>
    </div>
</div>

<div class="container">

    <div class="welcome">
        <h2>👋 Welcome, <?= htmlspecialchars($_SESSION['username']) ?>!</h2>
        <p>Here's an overview of the Hotel del Luna.</p>
    </div>

    <div class="stats">
        <div class="stat-card">
            <div class="number"><?= $total_bookings ?></div>
            <div class="label">Total Bookings</div>
        </div>
        <div class="stat-card pink2">
            <div class="number">₱<?= number_format($total_revenue ?? 0, 2) ?></div>
            <div class="label">Total Revenue</div>
        </div>
    </div>

    <div class="section-title">Quick Actions</div>
    <div class="actions-grid">
        <a href="read.php" class="action-card">
            <div class="icon">📋</div>
            <div class="action-title">View All Bookings</div>
            <div class="action-desc">See complete booking records</div>
        </a>
        <a href="create.php" class="action-card">
            <div class="icon">➕</div>
            <div class="action-title">Add New Booking</div>
            <div class="action-desc">Create a new guest booking</div>
        </a>
        <a href="read.php" class="action-card">
            <div class="icon">🔍</div>
            <div class="action-title">Search Bookings</div>
            <div class="action-desc">Find a booking by guest or room</div>
        </a>
        <a href="logout.php" class="action-card">
            <div class="icon">🚪</div>
            <div class="action-title">Logout</div>
            <div class="action-desc">Sign out of your account</div>
        </a>
    </div>

    <div class="section-title">Recent Bookings</div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Guest Name</th>
                    <th>Room No.</th>
                    <th>Room Type</th>
                    <th>Check-In</th>
                    <th>Check-Out</th>
                    <th>Price (₱)</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $recent = $pdo->query("SELECT * FROM bookings ORDER BY id DESC LIMIT 5")->fetchAll();
                if (count($recent) > 0):
                    foreach ($recent as $i => $b):
                ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><?= htmlspecialchars($b['guest_name']) ?></td>
                    <td><?= htmlspecialchars($b['room_number']) ?></td>
                    <td>
                        <?php
                        $type  = strtolower($b['room_type']);
                        $class = 'badge-single';
                        if ($type == 'double') $class = 'badge-double';
                        elseif ($type == 'suite')  $class = 'badge-suite';
                        elseif ($type == 'deluxe') $class = 'badge-deluxe';
                        ?>
                        <span class="badge <?= $class ?>"><?= htmlspecialchars($b['room_type']) ?></span>
                    </td>
                    <td><?= htmlspecialchars($b['check_in']) ?></td>
                    <td><?= htmlspecialchars($b['check_out']) ?></td>
                    <td>₱<?= number_format($b['price'], 2) ?></td>
                    <td style="display:flex; gap:6px;">
                        <a href="update.php?id=<?= $b['id'] ?>" class="btn-edit">Edit</a>
                        <a href="delete.php?id=<?= $b['id'] ?>" class="btn-delete"
                           onclick="return confirm('Are you sure you want to delete this booking?')">Delete</a>
                    </td>
                </tr>
                <?php endforeach; else: ?>
                <tr>
                    <td colspan="8" class="no-records">No bookings yet. Click '+ Add Booking' to start.</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="view-all">
        <a href="read.php">View all bookings →</a>
    </div>

</div>
</body>
</html>