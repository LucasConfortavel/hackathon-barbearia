<?php
require_once '../../config/database.php';
require_once '../../config/auth.php';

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
    $error = '';
    $success = '';

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $nome = sanitize($_POST['nome'] ?? '');
        $email = sanitize($_POST['email'] ?? '');
        $telefone = sanitize($_POST['telefone'] ?? '');
        $senha = $_POST['senha'] ?? '';
        $confirmarSenha = $_POST['confirmar_senha'] ?? '';
        
        if (empty($nome) || empty($email) || empty($telefone) || empty($senha)) {
            $error = 'Por favor, preencha todos os campos obrigatórios.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Email inválido.';
        } elseif (strlen($senha) < 6) {
            $error = 'A senha deve ter no mínimo 6 caracteres.';
        } elseif ($senha !== $confirmarSenha) {
            $error = 'As senhas não coincidem.';
        } else {
            try {
                $db = getDB();
                
                $stmt = $db->prepare("SELECT id FROM usuarios WHERE email = ?");
                $stmt->execute([$email]);
                
                if ($stmt->fetch()) {
                    $error = 'Este email já está cadastrado.';
                } else {
                    $senhaHash = password_hash($senha, PASSWORD_DEFAULT);
                    $stmt = $db->prepare("INSERT INTO usuarios (nome, email, telefone, senha, tipo) VALUES (?, ?, ?, ?, 'cliente')");
                    $stmt->execute([$nome, $email, $telefone, $senhaHash]);
                    
                    $success = 'Cadastro realizado com sucesso! Redirecionando...';
                    
                    $userId = $db->lastInsertId();
                    $user = [
                        'id' => $userId,
                        'nome' => $nome,
                        'email' => $email,
                        'tipo' => 'cliente',
                        'foto' => ''
                    ];
                    login($user);
                    
                    header("refresh:2;url=../cliente/dashboard_cliente.php");
                }
            } catch (Exception $e) {
                $error = 'Erro ao processar cadastro. Tente novamente.';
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
    <title>Cadastro - Barbearia Premium</title>
    <link rel="stylesheet" href="../../assets/css/premium-style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body class="auth-body">
    <div class="auth-layout">
        <!-- Left Panel - Register Form -->
        <div class="auth-panel">
            <div class="auth-content">
                <div class="auth-header-minimal">
                    <div class="brand-mark">
                        <i class="fas fa-scissors"></i>
                    </div>
                    <h1 class="auth-title">Criar Conta</h1>
                    <p class="auth-subtitle">Preencha seus dados para começar</p>
                </div>

                <form method="POST" class="premium-form">
                    <?php if ($error): ?>
                    <div class="error-message">
                        <i class="fas fa-exclamation-circle"></i>
                        <span><?php echo $error; ?></span>
                    </div>
                    <?php endif; ?>
                    
                    <?php if ($success): ?>
                    <div class="success-message">
                        <i class="fas fa-check-circle"></i>
                        <span><?php echo $success; ?></span>
                    </div>
                    <?php endif; ?>

                    <div class="form-field">
                        <label class="field-label">Nome Completo</label>
                        <div class="field-wrapper">
                            <i class="fas fa-user field-icon"></i>
                            <input 
                                type="text" 
                                name="nome" 
                                class="field-input" 
                                placeholder="João Silva" 
                                required
                                value="<?php echo htmlspecialchars($nome ?? ''); ?>"
                            >
                        </div>
                    </div>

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
                        <label class="field-label">Telefone</label>
                        <div class="field-wrapper">
                            <i class="fas fa-phone field-icon"></i>
                            <input 
                                type="tel" 
                                id="telefone"
                                name="telefone" 
                                class="field-input" 
                                placeholder="(67) 99999-9999" 
                                required
                                value="<?php echo htmlspecialchars($telefone ?? ''); ?>"
                            >
                        </div>
                    </div>

                    <div class="form-field">
                        <label class="field-label">Senha</label>
                        <div class="field-wrapper">
                            <i class="fas fa-lock field-icon"></i>
                            <input 
                                type="password" 
                                id="senha"
                                name="senha" 
                                class="field-input" 
                                placeholder="••••••••" 
                                required
                            >
                            <button type="button" class="password-toggle" onclick="togglePassword('senha', 'icon1')">
                                <i class="fas fa-eye" id="icon1"></i>
                            </button>
                        </div>
                        <span class="field-hint">Mínimo 6 caracteres</span>
                    </div>

                    <div class="form-field">
                        <label class="field-label">Confirmar Senha</label>
                        <div class="field-wrapper">
                            <i class="fas fa-lock field-icon"></i>
                            <input 
                                type="password" 
                                name="confirmar_senha" 
                                class="field-input" 
                                placeholder="••••••••" 
                                required
                            >
                        </div>
                    </div>

                    <label class="custom-checkbox">
                        <input type="checkbox" name="terms" required>
                        <span class="checkbox-mark"></span>
                        <span class="checkbox-label">
                            Aceito os <a href="#" class="text-link">Termos de Uso</a> e 
                            <a href="#" class="text-link">Política de Privacidade</a>
                        </span>
                    </label>

                    <button type="submit" class="btn-primary-large">
                        <span>Criar minha conta</span>
                        <i class="fas fa-arrow-right"></i>
                    </button>

                    <div class="divider-text">
                        <span>ou</span>
                    </div>

                    <p class="switch-auth">
                        Já possui uma conta? 
                        <a href="login.php" class="text-link-accent">Fazer login</a>
                    </p>
                </form>
            </div>
        </div>

        <!-- Right Panel - Visual -->
        <div class="auth-visual-panel">
            <div class="visual-overlay"></div>
            <div class="visual-content-wrapper">
                <div class="visual-badge">
                    <i class="fas fa-crown"></i>
                    <span>Plataforma Profissional</span>
                </div>
                <h2 class="visual-headline">Milhares de profissionais confiam</h2>
                <p class="visual-description">Sistema completo usado pelas melhores barbearias do país</p>
                
                <div class="stats-row">
                    <div class="stat-item">
                        <div class="stat-number">500+</div>
                        <div class="stat-label">Barbearias</div>
                    </div>
                    <div class="stat-divider"></div>
                    <div class="stat-item">
                        <div class="stat-number">10k+</div>
                        <div class="stat-label">Agendamentos/mês</div>
                    </div>
                    <div class="stat-divider"></div>
                    <div class="stat-item">
                        <div class="stat-number">4.9</div>
                        <div class="stat-label">Avaliação média</div>
                    </div>
                </div>

                <div class="testimonial-card">
                    <div class="testimonial-stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <p class="testimonial-text">"Revolucionou completamente a gestão da minha barbearia. Recomendo!"</p>
                    <div class="testimonial-author">
                        <strong>Carlos Silva</strong>
                        <span>Barbearia Moderna - SP</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function togglePassword(inputId, iconId) {
            const input = document.getElementById(inputId);
            const icon = document.getElementById(iconId);
            
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }
        
        // Máscara de telefone
        document.getElementById('telefone').addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            if (value.length > 11) value = value.slice(0, 11);
            
            if (value.length > 6) {
                value = value.replace(/^(\d{2})(\d{5})(\d{0,4}).*/, '($1) $2-$3');
            } else if (value.length > 2) {
                value = value.replace(/^(\d{2})(\d{0,5})/, '($1) $2');
            } else if (value.length > 0) {
                value = value.replace(/^(\d*)/, '($1');
            }
            
            e.target.value = value;
        });
    </script>
</body>
</html>
