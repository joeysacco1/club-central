<?php
$con = mysqli_connect("db.luddy.indiana.edu", "i494f24_team21", "sorbs3135chary", "i494f24_team21");

if (!$con) {
  die("Connection failed: " . mysqli_connect_error());
}
if (!isset($_SESSION['users_id'])) {
    echo "Please log in to apply to clubs.";
    exit();
}
$clubs = $conn->query("SELECT * FROM clubs");
?>

<h1>All Clubs</h1>

<?php while ($club = $clubs->fetch_assoc()): ?>
    <div class="club">
        <h3><?= htmlspecialchars($club['club_name']) ?></h3>
        <p><?= htmlspecialchars($club['description']) ?></p>
        
        <?php if (isset($_SESSION['users_id'])): ?>
            <form action="join_club.php" method="post">
                <input type="hidden" name="club_id" value="<?= $club['club_id'] ?>">
                <button type="submit">Join Club</button>
            </form>
        <?php else: ?>
            <a href="login.php">Login to join</a>
        <?php endif; ?>
    </div>
<?php endwhile; ?>