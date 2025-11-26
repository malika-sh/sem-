<!-- 1. Write a PHP script to add and subtract 15 days from the current date.
 2. Write a PHP script to use date_modify() to add and subtract 25 days form the current date. -->
<?php
echo "<h3>Add & sub 15 days</h3>";
$today = date("Y-m-d");
echo "Today: " .$today . "<br>";
$add15 = date("Y-m-d", strtotime("+15 days"));
echo "After 15 days: " . $add15 . "<br>";

$sub15 = date("Y-m-d", strtotime("-15 days"));
echo "Before 15 days: " . $sub15 . "<br>";
?>
