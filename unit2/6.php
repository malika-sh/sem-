<!-- . Loop with Condition – Multiplication Table
 Objective: Write a program to print the multiplication table of a given number using a loop (e.g., 5 
× 1 = 5 … 5 × 10 = 50). -->
<!DOCTYPE html>
<html>
    <head>
        <title>Multiplication Table</title>
    </head>
    <body>
        <h2>Multiplication Table Generator</h2>
        <form method="POST">
            Enter a number:
            <input type="number" name="num" required><br>
            <input type="submit" value="show table">
        </form>
        <?php
            if($_SERVER["REQUEST_METHOD"] == "POST"){
                $num = $_POST["num"];

                echo "<h3>Multiplication table of $num</h3>";

                for($i=1; $i<=10; $i++){
                    echo "$num x $i = ". ($num * $i) . "<br>";
                }
            }
        ?>
    </body>
</html>