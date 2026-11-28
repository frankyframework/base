<?php
namespace Base\Form;

class resetPasswordForm extends \Franky\Form\Form
{
    public function __construct($name, $token)
    {
        parent::__construct();
        $this->setAtributos([
            'name' => $name,
            'action' => '/reset-password.php',
            'method' => 'post'
        ]);
        $this->add([
            'name' => 'token',
            'type' => 'hidden',
            'atributos' => ['value' => $token]
        ]);
        foreach ([
            ['name' => 'contrasena', 'label' => _('Nueva contraseña')],
            ['name' => 'contrasena1', 'label' => _('Confirmar contraseña')]
        ] as $campo) {
            $this->add([
                'name' => $campo['name'],
                'label' => $campo['label'],
                'type' => 'password',
                'required' => true,
                'atributos' => [
                    'minlength' => getCoreConfig('base/user/passwordlength'),
                    'maxlength' => 15,
                    'autocomplete' => 'new-password'
                ]
            ]);
        }
        $this->add([
            'name' => 'guardar',
            'type' => 'submit',
            'atributos' => ['class' => '_btn _btn-primary', 'value' => _('Guardar contraseña')]
        ]);
    }
}
?>
