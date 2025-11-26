 <!-- 10. Use of Built-in Functions
 Objective: Accept a string and:
 • Print length (strlen)
 • Convert to uppercase (strtoupper)
 • Reverse the string (strrev)
 • Count words (str_word_count) -->
<!DOCTYPE html>
<html>
    <head>
        <title>PHP string function</title>
    </head>
    <body>
        <h2>String opretions with built-in functions</h2>
        <form method="POST">
            Enter a string:<input type="text" name="str" required><br>
            <input type="submit" value="process">
        </form>

        <?php
            if($_SERVER["REQUEST_METHOD"] == "POST"){
                $text =$_POST["str"];
                echo "<h3>Result for: $text </h3>";

                echo "Length of string: " . strlen($text) . "<br>";
                echo "Uppercase: " . strtoupper($text) . "<br>";
                echo "Reversed: " . strrev($text) . "<br>";
                echo "Word count: " . str_word_count($text) . "<br>";
            }
        ?>
    </body>
</html>