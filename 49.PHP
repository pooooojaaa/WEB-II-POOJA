<!DOCTYPE html>
<html>
<body>

<form method="post" enctype="multipart/form-data">
    Select Image:
    <input type="file" name="image">
    <input type="submit" name="submit" value="Upload">
</form>

<?php
if (isset($_POST['submit'])) {

    $file = $_FILES['image'];
    $name = $file['name'];
    $size = $file['size'];

    $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));

    $allowed = ['png', 'jpg', 'jpeg'];

    if ($file['error'] != 0) {
        echo "Upload failed";
    }
    elseif (!in_array($ext, $allowed)) {
        echo "Only PNG, JPG and JPEG allowed";
    }
    elseif ($size > 500 * 1024) {
        echo "Maximum size is 500 KB";
    }
    elseif (getimagesize($file['tmp_name']) === false) {
        echo "Invalid image file";
    }
    else {
        $newName = uniqid() . "." . $ext;

        if (move_uploaded_file($file['tmp_name'], $newName)) {
            echo "Image uploaded successfully";
        }
    }
}
?>

</body>
</html>