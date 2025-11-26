 <!-- Write a function that will display the sorted reverse of array:
 Array1(32,344,12,1,31)
 Array2(“GLS UNIVERSITY” -->
<!DOCTYPE html>
<html>
     <head>
        <title>sort & reverse arrays</title>
    </head>
<body>
    <h2>sort & reverse array</h2>
    <?php
    function sortAndReverse($arr) {
        sort($arr);
        $arr= array_reverse($arr);
        return $arr;
    }
    //array1
    $array1 = [32, 344, 12, 1, 31];
    $sortedReverse1 = sortAndReverse($array1);
    echo "<h3>Array1 (sorted & reversed):</h3>";
    echo "<ul>";
    foreach($sortedReverse1 as $value) {
        echo "<li>". htmlspecialchars($value) . "</li>";
    }
    echo "</ul>";
    //array2
    $array2= str_split("Gls University");
    $sortedReverse2 = sortAndReverse($array2);
    echo "<h3>Array2 (sorted and reversed):</h3>";
    echo "<ul>";
    foreach($sortedReverse2 as $char) {
        echo "<li>" . htmlspecialchars($char) . "</li>";
    }
    echo "</ul>";
    ?>
</body>
</html>