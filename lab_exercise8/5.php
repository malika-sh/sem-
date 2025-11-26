<!DOCTYPE html>
<html>
<body style="font-family: Arial;">

<h2>User Defined Vehicle Showroom (Polymorphism & Inheritance)</h2>

<?php
// Base class
class Vehicle {
    public $name;
    public $price;

    function setData($n, $p) {
        $this->name  = $n;
        $this->price = $p;
    }

    // Base method
    function displayInfo() {
        echo "Vehicle: " . $this->name . "<br>";
        echo "Price: " . $this->price . "<br><br>";
    }
}

// Subclass Car
class Car extends Vehicle {
    function displayInfo() {
        echo "<b>Car</b><br>";
        parent::displayInfo();
    }
}

// Subclass Bike
class Bike extends Vehicle {
    function displayInfo() {
        echo "<b>Bike</b><br>";
        parent::displayInfo();
    }
}

// Subclass Truck
class Truck extends Vehicle {
    function displayInfo() {
        echo "<b>Truck</b><br>";
        parent::displayInfo();
    }
}
?>

<!-- USER INPUT FORM -->
<form method="post">
    <h3>Enter Details for 3 Vehicles:</h3>

    <b>Car</b><br>
    Name: <input type="text" name="car_name" required><br>
    Price: <input type="number" name="car_price" required><br><br>

    <b>Bike</b><br>
    Name: <input type="text" name="bike_name" required><br>
    Price: <input type="number" name="bike_price" required><br><br>

    <b>Truck</b><br>
    Name: <input type="text" name="truck_name" required><br>
    Price: <input type="number" name="truck_price" required><br><br>

    <input type="submit" value="Show Vehicles">
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Create objects of subclasses
    $car   = new Car();
    $bike  = new Bike();
    $truck = new Truck();

    // Set user-defined data
    $car->setData($_POST["car_name"], $_POST["car_price"]);
    $bike->setData($_POST["bike_name"], $_POST["bike_price"]);
    $truck->setData($_POST["truck_name"], $_POST["truck_price"]);

    // Store all objects in array
    $vehicles = array($car, $bike, $truck);

    echo "<h3>Showroom Vehicle Details:</h3>";

    // Loop through array → Polymorphism
    foreach ($vehicles as $v) {
        $v->displayInfo();  // overridden method called for each object
    }
}
?>

</body>
</html>
