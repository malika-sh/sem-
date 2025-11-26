 <!-- 1. Employee Management (Class & Objects)
 Create a class Employee with attributes name, id, salary.
 • Create methods to set and get details.
 • Create objects for 3 employees and display their details -->
<!DOCTYPE html>
<html>
<body style="font-family: Arial;">

<h2>User Defined Employee Details (Class & Objects)</h2>
<!-- USER INPUT FORM -->
<form method="post">
    <h3>Enter Details for 3 Employees:</h3>

    <b>Employee 1</b><br>
    Name: <input type="text" name="name1" required><br>
    ID: <input type="text" name="id1" required><br>
    Salary: <input type="text" name="salary1" required><br><br>

    <b>Employee 2</b><br>
    Name: <input type="text" name="name2" required><br>
    ID: <input type="text" name="id2" required><br>
    Salary: <input type="text" name="salary2" required><br><br>

    <b>Employee 3</b><br>
    Name: <input type="text" name="name3" required><br>
    ID: <input type="text" name="id3" required><br>
    Salary: <input type="text" name="salary3" required><br><br>

    <input type="submit" value="Display Employees">
</form>
<?php
class Employee {
    public $name;
    public $id;
    public $salary;

    function setData($n,$i,$s) {
        $this->name= $n;
        $this->id = $i;
        $this->salary =$s;
    }
    function getData(){
        echo "Name:".$this->name. "<br>";
        echo "ID:".$this->id. "<br>";
        echo "Salary: ".$this->salary. "<br>";
    }
}
if($_SERVER["REQUEST_METHOD"] == "POST") {
    $e1= new Employee();
    $e1->setData($_POST['name1'], $_POST['id1'], $_POST['salary1']);

    $e2= new Employee();
    $e2->setData($_POST['name2'], $_POST['id2'], $_POST['salary2']);

    $e3= new Employee();
    $e3->setData($_POST['name3'], $_POST['id3'], $_POST['salary3']);
    echo "<h3>Employee Details:</h3>";
    $e1->getData();
    $e2->getData();
    $e3->getData();
}
?>
</body>
</html>