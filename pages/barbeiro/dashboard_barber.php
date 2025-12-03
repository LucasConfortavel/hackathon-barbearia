<?php
require_once '../../config/database.php';
require_once '../../config/auth.php';

requireLogin();

$user = getUser();
$db = getDB();

// Buscar estatísticas
$stats = [
    'total_agendamentos' => 0,
    'agendamentos_hoje' => 0,
    'clientes_ativos' => 0,
    'receita_mes' => 0
];

try {
    // Total de agendamentos
    $stmt = $db->query("SELECT COUNT(*) as total FROM agendamentos");
    $stats['total_agendamentos'] = $stmt->fetch()['total'];
    
    // Agendamentos hoje
    $stmt = $db->query("SELECT COUNT(*) as total FROM agendamentos WHERE data_agendamento = CURDATE()");
    $stats['agendamentos_hoje'] = $stmt->fetch()['total'];
    
    // Clientes ativos
    $stmt = $db->query("SELECT COUNT(*) as total FROM usuarios WHERE tipo = 'cliente' AND ativo = TRUE");
    $stats['clientes_ativos'] = $stmt->fetch()['total'];
    
    // Receita do mês
    $stmt = $db->query("SELECT SUM(valor) as total FROM agendamentos WHERE MONTH(data_agendamento) = MONTH(CURDATE()) AND YEAR(data_agendamento) = YEAR(CURDATE()) AND status = 'concluido'");
    $result = $stmt->fetch();
    $stats['receita_mes'] = $result['total'] ?? 0;
    
    // Próximos agendamentos
    $stmt = $db->prepare("
        SELECT a.*, u.nome as cliente_nome, b.usuario_id, ub.nome as barbeiro_nome, s.nome as servico_nome
        FROM agendamentos a
        JOIN usuarios u ON a.cliente_id = u.id
        JOIN barbeiros b ON a.barbeiro_id = b.id
        JOIN usuarios ub ON b.usuario_id = ub.id
        JOIN servicos s ON a.servico_id = s.id
        WHERE a.data_agendamento >= CURDATE() AND a.status != 'cancelado'
        ORDER BY a.data_agendamento, a.hora_inicio
        LIMIT 5
    ");
    $stmt->execute();
    $proximos_agendamentos = $stmt->fetchAll();
    
} catch (Exception $e) {
    // Silencioso para evitar erros em produção
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Premium Barber</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="dashboard">
        <?php include '../../includes/sidebar_barber.php'; ?>
        
        <div class="main-content">
            <?php include '../../includes/topbar.php'; ?>
            
            <div class="content">
                <!-- Stats Grid -->
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-card-header">
                            <span class="stat-card-title">Total de Agendamentos</span>
                            <div class="stat-card-icon primary">
                                <i class="fas fa-calendar-check"></i>
                            </div>
                        </div>
                        <div class="stat-card-value"><?php echo number_format($stats['total_agendamentos']); ?></div>
                        <div class="stat-card-change positive">
                            <i class="fas fa-arrow-up"></i>
                            <span>+12% este mês</span>
                        </div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-card-header">
                            <span class="stat-card-title">Agendamentos Hoje</span>
                            <div class="stat-card-icon success">
                                <i class="fas fa-clock"></i>
                            </div>
                        </div>
                        <div class="stat-card-value"><?php echo number_format($stats['agendamentos_hoje']); ?></div>
                        <div class="stat-card-change positive">
                            <i class="fas fa-arrow-up"></i>
                            <span>+8% que ontem</span>
                        </div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-card-header">
                            <span class="stat-card-title">Clientes Ativos</span>
                            <div class="stat-card-icon info">
                                <i class="fas fa-users"></i>
                            </div>
                        </div>
                        <div class="stat-card-value"><?php echo number_format($stats['clientes_ativos']); ?></div>
                        <div class="stat-card-change positive">
                            <i class="fas fa-arrow-up"></i>
                            <span>+5 esta semana</span>
                        </div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-card-header">
                            <span class="stat-card-title">Receita do Mês</span>
                            <div class="stat-card-icon success">
                                <i class="fas fa-dollar-sign"></i>
                            </div>
                        </div>
                        <div class="stat-card-value">R$ <?php echo number_format($stats['receita_mes'], 2, ',', '.'); ?></div>
                        <div class="stat-card-change positive">
                            <i class="fas fa-arrow-up"></i>
                            <span>+18% que mês passado</span>
                        </div>
                    </div>
                </div>
                
                <!-- Quick Actions -->
                <h2 class="section-title">Ações Rápidas</h2>
                <div class="quick-actions">
                    <a href="agendamentos.php?action=novo" class="quick-action">
                        <div class="quick-action-icon">
                            <i class="fas fa-plus"></i>
                        </div>
                        <div class="quick-action-text">
                            <div class="quick-action-title">Novo Agendamento</div>
                            <div class="quick-action-description">Criar novo agendamento</div>
                        </div>
                    </a>
                    
                    <?php if (isAdmin()): ?>
                    <a href="clientes.php" class="quick-action">
                        <div class="quick-action-icon">
                            <i class="fas fa-user-plus"></i>
                        </div>
                        <div class="quick-action-text">
                            <div class="quick-action-title">Gerenciar Clientes</div>
                            <div class="quick-action-description">Ver todos os clientes</div>
                        </div>
                    </a>
                    
                    <a href="barbeiros.php" class="quick-action">
                        <div class="quick-action-icon">
                            <i class="fas fa-user-tie"></i>
                        </div>
                        <div class="quick-action-text">
                            <div class="quick-action-title">Gerenciar Barbeiros</div>
                            <div class="quick-action-description">Ver equipe</div>
                        </div>
                    </a>
                    
                    <a href="servicos.php" class="quick-action">
                        <div class="quick-action-icon">
                            <i class="fas fa-cut"></i>
                        </div>
                        <div class="quick-action-text">
                            <div class="quick-action-title">Gerenciar Serviços</div>
                            <div class="quick-action-description">Editar serviços</div>
                        </div>
                    </a>
                    <?php endif; ?>
                </div>
                
                <!-- Próximos Agendamentos -->
                <h2 class="section-title">Próximos Agendamentos</h2>
                <div class="card">
                    <?php if (!empty($proximos_agendamentos)): ?>
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Data/Hora</th>
                                    <th>Cliente</th>
                                    <th>Barbeiro</th>
                                    <th>Serviço</th>
                                    <th>Valor</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($proximos_agendamentos as $agendamento): ?>
                                <tr>
                                    <td><?php echo date('d/m/Y', strtotime($agendamento['data_agendamento'])) . ' ' . substr($agendamento['hora_inicio'], 0, 5); ?></td>
                                    <td><?php echo htmlspecialchars($agendamento['cliente_nome']); ?></td>
                                    <td><?php echo htmlspecialchars($agendamento['barbeiro_nome']); ?></td>
                                    <td><?php echo htmlspecialchars($agendamento['servico_nome']); ?></td>
                                    <td>R$ <?php echo number_format($agendamento['valor'], 2, ',', '.'); ?></td>
                                    <td><span class="badge badge-<?php echo $agendamento['status']; ?>"><?php echo ucfirst($agendamento['status']); ?></span></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php else: ?>
                    <div class="empty-state">
                        <div class="empty-state-icon">
                            <i class="fas fa-calendar-times"></i>
                        </div>
                        <h3 class="empty-state-title">Nenhum agendamento próximo</h3>
                        <p class="empty-state-description">Quando houver agendamentos, eles aparecerão aqui.</p>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    
    <script src="../../assets/js/main.js"></script>
</body>
</html>
