<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Search Clubs</title>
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
  <div class="container mt-5">
      <h1 class="text-center mb-4">Search</h1>
      <section class="mb-5">
        <p>Enter the name of the club you are looking for.</p>
        <form action = "searchresults.php" method = "POST">
          <label for="search">Search:</label>
          <input type = "text" name="search" id="search" placeholder="Search for a club">
          <button type ="submit">Enter</button>
        </form>
      </section>
    </div>
  <br>
  <h2 class = "text-center mb-4">Or</h2>

  <div class="container mt-5">
      <h1 class="text-center mb-4">Recommend</h1>
      <section class="mb-5">
        <p>See recommended clubs based on your interests!</p>
        <form action = "recommendedclubs.php" method = "POST">
          <label><input type="radio" name="category" value="Sports">Sports</label><br>
          <label><input type="radio" name="category" value="Outdoors">Outdoors</label><br>
          <label><input type="radio" name="category" value="Academic">Academic</label><br>
          <label><input type="radio" name="category" value="Recreational">Recreational</label><br>
          <label><input type="radio" name="category" value="Fitness">Fitness</label><br>
          <label><input type="radio" name="category" value="Technology">Technology</label><br>
          <label><input type="radio" name="category" value="Art">Art</label><br>
          <label><input type="radio" name="category" value="Music">Music</label><br>
          <label><input type="radio" name="category" value="Drama">Drama</label><br>
          <label><input type="radio" name="category" value="Gaming">Gaming</label><br>
          <button type="submit">Submit</button>
        </form>
      </section>

<script src="js/site.js"></script>
</body>
</html>

