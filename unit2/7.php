 <!-- 7. Function – Greeting Message
 Objective: Create a function greet() that prints "Welcome to PHP programming!"
 Extension: Call it multiple times. -->
<!DOCTYPE html>
<html>
    <head>
        <title>Greeting function</title>
    </head>
    <body>
        <h2>Greeting Message using function</h2>
        <?php
            function greet(){
                echo "Welcome to PHP programming! <br>";
            }

            //calling multiple time
            greet();
            greet();
            greet();
        ?>
    </body>
</html>