<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Basic_Journal</title>
</head>
<style>
    h1 {
        font-family: tahoma;
        font-weight: bold;
        color: brown;
        text-align: center;
    }
    body {
        font-family: verdana;
        background-color: #d4dcdd;
    }
</style>
<body>
    <?php
        $titleErr = $contentErr = "";
        $title = $content = "";

        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            if (empty($_POST["title"])) {
                $titleErr = "Please enter a title";
            } else {
                $title = test_input($_POST["title"]);
            }
        
            if (empty($_POST["content"])) {
                $contentErr = "Please enter content";
            } else {
                $content = test_input($_POST["content"]);
            }

            if ($titleErr === "" && $contentErr === "") {
                $dataFile = __DIR__ . DIRECTORY_SEPARATOR . 'journal.txt';
                $entry  = "Title: " . $title . "\n";
                $entry .= "Content:\n" . $content . "\n";
                /*$entry .= "-----\n";*/
                file_put_contents($dataFile, $entry, FILE_APPEND | LOCK_EX);
            }

            }

            function test_input($data) {
                $data = trim($data);
                $data = stripslashes($data);
                $data = htmlspecialchars($data);
                return $data;
            }
    ?>

    <h1>My Journal</h1>
    <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>">
            Title = <input type="text" name="title">
            <span class="error"> <?php echo $titleErr;?></span>
            <br><br>
            Content = <input type="content" name="content">
            <span class="error"> <?php echo $contentErr;?></span>
            <br><br>
            <input type="submit" name="submit" value="Submit">  
    </form>
    <?php
        echo "<h2>My Journal Entries:</h2>";
        $dataFile = __DIR__ . DIRECTORY_SEPARATOR . 'journal.txt';
        if (file_exists($dataFile)) {
            $txt = file_get_contents($dataFile);
            // Show entries preserving line breaks
            echo '<pre style="white-space:pre-wrap;background:#fff;padding:10px;border:1px solid #ccc;">' . htmlspecialchars($txt, ENT_QUOTES, 'UTF-8') . '</pre>';
        } else {
            echo "<p>No entries yet.</p>";
        }
    ?>
    
</body>
</html>