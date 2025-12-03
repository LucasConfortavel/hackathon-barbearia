<?php
require_once '../../config/database.php';
require_once '../../config/auth.php';

$error = '';

print_r($_SESSION);

if (isLoggedIn()) {
    if($_SESSION['user_tipo'] == "admin"){
        redirect('../adm/dashboard_adm.php');
    }
    elseif($_SESSION['user_tipo'] == "cliente"){
        redirect('../cliente/dashboard_cliente.php');
    }
    elseif($_SESSION['user_tipo'] == "barbeiro"){
        redirect('../barbeiro/dashboard_barber.php');
    }
}else{
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $email = sanitize($_POST['email'] ?? '');
        $senha = $_POST['senha'] ?? '';
        
        if (empty($email) || empty($senha)) {
            $error = 'Por favor, preencha todos os campos.';
        }else{
            try {
                $db = getDB();
                $stmt = $db->prepare("SELECT * FROM usuarios WHERE email = ? AND ativo = TRUE");
                $stmt->execute([$email]);
                $user = $stmt->fetch();
                
                if ($user && password_verify($senha, $user['senha'])) {
                    login($user);

                    if($user['tipo'] == "admin"){
                        redirect('../adm/dashboard_adm.php');
                    }
                    elseif($user['tipo'] == "cliente"){
                        redirect('../cliente/dashboard_cliente.php');
                    }
                    elseif($user['tipo'] == "barbeiro"){
                        redirect('../barbeiro/dashboard_barber.php');
                    }
                } else {
                    $error = 'Email ou senha incorretos.';
                }
            } catch (Exception $e) {
                $error = 'Erro ao processar login. Tente novamente.';
            }
        }
    }
}

?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Premium Barber</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="auth-page">
    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-header">
                <div class="logo">
                    <i class="fas fa-cut"></i>
                    <span>Premium Barber</span>
                </div>
                <h1>Bem-vindo de volta</h1>
                <p>Entre com suas credenciais para acessar o sistema</p>
            </div>

            <form method="POST" class="auth-form" id="loginForm">
                <?php if ($error): ?>
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i>
                    <span><?php echo $error; ?></span>
                </div>
                <?php endif; ?>

                <div class="form-group">
                    <label for="email">Email</label>
                    <div class="input-group">
                        <i class="fas fa-envelope"></i>
                        <input type="email" id="email" name="email" placeholder="seu@email.com" required value="<?php echo htmlspecialchars($email ?? ''); ?>">
                    </div>
                </div>

                <div class="form-group">
                    <label for="senha">Senha</label>
                    <div class="input-group">
                        <i class="fas fa-lock"></i>
                        <input type="password" id="senha" name="senha" placeholder="••••••••" required>
                        <button type="button" class="toggle-password" onclick="togglePassword()">
                            <i class="fas fa-eye" id="toggleIcon"></i>
                        </button>
                    </div>
                </div>

                <div class="form-options">
                    <label class="checkbox">
                        <input type="checkbox" name="remember">
                        <span>Lembrar-me</span>
                    </label>
                    <a href="#" class="link">Esqueceu a senha?</a>
                </div>

                <button type="submit" class="btn btn-primary btn-block">
                    <span>Entrar</span>
                    <i class="fas fa-arrow-right"></i>
                </button>

                <div class="auth-divider">
                    <span>ou</span>
                </div>

                <p class="auth-footer">
                    Não tem uma conta? 
                    <a href="register.php" class="link">Cadastre-se</a>
                </p>
            </form>
        </div>

        <div class="auth-visual">
            <div class="visual-content">
                <h2>Sistema Completo de Gestão</h2>
                <p>Gerencie agendamentos, equipe e finanças em um só lugar</p>
                <div class="visual-features">
                    <div class="visual-feature">
                        <i class="fas fa-check-circle"></i>
                        <span>Agendamentos Online</span>
                    </div>
                    <div class="visual-feature">
                        <i class="fas fa-check-circle"></i>
                        <span>Controle Financeiro</span>
                    </div>
                    <div class="visual-feature">
                        <i class="fas fa-check-circle"></i>
                        <span>Gestão de Equipe</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('senha');
            const toggleIcon = document.getElementById('toggleIcon');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleIcon.classList.remove('fa-eye');
                toggleIcon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                toggleIcon.classList.remove('fa-eye-slash');
                toggleIcon.classList.add('fa-eye');
            }
        }
    </script>
</body>
</html>
