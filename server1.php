<?php
echo 'File name of current script: ' . $_SERVER['PHP_SELF'] . '<br>';
echo 'The name of the host on which this is running: ' . $_SERVER['SERVER_NAME'] . '<br>';
echo 'The name of the server software used: ' . $_SERVER['SERVER_SOFTWARE'] . '<br>';
echo 'The request method used to access the page: ' . $_SERVER['REQUEST_METHOD'] . '<br>';
echo 'The port on which this server is running: ' . $_SERVER['SERVER_PORT'] . '<br>';
?>