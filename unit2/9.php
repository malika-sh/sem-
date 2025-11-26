 <!-- 9. Pass by Value vs Reference
 Objective: Create two functions:
 • One that accepts a variable by value and changes it.
 • Another that accepts a variable by reference and changes it.
 Observe the difference in behavior.-->
<!DOCTYPE html>
<html>
    <head>
        <title>pass by value vs reference</title>
    </head>
    <body>
        <h2>Pass by value vs Pass by Reference</h2>

        <form method="POST">
            Enter a number:<input type="number" name="num" required><br>
            <input type="submit" value="Test">
        </form>

        <?php
            //function with pass by value
            function changebyvalue($x){
                $x= $x+10;
                return $x;
            }

            //function with pass by reference
            function changebyreference(&$y){
                $y= $y+10;
                return $y;
            }

            if($_SERVER["REQUEST_METHOD"] == "POST"){
                $n1= $_POST["num"];
                $n2= $_POST["num"]; //reference case

                echo "<h3>Original number :$n1</h3>";
                //pass by value
                $resultvalue= changebyvalue($n1);
                echo "<b>Inside function(by value):</b> $resultvalue <br>";
                echo "<b> After Function call (by value):</b> $n1 <br><br>";

                //pass by reference
                $resultreference = changebyreference($n2);
                echo "<b>Inside the funtion(by reference):</b> $resultreference<br>";
                echo "<b>After function call(by reference):</b> $n2 <br>";
            }
        ?>
    </body>
</html>