 <!-- Abstract Class & Interface
 • Create an abstract class Shape with abstract method calculateArea().
 • Create two child classes Circle and Rectangle implementing calculateArea().
 • Create an interface Drawable with method draw(). Implement it in both classes.
 • Demonstrate with objects -->
<!DOCTYPE html>
<html>
    <head>
        <title>Abstract class & Interface example</title>
    </head>
    <body style="font-family: Arial;">
        <h2>Shape are calculator</h2>
        <form method="POST">
            <h3>Cricle</h3>
            <label>Radius:</label>
            <input  type="number" step="any" name="circleRadius" required><br><br>

            <h3>Rectangle</h3>
            <label>Length:</label>
            <input type="number" step="any" name="rectLength" required><br><br>
            <label>Width:</label>
            <input type="number" step="any" name="rectWidth" required><br><br>
            <input type="submit" name="submit" value="calculate Areas">
        </form>
        <?php
        abstract class Shape {
            abstract public function calculateArea();
        }
        //interface
        interface Drawable {
            public function draw();
        }
        class Circle extends Shape implements Drawable {
            private $radius;
            function __construct($radius) {
                $this->radius = $radius;
            }
            public function calculateArea(){
                return 3.14159 * $this->radius * $this->radius;
            }
            public function draw() {
                echo "Draw a circle with radius" . htmlspecialchars($this->radius) . "<br>";
            }
        }
        //rectable
        class Reactangle extends Shape implements Drawable {
            private $lenght;
            private $width;
            function __construct($length, $width) {
                $this->length= $length;
                $this->width= $width;
            }
            public function calculateArea(){
                return $this->length * $this->width;
            }
            public function draw(){
                echo "Drawing a rectangle of length ". htmlspecialchars($this->length) . "and width" . htmlspecialchars($this->width) . "<br>";
             }
        }
        if (isset($_POST['submit'])) {
            $circleRadius = $_POST['circleRadius'] ?? '';
            $rectLength = $_POST['rectLength'] ?? '';
            $rectWidth = $_POST['rectWidth'] ?? '';

            if ($circleRadius && $rectLength && $rectWidth) {
                $circle = new Circle($circleRadius);
                $rectangle= new Reactangle($rectLength, $rectWidth);
                echo "<div style='margin-top:20px; padiing:10px; border:2px solid black; width:400px;'>";
                echo "<h3>Circle</h3>";
                $circle->draw();
                echo "Area: " . $circle->calculateArea() . "<br><br>";

                echo "<h3>Reactangle</h3>";
                $rectangle->draw();
                echo "Area: " .$rectangle->calculateArea() . "<br>";
                echo "</div>";

            }else {
                echo "<p>Please fill all field!</p>";
            }
        }
        ?>
    </body>
</html>