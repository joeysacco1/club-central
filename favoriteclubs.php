<?php
session_start();

$con = mysqli_connect("db.luddy.indiana.edu", "i494f24_team21", "sorbs3135chary", "i494f24_team21");

if (!$con) {
  die("Connection failed: " . mysqli_connect_error());
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $club_id = $_POST["add"];
                                                                     
  $user_id = $_SESSION['users_id'];

  $query = "SELECT clubs.club_id, clubs.club_name, clubs.description, clubs.club_email, clubs.club_phone, clubs.club_president, clubs.club_category FROM clubs JOIN favoriteclubs ON clubs.club_id = favoriteclubs.club_id WHERE favoriteclubs.users_id = ?";
  $stmt = $con->prepare($query);
  
  $stmt->bind_param('i', $_SESSION['users_id']);

  $stmt->execute();
  $result = $stmt->get_result();

}
?>


<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Favorite clubs</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="style.css">
  </head>
  <body>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <nav class="navbar navbar-expand-lg bg-body-tertiary">

  <div class="container-fluid">
    <a class="navbar-brand" href="#">Club Central</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup" aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>



    <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
      <div class="navbar-nav">
        <a class="nav-link active" aria-current="page" href="index.php">Landing Page</a>
        <a class="nav-link" href="search.php">Search</a>
        <a class="nav-link" href="favoriteclubs.php">Favorite Clubs</a>
        <a class="nav-link" href="profile.php">Profile</a>
        <a class="nav-link" href="project.php">About the Project</a>
        <a class="nav-link" href="team.php">About Us</a>
        
      </div>
    </div>
  </div>
</nav>

<head>
  <title>Favorite clubs</title>
</head>

<div class = 'container mt-5'>
  <section class="middle">
  <h2 class = "text-center mb-4">Here are your favorite clubs!</h2>
<table border="1">
  <style>
    table {
      width: 100%;
      height: 150px;
    }
    th, td {
      text-align: center;
      font-size: 12px;
      border: solid;
  }
    th {
      background-color: white;
    }
  </style>
  <tr>
    <th>Club Name</th>
    <th>Description</th>
    <th>Club Email</th>
    <th>Club Phone</th>
    <th>Club President</th>
    <th>Club Category</th>
    <th>Delete Club</th>
  </tr>

  <?php while($row = $result->fetch_assoc()) { ?>
    <tr>
      <td class = 'td'><?php echo $row['club_name'] ?></td>
      <td class = 'td'><?php echo $row['description'] ?></td>
      <td class = 'td'><?php echo $row['club_email'] ?></td>
      <td class = 'td'><?php echo $row['club_phone'] ?></td>
      <td class = 'td'><?php echo $row['club_president'] ?></td>
      <td class = 'td'><?php echo $row['club_category'] ?></td>
      <form action="deletefavoriteclubs.php" method="POST">
        <td class = 'td'><button name = 'delete' type = 'submit' value = <?php $row['club_id'] ?>>Add</button></td>
      </form>
  <?php } ?> 
</table>   
  </section>     
</div>  </table>

<a href="search.php">
  <button>Go Back</button>
</a>

</body>
</html>

<?php $con->close(); ?>