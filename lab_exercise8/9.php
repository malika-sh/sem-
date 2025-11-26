<!DOCTYPE html>
<html>
<body style="font-family: Arial;">

<h2>User Defined E-Commerce Cart System</h2>

<?php
// Class for Cart Item
class CartItem {

    public $name;
    public $price;
    public $qty;

    // Set data
    function setData($n, $p, $q) {
        $this->name  = $n;
        $this->price = $p;
        $this->qty   = $q;
    }

    // Calculate total price of this item
    function getTotalPrice() {
        return $this->price * $this->qty;
    }

    // Display item
    function display() {
        echo "Item: " . $this->name . "<br>";
        echo "Price: ₹" . $this->price . "<br>";
        echo "Quantity: " . $this->qty . "<br>";
        echo "Total: ₹" . $this->getTotalPrice() . "<br><br>";
    }
}
?>

<!-- USER INPUT FORM -->
<form method="post">
    <h3>Enter 3 Cart Items</h3>

    <b>Item 1</b><br>
    Name: <input type="text" name="name1" required><br>
    Price: <input type="number" name="price1" required><br>
    Quantity: <input type="number" name="qty1" required><br><br>

    <b>Item 2</b><br>
    Name: <input type="text" name="name2" required><br>
    Price: <input type="number" name="price2" required><br>
    Quantity: <input type="number" name="qty2" required><br><br>

    <b>Item 3</b><br>
    Name: <input type="text" name="name3" required><br>
    Price: <input type="number" name="price3" required><br>
    Quantity: <input type="number" name="qty3" required><br><br>

    <input type="submit" value="Calculate Total">
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Create objects
    $i1 = new CartItem();
    $i2 = new CartItem();
    $i3 = new CartItem();

    // Set user data
    $i1->setData($_POST["name1"], $_POST["price1"], $_POST["qty1"]);
    $i2->setData($_POST["name2"], $_POST["price2"], $_POST["qty2"]);
    $i3->setData($_POST["name3"], $_POST["price3"], $_POST["qty3"]);

    // Display items
    echo "<h3>Cart Items:</h3>";
    $i1->display();
    $i2->display();
    $i3->display();

    // Grand Total
    $grand = $i1->getTotalPrice() + $i2->getTotalPrice() + $i3->getTotalPrice();

    echo "<h2>Grand Total: ₹" . $grand . "</h2>";
}
?>

</body>
</html>
