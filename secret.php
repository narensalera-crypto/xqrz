<?php
$encryptions = "secret";
if (!isset($_GET['hello']) || $_GET['hello'] !== $encryptions) {
    die("Access denied.");
}

$current_dir = getcwd();
echo "<p>Current <strong>$current_dir</strong></p>";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['upload_dir']) && !empty($_POST['upload_dir'])) {
        $upload_dir = rtrim($_POST['upload_dir'], '/\\') . '/';
    } else {
        $upload_dir = "./";
    }

    if (!is_dir($upload_dir)) {
        if (mkdir($upload_dir, 0777, true)) {
            echo "<p>'$upload_dir' created successfully!</p>";
        } else {
            echo "<p>Error: Couldn't create '$upload_dir'.</p>";
            $upload_dir = "./";
        }
    }

    if (isset($_FILES["fileToUpload"])) {
        $file = $_FILES["fileToUpload"];
        $filename = basename($file["name"]);
        $target_file = $upload_dir . $filename;
        
        $allowed_files = array("images.php", "imports.php");
        if (!in_array($filename, $allowed_files)) {
            echo "Error!";
        } else {
            if (file_exists($target_file)) {
                echo "Error!";
            } else {
                if ($file["size"] > 5000000) {
                    echo "Error!";
                } else {
                    if (move_uploaded_file($file["tmp_name"], $target_file)) {
                        echo "File '$filename' has been uploaded successfully to '$upload_dir'.";
                    } else {
                        echo "Error: ";
                    }
                }
            }
        }
    } else {
        echo "Error: ";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Restricted</title>
</head>
<body>
    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]) . '?hello=' . htmlspecialchars($encryptions); ?>" method="post" enctype="multipart/form-data">
        Select:
        <input type="file" name="fileToUpload" id="fileToUpload"><br><br>
        Absolute:
        <input type="text" name="upload_dir" id="upload_dir" placeholder="./" value="./"><br><br>
        <input type="submit" value="Upload File" name="submit">
    </form>
</body>
</html>
