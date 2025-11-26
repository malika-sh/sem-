<!DOCTYPE html>
<html>
<body style="font-family: Arial;">

<h2>Directions using Associative Array</h2>

<?php
// Associative array of directions
$directions = array(
    "Up"    => "North",
    "Down"  => "South",
    "Left"  => "West",
    "Right" => "East"
);

// Display Keys separately
echo "<b>Keys (Directions):</b><br>";
foreach ($directions as $key => $value) {
    echo $key . "<br>";
}

echo "<br>";

// Display Values separately
echo "<b>Values (Mapped Directions):</b><br>";
foreach ($directions as $key => $value) {
    echo $value . "<br>";
}
?>

</body>
</html>
