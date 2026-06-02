<?php
include 'db.php';

$batchData = null;
$materialsData = [];
$qcData = null;
$search_code = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $search_code = trim($_POST['batch_code']);

    $stmt = $conn->prepare("
        SELECT batches.batch_id,
               batches.batch_code,
               batches.production_date,
               batches.production_line,
               batches.operator_name,
               batches.quantity,
               batches.status,
               products.product_name,
               products.product_code,
               products.category
        FROM batches
        INNER JOIN products ON batches.product_id = products.product_id
        WHERE batches.batch_code = ?
    ");
    $stmt->bind_param("s", $search_code);
    $stmt->execute();
    $result = $stmt->get_result();
    $batchData = $result->fetch_assoc();
    $stmt->close();

    if ($batchData) {
        $batch_id = $batchData['batch_id'];

        $stmt = $conn->prepare("
            SELECT raw_materials.material_code,
                   raw_materials.material_name,
                   raw_materials.supplier,
                   batch_materials.quantity_used
            FROM batch_materials
            INNER JOIN raw_materials ON batch_materials.material_id = raw_materials.material_id
            WHERE batch_materials.batch_id = ?
        ");
        $stmt->bind_param("i", $batch_id);
        $stmt->execute();
        $materials_result = $stmt->get_result();
        while ($row = $materials_result->fetch_assoc()) {
            $materialsData[] = $row;
        }
        $stmt->close();

        $stmt = $conn->prepare("
            SELECT check_date, result, comments, inspector_name
            FROM quality_control
            WHERE batch_id = ?
        ");
        $stmt->bind_param("i", $batch_id);
        $stmt->execute();
        $qc_result = $stmt->get_result();
        $qcData = $qc_result->fetch_assoc();
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <title>Ιχνηλασιμότητα Παρτίδας</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Αναζήτηση Ιχνηλασιμότητας Παρτίδας</h1>
        <a href="index.php">← Επιστροφή στην αρχική</a>

        <h2>Αναζήτηση με Κωδικό Παρτίδας</h2>
        <form method="POST" action="">
            <label>Κωδικός Παρτίδας:</label><br>
            <input type="text" name="batch_code" value="<?php echo htmlspecialchars($search_code); ?>" required><br><br>
            <button type="submit">Αναζήτηση</button>
        </form>

        <hr><br>

        <?php if ($_SERVER["REQUEST_METHOD"] == "POST"): ?>
            <?php if ($batchData): ?>

                <h2>Στοιχεία Παρτίδας</h2>
                <table border="1" cellpadding="10" cellspacing="0" width="100%">
                    <tr><th>Κωδικός Παρτίδας</th><td><?php echo $batchData['batch_code']; ?></td></tr>
                    <tr><th>Ημερομηνία Παραγωγής</th><td><?php echo $batchData['production_date']; ?></td></tr>
                    <tr><th>Γραμμή Παραγωγής</th><td><?php echo $batchData['production_line']; ?></td></tr>
                    <tr><th>Χειριστής</th><td><?php echo $batchData['operator_name']; ?></td></tr>
                    <tr><th>Ποσότητα</th><td><?php echo $batchData['quantity']; ?></td></tr>
                    <tr><th>Κατάσταση</th><td><?php echo $batchData['status']; ?></td></tr>
                    <tr><th>Προϊόν</th><td><?php echo $batchData['product_name']; ?></td></tr>
                    <tr><th>Κωδικός Προϊόντος</th><td><?php echo $batchData['product_code']; ?></td></tr>
                    <tr><th>Κατηγορία</th><td><?php echo $batchData['category']; ?></td></tr>
                </table>

                <br>
                <h2>Πρώτες Ύλες</h2>
                <?php if (count($materialsData) > 0): ?>
                    <table border="1" cellpadding="10" cellspacing="0" width="100%">
                        <tr>
                            <th>Κωδικός Υλικού</th>
                            <th>Όνομα Υλικού</th>
                            <th>Προμηθευτής</th>
                            <th>Ποσότητα Χρήσης</th>
                        </tr>
                        <?php foreach ($materialsData as $material): ?>
                            <tr>
                                <td><?php echo $material['material_code']; ?></td>
                                <td><?php echo $material['material_name']; ?></td>
                                <td><?php echo $material['supplier']; ?></td>
                                <td><?php echo $material['quantity_used']; ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </table>
                <?php else: ?>
                    <p>Δεν έχουν καταχωριστεί πρώτες ύλες για αυτή την παρτίδα.</p>
                <?php endif; ?>

                <br>
                <h2>Ποιοτικός Έλεγχος</h2>
                <?php if ($qcData): ?>
                    <table border="1" cellpadding="10" cellspacing="0" width="100%">
                        <tr><th>Ημερομηνία Ελέγχου</th><td><?php echo $qcData['check_date']; ?></td></tr>
                        <tr><th>Αποτέλεσμα</th><td><?php echo $qcData['result']; ?></td></tr>
                        <tr><th>Σχόλια</th><td><?php echo $qcData['comments']; ?></td></tr>
                        <tr><th>Ελεγκτής</th><td><?php echo $qcData['inspector_name']; ?></td></tr>
                    </table>
                <?php else: ?>
                    <p>Δεν έχει καταχωριστεί ποιοτικός έλεγχος για αυτή την παρτίδα.</p>
                <?php endif; ?>

            <?php else: ?>
                <p style="color: red; font-weight: bold;">Δεν βρέθηκε παρτίδα με αυτόν τον κωδικό.</p>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</body>
</html>