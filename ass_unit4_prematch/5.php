 <!-- 5. Password Validation:
 Create a regex that checks if a password is strong (at least 8 characters, one uppercase, one 
lowercase, one number, one special character). -->
<!DOCTYPE html>
<html>
    <head>
        <title>Password strength validation</title>
    </head>
<body>
    <h2>Strong password validation</h2>
<form method="POST">
    <label>Enter paswword:</label>
    <input type="password" name="password" placeholder="Enter password" required>
    <input type="submit" name="submit" value="validate">
</form>
<?php
if (isset($_POST['submit'])) {
    $password = $_POST['password'] ?? '';
    if($password === '') {
        echo "<p style='color:red;'>Please enter password!</p>";
    } else {
        $pattern = "/^(?=.*[a-z])(?=.*[A-Z])(?=.*[@$!%&])[a-Za-Z\d@$!%?&]{8,}$/";
        if(preg_match($pattern, $password)) {
            echo "<p style='color:green;'>strong password</p>";
        } else {
            echo "<p style='color:red;'> Weak password! Must have at least 8, one uppercase, one lowercase, one number, and one special character.</p>";
        }
    }
}
?>
</