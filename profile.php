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

// Fetch user details
$stmt = $pdo->prepare("SELECT users_name, users_email FROM users WHERE users_id = :users_id");
$stmt->execute(['users_id' => $users_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if ($user) {
    $users_name = $user['users_name'];
    $users_email = $user['users_email'];
    $name = explode(" ", $users_name);
    $first_name = $name[0] ?? '';
    $last_name = $name[1] ?? '';
} else {
    $users_name = $users_email = $first_name = $last_name = 'Guest';
}
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Profile</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="row">
            <div class="col-4">
                <h2>Hi <?= htmlspecialchars($first_name) ?>!</h2>
                <a href="profile-edit.php" class="btn btn-primary btn-sm">Edit</a>
            </div>
            <div class="col-8">
                <h2>User Profile</h2>
                <table class="table table-striped">
                    <tr><th>Email</th><td><?= htmlspecialchars($users_email) ?></td></tr>
                    <tr><th>First Name</th><td><?= htmlspecialchars($first_name) ?></td></tr>
                    <tr><th>Last Name</th><td><?= htmlspecialchars($last_name) ?></td></tr>
                </table>
            </div>
        </div>
    </div>
</body>
</html>
