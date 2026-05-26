<?php
// Open database connection
$db = new mysqli( 'localhost', 'root', 'root', 'mcd4740' );
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Save Article</title>
	<link rel="stylesheet" href="css/admin.css" />
</head>
<body>

    <header>
        <h1>Save Article</h1>
        <nav>
          <a href="index.php">View Site</a>
          <a href="list.php">List Pages</a>
          <a href="add.php">Add New Page</a>
        </nav>
    </header>

    <main>

        <?php
        // Check if all required POST fields are present
        if ( !isset( $_POST['title'], $_POST['path'], $_POST['content'] ) ) {
            exit( '<p>Error: Could not create page - missing data.</p>' );
        }

        // Sanitise the received data for safe use in database queries
        $title   = $db->real_escape_string( $_POST['title'] );
        $path    = $db->real_escape_string( $_POST['path'] );
        $content = $db->real_escape_string( $_POST['content'] );

        // Build and execute the INSERT query
        $sql    = "INSERT INTO pages (title, path, content) VALUES ( '$title', '$path', '$content' )";
        $result = $db->query( $sql );

        // Display feedback based on query outcome
        if ( $result ) {
            echo '<p>Success: New page added.</p>';
        } else {
            echo '<p>Error: Could not save page.</p>';
        }
        ?>

    </main>

</body>
</html>
<?php
// Close database connection
$db->close();
?>
