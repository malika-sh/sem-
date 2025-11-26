 <!-- Create an array called:
 Temp (32,43,13,56,75,33,65). Make a function called AVERAGE, to calculate the 
average temprature. -->
<!DOCTYPE html>
<html>
    <head>
        <title>Average Temperature</title>
    </head>
    <body style="font-family: Arial;">
        <h2>Average Temprature calculation</h2>
        <?php
        $temp =[32, 43, 13, 56, 75, 33, 65];
        function AVERAGE($arr) {
            $sum = array_sum($arr);
            $count = count($arr);
            $average= $sum / $count;
            return $average;
        }
        $avgtemp= AVERAGE($temp);
        echo "Temperature: ". implode(",", $temp) . "<br><br>";
        echo "<strong> Average Temperature:</strong>" . round($avgtemp, 2);
        
        ?>
    </body>
    </html>