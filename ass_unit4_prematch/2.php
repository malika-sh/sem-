<!-- 2. Check Start of String:
 Write a PHP script to check if a given string starts with the word “Hello”. -->
<!DOCTYPE html>
<html>
<head>
    <title>check start of string</title>
</head>   
<body>
<h2>Check if string starts with "Hello"</h2>
<form method="POST">
    <label>Enter the string:</label>
    <input type="text" name="text" placeholder="Type something" required>
    <input type="submit" name="submit" value="check">
</form>
<?php
if (isset($_POST['submit'])) {
    $text = $_POST['$text'] ?? '';
    if (preg_match("/^Hello/", $text)) {
        echo "<p style='color:green;'> The string start wiht 'Hello'</p>";
    }else {
        echo "<p style='color:red;'>The string does not start wiht 'Hello'</p>";
    }
}
?>
</body>
</html>
