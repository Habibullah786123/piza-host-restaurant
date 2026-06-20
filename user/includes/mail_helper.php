<?php
require_once __DIR__ . '/config.php';

// Send email using PHPMailer or fallback to mail()
function sendEmail($to, $subject, $message, $isHtml = false) {
    try {
        // Try to use PHPMailer if available
        if (class_exists('PHPMailer\PHPMailer\PHPMailer')) {
            return sendEmailWithPhpMailer($to, $subject, $message, $isHtml);
        }
    } catch (Exception $e) {
        logError("PHPMailer error: " . $e->getMessage());
    }

    // Fallback to native mail()
    return sendEmailWithNativeMail($to, $subject, $message, $isHtml);
}

// Send email using PHPMailer
function sendEmailWithPhpMailer($to, $subject, $message, $isHtml = false) {
    $mail = new PHPMailer\PHPMailer\PHPMailer(true);

    try {
        // Server settings
        $mail->isSMTP();
        $mail->Host       = SMTP_HOST;
        $mail->SMTPAuth   = true;
        $mail->Username   = SMTP_USERNAME;
        $mail->Password   = SMTP_PASSWORD;
        $mail->SMTPSecure = PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = SMTP_PORT;

        // Recipients
        $mail->setFrom(FROM_EMAIL, FROM_NAME);
        $mail->addAddress($to);

        // Content
        $mail->isHTML($isHtml);
        $mail->Subject = $subject;
        $mail->Body    = $message;
        $mail->AltBody = strip_tags($message);

        $mail->send();
        return true;
    } catch (Exception $e) {
        logError("Email sending error: " . $mail->ErrorInfo);
        return false;
    }
}

// Send email using native mail() function
function sendEmailWithNativeMail($to, $subject, $message, $isHtml = false) {
    $headers = "From: " . FROM_NAME . " <" . FROM_EMAIL . ">
";
    $headers .= "Reply-To: " . FROM_EMAIL . "
";

    if ($isHtml) {
        $headers .= "MIME-Version: 1.0
";
        $headers .= "Content-Type: text/html; charset=UTF-8
";
    } else {
        $headers .= "Content-Type: text/plain; charset=UTF-8
";
    }

    // Add X-Mailer header
    $headers .= "X-Mailer: PHP/" . phpversion();

    // Use wordwrap to break long lines
    $message = wordwrap($message, 70);

    $result = mail($to, $subject, $message, $headers);

    if (!$result) {
        logError("Email sending failed for: " . $to);
    }

    return $result;
}

// Send registration confirmation email
function sendRegistrationEmail($email, $name) {
    $subject = "Welcome to WeFeast - Your Registration is Complete!";

    $htmlMessage = '
    <html>
    <head>
        <title>Welcome to WeFeast</title>
    </head>
    <body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333;">
        <div style="max-width: 600px; margin: 0 auto; padding: 20px;">
            <h1 style="color: #d44732;">Welcome to WeFeast!</h1>
            <p>Dear ' . escape($name) . ',</p>
            <p>Thank you for registering with WeFeast! We are excited to have you as part of our community.</p>
            <p>With your account, you can:</p>
            <ul>
                <li>Place orders online</li>
                <li>Make reservations</li>
                <li>Save your favorite dishes</li>
                <li>Track your order history</li>
                <li>Receive special offers</li>
            </ul>
            <p>Start exploring our delicious menu today!</p>
            <p>Best regards,<br>The WeFeast Team</p>
            <hr style="border: none; border-top: 1px solid #eee; margin: 20px 0;">
            <p style="font-size: 12px; color: #777;">This is an automated message. Please do not reply directly to this email.</p>
        </div>
    </body>
    </html>';

    $textMessage = "Dear " . escape($name) . ",

Thank you for registering with WeFeast! We are excited to have you as part of our community.

With your account, you can:
- Place orders online
- Make reservations
- Save your favorite dishes
- Track your order history
- Receive special offers

Start exploring our delicious menu today!

Best regards,
The WeFeast Team

This is an automated message. Please do not reply directly to this email.";

    return sendEmail($email, $subject, $htmlMessage, true);
}

// Send order confirmation email
function sendOrderConfirmationEmail($email, $name, $orderId, $items, $total) {
    $subject = "WeFeast Order Confirmation - Order #" . $orderId;

    // Build items list for email
    $itemsList = "";
    foreach ($items as $item) {
        $itemsList .= "- " . escape($item['title']) . " (x" . $item['quantity'] . "): $" . number_format($item['price'] * $item['quantity'], 2) . "
";
    }

    $htmlMessage = '
    <html>
    <head>
        <title>Order Confirmation - WeFeast</title>
    </head>
    <body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333;">
        <div style="max-width: 600px; margin: 0 auto; padding: 20px;">
            <h1 style="color: #d44732;">Order Confirmation</h1>
            <p>Dear ' . escape($name) . ',</p>
            <p>Thank you for your order! We have received your order and are preparing it for you.</p>
            <h2>Order Details</h2>
            <p><strong>Order Number:</strong> #' . $orderId . '</p>
            <p><strong>Order Date:</strong> ' . date('F j, Y, g:i a') . '</p>
            <h3>Items Ordered:</h3>
            <ul style="list-style-type: none; padding-left: 0;">
                ' . implode("
", array_map(function($item) {
                    return '<li style="margin-bottom: 10px;">' . escape($item['title']) . ' (x' . $item['quantity'] . ') - $' . number_format($item['price'] * $item['quantity'], 2) . '</li>';
                }, $items)) . '
            </ul>
            <h3>Total Amount: $' . number_format($total, 2) . '</h3>
            <p>We will notify you once your order is ready for pickup or on its way for delivery.</p>
            <p>Thank you for choosing WeFeast!</p>
            <p>Best regards,<br>The WeFeast Team</p>
            <hr style="border: none; border-top: 1px solid #eee; margin: 20px 0;">
            <p style="font-size: 12px; color: #777;">This is an automated message. Please do not reply directly to this email.</p>
        </div>
    </body>
    </html>';

    $textMessage = "Dear " . escape($name) . ",

Thank you for your order! We have received your order and are preparing it for you.

Order Details:
Order Number: #" . $orderId . "
Order Date: " . date('F j, Y, g:i a') . "

Items Ordered:
" . $itemsList . "
Total Amount: $" . number_format($total, 2) . "

We will notify you once your order is ready for pickup or on its way for delivery.

Thank you for choosing WeFeast!

Best regards,
The WeFeast Team

This is an automated message. Please do not reply directly to this email.";

    return sendEmail($email, $subject, $htmlMessage, true);
}

// Send reservation confirmation email
function sendReservationConfirmationEmail($email, $name, $reservationId, $date, $time, $partySize) {
    $subject = "WeFeast Reservation Confirmation - Reservation #" . $reservationId;

    $htmlMessage = '
    <html>
    <head>
        <title>Reservation Confirmation - WeFeast</title>
    </head>
    <body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333;">
        <div style="max-width: 600px; margin: 0 auto; padding: 20px;">
            <h1 style="color: #d44732;">Reservation Confirmation</h1>
            <p>Dear ' . escape($name) . ',</p>
            <p>Your reservation has been confirmed! We look forward to serving you.</p>
            <h2>Reservation Details</h2>
            <p><strong>Reservation Number:</strong> #' . $reservationId . '</p>
            <p><strong>Date:</strong> ' . date('F j, Y', strtotime($date)) . '</p>
            <p><strong>Time:</strong> ' . date('g:i a', strtotime($time)) . '</p>
            <p><strong>Party Size:</strong> ' . $partySize . ' people</p>
            <p>Please arrive at your scheduled time. If you need to make any changes to your reservation, please contact us at least 2 hours in advance.</p>
            <p>We can't wait to serve you!</p>
            <p>Best regards,<br>The WeFeast Team</p>
            <hr style="border: none; border-top: 1px solid #eee; margin: 20px 0;">
            <p style="font-size: 12px; color: #777;">This is an automated message. Please do not reply directly to this email.</p>
        </div>
    </body>
    </html>';

    $textMessage = "Dear " . escape($name) . ",

Your reservation has been confirmed! We look forward to serving you.

Reservation Details:
Reservation Number: #" . $reservationId . "
Date: " . date('F j, Y', strtotime($date)) . "
Time: " . date('g:i a', strtotime($time)) . "
Party Size: " . $partySize . " people

Please arrive at your scheduled time. If you need to make any changes to your reservation, please contact us at least 2 hours in advance.

We can't wait to serve you!

Best regards,
The WeFeast Team

This is an automated message. Please do not reply directly to this email.";

    return sendEmail($email, $subject, $htmlMessage, true);
}

// Send password reset email
function sendPasswordResetEmail($email, $name, $resetToken) {
    $resetLink = BASE_URL_USER . 'reset_password.php?token=' . $resetToken;

    $subject = "WeFeast - Password Reset Request";

    $htmlMessage = '
    <html>
    <head>
        <title>Password Reset Request - WeFeast</title>
    </head>
    <body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333;">
        <div style="max-width: 600px; margin: 0 auto; padding: 20px;">
            <h1 style="color: #d44732;">Password Reset Request</h1>
            <p>Dear ' . escape($name) . ',</p>
            <p>We received a request to reset your password. If you made this request, please click the link below to reset your password.</p>
            <p><a href="' . $resetLink . '" style="background-color: #d44732; color: white; padding: 10px 15px; text-decoration: none; border-radius: 4px; display: inline-block;">Reset My Password</a></p>
            <p>This link will expire in 1 hour for security reasons.</p>
            <p>If you did not request a password reset, please ignore this email. Your password will remain unchanged.</p>
            <p>Thank you,<br>The WeFeast Team</p>
            <hr style="border: none; border-top: 1px solid #eee; margin: 20px 0;">
            <p style="font-size: 12px; color: #777;">This is an automated message. Please do not reply directly to this email.</p>
        </div>
    </body>
    </html>';

    $textMessage = "Dear " . escape($name) . ",

We received a request to reset your password. If you made this request, please visit the following link to reset your password:

" . $resetLink . "

This link will expire in 1 hour for security reasons.

If you did not request a password reset, please ignore this email. Your password will remain unchanged.

Thank you,
The WeFeast Team

This is an automated message. Please do not reply directly to this email.";

    return sendEmail($email, $subject, $htmlMessage, true);
}
?>