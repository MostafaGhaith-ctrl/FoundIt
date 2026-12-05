
<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: ../auth/login.php");
    exit;
}

if (($_SESSION["role"] ?? "") !== "admin") {
    http_response_code(403);
    exit("Access denied. Admins only.");
}

require_once __DIR__ . "/../config/database.php";

// Count users
$users_result = $conn->query("SELECT COUNT(*) AS total FROM users");
$total_users = (int) $users_result->fetch_assoc()["total"];

// Count lost items
$lost_result = $conn->query(
    "SELECT COUNT(*) AS total FROM items WHERE type = 'lost'"
);
$total_lost = (int) $lost_result->fetch_assoc()["total"];

// Count found items
$found_result = $conn->query(
    "SELECT COUNT(*) AS total FROM items WHERE type = 'found'"
);
$total_found = (int) $found_result->fetch_assoc()["total"];

// Count pending claims
$claims_result = $conn->query(
    "SELECT COUNT(*) AS total FROM claims WHERE status = 'pending'"
);
$total_claims = (int) $claims_result->fetch_assoc()["total"];

// Latest reports
$latest_items = $conn->query(
    "SELECT items.id, items.item_name, items.type,
            items.location, items.status, items.created_at,
            users.full_name
     FROM items
     JOIN users ON items.user_id = users.id
     ORDER BY items.created_at DESC
     LIMIT 10"
);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - FoundIt Campus</title>

    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body class="page-admin">



<header>
    <h2>FoundIt Campus <span>Admin Panel</span></h2>

   
<nav>
    <a href="javascript:history.back()" class="back-btn">← Back</a>
    <a href="/foundit/admin/index.php">Dashboard</a>
    <a href="/foundit/admin/users.php">Manage Users</a>
    <a href="/foundit/auth/logout.php" class="logout">Logout</a>
    <a href="items.php">Manage Items</a>
</nav>

</header>



<div class="container">

    <h1>Welcome, Admin!</h1>
    <p>Monitor the activity of FoundIt Campus.</p>

    <div class="stats">

        <div class="stat">
            <p>Total Users</p>
            <h2><?php echo $total_users; ?></h2>
        </div>

        <div class="stat">
            <p>Lost Items</p>
            <h2><?php echo $total_lost; ?></h2>
        </div>

        <div class="stat">
            <p>Found Items</p>
            <h2><?php echo $total_found; ?></h2>
        </div>

        <div class="stat">
            <p>Pending Claims</p>
            <h2><?php echo $total_claims; ?></h2>
        </div>

    </div>

    <div class="table-box">

        <h2>Latest Reports</h2>

        <?php if ($latest_items && $latest_items->num_rows > 0): ?>

            <table>
                <thead>
                    <tr>
                        <th>Item</th>
                        <th>Type</th>
                        <th>Reporter</th>
                        <th>Location</th>
                        <th>Status</th>
                        <th>Date Added</th>
                    </tr>
                </thead>

                <tbody>
                    <?php while ($item = $latest_items->fetch_assoc()): ?>
                        <tr>
                            <td>
                                <?php echo htmlspecialchars($item["item_name"]); ?>
                            </td>
                            <td class="type">
                                <?php echo htmlspecialchars(ucfirst($item["type"])); ?>
                            </td>
                            <td>
                                <?php echo htmlspecialchars($item["full_name"]); ?>
                            </td>
                            <td>
                                <?php echo htmlspecialchars($item["location"]); ?>
                            </td>
                            <td>
                                <?php echo htmlspecialchars(ucfirst($item["status"])); ?>
                            </td>
                            <td>
                                <?php echo htmlspecialchars($item["created_at"]); ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>

        <?php else: ?>

            <p>No reports have been submitted yet.</p>

        <?php endif; ?>

    </div>

</div>

</body>
</html>
