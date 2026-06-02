<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $product_code = $_POST['product_code'];
    $product_name = $_POST['product_name'];
    $category = $_POST['category'];
    $description = $_POST['description'];

    $stmt = $conn->prepare("INSERT INTO products (product_code, product_name, category, description) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $product_code, $product_name, $category, $description);
    $stmt->execute();
    $stmt->close();

    header("Location: products.php");
    exit();
}

$sql = "SELECT * FROM products";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <title>Προϊόντα</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Προϊόντα</h1>
        <a href="index.php">← Επιστροφή στην αρχική</a>

        <h2>Προσθήκη Νέου Προϊόντος</h2>
        <form method="POST" action="">
            <label>Κωδικός Προϊόντος:</label><br>
            <input type="text" name="product_code" required><br><br>

            <label>Όνομα Προϊόντος:</label><br>
            <input type="text" name="product_name" required><br><br>

            <label>Κατηγορία:</label><br>
            <input type="text" name="category"><br><br>

            <label>Περιγραφή:</label><br>
            <textarea name="description" rows="4"></textarea><br><br>

            <button type="submit">Αποθήκευση Προϊόντος</button>
        </form>

        <hr><br>

        <h2>Λίστα Προϊόντων</h2>
        <table border="1" cellpadding="10" cellspacing="0" width="100%">
            <tr>
                <th>ID</th>
                <th>Κωδικός</th>
                <th>Όνομα</th>
                <th>Κατηγορία</th>
                <th>Περιγραφή</th>
            </tr>

            <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['product_id']; ?></td>
                    <td><?php echo $row['product_code']; ?></td>
                    <td><?php echo $row['product_name']; ?></td>
                    <td><?php echo $row['category']; ?></td>
                    <td><?php echo $row['description']; ?></td>
                </tr>
            <?php endwhile; ?>
        </table>
    </div>
</body>
</html>