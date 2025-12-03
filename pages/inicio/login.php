<?php
require_once '../../config/database.php';
require_once '../../config/auth.php';

$error = '';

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
    <title>Login - Barbearia Premium</title>
    <link rel="stylesheet" href="../../assets/css/premium-style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body class="auth-body">
    <div class="auth-layout">
        <!-- Left Panel - Login Form -->
        <div class="auth-panel">
            <div class="auth-content">
                <div class="auth-header-minimal">
                    <div class="brand-mark">
                        <i class="fas fa-scissors"></i>
                    </div>
                    <h1 class="auth-title">Bem-vindo</h1>
                    <p class="auth-subtitle">Acesse sua conta para continuar</p>
                </div>

                <form method="POST" class="premium-form">
                    <?php if ($error): ?>
                    <div class="error-message">
                        <i class="fas fa-exclamation-circle"></i>
                        <span><?php echo $error; ?></span>
                    </div>
                    <?php endif; ?>

                    <div class="form-field">
                        <label class="field-label">Email</label>
                        <div class="field-wrapper">
                            <i class="fas fa-envelope field-icon"></i>
                            <input 
                                type="email" 
                                name="email" 
                                class="field-input" 
                                placeholder="seu@email.com" 
                                required
                                value="<?php echo htmlspecialchars($email ?? ''); ?>"
                            >
                        </div>
                    </div>

                    <div class="form-field">
                        <label class="field-label">Senha</label>
                        <div class="field-wrapper">
                            <i class="fas fa-lock field-icon"></i>
                            <input 
                                type="password" 
                                id="password" 
                                name="senha" 
                                class="field-input" 
                                placeholder="••••••••" 
                                required
                            >
                            <button type="button" class="password-toggle" onclick="togglePassword()">
                                <i class="fas fa-eye" id="toggleIcon"></i>
                            </button>
                        </div>
                    </div>

                    <div class="form-options">
                        <label class="custom-checkbox">
                            <input type="checkbox" name="remember">
                            <span class="checkbox-mark"></span>
                            <span class="checkbox-label">Manter conectado</span>
                        </label>
                        <a href="#" class="text-link">Esqueceu a senha?</a>
                    </div>

                    <button type="submit" class="btn-primary-large">
                        <span>Entrar na plataforma</span>
                        <i class="fas fa-arrow-right"></i>
                    </button>

                    <div class="divider-text">
                        <span>ou</span>
                    </div>

                    <p class="switch-auth">
                        Não possui uma conta? 
                        <a href="register.php" class="text-link-accent">Criar conta</a>
                    </p>
                </form>
            </div>
        </div>

        <!-- Right Panel - Visual -->
        <div class="auth-visual-panel">
            <div class="visual-overlay"></div>
            <div class="visual-content-wrapper">
                <div class="visual-badge">
                    <i class="fas fa-star"></i>
                    <span>Sistema Premium</span>
                </div>
                <h2 class="visual-headline">Gestão completa para sua barbearia</h2>
                <p class="visual-description">Controle agendamentos, equipe e finanças em uma plataforma moderna e intuitiva</p>
                
                <div class="features-grid">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-calendar-check"></i>
                        </div>
                        <h3>Agendamentos Inteligentes</h3>
                        <p>Sistema automatizado de reservas online</p>
                    </div>
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <h3>Relatórios Avançados</h3>
                        <p>Análise completa do desempenho</p>
                    </div>
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <h3>Gestão de Equipe</h3>
                        <p>Controle total de barbeiros e serviços</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password');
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
