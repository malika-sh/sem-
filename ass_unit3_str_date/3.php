 <!-- Write a PHP script to display current date in following format.
 • Year/Month/Date
 • Year.Month.Date
 • Year
 • Date -->
<!DOCTYPE html>
<html>
<head>
    <title>Current Date Formats</title>
</head>
<body style="font-family:Arial;">
    <h2>Current Date in different Formats</h2>
    <?php
    $currentDate = date("y-m-d");
    echo "<b>Year/Month/date:</b> " . date("Y/m/d") . "<br>";
    echo "<b>year.month.date:</b>" . date("Y.m.d") . "<br>";
    echo "<b>year:</b>" . date("Y") . "<br>";
    echo "<b>Date:</b>" . date("d") . "<br>";
    ?>
</body>
</html>