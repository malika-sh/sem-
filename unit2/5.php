 <!-- 5. Loop – Print 1 to 10
 Objective: Use a for loop to print numbers from 1 to 10.
 Extension: Try using while and do...while as well. -->
<!DOCTYPE html>
<html>
    <head>
        <title>Print 1 to 10</title>
    </head>
    <body>
        <h2>Printing numbers 1 to 10</h2>
        <?php
            echo "<h3> Using for loop:</h3>";
            for($i =1; $i<=10; $i++){
                echo $i . " ";
            }

            echo "<h3>Usinf while loop:</h3>";
            $j =1;
            while($j<=10){
                echo $j . " ";
                $j++;
            }

            echo "<h3>Using do...while loop:</h3>";
            $k=1;
            do{
                echo $k . " ";
                $k++;
            }while($k<=10);
        ?>
    </body>
</html>