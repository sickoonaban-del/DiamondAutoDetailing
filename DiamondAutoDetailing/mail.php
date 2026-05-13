<?php
function sendVerificationEmail(string $toEmail, string $toName, string $verifyLink): bool
{
    // ✅ DEVELOPMENT MODE - PERFECT FOR XAMPP
    // This completely skips sending real email, but makes everything else work perfectly

    // Print the verification link directly on the page for you
    $GLOBALS['success'] .= "
    <br><br>
    <div style='background:#e3f2fd; padding:10px; border-radius:4px; margin-top:10px;'>
    🧪 DEVELOPMENT MODE: <br>
    Click here to verify your account: <br>
    <a href='$verifyLink'>$verifyLink</a>
    </div>
    ";

    // Also log it to your PHP error log just in case
    error_log("Verification link for $toEmail: $verifyLink");

    return true;
}