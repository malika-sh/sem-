<!DOCTYPE html>
    <head>
        <title>Registration from</title>
    </head>
    <body>
        <form method="POST" action="display.php">
            <table>
                <tr>
                    <td><lable for="name">Name:</lable></td>
                    <td>
                        <input type="text" name="name" required>
                    </td>
                </tr>

                <tr>
                     <td>
                        <label for="mail">Email: </label>
                    </td>
                    <td>
                        <input type="email" name="mail" required>
                    </td>
                </tr>
                <tr>
                    <td colspan='2'>
                        <input type="submit" value="Submit">
                    </td>
                </tr>
            </table>
        </form>
    </body>
</html>