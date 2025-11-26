<!-- Display One dimension array which define atleast five colors using For each loop. -->
<!DOCTYPE html>
<html>
<body style="font-family: Arial;">

<h2>One Dimensional Array (Colors)</h2>
<?php
$color = array("red", "blue", "green", "yellow", "purple");

//display using foreach loop
foreach($color as $c) {
    echo $c . "<br>";
}
?>
</body>
</html>