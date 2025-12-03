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
        
        // Validações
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
                
                // Verificar se email já existe
                $stmt = $db->prepare("SELECT id FROM usuarios WHERE email = ?");
                $stmt->execute([$email]);
                
                if ($stmt->fetch()) {
                    $error = 'Este email já está cadastrado.';
                } else {
                    // Inserir novo usuário
                    $senhaHash = password_hash($senha, PASSWORD_DEFAULT);
                    $stmt = $db->prepare("INSERT INTO usuarios (nome, email, telefone, senha, tipo) VALUES (?, ?, ?, ?, 'cliente')");
                    $stmt->execute([$nome, $email, $telefone, $senhaHash]);
                    
                    $success = 'Cadastro realizado com sucesso! Redirecionando...';
                    
                    // Fazer login automático
                    $userId = $db->lastInsertId();
                    $user = [
                        'id' => $userId,
                        'nome' => $nome,
                        'email' => $email,
                        'tipo' => 'cliente',
                        'foto' => ''
                    ];
                    login($user);
                    
                    // Redirecionar após 2 segundos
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
    <title>Cadastro - Premium Barber</title>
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
                <h1>Criar Conta</h1>
                <p>Preencha os dados abaixo para começar</p>
            </div>

            <form method="POST" class="auth-form">
                <?php if ($error): ?>
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i>
                    <span><?php echo $error; ?></span>
                </div>
                <?php endif; ?>
                
                <?php if ($success): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i>
                    <span><?php echo $success; ?></span>
                </div>
                <?php endif; ?>

                <div class="form-group">
                    <label for="nome">Nome Completo</label>
                    <div class="input-group">
                        <i class="fas fa-user"></i>
                        <input type="text" id="nome" name="nome" placeholder="João Silva" required value="<?php echo htmlspecialchars($nome ?? ''); ?>">
                    </div>
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <div class="input-group">
                        <i class="fas fa-envelope"></i>
                        <input type="email" id="email" name="email" placeholder="seu@email.com" required value="<?php echo htmlspecialchars($email ?? ''); ?>">
                    </div>
                </div>

                <div class="form-group">
                    <label for="telefone">Telefone</label>
                    <div class="input-group">
                        <i class="fas fa-phone"></i>
                        <input type="tel" id="telefone" name="telefone" placeholder="(67) 99999-9999" required value="<?php echo htmlspecialchars($telefone ?? ''); ?>">
                    </div>
                </div>

                <div class="form-group">
                    <label for="senha">Senha</label>
                    <div class="input-group">
                        <i class="fas fa-lock"></i>
                        <input type="password" id="senha" name="senha" placeholder="••••••••" required>
                        <button type="button" class="toggle-password" onclick="togglePassword('senha', 'toggleIcon1')">
                            <i class="fas fa-eye" id="toggleIcon1"></i>
                        </button>
                    </div>
                    <span class="input-hint">Mínimo 6 caracteres</span>
                </div>

                <div class="form-group">
                    <label for="confirmar_senha">Confirmar Senha</label>
                    <div class="input-group">
                        <i class="fas fa-lock"></i>
                        <input type="password" id="confirmar_senha" name="confirmar_senha" placeholder="••••••••" required>
                    </div>
                </div>

                <label class="checkbox">
                    <input type="checkbox" name="terms" required>
                    <span>Aceito os <a href="#" class="link">Termos de Uso</a> e <a href="#" class="link">Política de Privacidade</a></span>
                </label>

                <button type="submit" class="btn btn-primary btn-block">
                    <span>Criar Conta</span>
                    <i class="fas fa-arrow-right"></i>
                </button>

                <div class="auth-divider">
                    <span>ou</span>
                </div>

                <p class="auth-footer">
                    Já tem uma conta? 
                    <a href="login.php" class="link">Entrar</a>
                </p>
            </form>
        </div>

        <div class="auth-visual">
            <div class="visual-content">
                <h2>Junte-se a milhares de profissionais</h2>
                <p>Transforme a gestão da sua barbearia com nossa plataforma completa</p>
                <div class="visual-stats">
                    <div class="stat">
                        <span class="stat-number">500+</span>
                        <span class="stat-label">Barbearias</span>
                    </div>
                    <div class="stat">
                        <span class="stat-number">10k+</span>
                        <span class="stat-label">Agendamentos/mês</span>
                    </div>
                    <div class="stat">
                        <span class="stat-number">4.9</span>
                        <span class="stat-label">Avaliação</span>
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
