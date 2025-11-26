<?php
session_start();
if(!isset($_SESSION['count'])) {
    $_SESSION['count'] = 0;  //first time visit
}
$_SESSION['count']++;   //increse count on every refresh
?>

<!DOCTYPE html>
<html>
<body style="font-family: Arial;">
    <h2>Session refresh counter</h2>
    <p>You have refreshed this page:
    <b><?php echo $_SESSION['count'];?></b> times.</p>
</body>
</html>