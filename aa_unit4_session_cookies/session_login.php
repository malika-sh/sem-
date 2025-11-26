<!-- 1. Session Login Example
 • Create a login form (username & password).
 • If correct, store the username in a session variable and display a welcome message.
 • Provide a logout option that destroys the session. -->

<?php
session_start();

//logout
if(isset($_GET['logout'])) {
    session_destroy();
    header("Location: session_login.php");
    exit();
}

//login check
if(isset($_POST['username'])) {
    $u= "admin";
    $p= "123";

    if($_POST['username'] == $u && $_POST['password'] == $p) {
        $_SESSION['user'] = $u;
    }else {
        $error = "Invalid login!";
    }
}
?>
<!DOCTYPE html>
<html>
<body style="font-family: Arial;">
<?php
if(isset($_POST['user'])) {
    echo "<h2>Welcome, " . $_SESSION['user'] . "!</h2>";
    echo "<a href='session_login.php?logout=1'>Logout</a>";
}else {
?>
    <h2>Login</h2>
    <form method="post">
        Username: <br>
        <input type="text" name="username" required><br><br>

        password:<br>
        <input type="password" name="password" required><br><br>
        <input type="submit" value="Login">
    </form>
    <?php
    if(isset($error)) {
        echo "<p style='color:red;'>$error</p>";
    }
    
}
?>