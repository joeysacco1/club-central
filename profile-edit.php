<?php
// Start a session if you're storing user ID in $_SESSION
session_start();

// Connect to the database
// Database credentials
$host = "db.luddy.indiana.edu"; // or "localhost" if connecting locally
$dbname = "i494f24_team21";
$username = "i494f24_team21";
$password = "sorbs3135chary";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

// Assuming the user ID is stored in $_SESSION
$users_id = $_SESSION['users_id'] ?? null;

// Fetch the user details
if ($users_id) {
  $stmt = $pdo->prepare("SELECT users_name, users_email FROM users WHERE users_id = :users_id");
  $stmt->execute(['users_id' => $users_id]);
  $user = $stmt->fetch(PDO::FETCH_ASSOC);

  if ($user) {
      $users_name = $user['users_name'];
      $users_email = $user['users_email'];
      $name = explode(" ", $users_name); // Split full name into first and last name
      $first_name = $name[0] ?? ''; // First name
      $last_name = $name[1] ?? '';  // Last name
  } else {
      $users_name = $users_email = $first_name = $last_name = '';
  }
} else {
  $users_name = $users_email = $first_name = $last_name = '';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  // Get the updated details from the form
  $email = $_POST['email'] ?? '';
  $first_name = $_POST['first-name'] ?? '';
  $last_name = $_POST['last-name'] ?? '';

  $users_name = trim($first_name . ' ' . $last_name); // Combine first and last names

  // Update the database
  $stmt = $pdo->prepare("UPDATE users SET users_name = :users_name, users_email = :users_email WHERE users_id = :users_id");
  $stmt->execute([
      'users_name' => $users_name,
      'users_email' => $email,
      'users_id' => $users_id,
  ]);

  // Redirect to profile.php after saving
  header("Location: studentprofile.php");
  exit;
}


?>

<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Profile</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="http://netdna.bootstrapcdn.com/bootstrap/3.2.0/css/bootstrap.min.css" />

  </head>
  <body>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <nav class="navbar navbar-expand-lg bg-body-tertiary">

  <div class="container-fluid">
    <a class="navbar-brand" href="index.php">Club Central</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup" aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>



    <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
      <div class="navbar-nav">
        <a class="nav-link active" aria-current="page" href="index.php">Landing Page</a>
        <a class="nav-link" href="search.php">Search</a>
        <a class="nav-link" href="project.php">About the Project</a>
        <a class="nav-link" href="team.php">About Us</a>
        <a class="nav-link" href="profile.php">Profile</a>
        
      </div>
    </div>
  </div>
</nav>

    <div class="container mt-5">
      <h1>Edit Profile</h1>
      
      <form method="POST" action="">
        <div class="mb-3">
          <img src="#" class="img-fluid rounded" style="width: 180px;height:180px;object-fit: cover;">
        <label for="formFile" class="form-label">Click below to select an image</label>
        <input class="form-control" type="file" id="formFile">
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

        <button type="submit" class="btn btn-primary">Confirm</button>
      </form>
    </div>
<script src="js/site.js"></script>
</body>
</html>

