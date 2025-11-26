 <!-- Class Constants & Static Methods
 Create a class MathOperations with:
 • A constant PI = 3.14159.
 • A static method areaOfCircle($radius) that calculates area using PI.
 • Call the static method without creating an object. -->

<!DOCTYPE html>
<html>
    <head>
        <title>Math Opertions</title>
    </head>
    <body style="font-family: Arial;">
        <h2>Area of the Circle calculator</h2>
        <form method="post">
            <label>Enter radius:</label>
            <input type="number" step="any" name="radius" required><br><br>
            <input type="submit" name="submit" value="Calculate Area">
        </form>
        <?php
        class MathOperation {
            //constant
            const PI = 3.14159;
            //static
            public static function areaOfCircle($radius) {
                $area = self::PI * $radius * $radius;
                return $area;
            }
        }
        //check
        if (isset($_POST['submit'])) {
            $radius = $_POST['radius'];
            //call static method without creating object
            $area = MathOperation::areaOfCircle($radius);

            echo "<div style='margin-top:20px; padding:10px; border:2px solid black; width:300px;'>";
            echo "<h3>Circle Details</h3>";
            echo "Radius: " . htmlspecialchars($radius) . "<br>";
            echo "Area: " . $area . "<br>";
            echo "</div>";
        }
        ?>
    </body>
</html>