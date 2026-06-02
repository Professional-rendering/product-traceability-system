<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $batch_id = $_POST['batch_id'];
    $material_id = $_POST['material_id'];
    $quantity_used = $_POST['quantity_used'];

    $stmt = $conn->prepare("INSERT INTO batch_materials (batch_id, material_id, quantity_used) VALUES (?, ?, ?)");
    $stmt->bind_param("iid", $batch_id, $material_id, $quantity_used);
    $stmt->execute();
    $stmt->close();

    header("Location: batch_materials.php");
    exit();
}

$batches_sql = "SELECT batch_id, batch_code FROM batches ORDER BY batch_id DESC";
$batches_result = $conn->query($batches_sql);

$materials_sql = "SELECT material_id, material_name FROM raw_materials ORDER BY material_id DESC";
$materials_result = $conn->query($materials_sql);

$sql = "SELECT batch_materials.id,
               batches.batch_code,
               raw_materials.material_name,
               batch_materials.quantity_used
        FROM batch_materials
        INNER JOIN batches ON batch_materials.batch_id = batches.batch_id
        INNER JOIN raw_materials ON batch_materials.material_id = raw_materials.material_id
        ORDER BY batch_materials.id DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <title>Σύνδεση Παρτίδων με Πρώτες Ύλες</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Σύνδεση Παρτίδων με Πρώτες Ύλες</h1>
        <a href="index.php">← Επιστροφή στην αρχική</a>

        <h2>Καταχώριση Χρήσης Πρώτης Ύλης σε Παρτίδα</h2>
        <form method="POST" action="">
            <label>Παρτίδα:</label><br>
            <select name="batch_id" required>
                <option value="">-- Επιλέξτε παρτίδα --</option>
                <?php while($batch = $batches_result->fetch_assoc()): ?>
                    <option value="<?php echo $batch['batch_id']; ?>">
                        <?php echo $batch['batch_code']; ?>
                    </option>
                <?php endwhile; ?>
            </select><br><br>

            <label>Πρώτη Ύλη:</label><br>
            <select name="material_id" required>
                <option value="">-- Επιλέξτε πρώτη ύλη --</option>
                <?php while($material = $materials_result->fetch_assoc()): ?>
                    <option value="<?php echo $material['material_id']; ?>">
                        <?php echo $material['material_name']; ?>
                    </option>
                <?php endwhile; ?>
            </select><br><br>

            <label>Ποσότητα που χρησιμοποιήθηκε:</label><br>
            <input type="number" step="0.01" name="quantity_used" required><br><br>

            <button type="submit">Αποθήκευση Σύνδεσης</button>
        </form>

        <hr><br>

        <h2>Λίστα Συνδέσεων Παρτίδων - Πρώτων Υλών</h2>
        <table border="1" cellpadding="10" cellspacing="0" width="100%">
            <tr>
                <th>ID</th>
                <th>Κωδικός Παρτίδας</th>
                <th>Πρώτη Ύλη</th>
                <th>Ποσότητα</th>
            </tr>

            <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo $row['batch_code']; ?></td>
                    <td><?php echo $row['material_name']; ?></td>
                    <td><?php echo $row['quantity_used']; ?></td>
                </tr>
            <?php endwhile; ?>
        </table>
    </div>
</body>
</html>

form select {
    width: 100%;
    padding: 10px;
    margin-top: 5px;
    margin-bottom: 15px;
    box-sizing: border-box;
}