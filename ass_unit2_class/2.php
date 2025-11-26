 <!-- Class with Constructors and Destructors
 Create a class Book with attributes: title and author.
 • Use a constructor to initialize these attributes.
 • Use a destructor to print a goodbye message when the object is destroyed -->

<!DOCTYPE html>
<html>
    <head>
        <title> Book Information</title>
    </head>
    <body>
        <h2>Book detail</h2>
        <form metho="post">
            <label>Title:</label>
            <input type="text" name="title" required><br><br>

            <label>Author:</label>
            <input type="text" name="author" required><br><br>

            <input type="submit" name="submit" value="show book info">
        </form>
        <?php
        class Book {
            public $title;
            public $author;

            function __construct($title, $author){
                $this->title = $title;
                $this->author = $author;
                echo "<p>Book object created!</p>";
            }
            //methos to display info
            function displayInfo() {
                echo "<div style='margin-top:20px; padding:10px; border:2px solid black; width:300px;'>";
                echo "<h3>Book Information</h3>";
                echo "Title: " . htmlspecialchars($this->title) . "<br>";
                echo "Author: " . htmlspecialchars($this->author) . "<br>";
                echo "</div>";
            }
            //destructor
            function __destruct() {
                echo "<p> Goodbye! Book object destroyed.</p>";
            }
        }
        //when form is submitted
        if (isset($_POST['submit'])) {
            $title = $_POST['title'] ?? '';
            $author = $_POST['author'] ?? '';

           if ($title && $author) {
                $book = new Book($title, $author);
                $book->displayInfo();

                unset($book);
           } else {
            echo "<p style='color:red;'>Please fill both fields!</p>";
           }
        }
        
        ?>
    </body>
</html>