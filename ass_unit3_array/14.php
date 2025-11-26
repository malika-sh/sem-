<!DOCTYPE html>
<html>
<body style="font-family: Arial;">

<h2>Associative Array Sorting</h2>

<?php
// Associative array of salaries
$salaries = array(
    "atul"  => 2000,
    "ravi"  => 1000,
    "rahul" => 500
);

// 1. asort() – sort by value ascending
$asort_arr = $salaries;
asort($asort_arr);

// 2. arsort() – sort by value descending
$arsort_arr = $salaries;
arsort($arsort_arr);

// 3. ksort() – sort by key ascending
$ksort_arr = $salaries;
ksort($ksort_arr);

// 4. krsort() – sort by key descending
$krsort_arr = $salaries;
krsort($krsort_arr);

// Function to print array in key => value format
function print_array($arr) {
    foreach ($arr as $k => $v) {
        echo $k . " => " . $v . "<br>";
    }
    echo "<br>";
}
?>

<b>Original Array:</b><br>
<?php print_array($salaries); ?>

<b>asort() – Value Ascending:</b><br>
<?php print_array($asort_arr); ?>

<b>arsort() – Value Descending:</b><br>
<?php print_array($arsort_arr); ?>

<b>ksort() – Key Ascending:</b><br>
<?php print_array($ksort_arr); ?>

<b>krsort() – Key Descending:</b><br>
<?php print_array($krsort_arr); ?>

</body>
</html>
