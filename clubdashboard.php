<?php
session_start();

if (!isset($_SESSION['club_id'])) {
    header("Location: login.php");
    exit();
}

$con = mysqli_connect("db.luddy.indiana.edu", "i494f24_team21", "sorbs3135chary", "i494f24_team21");
if (!$con) {
    die("Connection Failed: " . mysqli_connect_error());
}

$club_id = $_SESSION['club_id'];
$club_name = $_SESSION['club_name'];

$clubs_result = mysqli_query($con, "SELECT * FROM clubs");
$events_result = mysqli_query($con, "SELECT e.*, c.club_name FROM event e JOIN clubs c ON e.club_id = c.club_id");
$my_events_result = mysqli_query($con, "SELECT * FROM event WHERE club_id = '$club_id'");


//delete events 
if (isset($_GET['delete'])) {
    $delete_id = $_GET['delete'];
    $delete_sql = "DELETE FROM event WHERE event_id = '$delete_id' AND club_id = '$club_id'";
    mysqli_query($con, $delete_sql);
    header("Location: clubdashboard.php");
    exit();
}


//edit events
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update'])) {
    $event_id = $_POST['event_id'];
    $event_name = mysqli_real_escape_string($con, $_POST['event_name']);
    $event_date = mysqli_real_escape_string($con, $_POST['event_date']);
    $event_location = mysqli_real_escape_string($con, $_POST['event_location']);



    $update_sql = "UPDATE event SET 
    event_name='$event_name',
     event_date='$event_date',
      event_location='$event_location' 
        WHERE event_id='$event_id' AND club_id='$club_id'";
    mysqli_query($con, $update_sql);
    header("Location: clubdashboard.php");
    exit();
}
mysqli_close($con);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Club Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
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
        <a class="nav-link" href="project.php">About the Project</a>
        <a class="nav-link" href="team.php">About Us</a>  
   </div>
    
<!-- addded user icon, edit, delete to nav bar -->
   <div class="dropdown ms-auto">
        <a href="#" class="btn btn-secondary dropdown-toggle" role="button" id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false">
          <i class="bi bi-person-circle"></i> <!-- Bootstrap User Icon -->
        </a>

        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
          <li><a class="dropdown-item" href="profile-edit.php">Edit</a></li>
          <li><a class="dropdown-item" href="profile-edit.php">Delete</a></li>
          <li><a class="dropdown-item" href="logout.php">Logout</a></li>

        </ul>
</div>
  </div>
</nav>

    <div class="container mt-4">
        <h1 class="text-center">Welcome, <?php echo htmlspecialchars($club_name); ?>!</h1>

        <ul class="nav nav-tabs mt-4">
            <li class="nav-item">
                <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#clubs">All Clubs</button>
            </li>
            <li class="nav-item">
                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#events">All Events</button>
            </li>
            <li class="nav-item">
                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#my-events">My Events</button>
            </li>
        </ul>

        <div class="tab-content mt-3">
            <!-- all tab information from bootstrap  -->
            <div class="tab-pane fade show active" id="clubs">
                <?php if (mysqli_num_rows($clubs_result) > 0): ?>
                    <ul class="list-group">
                        <?php while ($club = mysqli_fetch_assoc($clubs_result)): ?>
                            <li class="list-group-item">
                                <?php echo htmlspecialchars($club['club_name']); ?>
                            </li>
                        <?php endwhile; ?>
                    </ul>
                <?php else: ?>
                    <p>No clubs available.</p>
                <?php endif; ?>
            </div>

            <!-- tabs are used to only display correlating info, might switch to full pages later  -->
            <div class="tab-pane fade" id="events">
                <?php if (mysqli_num_rows($events_result) > 0): ?>
                    <ul class="list-group">
                        <?php while ($event = mysqli_fetch_assoc($events_result)): ?>
                            <li class="list-group-item">
                                <strong><?php echo htmlspecialchars($event['event_name']); ?></strong> by <?php echo htmlspecialchars($event['club_name']); ?><br>
                                Date: <?php echo htmlspecialchars($event['event_date']); ?> | Location: <?php echo htmlspecialchars($event['event_location']); ?>
                            </li>
                        <?php endwhile; ?>
                    </ul>
                <?php else: ?>
                    <p>No events available.</p>
                <?php endif; ?>
            </div>

            <!-- My Events Tab -->
            <div class="tab-pane fade" id="my-events">
                <h3>My Events</h3>
                <?php if (mysqli_num_rows($my_events_result) > 0): ?>
                    <ul class="list-group">
                        <?php while ($event = mysqli_fetch_assoc($my_events_result)): ?>
                            <li class="list-group-item">
                                <strong><?php echo htmlspecialchars($event['event_name']); ?></strong><br>
                                Date: <?php echo htmlspecialchars($event['event_date']); ?> | Location: <?php echo htmlspecialchars($event['event_location']); ?>
                            </li>
                        <?php endwhile; ?>
                    </ul>
                    <?php endif; ?>
                    <div class="text-center mt-3">
                <a href="event_creation.php" class="btn btn-primary">Add Event</a>
            </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>