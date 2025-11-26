<?php
//if the form is submitted
if(isset($_POST['username'])) {
    $username= $_POST['username'];

    //if remember me is checked -> create cookie for 1 day
    if (isset($_POST['remember'])){
        setcookie("saved_user", $username, time() + 86400); //1 day
    }else {
        // if not checked delete cookie
        setcookie("saved_user", "", time() - 3600);
    }
}

?>
<!DOCTYPE html>
<html>
<body style="font-family:Arial;">
    <h2>Login (remember me)</h2>
<form method="POST">
    username:<br>
    <input type="text" name="username" value="<?php echo isset($_COOKIE['saved_user'])? $_COOKIE['saved_user']: "";?>">
    <br><br>

    password:<br>
    <input type="password" name="password">
    <br><br>

    <input type="checkbox" name="remember" <?php if (isset($_COOKIE['saved_user'])) echo "checked";?>>
    Remember Me
    <br><br>

    <input type="submit" value="Login">
</form>
</body>
</html>
