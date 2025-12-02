<?php
require_once '../models/loginModel.php';
require_once '../config/auth.php';

class LoginController{
    private $login;

    public function __construct() {
        $this->login = new LoginModel();
    }

    public function Logar(){
        if (isLoggedIn()) {
            redirect('dashboard.php');
        }else{
            $this->login->email = sanitize($_POST['email'] ?? '');
            $this->login->senha = $_POST['senha'] ?? '';
            
            if (empty($email) || empty($senha)) {
                $error = 'Por favor, preencha todos os campos.';
            }else{
                $this->login->logar();
            }
        }
        
        }
}

?>