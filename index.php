
<!DOCTYPE html>
<html>
<head>
    <title>Student Details Form</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h2>Student Details Form</h2>

    <form method="POST" action="">
        <label>Student Name:</label>
        <input type="text" name="name" required>

        <label>Email ID:</label>
        <input type="email" name="email" required>

        <label>Address:</label>
        <textarea name="address" required></textarea>

        <label>Gender:</label>
        <select name="gender" required>
            <option value="">Select Gender</option>
            <option value="Male">Male</option>
            <option value="Female">Female</option>
            <option value="Other">Other</option>
        </select>

        <label>Date of Birth:</label>
        <input type="date" name="dob" required>

        <label>Phone Number:</label>
        <input type="tel" name="phone" required>

        <label>Course:</label>
        <input type="text" name="course" required>

        <label>Department:</label>
        <input type="text" name="department" required>

        <button type="submit" name="submit">
            Submit
        </button>
    </form>

    <?php
    if (isset($_POST['submit'])) {
        $name = htmlspecialchars($_POST['name']);
        $email = htmlspecialchars($_POST['email']);
        $address = htmlspecialchars($_POST['address']);
        $gender = htmlspecialchars($_POST['gender']);
        $dob = htmlspecialchars($_POST['dob']);
        $phone = htmlspecialchars($_POST['phone']);
        $course = htmlspecialchars($_POST['course']);
        $department = htmlspecialchars($_POST['department']);

        echo "<div class='result'>";
        echo "<h2>Student Details</h2>";

        echo "<p><b>Student Name:</b> $name</p>";
        echo "<p><b>Email ID:</b> $email</p>";
        echo "<p><b>Address:</b> $address</p>";
        echo "<p><b>Gender:</b> $gender</p>";
        echo "<p><b>Date of Birth:</b> $dob</p>";
        echo "<p><b>Phone Number:</b> $phone</p>";
        echo "<p><b>Course:</b> $course</p>";
        echo "<p><b>Department:</b> $department</p>";

        echo "</div>";
    }
    ?>

</div>

</body>
</html>
