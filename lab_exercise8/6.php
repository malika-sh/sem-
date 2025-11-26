<!DOCTYPE html>
<html>
<body style="font-family: Arial;">

<h2>User Defined Library Management (Abstract Class)</h2>

<?php
// Abstract class
abstract class LibraryItem {
    public $title;
    public $author;

    // Abstract methods
    abstract function getDetails();
    abstract function borrowItem();
}

// Book subclass
class Book extends LibraryItem {

    function getDetails() {
        echo "<b>Book:</b><br>";
        echo "Title: " . $this->title . "<br>";
        echo "Author: " . $this->author . "<br>";
    }

    function borrowItem() {
        echo "<b>Status:</b> Book Borrowed<br><br>";
    }
}

// Magazine subclass
class Magazine extends LibraryItem {

    function getDetails() {
        echo "<b>Magazine:</b><br>";
        echo "Title: " . $this->title . "<br>";
        echo "Author: " . $this->author . "<br>";
    }

    function borrowItem() {
        echo "<b>Status:</b> Magazine Borrowed<br><br>";
    }
}
?>

<!-- USER INPUT FORM -->
<form method="post">
    <h3>Enter Library Items</h3>

    <b>Book</b><br>
    Title: <input type="text" name="b_title" required><br>
    Author: <input type="text" name="b_author" required><br><br>

    <b>Magazine</b><br>
    Title: <input type="text" name="m_title" required><br>
    Author: <input type="text" name="m_author" required><br><br>

    <input type="submit" value="Show Items">
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Book object
    $book = new Book();
    $book->title  = $_POST["b_title"];
    $book->author = $_POST["b_author"];

    // Magazine object
    $mag = new Magazine();
    $mag->title  = $_POST["m_title"];
    $mag->author = $_POST["m_author"];

    echo "<h3>Library Items:</h3>";

    // Show book details
    $book->getDetails();
    $book->borrowItem();

    // Show magazine details
    $mag->getDetails();
    $mag->borrowItem();
}
?>

</body>
</html>
