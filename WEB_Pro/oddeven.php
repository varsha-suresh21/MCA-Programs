<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Odd or Even Checker (POST Method)</title>
</head>
<body>

    <h2>Odd or Even Checker</h2>

    <!-- Form using POST method and a textbox -->
    <form method="post" action="">
        <label for="num">Enter a number:</label>
        <input type="text" id="num" name="number" required>
        <button type="submit" name="submit">Check</button>
    </form>

    <?php
    // Check if the form was submitted via POST
    if (isset($_POST['submit'])) {
        $input = trim($_POST['number']);

        // Validate that the textbox contains a valid integer
        if (filter_var($input, FILTER_VALIDATE_INT) !== false) {
            $num = (int)$input;

            if ($num % 2 == 0) {
                echo "<p><strong>$num</strong> is an <strong>Even</strong> number.</p>";
            } else {
                echo "<p><strong>$num</strong> is an <strong>Odd</strong> number.</p>";
            }
        } else {
            echo "<p style='color:red;'>Please enter a valid whole number.</p>";
        }
    }
    ?>

</body>
</html>
