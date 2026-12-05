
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

$stmt = $conn->prepare(
    "SELECT id, full_name, email, role, created_at
     FROM users
     ORDER BY created_at DESC"
);

$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users - FoundIt Campus</title>

    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body class="page-admin-users">

<header>
    <h2>FoundIt Campus | Admin</h2>
    <a href="/foundit/admin/index.php">Dashboard</a>
    <a href="users.php">Manage Users</a>
    <a href="../auth/logout.php">Logout</a>
</header>

<div class="container">

    <h1>Manage Users</h1>
    <p>View all registered accounts in the system.</p>

    <div class="table-box">

        <?php if ($result->num_rows > 0): ?>

            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Full Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Registered At</th>
                    </tr>
                </thead>

                <tbody>
                    <?php while ($user = $result->fetch_assoc()): ?>

                        <tr>
                            <td>
                                <?php echo (int) $user["id"]; ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($user["full_name"]); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($user["email"]); ?>
                            </td>

                            <td>
                                <span class="role <?php
                                    echo $user["role"] === "admin" ? "admin" : "";
                                ?>">
                                    <?php echo htmlspecialchars(ucfirst($user["role"])); ?>
                                </span>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($user["created_at"]); ?>
                            </td>
                        </tr>

                    <?php endwhile; ?>
                </tbody>
            </table>

        <?php else: ?>

            <div class="empty">
                No users found.
            </div>

        <?php endif; ?>

    </div>

</div>

</body>
</html>

<?php
$stmt->close();
?>
