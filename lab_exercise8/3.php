<!DOCTYPE html>
<html>
<body style="font-family: Arial;">

<h2>User Defined Product Inventory (Static & Constants)</h2>

<?php
class Product {

    public $name;
    public $price;

    // Static property to count total products
    public static $count = 0;

    // Constant discount = 10%
    const DISCOUNT = 0.1;

    // Constructor
    function __construct($n, $p) {
        $this->name  = $n;
        $this->price = $p;
        Product::$count++;  // increase object count
    }

    // Method to get final price after discount
    function getFinalPrice() {
        $discountAmount = $this->price * self::DISCOUNT;
        return $this->price - $discountAmount;
    }

    // Display function
    function display() {
        echo "<b>Product Name:</b> " . $this->name . "<br>";
        echo "<b>Original Price:</b> " . $this->price . "<br>";
        echo "<b>Final Price after 10% Discount:</b> " . $this->getFinalPrice() . "<br><br>";
    }
}
?>

<!-- USER INPUT FORM -->
<form method="post">
    <h3>Enter Details for 3 Products</h3>

    <!-- Product 1 -->
    <b>Product 1</b><br>
    Name: <input type="text" name="name1" required><br>
    Price: <input type="number" name="price1" required><br><br>

    <!-- Product 2 -->
    <b>Product 2</b><br>
    Name: <input type="text" name="name2" required><br>
    Price: <input type="number" name="price2" required><br><br>

    <!-- Product 3 -->
    <b>Product 3</b><br>
    Name: <input type="text" name="name3" required><br>
    Price: <input type="number" name="price3" required><br><br>

    <input type="submit" value="Show Products">
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Create 3 user-defined product objects
    $p1 = new Product($_POST["name1"], $_POST["price1"]);
    $p2 = new Product($_POST["name2"], $_POST["price2"]);
    $p3 = new Product($_POST["name3"], $_POST["price3"]);

    echo "<h3>Product Details:</h3>";

    // Display details
    $p1->display();
    $p2->display();
    $p3->display();

    // Display total products created
    echo "<b>Total Products Created: " . Product::$count . "</b>";
}
?>

</body>
</html>
