<?php

// Make a Webpage with yellow background which displays hobbies of yours 
// using heredoc command.

echo <<<HTML
<!DOCTYPE html>
<html>
<head>
    <title>MY Hobbies</title>
    <style>
        body{
            background-color: yellow;
            font-family: Arial, sans-serif;
            Text-align: center;
        }
    </style>
</head>
<body>
    <h1>My Hobbies</h1>
    <ul>
        <li>Dancing</li>
        <li>Singing</li>
        <li>Data</li>
    </ul>
</body>
</html>
HTML;
?>