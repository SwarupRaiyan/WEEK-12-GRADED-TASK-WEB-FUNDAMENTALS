<?php
// Open database connection
$db = new mysqli( 'localhost', 'root', 'root', 'mcd4740' );
?>
<!doctype html>
<html lang="en">

	<head>
		<meta charset="UTF-8" />
		<title>MCD4740 Web Fundamentals - Week 12</title>
		<meta name="viewport" content="width=device-width" />
		<link href="css/layout-desktop.css" rel="stylesheet" />
	</head>
	
	<body>
		
		<header>
			<h1><a href="index.php">MCD4740 - Week 12</a></h1>
			<p>Server-side page templating</p>
		</header>
		
		<nav>
			<h2>Menu</h2>
			<ul>
				<?php
				// Query database to dynamically generate navigation links for each page record
				$nav_sql    = 'SELECT title, path FROM pages';
				$nav_result = $db->query( $nav_sql );

				while ( $nav_row = $nav_result->fetch_assoc() ) {
					echo "<li><a href='index.php?view=$nav_row[path]'>$nav_row[title]</a></li>";
				}
				?>
			</ul>
		</nav>
		
		<main>
			
			<article>
				
				<?php
				// Default to "home" if no view parameter is supplied in the query string
				if ( !isset( $_GET['view'] ) ) $_GET['view'] = "home";

				// Sanitise the view value before using it in a query
				$view = $db->real_escape_string( $_GET['view'] );

				// Retrieve the matching page record from the database
				$sql    = "SELECT * FROM pages WHERE path='$view'";
				$result = $db->query( $sql );

				// Show an error if no matching page was found
				if ( !$result->num_rows ) {
					echo '<h2>The requested page could not be found.</h2>';
				} else {
					// Display the page title and content
					while ( $row = $result->fetch_assoc() ) {
						echo "<h2>$row[title]</h2>";
						echo "<p>$row[content]</p>";
					}
				}
				?>
				
			</article>
			
			<aside>
				<h2>Do not upscale small images</h2>
				<p><img src="images/small-image.jpg" alt="" class="thumbnail" /></p>
				<p>Aliquam ultrices, nisi et gravida tincidunt, elit nunc aliquet odio, quis rutrum erat velit id sapien. Donec tincidunt tincidunt tristique.</p>
				<p>Consectetur adipiscing elit. Quisque ac metus neque, eu elementum dolor. Integer eu dolor eget nulla luctus cursus vel id nunc. Nam vitae leo ante.</p>
			</aside>
			
		</main>
		
		<footer>
			<p>Mauris consectetur turpis nec erat bibendum nec mattis tellus pellentesque.</p>
		</footer>
		
		<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
	</body>
	
</html>
<?php
// Close database connection
$db->close();
?>
