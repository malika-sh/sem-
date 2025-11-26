<!DOCTYPE html>
<html>
<head>
    <title>Student Registration Form</title>
</head>
<body style="font-family: Arial;">

<h2>Student Registration Form</h2>

<!-- HTML Form -->
<form method="POST">
    <label>Name:</label><br>
    <input type="text" name="name" required><br><br>

    <label>Email:</label><br>
    <input type="text" name="email" required><br><br>

    <label>Mobile Number:</label><br>
    <input type="text" name="mobile" required><br><br>

    <label>Password:</label><br>
    <input type="password" name="password" required><br><br>

    <label>Gender:</label><br>
    <input type="radio" name="gender" value="Male"> Male
    <input type="radio" name="gender" value="Female"> Female<br><br>

    <label>Age:</label><br>
    <input type="number" name="age" required><br><br>

    <label>Course:</label>
    <select name="cource" required>
        <option value="">----Select cource-----</option>
        <option value="B.Sc">B.Sc</option>
        <option value="BCA">BCA</option>
        <option value="MCA">MCA</option>
    </select><br><br>
    <input type="submit" name="submit" value="Register">
</form>
<?php
if (isset($_POST['submit'])) {
    $errors = [];
    $name= trim($_POST['name'] ?? '');
    $email= trim($_POST['email'] ?? '');
    $mobile= trim($_POST['mobile'] ?? '');
    $password= $_POST['password'] ?? '';
    $gender= $_POST['gender'] ?? '';
    $age= $_POST['age'] ?? '';
    $cource= $_POST['cource'] ?? '';
    
    if($name === "" || !preg_match("/^[a-zA-Z]+$/", $name)) {
        $errors[] = "Name should contain letters only";
    }
    if($email === "" || !preg_match("/^[a-zA-Z0-9._+=]+@[a-zA-Z0-9.-]+\.[-zA-Z]{2,}$/", $email)) {
        $errors[]= "ivalid email";
    }
    $pattern= "/^(?=.*[a-z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/";
    if($password === "" || !preg_match($pattern, $password)) {
        $errors[] = "password must be 8+ char, include uppercase, lowercase, number, and special char.";
    }
    if($age === "") {
        $errors[]= "enter valid age";
    }
    if(!empty($errors)) {
        echo "<h3 style='color:green'>please fex the following errors:</h3><ul>";
        foreach($errors as $err) {
            echo "<li>$err</li>";
        }
        echo "</ul>";
    }else {
        echo "<h3 style='color:green'>Registration successful.</h3>";
        echo"<p><b>Name:</b> " . htmlspecialchars($name) . "</p>";
        echo "<p><b>Email:</b> " . htmlspecialchars($email) . "</p>";
        echo "<p><b>Mobil:</b> " . htmlspecialchars($mobile) . "</p>";
        echo "<p>Gender:</b> " . htmlspecialchars($gender) . "</p>";
        echo "<p><b>Age:</b> " . htmlspecialchars($age) . "</p>";
        echo "<p><b> Cource:</b>" . htmlspecialchars($cource) . "</p>";
    }
}
?>
</body>
</html>