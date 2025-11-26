<!-- Write a PHP script to add, subtract, multiply and divide two digits in
 following form. -->
<!DOCTYPE html>
<html>
    <head>
        <title>calculate</title>
        <style>
            body{
                font-family: "Times New Roman", serif;
                background-color: "#f0f0f0";
            }
            h2{
                color:#3838f1ff;
            }
            table{
                background-color: #8a858577;
            }
        </style>
    </head>
    <body>
        <?php
            $result= "";
            if($_SERVER["REQUEST_METHOD"] == "POST"){
                $a=$_POST['num1'];
                $b=$_POST['num2'];
                if(isset($_POST['add'])){
                    $result = $a+$b;
                }elseif(isset($_POST['sub'])){
                    $result= $a-$b;
                }elseif(isset($_POST['mul'])){
                    $result= $a*$b;
                }elseif(isset($_POST['div'])){
                    if($b==0){
                        $result ="cannot divide by 0";
                    }else{
                        $result=$a/$b;
                    }
                }
            }
        ?>
        <form method="POST">

        <table>
            <h2>Form with multiple submit button</h2>
            <tr>
                <td>
                    <lable>value 1:</lable>
                </td>
                <td>
                    <input type="number" name="num1" step="any" required>
                </td>
            </tr>
            <tr>
                <td>
                    <lable>value 2:</lable>
                </td>
                <td>
                    <input type="number" name="num2" step="any" required>
                </td>
            </tr>
            <tr>
                <td>
                    <lable>Result: </lable>
                </td>
                <td>
                    <input type="text" readonly value="<?php
                        echo $result;
                    ?>">
                </td>
            </tr>
            <tr>
                <td>
                    <input type="submit" value="ADD" name="add">
                </td>
                <td>
                    <input type="submit" value="SUB" name="sub">
                </td>
            </tr>
            <tr>
                <td>
                    <input type="submit" value="MUL" name="mul">
                </td>
                <td>
                    <input type="submit" value="DIV" name="div ">
                </td>
            </tr>
        </table>
        </form>
    </body>

</html>