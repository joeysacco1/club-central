<?php
session_start();

if (!isset($_SESSION['users_id'])) {
    header("Location: login.php");
    exit();
}

$con = mysqli_connect("db.luddy.indiana.edu", "i494f24_team21", "sorbs3135chary", "i494f24_team21");
if (!$con) {
    die("Connection Failed: " . mysqli_connect_error());
}

$student_id = $_SESSION['users_id'];
$student_name = $_SESSION['users_name'];


$student_rsvps = [];
$rsvp_check_query = "SELECT event_id FROM rsvp WHERE users_id = '$student_id'";
$rsvp_check_result = mysqli_query($con, $rsvp_check_query);
if ($rsvp_check_result) {
    while ($row = mysqli_fetch_assoc($rsvp_check_result)) {
        $student_rsvps[$row['event_id']] = true;
    }
}




$rsvp_message = ""; // storing messages 
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['rsvp_event'])) {
    $event_id = $_POST['event_id'];

    // Checking to see if a student has rsvp or not 
    if (!isset($student_rsvps[$event_id])) {
        $rsvp_insert = "INSERT INTO rsvp (users_id, event_id, rsvp_status) VALUES ('$student_id', '$event_id', 'going')";
        if (mysqli_query($con, $rsvp_insert)) {
            $rsvp_message = "<p class='text-success'>RSVP confirmed!</p>";
            $student_rsvps[$event_id] = true; 
        } else {
            $rsvp_message = "<p class='text-danger'>There was an error submitting this RSVP.</p>";
        }
    } else {
        $rsvp_message = "<p class='text-warning'>You already RSVP’d for this event.</p>";
    }
}
$joined_clubs = [];
$joined_clubs_query = "SELECT c.club_id FROM club_applications ca
                       JOIN clubs c ON ca.club_id = c.club_id
                       WHERE ca.users_id = '$student_id' AND ca.application_status = 'approved'";
$joined_clubs_result = mysqli_query($con, $joined_clubs_query);

if ($joined_clubs_result) {
    while ($row = mysqli_fetch_assoc($joined_clubs_result)) {
        $joined_clubs[$row['club_id']] = true;
    }
}

// joining club submission
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['join_club'])) {
    $club_id = $_POST['club_id'];

    if (!isset($joined_clubs[$club_id])) {
        $application_insert = "INSERT INTO club_applications (users_id, club_id, application_status) 
                               VALUES ('$student_id', '$club_id', 'approved')";
        $membership_insert = "INSERT INTO membership (membership_status, membership_start, users_id) 
                              VALUES ('active', CURDATE(), '$student_id')";

        if (mysqli_query($con, $application_insert) && mysqli_query($con, $membership_insert)) {
            $joined_clubs[$club_id] = true;
        }
    }
}

// Selecting approprite user specific data 
$clubs_result = mysqli_query($con, "SELECT * FROM clubs");
$events_result = mysqli_query($con, "SELECT e.*, c.club_name FROM event e JOIN clubs c ON e.club_id = c.club_id");
$rsvp_result = mysqli_query($con, "SELECT e.event_name, e.event_date, e.event_location, r.rsvp_status FROM rsvp r JOIN event e ON r.event_id = e.event_id WHERE r.users_id = '$student_id'");
// add time when changed in event table 

mysqli_close($con); 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Student Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.17/index.global.min.js'></script>
</head>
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
        <a class="nav-link active" aria-current="page" href="index.php">Landing Page</a>
        <a class="nav-link" href="search.php">Search</a>
        <a class="nav-link" href="favoriteclubs.php">Favorite Clubs</a>
        <a class="nav-link" href="club-listing.php">Clubs Listing</a> 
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
        <h1 class="text-center">Welcome, <?php echo htmlspecialchars($student_name); ?>!</h1>

        <ul class="nav nav-tabs mt-4">
            <li class="nav-item">
                <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#clubs">All Clubs</button>
            </li>
            <li class="nav-item">
                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#events">Available Events</button>
            </li>
            <li class="nav-item">
                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#rsvp">My RSVPs</button>
            </li>
            <li class="nav-item">
    <button class="nav-link" id="calendar-tab" data-bs-toggle="tab" data-bs-target="#calendar-tab-pane" type="button" role="tab" aria-controls="calendar-tab-pane" aria-selected="false">
        My Calendar
    </button>
</li>

        </ul>
<!-- tabbing to appropriate data, may to change to individual pages at some point -->
        <div class="tab-content mt-3">
            <div class="tab-pane fade show active" id="clubs">
            <?php if (mysqli_num_rows($clubs_result) > 0): ?>
                <ul class="list-group">
                    <?php while ($club = mysqli_fetch_assoc($clubs_result)): ?>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <?php echo htmlspecialchars($club['club_name']); ?>
                            <?php if (isset($joined_clubs[$club['club_id']])): ?>
                                <button class="btn btn-secondary" disabled>Joined</button>
                            <?php else: ?>
                                <form method="POST" style="display:inline;">
                                    <input type="hidden" name="club_id" value="<?php echo $club['club_id']; ?>">
                                    <button type="submit" name="join_club" class="btn btn-primary">Join</button>
                                </form>
                            <?php endif; ?>
                        </li>
                    <?php endwhile; ?>
                </ul>
            <?php else: ?>
                <p>No clubs available.</p>
            <?php endif; ?>
        </div>
<!-- all tab information recieved from bootstrap documentation -->
            <div class="tab-pane fade" id="events">
                <?php if (mysqli_num_rows($events_result) > 0): ?>
                    <ul class="list-group">
                        <?php while ($event = mysqli_fetch_assoc($events_result)): ?>
                            <li class="list-group-item">
                                <strong><?php echo htmlspecialchars($event['event_name']); ?></strong> - <?php echo htmlspecialchars($event['club_name']); ?><br>
                                Date: <?php echo htmlspecialchars($event['event_date']); ?> | Location: <?php echo htmlspecialchars($event['event_location']); ?><br>
                                <?php if (isset($student_rsvps[$event['event_id']])): ?>
                                    <button class="btn btn-secondary" disabled>RSVP'd</button>
                                    <?php else: ?>
                                    <form method="POST">
                                         <input type="hidden" name="event_id" value="<?php echo $event['event_id']; ?>">
                                    <button type="submit" name="rsvp_event" class="btn btn-primary">RSVP</button>
                                    </form>
                                    <?php endif; ?>

                            </li>
                        <?php endwhile; ?>
                    </ul>
                <?php else: ?>
                    <p>No upcoming events.</p>
                <?php endif; ?>
            </div>

            <div class="tab-pane fade" id="rsvp">
                <?php if (mysqli_num_rows($rsvp_result) > 0): ?>
                    <ul class="list-group">
                        <?php while ($rsvp = mysqli_fetch_assoc($rsvp_result)): ?>
                            <li class="list-group-item">
                                <strong><?php echo htmlspecialchars($rsvp['event_name']); ?></strong><br>
                                Date: <?php echo htmlspecialchars($rsvp['event_date']); ?> | Location: <?php echo htmlspecialchars($rsvp['event_location']); ?><br>
                                Status: <?php echo htmlspecialchars($rsvp['rsvp_status']); ?>
                            </li>
                        <?php endwhile; ?>
                    </ul>
                <?php else: ?>
                    <p>No RSVP'd events.</p>
                <?php endif; ?>
                </div>
                <div class="tab-pane fade" id="calendar-tab-pane" role="tabpanel" aria-labelledby="calendar-tab" tabindex="0">
                    <div id='calendar'></div>
                </div>
        </div>
    </div>
    <script>
  const events = [
    <?php
    if ($rsvp_result && mysqli_num_rows($rsvp_result) > 0) {
      mysqli_data_seek($rsvp_result, 0);
      while ($row = mysqli_fetch_assoc($rsvp_result)) {
        $eventTitle = htmlspecialchars($row['event_name'], ENT_QUOTES);
        $eventDate = $row['event_date'];
        echo "{ title: '$eventTitle', start: '$eventDate' },";
      }
    }
    ?>
  ];

  document.addEventListener('DOMContentLoaded', function () {
    let initialized = false;

    const tabTrigger = document.getElementById('calendar-tab');
    tabTrigger.addEventListener('shown.bs.tab', function () {
      if (!initialized) {
        const calendarEl = document.getElementById('calendar');
        const calendar = new FullCalendar.Calendar(calendarEl, {
          initialView: 'dayGridMonth',
          events: events
        });
        calendar.render();
        initialized = true;
      }
    });
  });
</script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>