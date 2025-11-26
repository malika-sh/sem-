<?php
session_start();
//modify email
$_SESSION['email'] = "newemail!example.com";

//unset only email
unset($_SESSION['email']);
?>

<!DOCTYPE html>
<html>
<body style="font-family:Arial;">
    <h2>modify & unset session variable</h2>
    <p><b>Name:</b>
    <?php echo isset($_SESSION['name'])? $_SESSION['name']: "Not set";?>
    </p>

    <p><b>Email:</b>
    <?php echo isset($_SESSION['email'])? $_SESSION['email']: "Email removed";?>
    </p>
</body>
</html>