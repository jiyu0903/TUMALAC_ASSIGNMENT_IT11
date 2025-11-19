<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>My ToDo List</title>
    <style>
        body { font-family: Tahoma, Arial; padding:12px; }
        h1 { color: #333; }
    </style>
</head>
<body>

<?php
$task = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['task']) && trim($_POST['task']) != '') {
        $task = trim($_POST['task']);
        $file = __DIR__ . DIRECTORY_SEPARATOR . 'todo.txt';
        $fp = fopen($file, 'a');
        if ($fp) {
            fwrite($fp, $task . "\n");
            fclose($fp);
        }

        $task = '';
    }
}
?>

<h1>My ToDo Checklist</h1>

<form method="post">
    <input name="task" value="<?php echo htmlspecialchars($task); ?>" placeholder="Write a task...">
    <input type="submit" value="Add">
</form>

<h2>Tasks</h2>
<?php
$file = __DIR__ . DIRECTORY_SEPARATOR . 'todo.txt';
if (file_exists($file)) {
    $lines = file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    if (count($lines) > 0) {
        echo '<ul>';
        foreach ($lines as $l) {
            echo '<li><input type="checkbox"> ' . htmlspecialchars($l) . '</li>';
        }
        echo '</ul>';
    } else {
        echo '<p>No tasks yet.</p>';
    }
} else {
    echo '<p>No tasks yet.</p>';
}
?>

</body>
</html>
