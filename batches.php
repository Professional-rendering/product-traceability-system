<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $batch_code = $_POST['batch_code'];
    $product_id = $_POST['product_id'];
    $production_date = $_POST['production_date'];
    $production_line = $_POST['production_line'];
    $operator_name = $_POST['operator_name'];
    $quantity = $_POST['quantity'];
    $status = $_POST['status'];

    $stmt = $conn->prepare("INSERT INTO batches (batch_code, product_id, production_date, production_line, operator_name, quantity, status) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sisssis", $batch_code, $product_id, $production_date, $production_line, $operator_name, $quantity, $status);
    $stmt->execute();
    $stmt->close();

    header("Location: batches.php");
    exit();
}

$products_sql = "SELECT product_id, product_name FROM products";
$products_result = $conn->query($products_sql);

$sql = "SELECT batches.*, products.product_name
        FROM batches
        INNER JOIN products ON batches.product_id = products.product_id
        ORDER BY batches.batch_id DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <title>Παρτίδες</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Παρτίδες Παραγωγής</h1>
        <a href="index.php">← Επιστροφή στην αρχική</a>

        <h2>Προσθήκη Νέας Παρτίδας</h2>
        <form method="POST" action="">
            <label>Κωδικός Παρτίδας:</label><br>
            <input type="text" name="batch_code" required><br><br>

            <label>Προϊόν:</label><br>
            <select name="product_id" required>
                <option value="">-- Επιλέξτε προϊόν --</option>
                <?php while($product = $products_result->fetch_assoc()): ?>
                    <option value="<?php echo $product['product_id']; ?>">
                        <?php echo $product['product_name']; ?>
                    </option>
                <?php endwhile; ?>
            </select><br><br>

            <label>Ημερομηνία Παραγωγής:</label><br>
            <input type="date" name="production_date" required><br><br>

            <label>Γραμμή Παραγωγής:</label><br>
            <input type="text" name="production_line" required><br><br>

            <label>Χειριστής:</label><br>
            <input type="text" name="operator_name" required><br><br>

            <label>Ποσότητα:</label><br>
            <input type="number" name="quantity" required><br><br>

            <label>Κατάσταση:</label><br>
            <input type="text" name="status" required><br><br>

            <button type="submit">Αποθήκευση Παρτίδας</button>
        </form>

        <hr><br>

        <h2>Λίστα Παρτίδων</h2>
        <table border="1" cellpadding="10" cellspacing="0" width="100%">
            <tr>
                <th>ID</th>
                <th>Κωδικός Παρτίδας</th>
                <th>Προϊόν</th>
                <th>Ημερομηνία Παραγωγής</th>
                <th>Γραμμή Παραγωγής</th>
                <th>Χειριστής</th>
                <th>Ποσότητα</th>
                <th>Κατάσταση</th>
            </tr>

            <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['batch_id']; ?></td>
                    <td><?php echo $row['batch_code']; ?></td>
                    <td><?php echo $row['product_name']; ?></td>
                    <td><?php echo $row['production_date']; ?></td>
                    <td><?php echo $row['production_line']; ?></td>
                    <td><?php echo $row['operator_name']; ?></td>
                    <td><?php echo $row['quantity']; ?></td>
                    <td><?php echo $row['status']; ?></td>
                </tr>
            <?php endwhile; ?>
        </table>
    </div>
</body>
</html>