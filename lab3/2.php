<!-- Create form for following using form and table tag. Pass all data in other form. -->
<!DOCTYPE html>
<html>
    <head>
        <title>school ID registration form</title>
    </head>
    <body>
        <form method="POST">
            <table cellpadding="5" cellspacing="0">
                <tr>
                    <th>
                        Name
                    </th>
                </tr>

                <tr>
                    <td>
                        <input type="text" name="fname" placeholder="First">
                    </td>
                    <td>
                        <input type="text" name="lname" placeholder="Last">
                    </td>
                </tr>

                <tr>
                    <th>Expected Year of Graduation</th>
                </tr>
                <tr>
                    <td colspan='2'><input type="year" name="grad"></td>
                </tr>

                <tr>
                    <th>Address</th>
                </tr>
                <tr>
                    <td colspan='4'><input type="text" name="address1" placeholder="Street Address"></td>
                </tr>
                <tr>
                    <td colspan='4'><input type="text" name="address2" placeholder="Address Line 2"></td>
                </tr>
            </table>
        </form>
    </body>
</html>