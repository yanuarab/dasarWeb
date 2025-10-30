<html>
<head></head>
<body>
    <form method="POST" action="<?php echo $_SERVER['PHP_SELF'];?>">
        <label for="fname">Nama depan:</label><br>
        <input type="text" name="fname"><br>
        <input type="submit" value="Submit">
    </form>
    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        if (empty($_POST['fname'])) {
            echo "Nama is empty!";
        } else {
            $name = $_POST['fname'];
            echo $name;
        }
    }
    ?>
</body>
</html>