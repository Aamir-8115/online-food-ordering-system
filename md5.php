<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>MD5 Encoder/Decoder</title>
</head>
<body>
    <h1>MD5 Encoder/Decoder</h1>
    <form method="post" action="">
        <label for="text">Enter Text:</label><br>
        <textarea id="text" name="text" rows="4" cols="50"><?php echo isset($_POST['text']) ? htmlspecialchars($_POST['text']) : ''; ?></textarea><br><br>
        <input type="submit" name="encode" value="MD5 Encode">
        <input type="submit" name="decode" value="MD5 Decode">
    </form>

    <?php
    if (isset($_POST['encode'])) {
        $text = $_POST['text'];
        $md5Encoded = md5($text);
        echo "<h3>MD5 Encoded Text:</h3><p>$md5Encoded</p>";
    }

    if (isset($_POST['decode'])) {
        echo "<h3>MD5 Decoding is not possible</h3>";
    }
    ?>
</body>
</html>
