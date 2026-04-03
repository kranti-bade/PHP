<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
 </head>
<body>
<?php
  $servername = "localhost";
  $username = "root";
  $password = "";
  $dbname = "db3";
$conn = mysqli_connect($servername, $username, $password,$dbname);
  if (!$conn) {
      die("Connection failed: " . mysqli_connect_error());
  }
  echo 'Connected to MySQL successfully <br>';
 $sql = "CREATE TABLE userdetails(firstname varchar(20),lastname varchar(20),email varchar(30))";
  if (mysqli_query($conn, $sql) === TRUE) {
      echo 'Table created successfully <br>';
  } else {
      echo 'Error creating database: ' . mysqli_error($conn);
  }
  mysqli_close($conn);
?>

</body>
</html>
