<?php
require_once '../config/database.php';

Class LoginModel(){

    public $email;
    public $senha;

    public function __construct() {
        $db = getDB();
    }

    public function Logar(){
        
        $error = '';

        try {
            $stmt = $db->prepare("SELECT * FROM usuarios WHERE email = ? AND ativo = TRUE");
            $stmt->execute([$email]);
            $user = $stmt->fetch();
            
            if ($user && password_verify($senha, $user['senha'])) {
                login($user);
                redirect('dashboard.php');
            } else {
                $error = 'Email ou senha incorretos.';
            }
        } catch (Exception $e) {
            $error = 'Erro ao processar login. Tente novamente.';
        }
    }
}
?>