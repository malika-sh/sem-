<!DOCTYPE html>
<html>
<body style="font-family: Arial;">

<h2>Movie List (Multidimensional Array)</h2>
<?php
// multidimensional array : movie
$movies = array(
    array("title" => "Pink Panther",    "category"=> "Comedy"),
     array("title" => "John English",              "category" => "Comedy"),
    array("title" => "Die Hard",                  "category" => "Action"),
    array("title" => "Expendables",               "category" => "Action"),
    array("title" => "The Lord of the Rings",     "category" => "Epic"),
    array("title" => "Romeo and Juliet",          "category" => "Romance"),
    array("title" => "See no evil hear no evil",  "category" => "Comedy")
);
//count lement
$total = count($movies);
?>
<!-- Display in table format -->
 <table border="1" cellpadding="8" cellspacing="0">
    <tr>
        <th>Movie Title</th>
        <th>Category</th>
    </tr>
    <?php
    foreach($movies as $m) {
        echo "<tr>";
        echo "<td>" . $m["title"] . "</td>";
        echo "<td>" . $m["category"] . "</td>";
        echo "</tr>";
    }
    ?>

 </table>
 <br>
 <b>Total Movies:</b><?php echo $total;?>
</body>
</html>