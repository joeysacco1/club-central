<?php
session_start();

// Database credentials
$host = "db.luddy.indiana.edu";
$dbname = "i494f24_team21";
$username = "i494f24_team21";
$password = "sorbs3135chary";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

// Ensure the user is logged in
$users_id = $_SESSION['users_id'] ?? null;
if (!$users_id) {
    die("User not logged in.");
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $first_name = $_POST['first-name'] ?? '';
    $last_name = $_POST['last-name'] ?? '';
    $users_name = trim($first_name . ' ' . $last_name); // Combine first and last name

    // Update user details in the database
    $stmt = $pdo->prepare("UPDATE users SET users_name = :users_name, users_email = :users_email WHERE users_id = :users_id");
    $stmt->execute([
        'users_name' => $users_name,
        'users_email' => $email,
        'users_id' => $users_id,
    ]);

    // Redirect to profile page after saving
    header("Location: profile.php");
    exit;
}

// Fetch user details for the form
$stmt = $pdo->prepare("SELECT users_name, users_email FROM users WHERE users_id = :users_id");
$stmt->execute(['users_id' => $users_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

$users_name = $user['users_name'] ?? '';
$users_email = $user['users_email'] ?? '';
$name_parts = explode(" ", $users_name);
$first_name = $name_parts[0] ?? '';
$last_name = $name_parts[1] ?? '';
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Profile</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1>Edit Profile</h1>
        <form method="POST">
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" name="email" value="<?= htmlspecialchars($users_email) ?>" required>
            </div>
            <div class="mb-3">
                <label for="first-name" class="form-label">First Name</label>
                <input type="text" class="form-control" name="first-name" value="<?= htmlspecialchars($first_name) ?>" required>
            </div>
            <div class="mb-3">
                <label for="last-name" class="form-label">Last Name</label>
                <input type="text" class="form-control" name="last-name" value="<?= htmlspecialchars($last_name) ?>" required>
            </div>
            <button type="submit" class="btn btn-primary">Save Changes</button>
        </form>
    </div>
</body>
</html>
