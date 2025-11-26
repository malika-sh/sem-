 <!-- Extract Numbers:
 From the string "Order ID: 2456, Amount: 500", extract all numbers using regex. -->
<!DOCTYPE html>
<html>
    <head>
        <title>Extract number from string</title>
    </head>
<body style="font-family: Arial;">
    <h2>Extract Numbers(user defined)</h2>
<?php
$string= "order ID:2456, Amount: 500";
//preg match to find all number
preg_match_all("/\d+/", $string, $matches);
//match[0] contain all numbers
echo "<b>Original String:</b>" . $string . "<br>";
echo"<b> Extracted numbers:</b>";
echo implode(", ", $matches[0]);
?>
</body>
</html>
