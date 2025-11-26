<!-- 8. Function with Parameters – Addition
 Objective: Define a function that accepts two numbers and returns their sum. Call the function with
 different values. -->
<!DOCTYPE html>
<html>
    <head>
        <title>Function with parameter addition</title>
    </head>
    <body>
        <h2>Addition of two numbers</h2>

        <form method="POST">
            Enter the 1st number:<input type="number" name="n1" required><br><br>
            Enter 2nd number:<input type="number" name="n2" required><br><br>
            <input type="submit" value="calculate sum">
        </form>

        <?php
            //function
            function add($a, $b){
                return $a + $b;
            }
            if($_SERVER["REQUEST_METHOD"] == "POST"){
                $n1= $_POST["n1"];
                $n2= $_POST["n2"];

                $sum= add($n1, $n2);

                echo "<h3>Result: $n1 + $n2 = $sum</h3>";
            }
        ?>
    </body>
</html>