<?php
use Base\Form\resetPasswordForm;
use Base\model\PasswordResetTokens;

$token = $MyRequest->getUrlParam('token', '');
if (!preg_match('/^[a-f0-9]{64}$/i', $token)) {
    $path = trim((string) parse_url($MyRequest->getURI(), PHP_URL_PATH), '/');
    $parts = explode('/', $path);
    if (count($parts) >= 2 && $parts[count($parts) - 2] === 'reset-password') {
        $token = end($parts);
    }
}
$resetTokens = new PasswordResetTokens();
$tokenHash = (preg_match('/^[a-f0-9]{64}$/i', $token) ? hash('sha256', $token) : '');
$validToken = false;
$tokenExpired = false;

if ($tokenHash !== '' && $resetTokens->findByHash($tokenHash) == REGISTRO_SUCCESS) {
    $tokenData = $resetTokens->getRows();
    $createdAt = strtotime($tokenData['createdAt']);
    $validToken = base_passwordResetTokenIsValid($tokenData['createdAt']);
    $tokenExpired = $createdAt !== false && $createdAt < time() - (base_passwordResetExpirationMinutes() * 60);
}

$resetPasswordForm = ($validToken ? new resetPasswordForm('resetPassword', $token) : null);
?>
