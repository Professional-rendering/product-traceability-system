<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $material_code = $_POST['material_code'];
    $material_name = $_POST['material_name'];
    $supplier = $_POST['supplier'];

    $stmt = $conn->prepare("INSERT INTO raw_materials (material_code, material_name, supplier) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $material_code, $material_name, $supplier);
    $stmt->execute();
    $stmt->close();

    header("Location: materials.php");
    exit();
}

$sql = "SELECT * FROM raw_materials ORDER BY material_id DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <title>Πρώτες Ύλες</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Πρώτες Ύλες</h1>
        <a href="index.php">← Επιστροφή στην αρχική</a>

        <h2>Προσθήκη Νέας Πρώτης Ύλης</h2>
        <form method="POST" action="">
            <label>Κωδικός Υλικού:</label><br>
            <input type="text" name="material_code" required><br><br>

            <label>Όνομα Υλικού:</label><br>
            <input type="text" name="material_name" required><br><br>

            <label>Προμηθευτής:</label><br>
            <input type="text" name="supplier"><br><br>

            <button type="submit">Αποθήκευση Υλικού</button>
        </form>

        <hr><br>

        <h2>Λίστα Πρώτων Υλών</h2>
        <table border="1" cellpadding="10" cellspacing="0" width="100%">
            <tr>
                <th>ID</th>
                <th>Κωδικός Υλικού</th>
                <th>Όνομα Υλικού</th>
                <th>Προμηθευτής</th>
            </tr>

            <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['material_id']; ?></td>
                    <td><?php echo $row['material_code']; ?></td>
                    <td><?php echo $row['material_name']; ?></td>
                    <td><?php echo $row['supplier']; ?></td>
                </tr>
            <?php endwhile; ?>
        </table>
    </div>
</body>
</html>