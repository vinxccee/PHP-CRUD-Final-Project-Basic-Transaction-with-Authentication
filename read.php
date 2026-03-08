<?php
session_start();
require 'config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$search = trim($_GET['search'] ?? '');

if ($search !== '') {
    $stmt = $pdo->prepare(
        "SELECT * FROM bookings
         WHERE guest_name LIKE ? OR room_number LIKE ? OR room_type LIKE ?
         ORDER BY id DESC"
    );
    $like = "%$search%";
    $stmt->execute([$like, $like, $like]);
} else {
    $stmt = $pdo->query("SELECT * FROM bookings ORDER BY id DESC");
}
$bookings = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Bookings – Hotel System</title>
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

        /* TOOLBAR */
        .toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 16px;
            gap: 12px;
            flex-wrap: wrap;
        }
        .toolbar h2 { font-size: 22px; color: #880e4f; }

        .toolbar-right { display: flex; gap: 10px; align-items: center; flex-wrap: wrap; }

        .search-form { display: flex; gap: 8px; }
        .search-form input {
            padding: 9px 14px;
            border: 1.5px solid #f48fb1;
            border-radius: 8px;
            font-size: 14px;
            width: 220px;
            background: #fff8fb;
            color: #7b1f4e;
            outline: none;
        }
        .search-form input:focus { border-color: #e91e8c; }

        .btn {
            padding: 9px 18px;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }
        .btn-primary  { background: #e91e8c; color: #fff; }
        .btn-primary:hover { background: #ad1457; }
        .btn-search   { background: #f48fb1; color: #fff; }
        .btn-search:hover  { background: #e91e8c; }
        .btn-clear    { background: #fce4ec; color: #ad1457; border: 1px solid #f48fb1; }
        .btn-clear:hover   { background: #f8bbd0; }
        .btn-back     { background: #fce4ec; color: #ad1457; border: 1px solid #f48fb1; }
        .btn-back:hover    { background: #f8bbd0; }

        /* RESULT COUNT */
        .result-count {
            font-size: 13px;
            color: #e991b5;
            margin-bottom: 12px;
        }
        .result-count span { color: #ad1457; font-weight: bold; }

        /* TABLE */
        .table-wrap {
            background: #fff0f5;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(233, 30, 140, 0.1);
            overflow: hidden;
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
    </style>
</head>
<body>

<div class="navbar">
    <div class="brand">🏨 Hotel del Luna</div>
    <div class="nav-right">
        <span>Welcome, <strong><?= htmlspecialchars($_SESSION['username']) ?></strong></span>
        <a href="dashboard.php">Dashboard</a>
        <a href="logout.php" class="btn-logout">Logout</a>
    </div>
</div>

<div class="container">

    <div class="toolbar">
        <h2>📋 All Booking Records</h2>
        <div class="toolbar-right">
            <form method="GET" class="search-form">
                <input type="text" name="search"
                       placeholder="Search guest or room..."
                       value="<?= htmlspecialchars($search) ?>">
                <button type="submit" class="btn btn-search">Search</button>
                <?php if ($search): ?>
                    <a href="read.php" class="btn btn-clear">Clear</a>
                <?php endif; ?>
            </form>
            <a href="create.php" class="btn btn-primary">+ Add Booking</a>
            <a href="dashboard.php" class="btn btn-back">← Dashboard</a>
        </div>
    </div>

    <div class="result-count">
        Showing <span><?= count($bookings) ?></span> record(s)
        <?= $search ? " for &quot;<strong>" . htmlspecialchars($search) . "</strong>&quot;" : "" ?>
    </div>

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
                    <th>Date Added</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($bookings) > 0): ?>
                    <?php foreach ($bookings as $i => $b): ?>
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
                        <td><?= date('M d, Y', strtotime($b['created_at'])) ?></td>
                        <td style="display:flex; gap:6px;">
                            <a href="update.php?id=<?= $b['id'] ?>" class="btn-edit">Edit</a>
                            <a href="delete.php?id=<?= $b['id'] ?>" class="btn-delete"
                               onclick="return confirm('Are you sure you want to delete this booking?')">Delete</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="9" class="no-records">
                            <?= $search
                                ? "No results found for &quot;" . htmlspecialchars($search) . "&quot;."
                                : "No bookings yet. Click '+ Add Booking' to start." ?>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</div>
</body>
</html>