<?php
if($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $message = htmlspecialchars($_POST['message']);

    // Where you want to receive the email
    $to = "youremail@example.com";   // <-- CHANGE THIS

    $subject = "New Contact Form Message from $name";

    $body = "
        Name: $name
        Email: $email
        Message:
        $message
    ";

    $headers = "From: $email\r\n";
    $headers .= "Reply-To: $email\r\n";

    if(mail($to, $subject, $body, $headers)) {
        echo "Message sent successfully!";
    } else {
        echo "Message failed to send.";
    }

}
?>
