<?php
use Base\entity\users as entityUser;
use Base\model\PasswordResetTokens;
use Base\model\USERS;
use Franky\Core\validaciones;

$token = $MyRequest->getRequest('token', '');
$password = $MyRequest->getRequest('contrasena', '');
$passwordConfirm = $MyRequest->getRequest('contrasena1', '');
$tokenHash = (preg_match('/^[a-f0-9]{64}$/i', $token) ? hash('sha256', $token) : '');
$tokens = new PasswordResetTokens();
$location = $MyRequest->url(FORGOT);
$validToken = false;
$idUser = 0;
$isAdmin = false;

if ($tokenHash !== '' && $tokens->findByHash($tokenHash) == REGISTRO_SUCCESS) {
    $tokenData = $tokens->getRows();
    $validToken = base_passwordResetTokenIsValid($tokenData['createdAt']);
    $idUser = (int) $tokenData['id_user'];
    $isAdmin = !empty($tokenData['is_admin']);
}

if (!$validToken) {
    if ($tokenHash !== '') $tokens->deleteByHash($tokenHash);
    $MyFlashMessage->setMsg('error', $MyMessageAlert->Message('error_token_recuperacion'));
} else {
    $rules = [
        'Contraseña' => ['valor' => $password, 'required', 'password' => getCoreConfig('base/user/passwordlevel'), 'length' => ['min' => getCoreConfig('base/user/passwordlength'), 'max' => 15]],
        'Confirmar contraseña' => ['valor' => $passwordConfirm, 'required', 'password' => getCoreConfig('base/user/passwordlevel'), 'length' => ['min' => getCoreConfig('base/user/passwordlength'), 'max' => 15]]
    ];
    $validation = new validaciones();
    if (!$validation->validRules($rules)) {
        $MyFlashMessage->setMsg('error', $validation->getMsg());
        $location = $MyRequest->url(RESET_PASSWORD, ['token' => $token]);
    } elseif ($password !== $passwordConfirm) {
        $MyFlashMessage->setMsg('error', $MyMessageAlert->Message('comparar_contrasenas'));
        $location = $MyRequest->url(RESET_PASSWORD, ['token' => $token]);
    } else {
        $user = new USERS();
        $userEntity = new entityUser();
        $userEntity->setId($idUser);
        $userEntity->setContrasena(password_hash($password, PASSWORD_DEFAULT));
        if ($user->save($userEntity->getArrayCopy()) == REGISTRO_SUCCESS) {
            $tokens->deleteByHash($tokenHash);
            $MyFlashMessage->setMsg('success', $MyMessageAlert->Message('editar_password_success'));
            $location = $MyRequest->url($isAdmin ? LOGIN_ADMIN : LOGIN);
        } else {
            $MyFlashMessage->setMsg('error', $MyMessageAlert->Message('editar_password_error'));
            $location = $MyRequest->url(RESET_PASSWORD, ['token' => $token]);
        }
    }
}

$_SESSION['cookie_http_vars'] = $http_vars;
$MyRequest->redirect($location);
?>
