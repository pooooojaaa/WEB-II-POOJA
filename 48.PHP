<!DOCTYPE html>
<html>
<body>

<form method="post" enctype="multipart/form-data">
    Select CV:
    <input type="file" name="cv">
    <input type="submit" name="submit" value="Upload">
</form>

<?php
if (isset($_POST['submit'])) {

    $file = $_FILES['cv'];
    $name = $file['name'];
    $size = $file['size'];

    $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));

    $allowed = ['pdf', 'doc', 'docx'];

    if ($file['error'] != 0) {
        echo "File upload failed";
    }
    elseif (!in_array($ext, $allowed)) {
        echo "Only PDF, DOC and DOCX allowed";
    }
    elseif ($size > 1024 * 1024) {
        echo "Maximum file size is 1 MB";
    }
    else {
        $newName = uniqid() . "." . $ext;

        if (move_uploaded_file($file['tmp_name'], $newName)) {
            echo "CV uploaded successfully";
        }
    }
}
?>

</body>
</html>