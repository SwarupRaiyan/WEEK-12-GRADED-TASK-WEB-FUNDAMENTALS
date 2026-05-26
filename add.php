<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Page</title>
	<link rel="stylesheet" href="css/admin.css" />

	<!-- Summernote dependencies: Bootstrap CSS + Summernote CSS -->
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" />
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.css" />
</head>
<body>

    <header>
        <h1>Add New Page</h1>
        <nav>
          <a href="index.php">View Site</a>
          <a href="list.php">List Pages</a>
          <a href="add.php">Add New Page</a>
        </nav>
    </header>

    <main>
       
	    <!-- form to create new page -->
        <form method="post" action="save.php">

            <p>
                <label>
                    Title
                    <input name="title" size="50" required />
                </label>
            </p>

            <p>
                <label>
                    Path
                    <input name="path" required pattern="^[a-z0-9-]+$" />
                </label>
            </p>

            <p>
                <label>
                    Content
                    <!-- Summernote will attach to this textarea -->
                    <textarea id="content" name="content" cols="50" rows="10" required></textarea>
                </label>
            </p>

            <p>
                <button>Save</button>
            </p>

        </form>
	   
    </main>

	<!-- jQuery (required by Summernote) -->
	<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
	<!-- Bootstrap JS (required by Summernote) -->
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
	<!-- Summernote JS -->
	<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.js"></script>

	<script>
		// Initialise Summernote on the content textarea
		$('#content').summernote({
			placeholder: 'Write your page content here...',
			tabsize: 2,
			height: 250
		});
	</script>

</body>
</html>
