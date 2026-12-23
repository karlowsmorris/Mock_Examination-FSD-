<?php

require 'connect.php';

$title = '';
$rating = '';
$rates = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

	$title = trim($_POST['title']);
	$rating = (int)(trim($_POST['rating']));
	$error = '';

	$stmt = $pdo-> prepare('INSERT INTO exam_movies (title, rating) VALUES (?, ?)');

        $stmt->execute([$title,$rating]);

        header("Location: index.php");
        exit;

$stmt = $pdo->query(
    "SELECT * FROM exam_movies ORDER BY title DESC"
);

$rates = $stmt->fetchAll();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Movie Rating</title>
	<link rel="stylesheet" href="style.css">
</head>
<body>
	
	<h1>Rate a Movie</h1>

	<form action="" method="POST">
		
		<label>Title</label>
		<input type="text" name="title">

		<select name="rating" id="">
			<option value="1">1</option>
			<option value="2">2</option>
			<option value="3">3</option>
			<option value="4">4</option>
			<option value="5">5</option>
		</select>

		<button>Submit</button>
	</form>

	<div class="cards">
		<?php foreach ($rates as $row): ?>

			<div>
				<p>Title: <?= htmlspecialchars($row['title']) ?> </p>	

				<p>Rating: <?= htmlspecialchars($row['rating']) ?></p>				
			</div>

		<?php endforeach; ?>	
	</div>

</body>
</html>