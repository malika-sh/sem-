<!-- 4. Switch Case – Day of the Week
Objective: Write a program that takes a number (1–7) and prints the corresponding day of the week
using switch case. -->
<!DOCTYPE html>
<html>
    <head>
        <title>Day of the week</title>
    </head>
    <body>
        <h2>Find the day of the week</h2>
        <form method="POST">
            Enter number:
            <input type="number" name="day" min="1" max="7" required><br>
            <input type="submit" value="Show day">
        </form>
        <?php
            if($_SERVER["REQUEST_METHOD"] == "POST"){
                $day = $_POST['day'];

                switch($day){
                    case 1:
                        echo "<p><b>MONDAY</b></p>";
                        break;
                    case 2:
                        echo "<p><b>TUESDAY</b></p>";
                        break;
                    case 3:
                        echo "<p><b>WEDNESDAY</b></p>";
                        break;
                    case 4:
                        echo "<p><b>THURSDAY</b></p>";
                        break;
                    case 5:
                        echo "<p><b>FRIDAY</b></p>";
                        break;
                    case 6:
                        echo "<p><b>SATURDAY</b></p>";
                        break;
                    case 7:
                        echo "<p><b>SUNDAY</b></p>";
                        break;
                    default:
                        echo "<p><b> Invalid number</b></p>";
                }

            }
        ?>
    </body>
</html>