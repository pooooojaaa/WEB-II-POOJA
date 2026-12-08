<?php
if (isset($_POST['submit'])) {

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $subject = trim($_POST['subject']);
    $message = trim($_POST['message']);

    if (empty($name) || empty($phone) ||
        empty($subject) || empty($message) ||
        !filter_var($email, FILTER_VALIDATE_EMAIL)) {

        echo "Please enter valid information.";

    } else {

        $to = "your@email.com";

        $body = "Name: $name\n";
        $body .= "Email: $email\n";
        $body .= "Phone: $phone\n";
        $body .= "Subject: $subject\n";
        $body .= "Message: $message";

        $headers = "From: $email";

        if (mail($to, $subject, $body, $headers)) {
            echo "Message sent successfully.";
        } else {
            echo "Message sending failed.";
        }
    }
}
?>

<form method="POST">
Name: <input type="text" name="name"><br>
Email: <input type="email" name="email"><br>
Phone: <input type="text" name="phone"><br>
Subject: <input type="text" name="subject"><br>
Message: <textarea name="message"></textarea><br>
<input type="submit" name="submit" value="Submit">
</form>