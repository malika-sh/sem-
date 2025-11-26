<!-- Create an associative array which stores details like "Newton"=>"Gravity",
 "Albert"=>"Energy" ,"Edison"=> "Bulb","Tesla"=> "AC". Display array using foreach. -->
<!DOCTYPE html>
<html>
<body style="font-family: Arial;">

<h2>Scientist Details Using Associative Array</h2>

<?php
// Associative array
$details = array(
    "Newton" => "Gravity",
    "Albert" => "Energy",
    "Edison" => "Bulb",
    "Tesla"  => "AC"
);

// Display using foreach
foreach ($details as $name => $invention) {
    echo $name . " => " . $invention . "<br>";
}
?>

</body>
</html>
