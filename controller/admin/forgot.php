<?php
use Franky\Core\validaciones;
use Base\model\PasswordResetTokens;

$MyLogin = new \Franky\Core\LOGIN('users', 'email', '1', ['status' => '1']);
$email = $MyRequest->getRequest('email');
$location = $MyRequest->url(FORGOT_ADMIN);
$validation = new validaciones();

if (!$validation->validRules(['E-mail' => ['valor' => $email, 'email', 'required']])) {
    $MyFlashMessage->setMsg('error', $validation->getMsg());
} else {
    $result = $MyLogin->setLogin($email, 1);
    if ($result != LOGIN_BADLOGIN && $result != LOGIN_DBFAILURE) {
        $rawToken = bin2hex(random_bytes(32));
        $resetTokens = new PasswordResetTokens();
        if ($resetTokens->createForUser($MyLogin->getInputs('id'), hash('sha256', $rawToken), true) == REGISTRO_SUCCESS) {
            $mailSent = false;
            $templateModel = new \Base\model\TemplateemailModel();
            $templateEntity = new \Base\entity\TemplateemailEntity();
            $templateEntity->id(getCoreConfig('base/user/email-template-forgotadmin'));
            if ($templateModel->getData($templateEntity->getArrayCopy()) == REGISTRO_SUCCESS) {
                $template = $templateModel->getRows();
                $fields = [
                    'email' => $email,
                    'nombre' => (empty($MyLogin->getInputs('nombre')) ? $email : $MyLogin->getInputs('nombre')),
                    'reset_url' => $MyRequest->url(RESET_PASSWORD, ['token' => $rawToken], true),
                    'expiration_minutes' => base_passwordResetExpirationMinutes(),
                    'nombre_web' => $MyRequest->getSERVER(),
                    'url_web' => $MyRequest->getSERVER()
                ];
                $mailSent = sendEmail($fields, $template);
            }
            if ($mailSent) {
                $MyFlashMessage->setMsg('success', $MyMessageAlert->Message('forgot_password_confirmation'));
                $location = $MyRequest->url(LOGIN_ADMIN);
            } else {
                $resetTokens->deleteByHash(hash('sha256', $rawToken));
                $MyFlashMessage->setMsg('error', $MyMessageAlert->Message('forgot_password_error'));
            }
        } else {
            $MyFlashMessage->setMsg('error', $MyMessageAlert->Message('forgot_password_error'));
        }
    } else {
        $MyFlashMessage->setMsg('error', $MyMessageAlert->Message('email_no_register'));
    }
}

$_SESSION['cookie_http_vars'] = $http_vars;
$MyRequest->redirect($location);
?>
