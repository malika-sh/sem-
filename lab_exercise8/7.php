<!DOCTYPE html>
<html>
<body style="font-family: Arial;">

<h2>User Defined Online Payment System (Interface)</h2>

<?php
// Interface
interface PaymentGateway {
    public function processPayment($amount);
}

// PayPal Class
class PayPal implements PaymentGateway {
    public function processPayment($amount) {
        echo "PayPal Payment Successful: ₹" . $amount . "<br><br>";
    }
}

// CreditCard Class
class CreditCard implements PaymentGateway {
    public function processPayment($amount) {
        echo "Credit Card Payment Successful: ₹" . $amount . "<br><br>";
    }
}
?>

<!-- USER INPUT FORM -->
<form method="post">
    <h3>Enter Payment Details</h3>

    Amount: <input type="number" name="amt" required><br><br>

    Select Payment Method:<br>
    <select name="method" required>
        <option value="paypal">PayPal</option>
        <option value="card">Credit Card</option>
    </select>
    <br><br>

    <input type="submit" value="Pay Now">
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $amount = $_POST["amt"];
    $method = $_POST["method"];

    // Create objects based on user choice
    if ($method == "paypal") {
        $obj = new PayPal();
    } else {
        $obj = new CreditCard();
    }

    echo "<h3>Payment Result:</h3>";

    // Polymorphism using interface
    $obj->processPayment($amount);
}
?>

</body>
</html>
