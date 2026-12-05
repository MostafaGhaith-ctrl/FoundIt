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

$type = $_GET["type"] ?? "all";

if (!in_array($type, ["all", "lost", "found"], true)) {
    $type = "all";
}

$status = $_GET["status"] ?? "all";

if (!in_array($status, ["all", "open", "claimed", "resolved"], true)) {
    $status = "all";
}

$conditions = [];
$params = [];
$param_types = "";

if ($type !== "all") {
    $conditions[] = "items.type = ?";
    $params[] = $type;
    $param_types .= "s";
}

if ($status !== "all") {
    $conditions[] = "items.status = ?";
    $params[] = $status;
    $param_types .= "s";
}

$sql = "SELECT items.id, items.item_name, items.type, items.category,
               items.location, items.item_date, items.status, items.image_path,
               users.full_name
        FROM items
        JOIN users ON items.user_id = users.id";

if (count($conditions) > 0) {
    $sql .= " WHERE " . implode(" AND ", $conditions);
}

$sql .= " ORDER BY items.created_at DESC";

$stmt = $conn->prepare($sql);

if (count($params) > 0) {
    $stmt->bind_param($param_types, ...$params);
}

$stmt->execute();
$result = $stmt->get_result();

// Kept for the filter links, so each filter keeps the other one applied.
$type_query = $type !== "all" ? "&type=" . $type : "";
$status_query = $status !== "all" ? "&status=" . $status : "";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Items - FoundIt Campus</title>

    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body class="page-admin">

<header>
    <h2>FoundIt Campus <span>Admin Panel</span></h2>

    <nav>
        <a href="index.php">Dashboard</a>
        <a href="users.php">Manage Users</a>
        <a href="items.php">Manage Items</a>
        <a href="../auth/logout.php" class="logout">Logout</a>
    </nav>
</header>

<div class="container">

    <h1>Manage Items</h1>
    <p>Every lost and found report in the system.</p>

    <div class="filters">
        <span class="filter-label">Type:</span>

        <a href="items.php?type=all<?php echo $status_query; ?>"
           class="<?php echo $type === "all" ? "active" : ""; ?>">
            All Types
        </a>

        <a href="items.php?type=lost<?php echo $status_query; ?>"
           class="<?php echo $type === "lost" ? "active" : ""; ?>">
            Lost
        </a>

        <a href="items.php?type=found<?php echo $status_query; ?>"
           class="<?php echo $type === "found" ? "active" : ""; ?>">
            Found
        </a>
    </div>

    <div class="filters">
        <span class="filter-label">Status:</span>

        <a href="items.php?status=all<?php echo $type_query; ?>"
           class="<?php echo $status === "all" ? "active" : ""; ?>">
            All
        </a>

        <a href="items.php?status=open<?php echo $type_query; ?>"
           class="<?php echo $status === "open" ? "active" : ""; ?>">
            Open
        </a>

        <a href="items.php?status=claimed<?php echo $type_query; ?>"
           class="<?php echo $status === "claimed" ? "active" : ""; ?>">
            Claimed
        </a>

        <a href="items.php?status=resolved<?php echo $type_query; ?>"
           class="<?php echo $status === "resolved" ? "active" : ""; ?>">
            Resolved
        </a>
    </div>

    <div class="table-box">

        <h2>Items (<?php echo (int) $result->num_rows; ?>)</h2>

        <?php if ($result->num_rows > 0): ?>

            <table>
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Item</th>
                        <th>Type</th>
                        <th>Category</th>
                        <th>Location</th>
                        <th>Item Date</th>
                        <th>Status</th>
                        <th>Reported By</th>
                    </tr>
                </thead>

                <tbody>
                    <?php while ($item = $result->fetch_assoc()): ?>
                        <tr>
                            <td>
                                <?php if (!empty($item["image_path"])): ?>
                                    <img
                                        class="thumb"
                                        src="../<?php echo htmlspecialchars($item["image_path"]); ?>"
                                        alt="Item image">
                                <?php else: ?>
                                    -
                                <?php endif; ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($item["item_name"]); ?>
                            </td>

                            <td>
                                <span class="badge <?php
                                    echo htmlspecialchars($item["type"]);
                                ?>">
                                    <?php echo htmlspecialchars(ucfirst($item["type"])); ?>
                                </span>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($item["category"]); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($item["location"]); ?>
                            </td>

                            <td class="date">
                                <?php echo htmlspecialchars($item["item_date"]); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars(ucfirst($item["status"])); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($item["full_name"]); ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>

        <?php else: ?>

            <div class="empty">
                <h3>No items found</h3>
                <p>There are no reports matching these filters.</p>
            </div>

        <?php endif; ?>

    </div>

</div>

</body>
</html>

<?php
$stmt->close();
?>
