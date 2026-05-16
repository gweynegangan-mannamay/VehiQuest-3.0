<?php
// ============================================================
//  VehiQuest Mailer Configuration — Gmail SMTP
//
//  HOW TO SET UP:
//  1. Go to your Google Account → Security
//  2. Enable 2-Step Verification (required for App Passwords)
//  3. Go to Security → App Passwords
//  4. Select app: Mail, device: Other → type "VehiQuest" → Generate
//  5. Copy the 16-character password and paste it into MAIL_PASSWORD below
// ============================================================

define('MAIL_HOST',       'smtp.gmail.com');
define('MAIL_PORT',       587);
define('MAIL_USERNAME',   'gweynegangan@gmail.com');  // ← your Gmail address
define('MAIL_PASSWORD',   'onbm ruig ugtd jypf');   // ← 16-char Gmail App Password
define('MAIL_FROM_EMAIL', 'VehiQuest@gmail.com');  // ← same Gmail address
define('MAIL_FROM_NAME',  'VehiQuest System');
