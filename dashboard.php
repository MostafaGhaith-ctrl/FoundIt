
<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: auth/login.php");
    exit;
}

$full_name = htmlspecialchars($_SESSION["full_name"] ?? "User");
$role = $_SESSION["role"] ?? "user";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard | FoundIt Campus</title>

    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body class="page-dashboard">

<header>
    <div class="logo">FoundIt Campus</div>
    <a class="logout" href="auth/logout.php">Logout</a>
</header>

<main class="container">

    <section class="welcome">
        <h1>Welcome, <?= $full_name ?>!</h1>
        <p>Manage your lost and found reports from your dashboard.</p>
    </section>

    <section class="cards">
        

        <div class="card">
            <h2>Report Lost Item</h2>
            <p>Report an item that you have lost on campus.</p>
            <a href="user/add_item.php?type=lost">Report Now</a>
        </div>


<div class="card">
    <h2>Report Found Item</h2>
    <p>Help someone recover an item you have found.</p>
    <a href="user/add_item.php?type=found">Report Now</a>
</div>

<div class="card">
    <h2>Manage Claims</h2>
    <p>Review and respond to claim requests.</p>
    <a href="user/manage_claims.php">Manage Claims</a>
</div>


        <div class="card">
            <h2>Browse Items</h2>
            <p>Search through lost and found items.</p>
            <a href="user/items.php">Browse Now</a>
        </div>


<div class="card">
    <h2>✨ AI Smart Matches</h2>
    <p>Discover possible matches between your lost and found reports using AI.</p>
    <a href="/foundit/ai/matches.php">View AI Matches</a>
</div>



        <div class="card">
            <h2>My Claims</h2>
            <p>View and manage your claim requests.</p>
            <a href="user/my_claims.php">View Claims</a>
        </div>

        <div class="card">
            <h2>Notifications</h2>
            <p>Check updates about your reports and claims.</p>
            <a href="user/notifications.php">View Notifications</a>
        </div>

        <?php if ($role === "admin"): ?>
            <div class="card">
                <h2>Admin Panel</h2>
                <p>Manage users and monitor reported items.</p>
                <a href="admin/index.php">Open Admin Panel</a>
            </div>
        <?php endif; ?>

    </section>

</main>

<footer>
    FoundIt Campus &copy; 2026
</footer>

</body>
</html>
