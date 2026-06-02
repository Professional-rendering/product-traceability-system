<?php
include 'db.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $batch_id = $_POST['batch_id'];
    $check_date = $_POST['check_date'];
    $result_value = $_POST['result'];
    $comments = $_POST['comments'];
    $inspector_name = $_POST['inspector_name'];

    $stmt = $conn->prepare("INSERT INTO quality_control (batch_id, check_date, result, comments, inspector_name) VALUES (?, ?, ?, ?, ?)");
    if ($stmt) {
        $stmt->bind_param("issss", $batch_id, $check_date, $result_value, $comments, $inspector_name);
        if ($stmt->execute()) {
            header("Location: quality_control.php");
            exit();
        } else {
            $message = "Σφάλμα: πιθανόν η παρτίδα έχει ήδη καταχωρισμένο ποιοτικό έλεγχο.";
        }
        $stmt->close();
    } else {
        $message = "Σφάλμα προετοιμασίας ερωτήματος.";
    }
}

$batches_sql = "SELECT batch_id, batch_code FROM batches ORDER BY batch_id DESC";
$batches_result = $conn->query($batches_sql);

$sql = "SELECT quality_control.qc_id,
               batches.batch_code,
               quality_control.check_date,
               quality_control.result,
               quality_control.comments,
               quality_control.inspector_name
        FROM quality_control
        INNER JOIN batches ON quality_control.batch_id = batches.batch_id
        ORDER BY quality_control.qc_id DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <title>Ποιοτικός Έλεγχος</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Ποιοτικός Έλεγχος</h1>
        <a href="index.php">← Επιστροφή στην αρχική</a>

        <?php if (!empty($message)): ?>
            <p style="color: red; font-weight: bold;"><?php echo $message; ?></p>
        <?php endif; ?>

        <h2>Καταχώριση Ποιοτικού Ελέγχου</h2>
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

            <label>Ημερομηνία Ελέγχου:</label><br>
            <input type="date" name="check_date" required><br><br>

            <label>Αποτέλεσμα:</label><br>
            <select name="result" required>
                <option value="">-- Επιλέξτε αποτέλεσμα --</option>
                <option value="Επιτυχία">Επιτυχία</option>
                <option value="Αποτυχία">Αποτυχία</option>
                <option value="Εκκρεμεί">Εκκρεμεί</option>
            </select><br><br>

            <label>Σχόλια:</label><br>
            <textarea name="comments" rows="4"></textarea><br><br>

            <label>Ελεγκτής:</label><br>
            <input type="text" name="inspector_name" required><br><br>

            <button type="submit">Αποθήκευση Ελέγχου</button>
        </form>

        <hr><br>

        <h2>Λίστα Ποιοτικών Ελέγχων</h2>
        <table border="1" cellpadding="10" cellspacing="0" width="100%">
            <tr>
                <th>ID</th>
                <th>Κωδικός Παρτίδας</th>
                <th>Ημερομηνία Ελέγχου</th>
                <th>Αποτέλεσμα</th>
                <th>Σχόλια</th>
                <th>Ελεγκτής</th>
            </tr>

            <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['qc_id']; ?></td>
                    <td><?php echo $row['batch_code']; ?></td>
                    <td><?php echo $row['check_date']; ?></td>
                    <td><?php echo $row['result']; ?></td>
                    <td><?php echo $row['comments']; ?></td>
                    <td><?php echo $row['inspector_name']; ?></td>
                </tr>
            <?php endwhile; ?>
        </table>
    </div>
</body>
</html>