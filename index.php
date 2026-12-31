<?php 
    
require 'connect.php';

// Insert book
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $title = $_POST['title'];
    $pages = $_POST['pages'];

    $sql = "INSERT INTO exam_books (title, pages)
            VALUES (:title, :pages)";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ':title' => $title,
        ':pages' => $pages
    ]);

    header("Location: index.php");
    exit;
}

// Read books
$sql = "SELECT * FROM exam_books";
$stmt = $pdo->query($sql);
$books = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Exam Books</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<h1>Exam Books</h1>

<form method="POST">

    <label>Book Title:</label>
    <input type="text" name="title" required>

    <label>Number of Pages:</label>
    <input type="number" name="pages" required>

    <button type="submit">Add Book</button>

</form>

<h2>Book Lists</h2>

<div class="cards">

    <?php foreach ($books as $book) { ?>

        <div class="card">

            <p>
                <strong>Book ID:</strong>
                <?php echo htmlspecialchars($book['bookid']); ?>
            </p>

            <p>
                <strong>Title:</strong>
                <?php echo htmlspecialchars($book['title']); ?>
            </p>

            <p>
                <strong>Pages:</strong>
                <?php echo htmlspecialchars($book['pages']); ?>
            </p>

        </div>

    <?php } ?>

</div>

</body>
</html>
```