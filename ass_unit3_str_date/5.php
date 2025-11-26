<!-- Write a PHP script to display the dates for the next six Sundays and next Thursday. -->
<!DOCTYPE html>
<html>
<head>
    <title>Next Sundays & Thursday</title>
</head>
<body style="font-family: Arial;">

<h2>Find Next 6 Sundays and Next Thursday</h2>

<form method="POST">
    <label>Select Starting Date:</label>
    <input type="date" name="startDate" required>
    <input type="submit" name="submit" value="Show Dates">
</form>
<?php
if (isset($_POST['submit'])) {
    $startDate = $_POST['startDate'];
    echo "<h3>Starting Date: " . htmlspecialchars($startDate) ."</h3>";
    //convert to timestamp
    $startTimeStamp = strtotime($startDate);
    echo "<h3> Next 6 sundays: </h3>";
    for($i =0; $i<6; $i++) {
        $nextSunday = strtotime("next sunday +$i weeks", $startTimeStamp);
        echo date("Y-m-d", $nextSunday) . "<br>";
    }
    echo "<h3>Next thursday:</h3>";
    for($i =0; $i<6; $i++){
        $nextThursday = strtotime("next Thursday $i week", $startTimeStamp);
        echo date("y-m-d", $nextThursday) . "<br>";
    }
}
?>
</body>
</html>
