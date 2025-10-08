<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . '/../vendor/autoload.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = $_POST['cs1Name'] ?? '';
    $email = $_POST['cs1Email'] ?? '';
    $phone = $_POST['cs1PhoneNum'] ?? '';
    $category = $_POST['danceCategory'] ?? '';
    $address = $_POST['cs1Address'] ?? ''; // NEW

    $mail = new PHPMailer(true);

    try {
        // SMTP Settings
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'eksahyoghumanwelfaretrust@gmail.com';
        $mail->Password = 'izcrcwihfkntzzzu';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        // Email Content
        $mail->setFrom('eksahyoghumanwelfaretrust@gmail.com', 'Dance Registration');
        $mail->addAddress('eksahyoghumanwelfaretrust@gmail.com', 'Admin');

        $mail->isHTML(true);
        $mail->Subject = 'New Dance Registration Form Submission';
        $mail->Body = "
            <h2>New Registration Details</h2>
            <p><strong>Name:</strong> {$name}</p>
            <p><strong>Email:</strong> {$email}</p>
            <p><strong>Phone:</strong> {$phone}</p>
            <p><strong>Dance Category:</strong> {$category}</p>
            <p><strong>Address:</strong> {$address}</p>
        ";

        $mail->send();
        echo "<script>alert('Thank you! Your form has been submitted successfully.'); window.location.href='index.html';</script>";
    } catch (Exception $e) {
        echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
    }
}
?>
