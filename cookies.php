<?php
 
  setCookie('user', 'ABC', time() + 86400 * 30, "/");
  setCookie('query', 'first', time() + 86400, "/");
  setCookie('last_visited_page', '/somepage3.html', time() + 86400, "/");
  setRawCookie('last_visited_page_raw', '/somepage4.html', time() + 86400, "/");

  // Delete a cookie
  setCookie('query', 'some query', time() - 60, "/");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Cookies</title>
</head>
<body>

<?php
   echo '<h3>Cookies set on the current page</h3>';
   foreach ($_COOKIE as $c) {
     echo $c . '<br>';
   }

   echo 'The user is: ' . $_COOKIE['user'] . '<br>';

   echo 'The user is: ' . $_COOKIE['user'] . '<br>';
?>

<?php
   echo '<h3>Check if a cookie is set</h3>';
   if (isset($_COOKIE['query'])) {
     echo 'The query is: ' . $_COOKIE['query'];
   } else {
     echo 'The query cookie has not been set!';
   }
?>

</body>
</html>
