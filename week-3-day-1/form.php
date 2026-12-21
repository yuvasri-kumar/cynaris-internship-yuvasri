
<?php
$name = "";
$email = "";
$message = "";
$errors = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");

    // Server-side validation
    if (empty($name)) {
        $errors[] = "Name is required.";
    }

    if (empty($email)) {
        $errors[] = "Email is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Enter a valid email address.";
    }

    // Display result
    if (empty($errors)) {
        $message = "Form submitted successfully!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>PHP Form Handling</title>
</head>
<body>

    <h1>Student Registration Form</h1>

    <form method="POST" action="">

        <label>Name:</label><br>
        <input type="text" name="name"
        value="<?php echo htmlspecialchars($name); ?>">
        <br><br>

        <label>Email:</label><br>
        <input type="text" name="email"
        value="<?php echo htmlspecialchars($email); ?>">
        <br><br>

        <button type="submit">Submit</button>

    </form>

    <?php
    foreach ($errors as $error) {
        echo "<p>" . htmlspecialchars($error) . "</p>";
    }

    if ($message) {
        echo "<h3>" . htmlspecialchars($message) . "</h3>";
        echo "Name: " . htmlspecialchars($name) . "<br>";
        echo "Email: " . htmlspecialchars($email);
    }
    ?>

</body>
</html>