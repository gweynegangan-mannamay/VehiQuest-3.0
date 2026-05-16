<?php
// ============================================================
//  VehiQuest Mailer Helper
//  Sends Gmail notifications via PHPMailer when a trip ticket
//  is saved and ready for the user.
// ============================================================

require_once __DIR__ . '/mailer_config.php';
require_once __DIR__ . '/libs/PHPMailer/PHPMailer.php';
require_once __DIR__ . '/libs/PHPMailer/SMTP.php';
require_once __DIR__ . '/libs/PHPMailer/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

/**
 * Send a "ticket ready" email to the user via Gmail SMTP.
 *
 * @param string $toEmail       Recipient email address
 * @param string $toName        Recipient display name
 * @param string $destination   Trip destination
 * @param string $departureDate Formatted departure date string
 * @param string $driverName    Assigned driver name
 * @param string $vehicleName   Assigned vehicle name
 * @param string $plateNumber   Vehicle plate number
 * @return bool  true on success, false on failure (logged silently)
 */
function sendTicketReadyEmail(
    string $toEmail,
    string $toName,
    string $destination,
    string $departureDate,
    string $driverName,
    string $vehicleName,
    string $plateNumber
): bool {
    $mail = new PHPMailer(true);

    try {
        // Server settings
        $mail->isSMTP();
        $mail->Host       = MAIL_HOST;
        $mail->SMTPAuth   = true;
        $mail->Username   = MAIL_USERNAME;
        $mail->Password   = MAIL_PASSWORD;
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = MAIL_PORT;

        // Recipients
        $mail->setFrom(MAIL_FROM_EMAIL, MAIL_FROM_NAME);
        $mail->addAddress($toEmail, $toName);

        // Content
        $mail->isHTML(true);
        $mail->Subject = "Your Trip Ticket is Ready – {$destination}";
        $mail->Body    = buildTicketEmailBody(
            $toName, $destination, $departureDate, $driverName, $vehicleName, $plateNumber
        );
        $mail->AltBody = buildTicketEmailText(
            $toName, $destination, $departureDate, $driverName, $vehicleName, $plateNumber
        );

        $mail->send();
        return true;

    } catch (Exception $e) {
        // Log silently — do not interrupt the ticket save workflow
        error_log("[VehiQuest] Email send failed to {$toEmail}: " . $mail->ErrorInfo);
        return false;
    }
}

// ── Private helpers ──────────────────────────────────────────

function buildTicketEmailBody(
    string $name,
    string $destination,
    string $departureDate,
    string $driverName,
    string $vehicleName,
    string $plateNumber
): string {
    return "
    <div style='font-family:Segoe UI,Arial,sans-serif;max-width:600px;margin:auto;border:1px solid #e0e0e0;border-radius:8px;overflow:hidden'>
      <div style='background:#1a3c6e;padding:24px 32px'>
        <h2 style='color:#fff;margin:0'>VehiQuest Trip Management</h2>
      </div>
      <div style='padding:32px'>
        <p style='font-size:16px'>Hi <strong>" . htmlspecialchars($name) . "</strong>,</p>
        <p style='font-size:15px'>Great news! Your trip ticket is ready. Here are the details:</p>
        <table style='width:100%;border-collapse:collapse;margin:16px 0'>
          <tr style='background:#f5f7fa'>
            <td style='padding:10px 14px;font-weight:bold;width:40%'>Destination</td>
            <td style='padding:10px 14px'>" . htmlspecialchars($destination) . "</td>
          </tr>
          <tr>
            <td style='padding:10px 14px;font-weight:bold'>Departure Date</td>
            <td style='padding:10px 14px'>" . htmlspecialchars($departureDate) . "</td>
          </tr>
          <tr style='background:#f5f7fa'>
            <td style='padding:10px 14px;font-weight:bold'>Driver</td>
            <td style='padding:10px 14px'>" . htmlspecialchars($driverName) . "</td>
          </tr>
          <tr>
            <td style='padding:10px 14px;font-weight:bold'>Vehicle</td>
            <td style='padding:10px 14px'>" . htmlspecialchars($vehicleName) . "</td>
          </tr>
          <tr style='background:#f5f7fa'>
            <td style='padding:10px 14px;font-weight:bold'>Plate Number</td>
            <td style='padding:10px 14px'>" . htmlspecialchars($plateNumber) . "</td>
          </tr>
        </table>
        <p style='font-size:14px;color:#555'>Please log in to the VehiQuest system to view and print your full trip ticket.</p>
        <p style='font-size:13px;color:#999;margin-top:32px'>This is an automated message from the VehiQuest Trip Management System. Please do not reply to this email.</p>
      </div>
    </div>";
}

function buildTicketEmailText(
    string $name,
    string $destination,
    string $departureDate,
    string $driverName,
    string $vehicleName,
    string $plateNumber
): string {
    return "Hi {$name},\n\n"
         . "Your trip ticket is ready.\n\n"
         . "Destination  : {$destination}\n"
         . "Departure    : {$departureDate}\n"
         . "Driver       : {$driverName}\n"
         . "Vehicle      : {$vehicleName}\n"
         . "Plate Number : {$plateNumber}\n\n"
         . "Please log in to the VehiQuest system to view and print your full trip ticket.\n\n"
         . "— VehiQuest Trip Management System";
}
