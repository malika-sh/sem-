 <!-- 4. Email Validation:
 Write a regex in PHP to validate an email ID. -->
<!DOCTYPE html>
<html>
    <head>
        <title>Email vaalidation using Regex</title>
    </head>
<body>
    <h2>Email validation using regex</h2>
<form method="POST">
    <label>Enter Email:</label>
    <input type="text" name="email" placeholder="Enter email" required>
    <input type="submit" name="submit" value="Validate">

</form>
<?php
if (isset($_POST['submit'])) {
    $email= $_POST['email'] ?? '';
    if($email == '') {
        echo "<p style='color:red;'>Please enter an email!</p>";
    } else {
        $pattern = "/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/";
        if(preg_match($pattern, $email)) {
            echo "<p style='color:green;'>Valid Email!</p>";
        } else {
            echo "<p style='color:red;'>Invalid Email!</p>";
        }
    }
}
?>
</body>
</html>