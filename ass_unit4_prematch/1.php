 <!-- 1. Validate Mobile Number:
 Write a PHP program using regex to check if a phone number contains exactly 10 digits -->
<!DOCTYPE html>
<html>
    <head>
        <title>mobile number validation</title>
    </head>
<body style="font-family: Arail;">
    <h2>validate mobile number(10 digit)</h2>
<form method="POST">
    <label>enter mobile number:</label>
    <input type="text" name="mobile" placeholder="enter 10-digit number" required>
    <input type="submit" name="submit" value="Validate">
</form>
<?php
if(isset($_POST['submit'])) {
    $mobile = $_POST['mobile'];
    $pattern = "/^\d{10}$/";

    if(preg_match($pattern, $mobile)) {
        echo "<p style='color:green'><b>Valid Mobile Number!</b></p>";
    }else {
        echo "<p style='color:red'><b>Invalid mobile number ! It should contain exactly 10 digit</b></p>";
    }
}
?>
</body>
</html>