<?php

require_once('PHPMailer/PHPMailerAutoload.php');

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // 1. Collect and sanitize incoming HTML form input data
    $fullname = isset($_POST['fullname']) ? htmlspecialchars(trim($_POST['fullname'])) : '';
    $email    = isset($_POST['email']) ? htmlspecialchars(trim($_POST['email'])) : '';
    $phone    = isset($_POST['phone']) ? htmlspecialchars(trim($_POST['phone'])) : 'Not Provided';
    $subject  = isset($_POST['subject']) ? htmlspecialchars(trim($_POST['subject'])) : '';
    $message  = isset($_POST['message']) ? htmlspecialchars(trim($_POST['message'])) : '';

    // 2. Validate required core fields
    if (!$fullname || !$email || !$subject || !$message) {
        echo "<script>alert('Please fill in all required fields.'); window.history.back();</script>";
        exit;
    }

    // 3. Prepare Premium HTML Content for Admin Log Notification
    $adminSubject = "MarketEdge System Log: $subject [$fullname]";
    $adminBody = '
        <div style="max-width:600px; margin:0 auto; background:#ffffff; border-radius:16px; border:1px solid #e2e8f0; overflow:hidden; font-family:-apple-system,BlinkMacSystemFont,sans-serif; color:#1e293b;">
            <div style="background-color:#020617; padding:32px; text-align:center; border-bottom:2px solid #2563eb;">
                <h1 style="color:#ffffff; margin:0; font-size:18px; font-weight:800; letter-spacing:1px; text-transform:uppercase;">MarketEdge™ Notification Log</h1>
            </div>
            <div style="padding:32px; font-size:14px; line-height:1.6;">
                <p style="margin-bottom:20px; padding-bottom:10px; border-bottom:1px solid #f1f5f9;"><strong>Sender Name:</strong> ' . $fullname . '</p>
                <p style="margin-bottom:20px; padding-bottom:10px; border-bottom:1px solid #f1f5f9;"><strong>Email Address:</strong> <a href="mailto:' . $email . '" style="color:#2563eb; text-decoration:none;">' . $email . '</a></p>
                <p style="margin-bottom:20px; padding-bottom:10px; border-bottom:1px solid #f1f5f9;"><strong>Phone Number:</strong> ' . $phone . '</p>
                <p style="margin-bottom:20px; padding-bottom:10px; border-bottom:1px solid #f1f5f9; color:#2563eb;"><strong>Subject Directive:</strong> ' . $subject . '</p>
                <div style="background-color:#f8fafc; border:1px solid #e2e8f0; padding:20px; border-radius:12px; margin-top:15px; white-space:pre-wrap;">' . nl2br($message) . '</div>
            </div>
            <div style="background-color:#f8fafc; padding:20px; text-align:center; font-size:11px; color:#94a3b8; border-top:1px solid #e2e8f0;">
                This Email was systematically generated from the MarketEdge™.
            </div>
        </div>
    ';

    // 4. Prepare Confirmation HTML Content for the User Lead
    $applicantSubject = "We Have Received Your Inquiry!";
    $applicantBody = '
        <div style="max-width:600px; margin:0 auto; background:#ffffff; border-radius:16px; border:1px solid #e2e8f0; overflow:hidden; font-family:-apple-system,BlinkMacSystemFont,sans-serif; color:#1e293b;">
            <div style="background-color:#020617; padding:32px; text-align:center; border-bottom:2px solid #10b981;">
                <h1 style="color:#ffffff; margin:0; font-size:18px; font-weight:800; letter-spacing:1px; text-transform:uppercase;">MarketEdge™</h1>
            </div>
            <div style="padding:32px; font-size:14px; line-height:1.6;">
                <h3 style="color:#0f172a; font-size:16px; font-weight:700; margin-top:0;">Hello ' . $fullname . ',</h3>
                <p style="color:#475569;">Thank you for contacting us. Your data log payload has been synced with our operations team. We will review your context parameters and respond shortly.</p>
                <div style="background-color:#f8fafc; border:1px solid #e2e8f0; padding:20px; border-radius:12px; margin-top:20px;">
                    <p style="margin:0 0 8px 0; font-size:12px; text-transform:uppercase; color:#94a3b8; font-weight:700; letter-spacing:0.5px;">Your Submitted Inquiry Detail:</p>
                    <p style="margin:0 0 4px 0;"><strong>Directive:</strong> ' . $subject . '</p>
                    <p style="margin:0; color:#64748b; font-size:13px;">' . nl2br($message) . '</p>
                </div>
                <p style="margin-top:24px; color:#475569;">Best regards,<br><strong style="color:#020617;">MarketEdge Operations Team</strong></p>
            </div>
            <div style="background-color:#020617; padding:15px; text-align:center; font-size:11px; color:#64748b;">
                © 2026 MarketEdge™. All rights reserved. Precision Control Architecture.
            </div>
        </div>
    ';

    // 5. Initialize PHPMailer SMTP Configuration Matrix
    $mail = new PHPMailer();
    $mail->isSMTP();
    $mail->Host = 'mail.techbyfrancis.com';
    $mail->SMTPAuth = true;
    $mail->Port = 465;
    $mail->SMTPSecure = 'ssl';
    $mail->Username = 'portfolio@techbyfrancis.com';
    $mail->Password = 'TECHbyfrancis101$$';
    $mail->From = 'portfolio@techbyfrancis.com';
    $mail->FromName = 'MarketEdge Engine';

    // 6. Execution Block: Send to Admin Log Endpoint
    $mail->addAddress('francisnwankwo1972@gmail.com');
    $mail->isHTML(true);
    $mail->Subject = $adminSubject;
    $mail->Body = $adminBody;
    $adminSent = $mail->send();

    // 7. Execution Block: Clear and Send to Form Submitter
    $mail->clearAddresses();
    $mail->addAddress($email);
    $mail->Subject = $applicantSubject;
    $mail->Body = $applicantBody;
    $applicantSent = $mail->send();

    // 8. Global Routing Alert Notification Loop Response
    if ($adminSent && $applicantSent) {
        echo "<script>alert('Message transmitted successfully. Confirmation log has been dispatched to your email.'); window.location='home';</script>";
    } else {
        echo "<script>alert('System processing error. Failed to dispatch mail parameters. Please try again.'); window.history.back();</script>";
    }
}
