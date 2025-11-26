<!DOCTYPE html>
<html>
<body style="font-family: Arial;">

<h2>User Defined Student Grade System (Inheritance)</h2>

<?php
// Parent class
class Student {
    public $name;
    public $roll;
    public $marks;

    function setData($n, $r, $m) {
        $this->name  = $n;
        $this->roll  = $r;
        $this->marks = $m;
    }
}

// Child class using inheritance
class Result extends Student {

    // Method to calculate grade
    function getGrade() {
        if ($this->marks >= 90) {
            return "A";
        } else if ($this->marks >= 75) {
            return "B";
        } else if ($this->marks >= 50) {
            return "C";
        } else {
            return "Fail";
        }
    }

    // Display details
    function display() {
        echo "<b>Name:</b> " . $this->name . "<br>";
        echo "<b>Roll No:</b> " . $this->roll . "<br>";
        echo "<b>Marks:</b> " . $this->marks . "<br>";
        echo "<b>Grade:</b> " . $this->getGrade() . "<br><br>";
    }
}
?>

<!-- USER INPUT FORM -->
<form method="post">
    <h3>Enter Student Details</h3>

    Name: <input type="text" name="name" required><br><br>
    Roll No: <input type="text" name="roll" required><br><br>
    Marks: <input type="number" name="marks" required><br><br>

    <input type="submit" value="Show Result">
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Create child class object
    $res = new Result();

    // Set user-defined data
    $res->setData($_POST["name"], $_POST["roll"], $_POST["marks"]);

    echo "<h3>Student Result:</h3>";

    // Display result
    $res->display();
}
?>

</body>
</html>
