<!DOCTYPE html>
<html>
<body style="font-family: Arial;">

<h2>User Defined Bank Account System</h2>

<?php
class BankAccount {

    public $accountNumber;
    public $balance;

    // Constructor to initialize account
    function __construct($accNo, $bal) {
        $this->accountNumber = $accNo;
        $this->balance       = $bal;
    }

    function deposit($amount) {
        $this->balance += $amount;
    }

    function withdraw($amount) {
        if ($amount <= $this->balance) {
            $this->balance -= $amount;
        } else {
            echo "Not enough balance!<br>";
        }
    }

    function display() {
        echo "Account Number: " . $this->accountNumber . "<br>";
        echo "Final Balance: " . $this->balance . "<br><br>";
    }
}
?>

<!-- USER INPUT FORM  -->
<form method="post">
    <h3>Enter Details for 2 Accounts</h3>

    <b>Account 1</b><br>
    Account Number: <input type="text" name="acc1" required><br>
    Initial Balance: <input type="number" name="bal1" required><br>
    Deposit Amount: <input type="number" name="dep1" required><br>
    Withdraw Amount: <input type="number" name="wd1" required><br><br>

    <b>Account 2</b><br>
    Account Number: <input type="text" name="acc2" required><br>
    Initial Balance: <input type="number" name="bal2" required><br>
    Deposit Amount: <input type="number" name="dep2" required><br>
    Withdraw Amount: <input type="number" name="wd2" required><br><br>

    <input type="submit" value="Show Results">
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Create account 1 object
    $a1 = new BankAccount($_POST["acc1"], $_POST["bal1"]);
    $a1->deposit($_POST["dep1"]);
    $a1->withdraw($_POST["wd1"]);

    // Create account 2 object
    $a2 = new BankAccount($_POST["acc2"], $_POST["bal2"]);
    $a2->deposit($_POST["dep2"]);
    $a2->withdraw($_POST["wd2"]);

    echo "<h3>Account Results:</h3>";

    $a1->display();
    $a2->display();
}
?>

</body>
</html>
