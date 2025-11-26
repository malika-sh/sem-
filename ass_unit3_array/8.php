<!DOCTYPE html>
<html>
<body style="font-family: Arial;">

<h2>2D Array as Matrix</h2>
<?php
// create 2d array matrix
$matrix= array(
    array(1,2,3),
    array(4,5,6),
    array(7,8,9)
);
?>
<table border="1" cellpadding="10" cellspacing="0">
    <?php
    //display matrix in table
    for($i=0; $i<count($matrix); $i++) {
        echo "<tr>";
        for($j=0; $j< count($matrix[$i]); $j++) {
            echo "<td>" . $matrix[$i][$j] . "</td>";
        }
        echo "</tr>";
    }
    ?>
    </table>
</body>
</html>