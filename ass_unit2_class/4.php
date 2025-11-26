<!-- . Inheritance
 Create a class Person with attributes name and age, and a method display().
 • Create a subclass Student that adds rollNo and overrides display() to include roll number.
 • Create an object of Student and show details -->
<!DOCTYPE html>
<html>
    <head>
        <title>Inheritance Example</title>
    </head>
    <body style="font-family: Arial;">
        <h2>Student Details</h2>
        <form method="POST">
            <label>Name:</label>
            <input type="text" name="name" required><br><br>

            <label>Age:</label>
            <input type="number" name="age" required><br><br>

            <label>Roll NUmber:</label>
            <input type="text" name="rollNo" required><br><br>

            <input type="submit" name="submit" value="show student info">

        </form>
        <?php
        class Person {
            public $name;
            public $age;

            function __construct($name, $age) {
                $this->name= $name;
                $this->age = $age;
            }
            function display(){
                echo "Name:" .htmlspecialchars($this->name) . "<br>";
                echo "Age: " .htmlspecialchars($this->age) . "<br>";
            }
        }
        class Student extends Person {
            public $rollNo;
            function __construct($name, $age, $rollNo) {
                parent::__construct($name, $age);
                $this->rollNo= $rollNo;
            }
            function display(){
                parent::display();
                echo "Roll NO:". htmlspecialchars($this->rollNo) . "<br>";
            }
        }
        if (isset($_POST['submit'])) {
            $name = $_POST['name'] ?? '';
            $age = $_POST['age'] ?? '';
            $rollNo = $_POST['rollNo'] ?? '';

            if ($name && $age && $rollNo) {
                $student = new Student($name, $age, $rollNo);
                echo "<div style='margin-top:20px; padding:10px; border:2px solid black; width:300px;'>";
                echo "<h3>Student detail</h3>";
                $student->display();
                echo "</div>";
            }else {
                echo "<p style='color:red;'>please fill all fields!</p>";
            }
        }
        ?>
    </body>
</html>