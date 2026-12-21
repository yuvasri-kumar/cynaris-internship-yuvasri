
<?php
session_start();

// Using GET
$getName = $_GET["name"] ?? "Guest";

// Using POST
$postMessage = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $postMessage = trim($_POST["message"] ?? "");
}

// Using SESSION
$_SESSION["username"] = "Yuvasri";
$sessionName = $_SESSION["username"];
?>

<!DOCTYPE html>
<html>
<head>
    <title>PHP Superglobals</title>
</head>
<body>

    <h1>PHP Superglobals Demonstration</h1>

    <h2>1. GET Method</h2>
    <p>Name: <?php echo htmlspecialchars($getName); ?></p>

    <h2>2. POST Method</h2>

    <form method="POST" action="">
        <label>Enter Message:</label><br>
        <input type="text" name="message" required>
        <button type="submit">Submit</button>
    </form>

    <?php if ($postMessage !== ""): ?>
        <p>Submitted Message:
            <?php echo htmlspecialchars($postMessage); ?>
        </p>
    <?php endif; ?>

    <h2>3. SESSION Method</h2>
    <p>Session Username:
        <?php echo htmlspecialchars($sessionName); ?>
    </p>

</body>
</html>
