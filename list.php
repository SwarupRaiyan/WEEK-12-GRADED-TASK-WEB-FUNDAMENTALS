<?php
// Open database connection
$db = new mysqli( 'localhost', 'root', 'root', 'mcd4740' );
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>List Pages</title>
	<link rel="stylesheet" href="css/admin.css" />
</head>
<body>

    <header>
        <h1>List Pages</h1>
        <nav>
          <a href="index.php">View Site</a>
          <a href="list.php">List Pages</a>
          <a href="add.php">Add New Page</a>
        </nav>
    </header>

    <main>

        <?php
        // Query all records from the pages table
        $sql    = 'SELECT id, title, path FROM pages';
        $result = $db->query( $sql );

        // Print the table header row
        echo '<table>
            <tr>
                <th>id</th> <th>title</th> <th>Link</th>
            </tr>';

        // Iterate through each record and output a table row
        while ( $row = $result->fetch_assoc() ) {
            echo "<tr>
                <td>$row[id]</td>
                <td>$row[title]</td>
                <td><a href='index.php?view=$row[path]'>$row[path]</a></td>
            </tr>";
        }

        echo '</table>';
        ?>

    </main>

</body>
</html>
<?php
// Close database connection
$db->close();
?>
