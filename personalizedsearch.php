<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Search Clubs</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="css/style.css">
  </head>
  <body>
    <h1>Search for a Club</h1>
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
        <a class="nav-link" href="project.php">About the Project</a>
        <a class="nav-link" href="team.php">About Us</a>
        
      </div>
    </div>
  </div>
</nav>
  <div class="container mt-5">
      <h1 class="text-center mb-4">Search for a Club</h1>

      <section class="mb-5">
        <h2 class="h4">Search</h2>
        <p>Enter the type of club you are looking for. Ex. Boxing, Cooking, Chess, etc.</p>
        search_club = (input("Enter what type of club you are looking for: ") + "Club")
      </section>

<script src="js/site.js"></script>
    </body>
</html>


<?php
$con = mysqli_connect("db.luddy.indiana.edu", "i494f24_team21", "sorbs3135chary", "i494f24_team21");
$result = mysqli_query($con, "SELECT club_name, description, club_email, club_phone, club_president FROM clubs WHERE club_name == {search_club}");
$data = $result->fetch_all(MYSQLI_ASSOC);
?>

<table border="1">
  <style>
    table {
      width: 100%;
      height: 750px;
    }
    th, td {
      text-align: center;
      font-size: 22px;
      border: solid;
    }
    th {
      background-color: #FFA500;
    }
  </style>
  <tr>
    <th>Club Name</th>
    <th>Description</th>
    <th>Club Email</th>
    <th>Club Phone</th>
    <th>Club President</th>
  </tr>

  <?php foreach($data as $row): ?>
    <tr>
      <td class = 'td'><?php echo $row['club_name'] ?></td>
      <td class = 'td'><?php echo $row['description'] ?></td>
      <td class = 'td'><?php echo $row['club_email'] ?></td>
      <td class = 'td'><?php echo $row['club_phone'] ?></td>
      <td class = 'td'><?php echo $row['club_president'] ?></td>
    </tr>
<?php endforeach ?>                                                                                            
</table>