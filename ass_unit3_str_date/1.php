<!-- Q:1 Write a PHP script to print the difference between current date and your birth date -->
<!DOCTYPE html>
<html>
<head>
    <title>Date difference</title>
</head>
<body style="font-famile:Arial;">
    <h2>Diff curr date and birth date</h2>
    <form method="POST">
        <label>Enter your birth date:</label>
        <input type="date" name="birthdate" required>
        <input type="submit" name="submit" value="calculate">
    </form>
    <?php
    if(isset($_POST['submit'])) {
        $birthdate= $_POST['birthdate'];
        $currendate = date("y-m-d");
        //convert to datetime oject
        $birth= new Datetime($birthdate);
        $current = new Datetime($currendate);
        //calculate diff
        $difference = $current ->diff($birth);

        echo "<h3>Result:</h3>";
        echo "cureent Date: " . $currendate . "<br>";
        echo "Your birth date: " . $birthdate . "<br><br>";
        echo "Your are " . $difference->y . "years," . $difference->m . "month, and" . $difference->d . "days old";
    }
    ?>
</body>
</html>