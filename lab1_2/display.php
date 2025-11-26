<!DOCTYPE html>
    <head><title>welcome page</title></head>
    <body>
        <?php
            if($_SERVER["REQUEST_METHOD"]== "POST"){
                $name = htmlspecialchars($_POST['name']);
                $email= htmlspecilchars($_POST['mail']);

                echo "Thank you, $name, for registration with the email: $email";
            }else{
                echo "Invalid request";
            }
        ?>
    </body>
</html>
