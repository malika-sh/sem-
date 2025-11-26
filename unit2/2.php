<!-- 2. If-Else – Age Eligibility
Objective: Accept age from the user and check if the person is eligible to vote (age ≥ 18).
Input: Age through a form.
Output: "Eligible to Vote" or "Not Eligible". -->
<!DOCTYPE html>
<html>
    <head>
        <title>Voting Eligibility checker</title>
    </head>
    <body>
        <h2>Check voting eligible</h2>
        <form method="POST">
            Enter your age: <input type="number" name="age" required>
            <input type="submit" value="Check">
        </form>
        <?php
            if($_SERVER["REQUEST_METHOD"] == "POST"){
                $age = $_POST['age'];

                if($age >= 18){
                    echo "<p><b> You are eligible to vote</b></p>";
                }else{
                    echo "<p><b> You are not eligible to vote</b></p>";
                }
            }
        ?>

    </body>
</html>