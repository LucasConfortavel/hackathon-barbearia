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
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agendamentos - BarberHub</title>
    <link rel="stylesheet" href="../../assets/css/agendamentos.css">
    <link rel="stylesheet" href="../../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

    <!-- Main Content -->
    <?php include '../../includes/sidebar_barber.php'; ?>

    <main class="main-content">
        <?php include '../../includes/topbar.php'; ?>

        <div class="content">

        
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

            <!-- Calendar and Appointments Section -->
            <!-- <div class="appointments-layout"> -->
                <!-- Calendar Card -->
                <!-- <section class="calendar-card">
                    <div class="section-header">
                        <h2>Calendário</h2>
                        <div class="calendar-nav">
                            <button class="icon-btn small" id="prevMonth" aria-label="Mês anterior">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <polyline points="15 18 9 12 15 6"/>
                                </svg>
                            </button>
                            <span class="current-month" id="currentMonth">Dezembro 2024</span>
                            <button class="icon-btn small" id="nextMonth" aria-label="Próximo mês">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <polyline points="9 18 15 12 9 6"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                    <div class="calendar-grid" id="calendarGrid"> -->
                        <!-- Calendar will be generated here -->
                    <!-- </div>
                </section> -->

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
                    <div class="appointments-list" id="appointmentsList">
                        <?php
                            if($stats['total_agendamentos'] == 0){
                                echo"nenhum agendamento cadastrado";
                            }else{
                                $stmt = $db->query("SELECT ag.*,
                                cliente.nome AS cliente_nome,barbeiro.nome 
                                AS barbeiro_nome,
                                servicos.nome AS servico_nome,
                                servicos.duracao AS servico_duracao
                                FROM agendamentos AS ag 
                                INNER JOIN usuarios AS cliente ON ag.cliente_id = cliente.id 
                                INNER JOIN usuarios AS barbeiro ON ag.barbeiro_id = barbeiro.id 
                                INNER JOIN servicos ON ag.servico_id = servicos.id
                                ");
                                $agenda = $stmt->fetchAll();
                                foreach($agenda as $agendado){
                                    echo'
                                    <div class="appointment-item">
                                        <div class="appointment-time">
                                            <div class="appointment-hour">' . $agendado['hora_inicio'] . '</div>
                                        </div>
                                        <div class="appointment-details">
                                            <div class="appointment-client">' . $agendado['cliente_nome'] . '</div>
                                            <div class="appointment-service">' . $agendado['servico_nome'] . '</div>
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
                                        <div class="appointment-actions">
                                            <button class="action-btn edit" onclick="openEditAppointmentModal(${apt.id})" aria-label="Editar">
                                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                                <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                                                <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                                            </svg>
                                            </button>
                                            <button class="action-btn delete" onclick="openDeleteAppointmentModal(${apt.id})" aria-label="Cancelar">
                                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                                <polyline points="3 6 5 6 21 6"/>
                                                <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>
                                            </svg>
                                            </button>
                                        </div>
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
    <div class="modal" id="appointmentModal">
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
            <form id="appointmentForm">
                <input type="hidden" id="appointmentId">
                <div class="form-group">
                    <label for="appointmentClient">Cliente</label>
                    <select id="appointmentClient" required>
                        <option value="">Selecione um cliente</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="appointmentService">Serviço</label>
                    <select id="appointmentService" required>
                        <option value="">Selecione um serviço</option>
                        <option value="Corte de Cabelo">Corte de Cabelo</option>
                        <option value="Barba">Barba</option>
                        <option value="Corte + Barba">Corte + Barba</option>
                        <option value="Pigmentação">Pigmentação</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="appointmentDate">Data</label>
                    <input type="date" id="appointmentDate" required>
                </div>
                <div class="form-group">
                    <label for="appointmentTime">Horário</label>
                    <input type="time" id="appointmentTime" required>
                </div>
                <div class="form-group">
                    <label for="appointmentNotes">Observações</label>
                    <textarea id="appointmentNotes" rows="3" placeholder="Observações adicionais..."></textarea>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-secondary" id="cancelAppointmentBtn">Cancelar</button>
                    <button type="submit" class="btn-primary">Salvar Agendamento</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div class="modal" id="deleteAppointmentModal">
        <div class="modal-content modal-small">
            <div class="modal-header">
                <h3>Cancelar Agendamento</h3>
                <button class="modal-close" id="closeDeleteAppointmentModal" aria-label="Fechar">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <line x1="18" y1="6" x2="6" y2="18"/>
                        <line x1="6" y1="6" x2="18" y2="18"/>
                    </svg>
                </button>
            </div>
            <div class="modal-body">
                <p>Tem certeza que deseja cancelar o agendamento de <strong id="deleteAppointmentInfo"></strong>?</p>
                <p class="warning-text">Esta ação não pode ser desfeita.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-secondary" id="cancelDeleteAppointmentBtn">Voltar</button>
                <button type="button" class="btn-danger" id="confirmDeleteAppointmentBtn">Cancelar Agendamento</button>
            </div>
        </div>
    </div>

    <script src="../../assets/js/main.js"></script>
    <script src="../../assets/js/agendamentos.js"></script>
    <script src="../../assets/js/modal.js"></script>
</body>
</html>
