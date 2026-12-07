<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Factorial Calculator (POST Method)</title>
</head>
<body>

    <h2>Factorial Calculator</h2>

    <!-- Form using POST method and a textbox -->
    <form method="post" action="">
        <label for="num">Enter a non-negative integer:</label>
        <input type="text" id="num" name="number" required>
        <button type="submit" name="submit">Calculate Factorial</button>
    </form>

    <?php
    if (isset($_POST['submit'])) {
        $input = trim($_POST['number']);

        // Validate that input is a non-negative integer
        if (filter_var($input, FILTER_VALIDATE_INT) !== false && (int)$input >= 0) {
            $num = (int)$input;
            $factorial = 1;

            // Calculate factorial using a for loop
            for ($i = 1; $i <= $num; $i++) {
                $factorial = $factorial * $i;
            }

            echo "<p>The factorial of <strong>$num</strong> is <strong>$factorial</strong>.</p>";
        } else {
            echo "<p style='color:red;'>Please enter a valid non-negative whole number (0 or greater).</p>";
        }
    }
    ?>

</body>
</html>

