
<html>
<body>

<form method="post">
    Enter a number:
    <input type="number" name="num" required>
    <input type="submit" name="submit" value="Find Factorial">
</form>

<?php
if (isset($_POST['submit'])) {
    $num = $_POST['num'];
    $factorial = 1;

    for ($i = 1; $i <= $num; $i++) {
        $factorial = $factorial * $i;
    }

    echo "Factorial of $num is: $factorial";
}
?>

</body>
</html>
