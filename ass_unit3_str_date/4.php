 <!-- 1.  convert a date from yyyy-mmdd to dd-mm-yyyy 
2.  $date =” 10:30pm April 15 2014” Convert this string to date. -->
<!DOCTYPE html>
<html>
<head>
    <title>Date Conversion Form</title>
</head>
<body style="font-family: Arial;">

<h2>Date Conversion Examples</h2>

<form method="POST">
    <label>Enter a date (yyyy-mm-dd):</label>
    <input type="text" name="date1" placeholder="e.g. 2025-10-08"><br><br>

    <label>Enter a date string (e.g. 10:30pm April 15 2014):</label>
    <input type="text" name="date2" placeholder="e.g. 10:30pm April 15 2014"><br><br>

    <input type="submit" name="submit" value="Convert">
</form>
<?php
if(isset($_POST['submit'])) {
    if(!empty($_POST['date1'])) {
        $originalDate = $_POST['date1'];
        $convertDate = date("d-m-Y", strtotime($originalDate));
        echo "<h3>conversion 1:</h3>";
        echo "Original: " . htmlspecialchars($originalDate) . "<br>";
        echo "convert: " . $convertDate . "<br><br>";
    }
    if(!empty($_POST['date2'])) {
        $dateString = $_POST['date2'];
        $timetamp = strtotime($dateString);
        if ($timetamp === false) {
            echo "<h3>Conversion 2:</h3>";
            echo "Invalid date string: " . htmlspecialchars($dateString) . "<br>";

        } else {
            $formattedDate = date("Y-m-d H:i:s", $timetamp);
            echo "<h3> Conversion 2:</h3>";
            echo "Original string: " . htmlspecialchars($dateString) . "<br>";
            
        }
    }
}
?>
</body>
</html>