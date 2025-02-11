<<?php 
$con = mysqli_connect("db.luddy.indiana.edu", "i494f24_team21", "sorbs3135chary", "i494f24_team21");
$result = mysqli_query($con, "SELECT * FROM clubs where club_name = Boxing Club");
$data = $result->fetch_all(MYSQLI_ASSOC);
?>

<!doctype html>
<html>
<head>
  <title>Search Results</title>
</head>
<body>
  <h2>Here are your search results!</h2>
  <table border="1">
    <style>
      table {
        width: 50%;
        height: 300px;
      }
      th, td {
        text-align: center;
        font-size: 14px;
        border: solid;
    }
      th {
        background-color: #FFA500;
      }
    </style>
    <tr>
      <th>Club Name</th>
      <th>Description</th>
      <th>Club Email</t>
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
</body>
</html>
