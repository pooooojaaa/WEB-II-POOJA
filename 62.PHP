<?php
if (isset($_POST['send'])) {

    $to = $_POST['email'];
    $subject = $_POST['subject'];
    $message = $_POST['message'];

    if (filter_var($to, FILTER_VALIDATE_EMAIL)
        && !empty($subject) && !empty($message)) {

        if (mail($to, $subject, $message)) {
            echo "Email sent successfully.";
        } else {
            echo "Email sending failed.";
        }

    } else {
        echo "Invalid input.";
    }
}
?>

<form method="POST">
Email: <input type="email" name="email"><br>
Subject: <input type="text" name="subject"><br>
Message: <textarea name="message"></textarea><br>
<input type="submit" name="send" value="Send">
</form>