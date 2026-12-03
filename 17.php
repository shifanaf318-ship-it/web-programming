
<?php
// Connect to MySQL database
$conn = mysqli_connect("localhost", "root", "", "library");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Insert book details
if (isset($_POST['submit'])) {
    $book_no = $_POST['book_no'];
    $title = $_POST['title'];
    $edition = $_POST['edition'];
    $publisher = $_POST['publisher'];

    $sql = "INSERT INTO books
            (book_no, title, edition, publisher)
            VALUES (?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt, "isss",
        $book_no, $title, $edition, $publisher
    );

    if (mysqli_stmt_execute($stmt)) {
        echo "Book details inserted successfully!";
    } else {
        echo "Error: " . mysqli_stmt_error($stmt);
    }

    mysqli_stmt_close($stmt);
}

// Display all book details
$result = mysqli_query($conn, "SELECT * FROM books");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Book Details</title>
</head>
<body>

<h2>Enter Book Details</h2>

<form method="POST" action="">
    Book Number:
    <input type="number" name="book_no" required>
    <br><br>

    Title:
    <input type="text" name="title" required>
    <br><br>

    Edition:
    <input type="text" name="edition" required>
    <br><br>

    Publisher:
    <input type="text" name="publisher" required>
    <br><br>

    <input type="submit" name="submit" value="Save Book">
</form>

<hr>

<h2>All Book Details</h2>

<table border="1" cellpadding="10">
    <tr>
        <th>Book Number</th>
        <th>Title</th>
        <th>Edition</th>
        <th>Publisher</th>
    </tr>

    <?php
    while ($row = mysqli_fetch_assoc($result)) {
    ?>
    <tr>
        <td><?php echo htmlspecialchars($row['book_no']); ?></td>
        <td><?php echo htmlspecialchars($row['title']); ?></td>
        <td><?php echo htmlspecialchars($row['edition']); ?></td>
        <td><?php echo htmlspecialchars($row['publisher']); ?></td>
    </tr>
    <?php
    }
    ?>
</table>

</body>
</html>

<?php
mysqli_close($conn);
?>
