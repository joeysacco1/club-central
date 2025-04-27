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


$members_query = "SELECT u.users_name, u.users_email, m.membership_start
                  FROM club_applications ca
                  JOIN users u ON ca.users_id = u.users_id
                  JOIN membership m ON m.users_id = u.users_id
                  WHERE ca.club_id = '$club_id' AND ca.application_status = 'approved'";
$members_result = mysqli_query($con, $members_query);

//fetching students that have rsvp to specific events 
$rsvp_data = [];
$rsvp_query = mysqli_query($con, "SELECT r.event_id, u.users_name, r.rsvp_status 
                                  FROM rsvp r 
                                  JOIN users u ON r.users_id = u.users_id 
                                  JOIN event e ON r.event_id = e.event_id
                                  WHERE e.club_id = '$club_id'");

while ($rsvp = mysqli_fetch_assoc($rsvp_query)) {
    if (!isset($rsvp_data[$rsvp['event_id']])) {
        $rsvp_data[$rsvp['event_id']] = [];
    }
    $rsvp_data[$rsvp['event_id']][] = $rsvp;
}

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

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Club Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
<nav class="navbar navbar-expand-lg bg-body-tertiary">
  <div class="container-fluid">
    <a class="navbar-brand" href="index.php">Club Central</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup" aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>



    <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
      <div class="navbar-nav">

        <a class="nav-link" href="search.php">Search</a>
     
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
            <li class="nav-item">
                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#members">My Members</button>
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
                <?php if (isset($_GET['edit']) && $_GET['edit'] == $event['event_id']): ?>
                    <!-- Edit Form for the selected event -->
                    <form method="POST">
                        <input type="hidden" name="event_id" value="<?php echo $event['event_id']; ?>">
                        <li class="list-group-item">
                            <div class="mb-2">
                                <label for="event_name" class="form-label">Event Name</label>
                                <input type="text" class="form-control" name="event_name" value="<?php echo htmlspecialchars($event['event_name']); ?>" required>
                            </div>
                            <div class="mb-2">
                                <label for="event_date" class="form-label">Event Date</label>
                                <input type="date" class="form-control" name="event_date" value="<?php echo htmlspecialchars($event['event_date']); ?>" required>
                            </div>
                            <div class="mb-2">
                                <label for="event_location" class="form-label">Event Location</label>
                                <input type="text" class="form-control" name="event_location" value="<?php echo htmlspecialchars($event['event_location']); ?>" required>
                            </div>
                            <div class="d-flex justify-content-between">
                                <button type="submit" name="update" class="btn btn-success btn-sm">Save Changes</button>
                                <a href="clubdashboard.php" class="btn btn-secondary btn-sm">Cancel</a>
                            </div>
                        </li>
                    </form>
                <?php else: ?>
                    <!-- Normal event view when nothing is being edited / deleted -->
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <div>
                            <strong><?php echo htmlspecialchars($event['event_name']); ?></strong><br>
                            Date: <?php echo htmlspecialchars($event['event_date']); ?> | Location: <?php echo htmlspecialchars($event['event_location']); ?>
                        </div>
                        <div>
                            <a href="?edit=<?php echo $event['event_id']; ?>" class="btn btn-primary btn-sm">Edit</a>
                            <a href="?delete=<?php echo $event['event_id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this event?');">Delete</a>
                        </div>
                        <!-- rsvp button -->
                        <!-- <button class="btn btn-info btn-sm mt-2" data-bs-toggle="collapse" data-bs-target="#rsvp_<?php echo $event['event_id']; ?>">
                            View RSVPs
                        </button> -->

                        <!--collapsable sections that showcases all students who rsvp -->
                        <!-- my Events Accordion -->
<div class="accordion" id="myEventsAccordion">
    <div class="accordion-item">
        <h2 class="accordion-header" id="heading_<?php echo $event['event_id']; ?>">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                data-bs-target="#collapse_<?php echo $event['event_id']; ?>" aria-expanded="false"
                aria-controls="collapse_<?php echo $event['event_id']; ?>">
                <strong><?php echo htmlspecialchars($event['event_name']); ?></strong> 
                - Date: <?php echo htmlspecialchars($event['event_date']); ?> | 
                Location: <?php echo htmlspecialchars($event['event_location']); ?>
            </button>
        </h2>
        <div id="collapse_<?php echo $event['event_id']; ?>" class="accordion-collapse collapse"
             aria-labelledby="heading_<?php echo $event['event_id']; ?>" data-bs-parent="#myEventsAccordion">
            <div class="accordion-body">
                

                <hr>

                <!-- RSVP List -->
                <h5>RSVP List</h5>
                <ul class="list-group">
                    <?php 
                    $event_id = $event['event_id'];
                    $rsvp_list = mysqli_query($con, 
                        "SELECT u.users_name, r.rsvp_status 
                         FROM rsvp r 
                         JOIN users u ON r.users_id = u.users_id 
                         WHERE r.event_id = '$event_id'");

                    if (mysqli_num_rows($rsvp_list) > 0): 
                        while ($rsvp = mysqli_fetch_assoc($rsvp_list)): ?>
                            <li class="list-group-item">
                                <?php echo htmlspecialchars($rsvp['users_name']); ?> - 
                                <?php echo htmlspecialchars($rsvp['rsvp_status']); ?>
                            </li>
                        <?php endwhile; 
                    else: ?>
                        <li class="list-group-item">No RSVPs yet.</li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </div>
</div>

                    </li>
                <?php endif; ?>
            <?php endwhile; ?>
        </ul>
    <?php else: ?>
        <p>No events found. Create a new event!</p>
    <?php endif; ?>

    <div class="text-center mt-3">
        <a href="event_creation.php" class="btn btn-primary">Add Event</a>
    </div>
</div>
<div class="tab-pane fade" id="members">
            <h3>My Members</h3>
            <?php if (mysqli_num_rows($members_result) > 0): ?>
                <ul class="list-group">
                    <?php while ($member = mysqli_fetch_assoc($members_result)): ?>
                        <li class="list-group-item">
                            <strong><?php echo htmlspecialchars($member['users_name']); ?></strong><br>
                            Email: <?php echo htmlspecialchars($member['users_email']); ?><br>
                            Joined: 
                            <?php 
                                $date = date_create($member['membership_start']);
                                echo date_format($date, "F j, Y"); // Formatting date and time 
                            ?>
                        </li>
                    <?php endwhile; ?>
                </ul>
            <?php else: ?>
                <p>No members yet.</p>
            <?php endif; ?>
        </div>
    </div>
</div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php
mysqli_close($con);
?>