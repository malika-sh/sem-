<!-- Create an array called:
Temp(32,43,13,56,75,33,65). Display the lowest and highest value from the array. -->
<!DOCTYPE html>
<htm>
<body>
    <h2>lowest and highest</h2>
    <?php
    $temp= [32, 43, 13, 56, 75, 33, 65];
    $lowest= min($temp);
    $highest= max($temp);
    echo "array values:" .implode(",", $temp). "<br><br>";
    echo "<strong>Lowest values:</strong>". $lowest . "<br>";
    echo "<strong> highest values:</strong>" . $highest;
    ?>
</body>
</html>