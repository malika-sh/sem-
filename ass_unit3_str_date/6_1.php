<?php
echo "<h3> Using date_modify() (add & sub 25 days)</h3>";

$date= date_create(); //current date

echo "Today: " . date_format($date, "Y-m-d") . "<br>";
date_modify($date, "+25 days");
echo "After 25 days :" . date_format($date, "Y-m-d") . "<br>";

date_modify($date, "-50 days");
echo "BEfore 25 days: " . date_format($date, "Y-m-d") . "<br>";

?>