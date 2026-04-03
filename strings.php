<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Strings</title>
</head>
<body>
<?php
  echo '<h2> Strings</h2>';

  $example_string1 = 'Single quoted strings';
  $example_string2 = "Double quoted strings";

  echo 'String1: ', $example_string1, '<br>';
  echo 'String2: ', $example_string2, '<br><br>';

  $name = "Loonycorn";
  $single_quoted_string_with_variable = 'Hello $name!';
  $double_quoted_string_with_variable = "Hello $name!";

  echo $single_quoted_string_with_variable, '<br>';
  echo $double_quoted_string_with_variable, '<br><br>';

  echo "I print a \$ in double quotes like this", '<br>';
  echo "I print a \" in double quotes like this", '<br><br>';
?>

<?php
  echo '<h2> Multiline strings </h2>';
  # Multi-line strings have a special syntax
  $multiline_string =<<<_SOME_MARKER_
    This is a multiline string using something called "here document"
    or "heredoc" syntax. This is an easy, though complicated looking way to specify
    strings on multiple lines. <br><br>
_SOME_MARKER_;

  echo $multiline_string;

  print <<<_OTHER_
    Another multiline string using this really strange
    syntax. <br><br>
_OTHER_;
?>

<?php
  echo '<h2> String functions </h2>';

  $sample_string = '0123456abc';

  # Functions that can be used with strings
  echo 'Length of string: ' . strlen($sample_string) . '<br>';
  echo 'Position of string in string: ' . strpos($sample_string, '2') . '<br>';
  echo 'Reverse a string: ' . strrev($sample_string) . '<br>';
  echo 'Convert to uppercase: ' . strtoupper($sample_string) . '<br>';

?>
</body>
</html>
