search_club = (input("Enter what type of club you are looking for: ") + "Club")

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