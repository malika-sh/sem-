<!-- Create a form with username and id fields using the POST method.
On submission, show:
• "Welcome [username]" if the id is blank display appropriate message.
• "Invalid login" otherwise. -->
<!DOCTYPE html>
    <head>
        <title>A form</title>
    </head>
    <body>
        <form method="POST">
            <table>
                <tr>
                    <td><lable>Username:</lable></td>
                    <td><input type="text" name="uname"></td>
                </tr>
                <tr>
                    <td><lable>ID:</lable></td>
                    <td><input type="text" name="id"></td>
                </tr>
                <tr>
                    <td><input type="submit" value="submit"></td>
                </tr>
            </table>
        </form>
        <?php
            if($_SERVER["REQUEST_METHOD"]=="POST"){
                $username= $_POST['uname'];
                $ID= $_POST['id'];

                if(!empty($username) && empty($ID)){
                    echo "Welcome $username, but ID cannot blank";
                }elseif(!empty($username) && !empty($ID)){
                    echo "Welcome $username, id= $ID";
                }else{
                    echo "Invalid login";
                }
            }
        ?>
    </body>
</html>