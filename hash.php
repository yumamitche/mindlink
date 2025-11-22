<?php
if (isset($_POST['plain'])) {
    $plain = $_POST['plain'];

    // Convert plain text into hashed password
    $hashed = password_hash($plain, PASSWORD_DEFAULT);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Plain to Hash Converter</title>
</head>
<body>

<h2>Convert Plain Text to Hashed Password</h2>

<form method="POST">
    <label>Enter Plain Text:</label><br>
    <input type="text" name="plain" required><br><br>

    <button type="submit">Convert</button>
</form>

<?php if (!empty($hashed)): ?>
    <h3>Hashed Output:</h3>
    <textarea cols="60" rows="3"><?= $hashed ?></textarea>
<?php endif; ?>

</body>
</html>
