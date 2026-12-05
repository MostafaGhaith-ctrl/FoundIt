
<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: ../auth/login.php");
    exit;
}

require_once __DIR__ . "/../config/database.php";

$type = $_GET["type"] ?? "lost";

if (!in_array($type, ["lost", "found"], true)) {
    $type = "lost";
}

$page_title = ($type === "lost")
    ? "Report Lost Item"
    : "Report Found Item";

$message = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $item_name = trim($_POST["item_name"] ?? "");
    $description = trim($_POST["description"] ?? "");
    $category = trim($_POST["category"] ?? "");
    $location = trim($_POST["location"] ?? "");
    $item_date = trim($_POST["item_date"] ?? "");
    $type = $_POST["type"] ?? "lost";

    // Characters when mbstring is available, bytes otherwise.
    $text_length = function ($value) {
        return function_exists("mb_strlen")
            ? mb_strlen($value, "UTF-8")
            : strlen($value);
    };

    $errors = [];

    if (!in_array($type, ["lost", "found"], true)) {
        $errors[] = "Invalid report type.";
        $type = "lost";
    }

    if (
        $item_name === "" || $description === "" ||
        $category === "" || $location === "" || $item_date === ""
    ) {
        $errors[] = "Please fill in all required fields.";
    } else {

        if ($text_length($item_name) > 150) {
            $errors[] = "Item name must be 150 characters or fewer.";
        }

        if ($text_length($category) > 100) {
            $errors[] = "Category must be 100 characters or fewer.";
        }

        if ($text_length($location) > 255) {
            $errors[] = "Location must be 255 characters or fewer.";
        }

        if ($text_length($description) > 5000) {
            $errors[] = "Description must be 5000 characters or fewer.";
        }

        $date = DateTime::createFromFormat("Y-m-d", $item_date);

        if (!$date || $date->format("Y-m-d") !== $item_date) {
            $errors[] = "Please enter a valid date.";
        } elseif ($date > new DateTime("today")) {
            $errors[] = "The date cannot be in the future.";
        }
    }

    if (count($errors) > 0) {
        $error = implode("\n", $errors);
    } else {

        $image_path = null;

        if (
            isset($_FILES["item_image"]) &&
            $_FILES["item_image"]["error"] !== UPLOAD_ERR_NO_FILE
        ) {
            $file = $_FILES["item_image"];

            if ($file["error"] !== UPLOAD_ERR_OK) {
                $error = "Image upload failed.";
            } elseif ($file["size"] > 3 * 1024 * 1024) {
                $error = "Image must be 3 MB or smaller.";
            } else {

                $allowed = [
                    "image/jpeg" => "jpg",
                    "image/png" => "png",
                    "image/webp" => "webp"
                ];

                $mime = mime_content_type($file["tmp_name"]);

                if (!isset($allowed[$mime])) {
                    $error = "Only JPG, PNG, and WEBP images are allowed.";
                } else {

                    $upload_dir = __DIR__ . "/../uploads/items/";

                    if (!is_dir($upload_dir)) {
                        mkdir($upload_dir, 0755, true);
                    }

                    $filename = bin2hex(random_bytes(16)) . "." . $allowed[$mime];
                    $destination = $upload_dir . $filename;

                    if (move_uploaded_file($file["tmp_name"], $destination)) {
                        $image_path = "uploads/items/" . $filename;
                    } else {
                        $error = "Could not save the uploaded image.";
                    }
                }
            }
        }

        if ($error === "") {

            $user_id = $_SESSION["user_id"];

            $stmt = $conn->prepare(
                "INSERT INTO items
                (user_id, item_name, description, category, type, location, item_date, image_path)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
            );

            if (!$stmt) {
                $error = "Could not prepare database query.";
            } else {

                $stmt->bind_param(
                    "isssssss",
                    $user_id,
                    $item_name,
                    $description,
                    $category,
                    $type,
                    $location,
                    $item_date,
                    $image_path
                );

                if ($stmt->execute()) {

                    $stmt->close();

                    // Run AI matching after saving the report
                    try {
                        require_once __DIR__ . "/../ai/run_matching.php";
                        runAIMatching($conn);
                    } catch (Throwable $e) {
                        // AI failure must not affect report submission
                        error_log("AI Matching Error: " . $e->getMessage());
                    }

                    header("Location: items.php?added=1");
                    exit;

                } else {

                    $error = "Could not save the report. Please try again.";

                    if ($image_path !== null) {
                        $saved_file = __DIR__ . "/../" . $image_path;

                        if (is_file($saved_file)) {
                            unlink($saved_file);
                        }
                    }

                    $stmt->close();
                }
            }
        }
    }
}

$page_title = ($type === "lost")
    ? "Report Lost Item"
    : "Report Found Item";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?php echo htmlspecialchars($page_title); ?> - FoundIt Campus</title>

    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body class="page-add-item">

<div class="container">

    <a class="back" href="../dashboard.php">
        ← Back to Dashboard
    </a>

    <h1><?php echo htmlspecialchars($page_title); ?></h1>

    <?php if ($error !== ""): ?>
        <p class="error">
            <?php echo nl2br(htmlspecialchars($error)); ?>
        </p>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">

        <input
            type="hidden"
            name="type"
            value="<?php echo htmlspecialchars($type); ?>"
        >

        <label>Item Name</label>
        <input
            type="text"
            name="item_name"
            required
            value="<?php echo htmlspecialchars($_POST["item_name"] ?? ""); ?>"
        >

        <label>Description</label>
        <textarea name="description" required><?php
            echo htmlspecialchars($_POST["description"] ?? "");
        ?></textarea>

        <label>Category</label>
        <select name="category" required>
            <option value="">Choose category</option>

            <?php
            $categories = [
                "Electronics",
                "Books",
                "Bags",
                "Clothing",
                "Keys",
                "ID Cards",
                "Other"
            ];

            foreach ($categories as $cat):
            ?>
                <option
                    value="<?php echo htmlspecialchars($cat); ?>"
                    <?php echo (($_POST["category"] ?? "") === $cat) ? "selected" : ""; ?>
                >
                    <?php echo htmlspecialchars($cat); ?>
                </option>
            <?php endforeach; ?>

        </select>

        <label>Location on Campus</label>
        <input
            type="text"
            name="location"
            required
            placeholder="Example: Faculty of Engineering"
            value="<?php echo htmlspecialchars($_POST["location"] ?? ""); ?>"
        >

        <label>Date</label>
        <input
            type="date"
            name="item_date"
            required
            max="<?php echo date('Y-m-d'); ?>"
            value="<?php echo htmlspecialchars($_POST["item_date"] ?? ""); ?>"
        >

        <label>Item Image (Optional - JPG, PNG, WEBP; max 3 MB)</label>
        <input
            type="file"
            name="item_image"
            accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
        >

        <button type="submit">Submit Report</button>

    </form>

</div>

</body>
</html>
