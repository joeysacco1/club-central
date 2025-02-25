<?php
$servername = "localhost";
$username = "username";
$password = "password";
$dbname = "database";

$con = mysqli_connect("db.luddy.indiana.edu", "i494f24_team21", "sorbs3135chary", "i494f24_team21");
if (!$con) {
    die("Connection Failed: " . mysqli_connect_error());
}

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$user_id = $_SESSION['user_id']; // Assuming you have the user ID stored in a session

$sql = "SELECT users_email, users_name FROM users WHERE users_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $email = $row['users_email'];
    $name = $row['users_name'];
} else {
    echo "No user found.";
}
$conn->close();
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
 

<div class="row col-8 border rounded mx-auto mt-5 p-1 shadow-1g">
    <div class="col-4">
        <section class="mb-5">
            <p>Hi <?php echo $users_name; ?>!</p>
            <img src="#" class="img-fluid rounded" style="width: 180px;height:180px;object-fit: cover;">
            <div class="mb-3">
                <label for="formFile" class="form-label">Click below to select an image</label>
                <input class="form-control" type="file" id="formFile">
                <a href="profile.php">
                <button class="mx-auto m-1 btn-sm btn btn-primary">Confirm</button>
                </a>
            </div>
        </section>
    </div>
    <div class="col-8">
        <div class="h2">Edit Profile</div>
        <table class="table table-striped">
            <tr><th colspan="2">User Details:</th></tr>
            <tr><th><i class="bi bi-envelope"></i>Email</th>
                <td>
                    <input type="text" class="form-control" name="email" value="<?php echo $users_email; ?>" placeholder="Email Address">
                </td>
            </tr>
            <tr><th>First Name</th>
        <td><input type="text" class="form-control" name="first-name" placeholder="First Name" value="<?php echo $name; ?>"></td>
      </tr>
      <tr><th>Last Name</th>
        <td><input type="text" class="form-control" name="last-name" placeholder="Last Name" value="<?php echo $name; ?>"></td> <!-- Assuming last name is also stored separately -->
      </tr>
    </div>

    </div>
<script src="js/site.js"></script>
</body>
</html>

