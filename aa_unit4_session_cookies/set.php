<?php
session_start();

$_SESSION['name'] =  "Malika";
$_SESSION['email'] = "malika@ecmaple.com";
?>

<!DOCTYPE html>
<html>
<body style="font-family:Arial;">
    <h2>session variable set</h2>
    <p>Name: <?php echo $_SESSION['name'];?></p>
    <p> Email: <?php echo $_SESSION['email'];?></p>
    <a href="modify3.php">Go to modify Page</a>
</body>
</html>