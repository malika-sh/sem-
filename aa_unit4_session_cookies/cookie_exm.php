<?php
//create cookie(valid for 1 day)
if (isset($_GET['set'])) {
    setcookie("user", "Malika", time() + 86400);
    echo "Cookie created! <br>";
}
//delete cookie expiry time in past
if (isset($_GET['delete'])) {
    setcookie("user", "", time() - 3600);
    echo "cookie deleted!<br>";
}
?>

<!DOCTYPE html>
<html>
<body style="font-family:Arial;">
    <h2>cookie: create, diaplay, delete</h2>
    <!-- shoe cookie value if exists -->
    <p>
    <b>stored cookie value:</b><br>
<?php
if (isset($_COOKIE['user'])) {
    echo $_COOKIE['user'];
} else {
    echo "no cookie found";
}
?>
</p>
<!-- botton -->
<a hred="cookie_exm.php?set=1">Create cookie</a><br><br>
<a href="cookie_exm.php?delete=1">Delete cookie</a>
</body>
</html>