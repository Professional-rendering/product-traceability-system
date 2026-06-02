<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <title>Σύστημα Ιχνηλασιμότητας Προϊόντων</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Σύστημα Ιχνηλασιμότητας Προϊόντων</h1>
        <p>Καλωσορίσατε στην αρχική σελίδα της εφαρμογής.</p>

        <nav>
            <ul>
                <li><a href="products.php">Διαχείριση Προϊόντων</a></li>
                <li><a href="batches.php">Διαχείριση Παρτίδων</a></li>
		<li><a href="materials.php">Διαχείριση Πρώτων Υλών</a></li>
		<li><a href="batch_materials.php">Σύνδεση Παρτίδων - Πρώτων Υλών</a></li>
		<li><a href="quality_control.php">Ποιοτικός Έλεγχος</a></li>
		<li><a href="traceability.php">Ιχνηλασιμότητα Παρτίδας</a></li>
            </ul>
        </nav>
    </div>
</body>
</html>