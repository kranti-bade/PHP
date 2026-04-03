<?php
    // Start the session, this should be before the <html> tag.
  session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Sessions Page 1</title>
</head>
<body>

<?php
  echo '<h3>Counting visits to this PAGE</h3>';
  if (!isset($_SESSION['page_visits'])) {
    $_SESSION['page_visits'] = 1;
  } else {
    $_SESSION['page_visits']++;
  }

  echo 'You have visited this page: ' . $_SESSION['page_visits'] 
  .' times <br>';
?>

<?php
  echo '<h3>Counting visits to this SITE</h3>';

  if (!isset($_SESSION['visits1'])) {
    $_SESSION['visits1'] = 1;
  } else {
    $_SESSION['visits1']++;
  }

  echo 'You have visited this site: ' . $_SESSION['visits1'] . ' times <br>';
?>

<?php
  if ($_SESSION['visits1'] > 8) {
    echo '<h3>Destroying the session</h3>';
    session_destroy();
    echo 'Session has been destroyed after 8 visits <br>';
  }
?>

</body>
</html>
