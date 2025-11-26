<!-- Write a PHP script to calculate number of days between two dates. -->
<!DOCTYPE html>
<html>
<head>
    <title>Days between Two Dates</title>
</head>
<body style="font-family:Arial;">
    <h2>Calculate Number of days between two Dates</h2>
    <form method="POST">
        <label>Enter start date:</label>
        <input type="date" name="date1" required><br><br>

        <label>Enter start date:</label>
        <input type="date" name="date2" required><br><br>
        <input type="submit" name="submit" value="Calculate Days">
    </form>
    <?php
    if(isset($_POST['submit'])) {
        $date1 = $_POST['date1'];
        $date2 = $_POST['date2'];
        $start = new DateTime($date1);
        $end = new DateTime($date2);

        $diff = $start->diff($end);
        echo "<div style='margin-top:20px; padding:10px; border:2px solid black; width:350px;'>";
        echo "<h3>Result:</h3>";
        echo "Start Date: " . htmlspecialchars($date1) . "<br>";
        echo "End date: " . htmlspecialchars($date2) . "<br>";
        echo "Number of days between the 2 dates: <b>" . $diff->days . "days</b>";
        echo "</div>";
    }
    ?>
    </body>
    </html>