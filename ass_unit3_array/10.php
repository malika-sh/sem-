<!-- Create an associative array which consists of student data like student name and create sub
 array which stores details of subject and its marks using associative array and display them
 using foreach/for loop. -->
<!DOCTYPE html>
<html>
<body style="font-family: Arial;">

<h2>Student Data Using Associative Array</h2>
<?php
$student = array(
    "name"=> "malika sharma",

    //sub array
    "marks"=> array(
        "maths" =>85,
        "science" =>90,
        "english" => 88,
        "computer" => 95
    )
    );
    //display student name
    echo "<b>Student name:</b>" . $student["name"] . "<br><br>";

    //display subject marks using foreach
    echo "<b>Subject marks:</b><br>";
    foreach ($student["marks"] as $subject => $mark) {
        echo $subject . ":" , $mark . "<br>";
    }

?>
</body>
</html>