<?php

require_once '../../config/database.php';
require_once '../../config/auth.php';

requireLogin();

$user = getUser();
$db = getDB();

$stats = [
    'total_clientes' => 0,
    'clientes_ativos' => 0,
    'clientes_novos' => 0,
    'total_agendamentos' => 0,
];

try {
    // Total de clientes
    $stmt = $db->query("SELECT COUNT(*) as total FROM usuarios WHERE tipo = 'cliente'");
    $stats['total_clientes'] = $stmt->fetch()['total'];
    
    // Clientes ativos
    $stmt = $db->query("SELECT COUNT(*) as total FROM usuarios WHERE tipo = 'cliente' AND ativo = TRUE");
    $stats['clientes_ativos'] = $stmt->fetch()['total'];
    
    // Clientes novos
    $stmt = $db->query("SELECT COUNT(*) as total FROM usuarios WHERE tipo = 'cliente' AND YEAR(data_cadastro) = YEAR(CURDATE()) AND MONTH(data_cadastro) = MONTH(CURDATE())");
    $stats['clientes_novos'] = $stmt->fetch()['total'];
    
} catch (Exception $e) {
    // Silencioso para evitar erros em produção
}

?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administração de Clientes - BarberHub</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

    <?php include '../../includes/sidebar_barber.php'; ?>
        
    <!-- Main Content -->
    <main class="main-content">
        <?php include '../../includes/topbar.php'; ?>

        <div class="content">
            <!-- Stats Cards -->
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
                        <div class="stat-label">Total de Clientes</div>
                        <div class="stat-value"><?php echo number_format($stats['total_clientes']); ?></div>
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
                        <div class="stat-label">Clientes Ativos</div>
                        <div class="stat-value"><?php echo number_format($stats['clientes_ativos']); ?></div>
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
                        <div class="stat-value"><?php echo number_format($stats['clientes_novos']); ?></div>
                    </div>
                </div>
            </section>

            <!-- Clients Table Section -->
            <section class="table-section">
                <div class="section-header">
                    <h2>Lista de Clientes</h2>
                    <div class="section-actions">
                        <form method="GET" class="search-box">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <circle cx="11" cy="11" r="8"/>
                                <path d="m21 21-4.35-4.35"/>
                            </svg>
                            <?php if(isset($_GET["pesquisa"])){
                                echo' <input type"text" name="pesquisa" value="'. $_GET["pesquisa"]  .'" placeholder="Buscar clientes...">';
                            }else{
                                echo' <input type="text" name="pesquisa" placeholder="Buscar clientes...">';
                            }?>
                        </form>
                    </div>
                </div>

                <div class="table-container">
                    <table class="clients-table">
                        <thead>
                            <tr>
                                <th>Cliente</th>
                                <th>Email</th>
                                <th>Telefone</th>
                                <th>Último Atendimento</th>
                                <th>Total Agendamentos</th>
                                <th>Status</th>
                                <th class="text-right">Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if(isset($_GET["pesquisa"])){
                                $stmt = $db->query("SELECT * FROM usuarios WHERE tipo = 'cliente' AND nome LIKE '%" . $_GET["pesquisa"] . "%';");
                            }else{
                                $stmt = $db->query("SELECT * FROM usuarios WHERE tipo = 'cliente'");
                            }
                            $clientes = $stmt->fetchAll();
                                foreach($clientes as $cliente){
                                    try {
                                        // Total de agendamentos
                                        $stmt = $db->query("SELECT COUNT(*) as total FROM agendamentos WHERE cliente_id = " . $cliente['id']);
                                        $stats['total_agendamentos'] = $stmt->fetch()['total'];

                                        // Ultimo atendimento
                                        $stmt = $db->query('select data_cadastro from agendamentos WHERE cliente_id = ' . $cliente['id'] . ' order by data_cadastro desc LIMIT 1');
                                        $row = $stmt->fetch();
                                        if($row){
                                            $ultimo_atendimento = $row['data_cadastro'];
                                        }else{
                                            $ultimo_atendimento = "este cliente nao adquiriu um servico";
                                        }
                                    } catch (Exception $e) {
                                        // Silencioso para evitar erros em produção
                                    }
                                
                                    echo'
                                        <tr>
                                            <td>
                                                <div class="client-info">
                                                    <div class="client-avatar">' . $cliente['nome'][0],$cliente['nome'][1] . '</div>
                                                    <div class="client-details">
                                                        <div class="client-name">' . $cliente['nome'] . '</div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>' . $cliente['email'] . '</td>
                                            <td>' . $cliente['telefone'] . '</td>
                                            <td>' . $ultimo_atendimento . '</td>
                                            <td>' . $stats['total_agendamentos'] . '</td>
                                            <td>' . ($cliente['ativo'] ? 'Ativo' : 'Inativo') . '</td>
                                            <td>
                                                <form class="actions-cell">
                                                    <button type="submit" name="editar"  value=' . $cliente['id'] . '  class="action-btn edit">
                                                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                                            <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                                                            <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                                                        </svg>
                                                    </button>
                                                    <button  type="submit" name="deletar"  value=' . $cliente['id'] . '  class="action-btn delete">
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

    <!-- Editar cliente -->
     <?php
        if(isset($_GET["editar"])){
            $stmt = $db->prepare("SELECT * FROM usuarios WHERE id = ?");
            $stmt->execute([$_GET['editar']]);
            $cliente = $stmt->fetch();
        }
    ?>
    <div class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Editar Cliente</h3>
                <button class="modal-close" onclick="FecharModal()">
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
                    <input type="text" name="nome_cliente" value="<?=$cliente['nome']?>">
                </div>
                <div class="form-group">
                    <label for="editEmail">Email</label>
                    <input type="email" name="email_cliente" value="<?=$cliente['email']?>">
                </div>
                <div class="form-group">
                    <label for="editPhone">Telefone</label>
                    <input type="tel" id="telefone" name="telefone_cliente" value="<?=$cliente['telefone']?>">
                </div>
                <div class="form-group">
                    <label for="editStatus">Status</label>
                    <select id="editStatus" name="status_cliente">
                        <option value="1">Ativo</option>
                        <option value="0">Inativo</option>
                    </select>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-secondary" onclick="FecharModal()">Cancelar</button>
                    <button type="submit" name="editar_cliente" class="btn-primary">Salvar Alterações</button>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Deletar cliente -->
    <div class="modal">
        <div class="modal-content modal-small">
            <div class="modal-header">
                <h3>Confirmar Exclusão</h3>
                <button class="modal-close" onclick="FecharModal(1)">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <line x1="18" y1="6" x2="6" y2="18"/>
                        <line x1="6" y1="6" x2="18" y2="18"/>
                    </svg>
                </button>
            </div>
            <div class="modal-body">
                <p>Tem certeza que deseja excluir o cliente <strong id="deleteClientName"></strong>?</p>
                <p class="warning-text">Esta ação não pode ser desfeita.</p>
            </div>
            <form method="POST" class="modal-footer">
                <button type="button" class="btn-secondary" onclick="FecharModal(1)">Cancelar</button>
                <button type="submit" name="deletar_cliente" class="btn-danger">Excluir Cliente</button>
            </form>
        </div>
    </div>

</body>
</html>

<script src="../../assets/js/modal.js"></script>

<?php
    if(isset($_GET["editar"])){
        echo"<script>AbrirModal()</script>";
        if(isset($_POST["editar_cliente"])){
            try {
                // Editar Serviço
                $stmt = $db->prepare("
                    UPDATE usuarios 
                    SET nome = :nome, email = :email, telefone = :telefone, ativo = :status
                    WHERE id = :id
                ");

                $stmt->execute([
                    ':nome'      => $_POST['nome_cliente'],
                    ':email' => $_POST['email_cliente'],
                    ':telefone'   => $_POST['telefone_cliente'],
                    ':status'   => $_POST['status_cliente'],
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
        echo"<script>AbrirModal(1)</script>";
        if(isset($_POST["deletar_cliente"])){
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