<?php

require_once '../../config/database.php';
require_once '../../config/auth.php';

requireLogin();

$user = getUser();
$db = getDB();

$stats = [
    'total_agendamentos' => 0,
    'agendamentos_hoje' => 0,
];

try {
    // Total de agendamentos
    $stmt = $db->query("SELECT COUNT(*) as total FROM agendamentos");
    $stats['total_agendamentos'] = $stmt->fetch()['total'];
    
    // Agendamentos hoje
    $stmt = $db->query("SELECT COUNT(*) as total FROM agendamentos WHERE DAY(data_cadastro) = DAY(CURDATE())");
    $stats['agendamentos_hoje'] = $stmt->fetch()['total'];
    
} catch (Exception $e) {
    // Silencioso para evitar erros em produção
}

if(isset($_POST['cadastrar_agendamento'])){
    try {
    
        $cliente_id = $_POST['id_cliente'];
        $barbeiro_id = $_POST['id_barbeiro'];
        $servico_id = $_POST['id_servico'];
        $data_agendamento =  $_POST['data'];
        $hora_inicio =  $_POST['hora'];
        $hora_fim = '14:30:00';
        $status = 'pendente';
        $valor = 45.00;
        $observacoes = $_POST['observacao'];
    
        // Query preparada para inserir o agendamento
        $stmt = $db->prepare("INSERT INTO agendamentos 
            (cliente_id, barbeiro_id, servico_id, data_agendamento, hora_inicio, hora_fim, status, valor, observacoes)
            VALUES (:cliente_id, :barbeiro_id, :servico_id, :data_agendamento, :hora_inicio, :hora_fim, :status, :valor, :observacoes)");
    
        // Bind dos parâmetros
        $stmt->bindParam(':cliente_id', $cliente_id, PDO::PARAM_INT);
        $stmt->bindParam(':barbeiro_id', $barbeiro_id, PDO::PARAM_INT);
        $stmt->bindParam(':servico_id', $servico_id, PDO::PARAM_INT);
        $stmt->bindParam(':data_agendamento', $data_agendamento, PDO::PARAM_STR);
        $stmt->bindParam(':hora_inicio', $hora_inicio, PDO::PARAM_STR);
        $stmt->bindParam(':hora_fim', $hora_fim, PDO::PARAM_STR);
        $stmt->bindParam(':status', $status, PDO::PARAM_STR);
        $stmt->bindParam(':valor', $valor);
        $stmt->bindParam(':observacoes', $observacoes, PDO::PARAM_STR);
    
        // Executa o insert
        $stmt->execute();
        header("Location: " . $_SERVER['PHP_SELF']);
    
    } catch (PDOException $e) {
        // Silencioso para evitar erros em produção
    }
}



?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agendamentos - BarberHub</title>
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
                            <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                            <line x1="16" y1="2" x2="16" y2="6"/>
                            <line x1="8" y1="2" x2="8" y2="6"/>
                            <line x1="3" y1="10" x2="21" y2="10"/>
                        </svg>
                    </div>
                    <div class="stat-content">
                        <div class="stat-label">Total de Agendamentos</div>
                        <div class="stat-value" id="totalAppointments"><?php echo number_format($stats['total_agendamentos']); ?></div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%);">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <circle cx="12" cy="12" r="10"/>
                            <polyline points="12 6 12 12 16 14"/>
                        </svg>
                    </div>
                    <div class="stat-content">
                        <div class="stat-label">Agendamentos Hoje</div>
                        <div class="stat-value" id="todayAppointments"><?php echo number_format($stats['agendamentos_hoje']); ?></div>
                    </div>
                </div>

            </section>

                <!-- Appointments List -->
                <section class="appointments-list-card">
                    <div class="section-header">
                        <h2>Próximos Agendamentos</h2>
                        <button class="btn-primary" onclick="AbrirModal()">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <line x1="12" y1="5" x2="12" y2="19"/>
                                <line x1="5" y1="12" x2="19" y2="12"/>
                            </svg>
                            Novo Agendamento
                        </button>
                    </div>
                    <div class="appointments-list">
                        <?php
                            if($stats['total_agendamentos'] == 0){
                                echo"nenhum agendamento cadastrado";
                            }else{
                                $stmt = $db->query("SELECT ag.*,
                                    cliente.nome AS cliente_nome,
                                    barbeiro.nome AS barbeiro_nome,
                                    servicos.nome AS servico_nome,
                                    servicos.duracao AS servico_duracao
                                FROM agendamentos AS ag
                                INNER JOIN usuarios AS cliente ON ag.cliente_id = cliente.id
                                INNER JOIN usuarios AS barbeiro ON ag.barbeiro_id = barbeiro.id
                                INNER JOIN servicos ON ag.servico_id = servicos.id
                                WHERE ag.cancelado = 0
                                ");

                                $agenda = $stmt->fetchAll();
                                foreach($agenda as $agendado){
                                    echo'
                                    <div class="appointment-item">
                                        <div class="appointment-time">
                                            <div class="appointment-hour">' . $agendado['hora_inicio'] . '</div>
                                            <div class="separete-border"></div>
                                        </div>
                                        <div class="appointment-details">
                                            <div class="appointment-meta">
                                                <div class="appointment-client">' . $agendado['cliente_nome'] . '</div>
                                                <div class="appointment-service">' . $agendado['servico_nome'] . '</div>
                                            </div>
                                            
                                            <div class="appointment-meta">
                                                <div class="appointment-client">' . $agendado['barbeiro_nome'] . '</div>
                                                <div class="appointment-service">' . $agendado['observacoes'] . '</div>
                                            </div>
                                                

                                            <div class="appointment-meta">
                                                <div class="appointment-duration">
                                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                                    <circle cx="12" cy="12" r="10"/>
                                                    <polyline points="12 6 12 12 16 14"/>
                                                    </svg>
                                                    ' . $agendado['servico_duracao'] . ' min
                                                </div>
                                                <div class="appointment-date">
                                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                                                    <line x1="16" y1="2" x2="16" y2="6"/>
                                                    <line x1="8" y1="2" x2="8" y2="6"/>
                                                    <line x1="3" y1="10" x2="21" y2="10"/>
                                                    </svg>
                                                    ' . $agendado['data_agendamento'] . '
                                                </div>
                                            </div>
                                        </div>
                                        <form class="appointment-actions">
                                            <button  name="deletar"  value=' . $agendado['id'] . '  class="action-btn delete">
                                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                                <polyline points="3 6 5 6 21 6"/>
                                                <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>
                                            </svg>
                                            </button>
                                        </form>
                                    </div>';
                                }
                            }
                        ?>
                    </div>
                </section>
            </div>
        </div>  
    </main>

    <!-- New/Edit Appointment Modal -->
     <?php
        $stmt = $db->query("SELECT * FROM usuarios WHERE tipo = 'cliente'");
        $clientes = $stmt->fetchAll();
        $stmt = $db->query("SELECT * FROM usuarios WHERE tipo = 'barbeiro'");
        $barbeiros = $stmt->fetchAll();
        $stmt = $db->query("SELECT * FROM servicos");
        $servicos = $stmt->fetchAll();
     ?>
    <div class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 id="appointmentModalTitle">Novo Agendamento</h3>
                <button class="modal-close"  onclick="FecharModal()">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <line x1="18" y1="6" x2="6" y2="18"/>
                        <line x1="6" y1="6" x2="18" y2="18"/>
                    </svg>
                </button>
            </div>
            <form method="POST"id="appointmentForm">
                <input type="hidden">
                <div class="form-group">
                    <label>Cliente</label>
                    <select name="id_cliente" required>
                        <?php
                            foreach($clientes as $cliente){
                                echo'<option value="'. $cliente['id'] .'">'. $cliente['nome'] .'</option>';
                            }
                        ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Serviço</label>
                    <select name="id_servico" required>
                        <?php
                            foreach($servicos as $servico){
                                echo'<option value="'. $servico['id'] .'">'. $servico['nome'] .'</option>';
                            }
                        ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Barbeiro</label>
                    <select name="id_barbeiro" required>
                        <?php
                            foreach($barbeiros as $barbeiro){
                                echo'<option value="'. $barbeiro['id'] .'">'. $barbeiro['nome'] .'</option>';
                            }
                        ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="appointmentDate">Data</label>
                    <input type="date" name="data" id="appointmentDate" required>
                </div>
                <div class="form-group">
                    <label for="appointmentTime">Horário</label>
                    <input type="time" name="hora" id="appointmentTime" required>
                </div>
                <div class="form-group">
                    <label for="appointmentNotes">Observações</label>
                    <input type="text" name="observacao" placeholder="Observações adicionais...">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-secondary" onclick="FecharModal()">Cancelar</button>
                    <button type="submit" name="cadastrar_agendamento" class="btn-primary">Salvar Agendamento</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div class="modal">
        <div class="modal-content modal-small">
            <div class="modal-header">
                <h3>Cancelar Agendamento</h3>
                <button class="modal-close"  onclick="FecharModal(1)">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <line x1="18" y1="6" x2="6" y2="18"/>
                        <line x1="6" y1="6" x2="18" y2="18"/>
                    </svg>
                </button>
            </div>
            <div class="modal-body">
                <p>Tem certeza que deseja cancelar o agendamento ?</p>
                <p class="warning-text">Esta ação não pode ser desfeita.</p>
            </div>
            <form method="POST" class="modal-footer">
                <button type="button" class="btn-secondary" onclick="FecharModal(1)">Voltar</button>
                <button type="submit" name="deletar_agendamento" class="btn-danger">Cancelar Agendamento</button>
            </form>
        </div>
    </div>

</body>
</html>

<script src="../../assets/js/modal.js"></script>
<?php
if(isset($_GET["deletar"])){
        echo"<script>AbrirModal(1)</script>";
        if(isset($_POST["deletar_agendamento"])){
                try {
            // Deletar Serviços
            $stmt = $db->prepare("UPDATE agendamentos SET cancelado = 1 WHERE id = :id;");
        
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