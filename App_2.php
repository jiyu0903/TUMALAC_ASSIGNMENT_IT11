<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Expense Tracker</title>
    <style>
        body { font-family: Tahoma, Arial; padding: 12px; }
        h1 { color: #333; }
        input { padding:6px; }
        table { border-collapse: collapse; margin-top:12px; }
        th, td { border:1px solid #ccc; padding:6px 8px; }
    </style>
</head>
<body>

<?php
$amountErr = "";
$descErr = "";
$amount = "";
$description = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // simple validation
    if (!isset($_POST['amount']) || $_POST['amount'] === '') {
        $amountErr = 'Enter amount';
    } elseif (!is_numeric($_POST['amount'])) {
        $amountErr = 'Amount must be a number';
    } else {
        $amount = $_POST['amount'];
    }

    if (empty($_POST['description'])) {
        $descErr = 'Enter description';
    } else {
        $description = trim($_POST['description']);
    }

    if ($amountErr == '' && $descErr == '') {
        $file = __DIR__ . DIRECTORY_SEPARATOR . 'expenses.csv';
        $line = date('Y-m-d H:i:s') . ',' . $amount . ',' . str_replace(",", " ", $description) . "\n";
        $fp = fopen($file, 'a');
        if ($fp) {
            fwrite($fp, $line);
            fclose($fp);
        }
        $amount = '';
        $description = '';
    }
}
?>

<h1>Expense Tracker</h1>

<form method="post">
    Amount:<br>
    <input name="amount" value="<?php echo htmlspecialchars($amount); ?>"><br>
    <span style="color:red"><?php echo $amountErr; ?></span>
    <br><br>
    Description:<br>
    <input name="description" value="<?php echo htmlspecialchars($description); ?>"><br>
    <span style="color:red"><?php echo $descErr; ?></span>
    <br><br>
    <input type="submit" value="Add">
</form>

<?php
$file = __DIR__ . DIRECTORY_SEPARATOR . 'expenses.csv';
if (file_exists($file)) {
    $lines = file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    if (count($lines) > 0) {
        echo '<table>'; 
        echo '<tr><th>Date</th><th>Amount</th><th>Description</th></tr>';
        $total = 0;
        foreach ($lines as $l) {
            $parts = explode(',', $l, 3);
            $d = isset($parts[0]) ? htmlspecialchars($parts[0]) : '';
            $a = isset($parts[1]) ? (float)$parts[1] : 0;
            $t = isset($parts[2]) ? htmlspecialchars($parts[2]) : '';
            $total += $a;
            echo '<tr><td>'.$d.'</td><td>'.number_format($a,2).'</td><td>'.$t.'</td></tr>';
        }
        echo '<tr><td><strong>Total</strong></td><td><strong>'.number_format($total,2).'</strong></td><td></td></tr>';
        echo '</table>';
    }
} else {
    echo '<p>No expenses yet.</p>';
}
?>

</body>
</html>