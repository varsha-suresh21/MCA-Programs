<?php
// Database configuration (default XAMPP credentials)
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "library_db";

// Create connection
$conn = mysqli_connect($servername, $username, $password, $dbname);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$message = "";

// Handle form submission
if (isset($_POST['submit'])) {
    $book_no = (int)$_POST['book_no'];
    $title = trim($_POST['title']);
    $edition = trim($_POST['edition']);
    $publisher = trim($_POST['publisher']);

    // Use a prepared statement to safely insert data
    $stmt = mysqli_prepare($conn, "INSERT INTO book_details (book_no, title, edition, publisher) VALUES (?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "isss", $book_no, $title, $edition, $publisher);

    if (mysqli_stmt_execute($stmt)) {
        $message = "<p style='color:green;'>Book details saved successfully!</p>";
    } else {
        // Handle duplicate primary key or database errors
        if (mysqli_errno($conn) == 1062) {
            $message = "<p style='color:red;'>Error: Book No <strong>$book_no</strong> already exists.</p>";
        } else {
            $message = "<p style='color:red;'>Error: " . mysqli_error($conn) . "</p>";
        }
    }
    mysqli_stmt_close($stmt);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Book Details Management</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; }
        table { border-collapse: collapse; width: 70%; margin-top: 20px; }
        th, td { border: 1px solid #333; padding: 8px 12px; text-align: left; }
        th { background-color: #f2f2f2; }
        .form-group { margin-bottom: 12px; }
        label { display: inline-block; width: 100px; }
    </style>
</head>
<body>

    <h2>Enter Book Details</h2>
    <?php echo $message; ?>

    <!-- Input Form using POST method -->
    <form method="post" action="">
        <div class="form-group">
            <label for="book_no">Book No:</label>
            <input type="number" id="book_no" name="book_no" required>
        </div>
        <div class="form-group">
            <label for="title">Title:</label>
            <input type="text" id="title" name="title" required>
        </div>
        <div class="form-group">
            <label for="edition">Edition:</label>
            <input type="text" id="edition" name="edition" required>
        </div>
        <div class="form-group">
            <label for="publisher">Publisher:</label>
            <input type="text" id="publisher" name="publisher" required>
        </div>
        <button type="submit" name="submit">Save Book</button>
    </form>

    <hr>

    <h2>Stored Book Details</h2>
    <table>
        <thead>
            <tr>
                <th>Book No</th>
                <th>Title</th>
                <th>Edition</th>
                <th>Publisher</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // Fetch all records from book_details
            $sql = "SELECT book_no, title, edition, publisher FROM book_details ORDER BY book_no ASC";
            $result = mysqli_query($conn, $sql);

            if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($row['book_no']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['title']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['edition']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['publisher']) . "</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='4'>No books found in the database.</td></tr>";
            }

            mysqli_close($conn);
            ?>
        </tbody>
    </table>

</body>
</html>
