<?php

require_once '../../config/database.php';
require_once '../../config/auth.php';

requireLogin();

$user = getUser();
$db = getDB();

$stats = [
    'total_barbeiros' => 0,
    'barbeiros_ativos' => 0,
    'barbeiros_novos' => 0,
];

try {
    // Total de barbeiro
    $stmt = $db->query("SELECT COUNT(*) as total FROM usuarios WHERE tipo = 'barbeiro'");
    $stats['total_barbeiros'] = $stmt->fetch()['total'];
    
    // barbeiro ativos
    $stmt = $db->query("SELECT COUNT(*) as total FROM usuarios WHERE tipo = 'barbeiro' AND ativo = TRUE");
    $stats['barbeiros_ativos'] = $stmt->fetch()['total'];
    
    // barbeiro novos
    $stmt = $db->query("SELECT COUNT(*) as total FROM usuarios WHERE tipo = 'barbeiro' AND YEAR(data_cadastro) = YEAR(CURDATE()) AND MONTH(data_cadastro) = MONTH(CURDATE())");
    $stats['barbeiros_novos'] = $stmt->fetch()['total'];
    
} catch (Exception $e) {
    // Silencioso para evitar erros em produção
}

// Cadastrar barbeiro
if(isset($_POST["cadastrar_barbeiro"])){
    $nome = sanitize($_POST['nome_barbeiro'] ?? '');
    $email = sanitize($_POST['email_barbeiro'] ?? '');
    $telefone = sanitize($_POST['telefone_barbeiro'] ?? '');
    $senha = $_POST['senha_barbeiro'] ?? '';
    $confirmarSenha = $_POST['conf_senha_barbeiro'] ?? '';
    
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
                $stmt = $db->prepare("INSERT INTO usuarios (nome, email, telefone, senha, tipo) VALUES (?, ?, ?, ?, 'barbeiro')");
                $stmt->execute([$nome, $email, $telefone, $senhaHash]);
                                
                // Redirecionar após 2 segundos
                header("refresh:2;url=" . $_SERVER['PHP_SELF']);
            }
        } catch (Exception $e) {
            $error = 'Erro ao processar cadastro. Tente novamente.';
        }
    }
}

?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administração de barbeiro - BarberHub</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

    <!-- Main Content -->
    <?php include '../../includes/sidebar_adm.php'; ?>
 
    <main class="main-content">
        <?php include '../../includes/topbar.php'; ?>

        <!-- Stats Cards -->
        <div class="content">
            <section class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon" style="background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                            <circle cx="9" cy="7" r="4"/>
                            <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                            <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                        </svg>
                    </div>
                    <div class="stat-content">
                        <div class="stat-label">Total de Barbeiros</div>
                        <div class="stat-value"><?php echo number_format($stats['total_barbeiros']); ?></div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%);">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                            <circle cx="8.5" cy="7" r="4"/>
                            <polyline points="17 11 19 13 23 9"/>
                        </svg>
                    </div>
                    <div class="stat-content">
                        <div class="stat-label">Barbeiros Ativos</div>
                        <div class="stat-value"><?php echo number_format($stats['barbeiros_ativos']); ?></div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon" style="background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                            <circle cx="8.5" cy="7" r="4"/>
                            <line x1="20" y1="8" x2="20" y2="14"/>
                            <line x1="23" y1="11" x2="17" y2="11"/>
                        </svg>
                    </div>
                    <div class="stat-content">
                        <div class="stat-label">Novos Este Mês</div>
                        <div class="stat-value"><?php echo number_format($stats['barbeiros_novos']); ?></div>
                    </div>
                </div>
            </section>

            <!-- Clients Table Section -->
            <section class="table-section">
                <div class="section-header">
                    <h2>Lista de Barbeiros</h2>
                    <div class="section-actions">
                        <form method="GET" class="search-box">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <circle cx="11" cy="11" r="8"/>
                                <path d="m21 21-4.35-4.35"/>
                            </svg>
                            <?php if(isset($_GET["pesquisa"])){
                                echo' <input type"text" name="pesquisa" value="'. $_GET["pesquisa"]  .'" placeholder="Buscar barbeiros...">';
                            }else{
                                echo' <input type="text" name="pesquisa" placeholder="Buscar barbeiros...">';
                            }?>
                        </form>
                        <button class="btn-primary" onclick="AbrirModal()">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <line x1="12" y1="5" x2="12" y2="19"/>
                                <line x1="5" y1="12" x2="19" y2="12"/>
                            </svg>
                            Adicionar Barbeiro
                        </button>
                    </div>
                </div>

                <div class="table-container">
                    <table class="clients-table">
                        <thead>
                            <tr>
                                <th>Barbeiro</th>
                                <th>Email</th>
                                <th>Telefone</th>
                                <th>Status</th>
                                <th class="text-right">Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if(isset($_GET["pesquisa"])){
                                $stmt = $db->query("SELECT * FROM usuarios WHERE tipo = 'barbeiro' AND nome LIKE '%" . $_GET["pesquisa"] . "%';");
                            }else{
                                $stmt = $db->query("SELECT * FROM usuarios WHERE tipo = 'barbeiro'");
                            }
                            $barbeiros = $stmt->fetchAll();
                                foreach($barbeiros as $barbeiro){
                                    echo'
                                        <tr>
                                            <td>
                                                <div class="client-info">
                                                    <div class="client-avatar">' . $barbeiro['nome'][0],$barbeiro['nome'][1] . '</div>
                                                    <div class="client-details">
                                                        <div class="client-name">' . $barbeiro['nome'] . '</div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>' . $barbeiro['email'] . '</td>
                                            <td>' . $barbeiro['telefone'] . '</td>
                                            <td>' . ($barbeiro['ativo'] ? 'Ativo' : 'Inativo') . '</td>
                                            <td>
                                                <form class="actions-cell">
                                                    <button  type="submit" name="editar"  value=' . $barbeiro['id'] . ' class="action-btn edit">
                                                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                                            <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                                                            <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                                                        </svg>
                                                    </button>
                                                    <button  type="submit" name="deletar"  value=' . $barbeiro['id'] . ' class="action-btn delete">
                                                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                                            <polyline points="3 6 5 6 21 6"/>
                                                            <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>
                                                        </svg>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>';
                                }
                            
                            ?>


                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </main>

    <!-- Cadastrar barbeiro -->
    <div class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Cadastrar Barbeiro</h3>
                <button class="modal-close" onclick="FecharModal()">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <line x1="18" y1="6" x2="6" y2="18"/>
                        <line x1="6" y1="6" x2="18" y2="18"/>
                    </svg>
                </button>
            </div>
            
            <?php if (isset($error)): ?>
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i>
                    <span><?php echo $error; ?></span>
                </div>
            <?php endif; ?>

            <form method="POST">
                <input type="hidden">
                <div class="form-group">
                    <label for="editName">Nome Completo</label>
                    <input type="text" name="nome_barbeiro" placeholder="João Silva" require value="<?php echo htmlspecialchars($nome ?? ''); ?>">
                </div>
                <div class="form-group">
                    <label for="editEmail">Email</label>
                    <input type="email" name="email_barbeiro" placeholder="seu@email.com" value="<?php echo htmlspecialchars($email ?? ''); ?>" require>
                </div>
                <div class="form-group">
                    <label for="editPhone">Telefone</label>
                    <input type="tel" id="telefone" name="telefone_barbeiro" placeholder="(67) 99999-9999" value="<?php echo htmlspecialchars($telefone ?? ''); ?>" require>
                </div>
                <div class="form-group">
                    <label for="senha">Senha</label>
                    <input type="password" name="senha_barbeiro" placeholder="••••••••" require>
                </div>
                <div class="form-group">
                    <label for="conf_senha">Confirmar Senha</label>
                    <input type="password" name="conf_senha_barbeiro" placeholder="••••••••"  require>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn-secondary" onclick="FecharModal()">Cancelar</button>
                    <button type="submit" name="cadastrar_barbeiro" class="btn-primary">Salvar Alterações</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Editar barbeiro -->
     <?php
        if(isset($_GET["editar"])){
            $stmt = $db->prepare("SELECT * FROM usuarios WHERE id = ?");
            $stmt->execute([$_GET['editar']]);
            $barbeiro = $stmt->fetch();
        }
    ?>
    <div class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Editar Barbeiro</h3>
                <button class="modal-close" onclick="FecharModal(1)">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <line x1="18" y1="6" x2="6" y2="18"/>
                        <line x1="6" y1="6" x2="18" y2="18"/>
                    </svg>
                </button>
            </div>
            <form method="POST">
                <input type="hidden">
                <div class="form-group">
                    <label for="editName">Nome Completo</label>
                    <input type="text" name="nome_barbeiro" value="<?=$barbeiro['nome']?>">
                </div>
                <div class="form-group">
                    <label for="editEmail">Email</label>
                    <input type="email" name="email_barbeiro" value="<?=$barbeiro['email']?>">
                </div>
                <div class="form-group">
                    <label for="editPhone">Telefone</label>
                    <input type="tel" name="telefone_barbeiro" value="<?=$barbeiro['telefone']?>">
                </div>
                <div class="form-group">
                    <label for="editStatus">Status</label>
                    <select id="editStatus" name="status_barbeiro">
                        <option value="1">Ativo</option>
                        <option value="0">Inativo</option>
                    </select>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-secondary" onclick="FecharModal(1)">Cancelar</button>
                    <button type="submit" name="editar_barbeiro" class="btn-primary">Salvar Alterações</button>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Deletar barbeiro -->
    <div class="modal">
        <div class="modal-content modal-small">
            <div class="modal-header">
                <h3>Confirmar Exclusão</h3>
                <button class="modal-close" onclick="FecharModal(2)">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <line x1="18" y1="6" x2="6" y2="18"/>
                        <line x1="6" y1="6" x2="18" y2="18"/>
                    </svg>
                </button>
            </div>
            <div class="modal-body">
                <p>Tem certeza que deseja excluir o barbeiro ?</p>
                <p class="warning-text">Esta ação não pode ser desfeita.</p>
            </div>
            <form method="POST" class="modal-footer">
                <button type="button" class="btn-secondary" onclick="FecharModal(2)">Cancelar</button>
                <button type="submit" name="deletar_barbeiro" class="btn-danger">Excluir barbeiro</button>
            </form>
        </div>
    </div>

</body>
</html>

<script src="../../assets/js/modal.js"></script>

<?php
    if(isset($_GET["editar"])){
        echo"<script>AbrirModal(1)</script>";
        if(isset($_POST["editar_barbeiro"])){
            try {
                // Editar Serviço
                $stmt = $db->prepare("
                    UPDATE usuarios 
                    SET nome = :nome, email = :email, telefone = :telefone, ativo = :status
                    WHERE id = :id
                ");

                $stmt->execute([
                    ':nome'      => $_POST['nome_barbeiro'],
                    ':email' => $_POST['email_barbeiro'],
                    ':telefone'   => $_POST['telefone_barbeiro'],
                    ':status'   => $_POST['status_barbeiro'],
                    ':id'        => $_GET["editar"]
                ]);

                echo "<script>window.location.href='" . $_SERVER['PHP_SELF'] . "';</script>";
                exit;

            } catch (Exception $e) {
                // Silencioso para evitar erros em produção
            }
        }
    }

    if(isset($_GET["deletar"])){
        echo"<script>AbrirModal(2)</script>";
        if(isset($_POST["deletar_barbeiro"])){
            try {
            // Deletar Serviços
            $stmt = $db->prepare("delete from usuarios where id = :id;");
        
            $stmt->execute([
                ':id'      => $_GET["deletar"],
            ]);
            echo "<script>window.location.href='" . $_SERVER['PHP_SELF'] . "';</script>";
            exit;
            
            } catch (Exception $e) {
                // Silencioso para evitar erros em produção
            }
        }
    }
?>


