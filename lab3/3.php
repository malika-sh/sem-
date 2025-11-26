 <!-- Create a modular PHP-based webpage using the following:
 •
 A header file that displays the site title using a variable $siteName.
 • A main content section in the index.php file with a welcome message.
 • A footer file showing a copyright.
 • Use require to include a config file (where $siteName is defined).
 • Use include to insert the header and footer into the main page -->
<?php
    require "config.php";

    include "header.php";

    echo "<p>This is the main content of the file.</p>";

    include "footer.php";
?>