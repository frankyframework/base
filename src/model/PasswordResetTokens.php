<?php
namespace Base\model;

class PasswordResetTokens extends \Franky\Database\Mysql\objectOperations
{
    public function __construct()
    {
        parent::__construct();
        $this->from()->addTable('password_reset_tokens');
    }

    public function createForUser($idUser, $tokenHash, $isAdmin = false)
    {
        $this->where()->addAnd('id_user', (int) $idUser, '=');
        $this->eliminarRegistro();

        return $this->guardarRegistro([
            'id_user' => (int) $idUser,
            'token_hash' => $tokenHash,
            'is_admin' => ($isAdmin ? 1 : 0),
            'createdAt' => date('Y-m-d H:i:s')
        ]);
    }

    public function findByHash($tokenHash)
    {
        $this->where()->addAnd('token_hash', $tokenHash, '=');
        return $this->getColeccion(['id', 'id_user', 'token_hash', 'createdAt', 'is_admin']);
    }

    public function deleteByHash($tokenHash)
    {
        $this->where()->addAnd('token_hash', $tokenHash, '=');
        return $this->eliminarRegistro();
    }
}
?>
