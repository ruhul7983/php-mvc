<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book List</title>
</head>
<body>
    <table border="1" cellpadding="6">
        <tr>
            <td>Title</td>
            <td>Author</td>
            <td>Description</td>
        </tr>

        <?php foreach($books as $title => $book): ?>
            <tr>
                <td>
                    <a href="index.php?book=<?= $title ?>"><?= $title ?></a>
                </td>
                <td><?= $book->author ?></td>
                <td><?= $book->description ?></td>
            </tr>
        <?php endforeach; ?>

    </table>
</body>
</html>
