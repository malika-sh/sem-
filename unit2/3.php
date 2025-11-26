<!-- 3. Nested If – Grading System
Objective: Input marks and print grade:
• ≥ 90: A
• 75–89: B
• 50–74: C
• < 50: Fail -->
<!DOCTYPE html>
<html>
    <head>
        <title>Grading System</title>
    </head>
    <body>
        <h2>check your grade</h2>
        <form method="POST">
            Enter your marks: <input type="number" name="marks" required>
            <input type="submit" value="Check grade">
        </form>
        <?php
            if($_SERVER["REQUEST_METHOD"] == "POST"){
                $marks = $_POST['marks'];
                if($marks>=90)
                {
                    echo "Grade A";
                }
                elseif($marks>=75 && $marks<=89){
                    echo "Grade B";
                }
                elseif($marks>=50 && $marks<=74){
                    echo "Grade C";
                }
                else{
                    echo "Fail";
                }
            }
        ?>
    </body>
</html>
