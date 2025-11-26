<!-- Objective: Write a PHP program to check whether a number is even or odd using the if statement.
Input: Any number.
Output: Print "Even" or "Odd". -->
<html>
    <head>
        <title>Odd/ Even checker</title>
    </head>
    <body>
        <h2>check if number is even or odd</h2>
        <form method="POST">
            Input number:
            <input type="number" name="num" required> <br>
            <input type="submit" value="check">
        </form>
        <?php
            if($_SERVER["REQUEST_METHOD"] == "POST")
            {
                $num = $_POST["num"];
                if($num % 2==0){
                    echo "The number $num is even";
                }
                else{
                    echo "The number $num is odd";
                }
            }
        ?>
    </body>
</html>
