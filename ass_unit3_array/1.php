<!-- Display a webpage which stores the following data and sort it:                                                
HR(Girish,neha,puja)
 Account(asha,rehan,tina) 
Sales(Twisha, keyuri,rohit) -->
<!DOCTYPE html>
<html>
<head>
    <title>Department Employee</title>
</head>
<body style="font-family:Arial;">
    <h2>Department Employees (sorted)</h2>
    <?php
    //store data in associative array
    $departments = [
        "HR" => ["Girish", "Neha", "puja"],
        "Account" => ["Asha","rehan","tina"],
        "Sales" => ["twisha", "keyuri", "rohit"]
    ];
    //stor employee in each depar in aplphabetically
    foreach($departments as $dept => $employees) {
        sort($employees);
    }
    unset($employees);
    //display sort data
    foreach($departments as $dept => $employees) {
        echo "<h3>" . htmlspecialchars($dept) . "Department</h3>";
        echo "<ul>";
        foreach ($employees as $emp) {
            echo "<li>" . htmlspecialchars($emp) . "</li>";
        }
        echo "</ul>";
    }
    ?>
</body>
</html>