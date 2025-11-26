<!-- Create a PHP script that displays 1-2-3-4-5-6-7-8-9-10 on one line. There will be no 
hyphen(-) at starting and ending position. -->
<!DOCTYPE html>
<html>
    <head>
        <title>Display Numbers 1 to 10</title>
    </head>
    <body style="font-family: Arial">
        <h2>Numbers from 1 to 10 with Hyphens</h2>
        <?php
        for ($i =1; $i <= 10; $i++) {
            if ($i < 10)
                echo $i . "-"; //add hyphen after number except last
            else
                echo $i; //print last number without hyphen
        }
        ?>
    </body>
</html>