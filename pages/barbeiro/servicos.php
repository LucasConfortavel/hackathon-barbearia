<?php

require_once '../../config/database.php';
require_once '../../config/auth.php';

requireLogin();

$user = getUser();
$db = getDB();

$stats = [
    'total_servicos' => 0,
    'mais_popular' => "Nenhum",
    'receita_media' => 0.00,
];

try {
    // Total de Serviços
    $stmt = $db->query("SELECT COUNT(*) as total FROM servicos");
    $stats['total_servicos'] = $stmt->fetch()['total'];
    
    // Servicos mais popular
    $stmt = $db->query("SELECT s.nome, s.duracao, COUNT(ag.servico_id) AS total_agendamentos FROM agendamentos ag INNER JOIN servicos s ON ag.servico_id = s.id GROUP BY s.nome, s.duracao ORDER BY total_agendamentos DESC LIMIT 1;");
    $stats['mais_popular'] = $stmt->fetch()['nome'];
    
    // Receita media
    $stmt = $db->query("SELECT AVG(valor) AS receita_media FROM agendamentos;");
    $stats['receita_media'] = $stmt->fetch()['receita_media'];
    
} catch (Exception $e) {
    // Silencioso para evitar erros em produção
}


?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Serviços - Premium Barber</title>
    <link rel="stylesheet" href="../../assets/css/agendamentos.css">
    <link rel="stylesheet" href="../../assets/css/servicos.css">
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
            <section class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon" style="background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <rect x="2" y="7" width="20" height="14" rx="2" ry="2"/>
                            <path d="M16 3h-8v4h8V3z"/>
                        </svg>
                    </div>
                    <div class="stat-content">
                        <div class="stat-label">Total de Serviços</div>
                        <div class="stat-value" id="totalServices"><?php echo number_format($stats['total_servicos']); ?></div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%);">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/>
                        </svg>
                    </div>
                    <div class="stat-content">
                        <div class="stat-label">Mais Popular</div>
                        <div class="stat-value" style="font-size: 20px;"><?php echo $stats['mais_popular']; ?></div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon" style="background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <line x1="12" y1="1" x2="12" y2="23"/>
                            <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/>
                        </svg>
                    </div>
                    <div class="stat-content">
                        <div class="stat-label">Receita Média</div>
                        <div class="stat-value" style="font-size: 24px;"><?php echo 'R$ ' . number_format($stats['receita_media']); ?></div>
                    </div>
                </div>
            </section>

            <!-- Services Section -->
            <section class="services-section">
                <div class="section-header">
                    <h2>Nossos Serviços</h2>
                    <button class="btn-primary" id="addServiceBtn">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <line x1="12" y1="5" x2="12" y2="19"/>
                            <line x1="5" y1="12" x2="19" y2="12"/>
                        </svg>
                        Adicionar Serviço
                    </button>
                </div>
                
                <div class="services-grid">
                    <?php
                    $stmt = $db->query("SELECT * FROM servicos");
                    $servicos = $stmt->fetchAll();
                    foreach($servicos as $servico){
                        echo'
                            <div class="service-card">
                                <div class="card-actions">
                                    <button class="btn-icon btn-edit" onclick="openEditServiceModal(1)" aria-label="Editar serviço">
                                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none">
                                        <path d="M11.333 2.00004C11.5081 1.82494 11.716 1.68605 11.9447 1.59129C12.1735 1.49653 12.419 1.44775 12.6663 1.44775C12.9137 1.44775 13.1592 1.49653 13.3879 1.59129C13.6167 1.68605 13.8246 1.82494 13.9997 2.00004C14.1748 2.17513 14.3137 2.383 14.4084 2.61178C14.5032 2.84055 14.552 3.08605 14.552 3.33337C14.552 3.58069 14.5032 3.82619 14.4084 4.05497C14.3137 4.28374 14.1748 4.49161 13.9997 4.66671L5.33301 13.3334L1.33301 14.6667L2.66634 10.6667L11.333 2.00004Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                    </button>
                                    <button class="btn-icon btn-delete" onclick="openDeleteServiceModal(1)" aria-label="Excluir serviço">
                                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none">
                                        <path d="M2 4H3.33333H14" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M5.33301 3.99992V2.66659C5.33301 2.31296 5.47348 1.97382 5.72353 1.72378C5.97358 1.47373 6.31272 1.33325 6.66634 1.33325H9.33301C9.68663 1.33325 10.0258 1.47373 10.2758 1.72378C10.5259 1.97382 10.6663 2.31296 10.6663 2.66659V3.99992M12.6663 3.99992V13.3333C12.6663 13.6869 12.5259 14.026 12.2758 14.2761C12.0258 14.5261 11.6866 14.6666 11.333 14.6666H4.66634C4.31272 14.6666 3.97358 14.5261 3.72353 14.2761C3.47348 14.026 3.33301 13.6869 3.33301 13.3333V3.99992H12.6663Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                    </button>
                                </div>

                                <h3 class="service-title">' . $servico['nome'] . '</h3>
                                <p class="service-description">
                                    ' . $servico['descricao'] . '
                                </p>
                                <div class="service-info">
                                    <span class="service-price">R$ ' . $servico['preco'] . '</span>
                                    <span class="service-duration">
                                    <svg width="14" height="14" viewBox="0 0 14 14" fill="none">
                                        <path d="M7 13C10.3137 13 13 10.3137 13 7C13 3.68629 10.3137 1 7 1C3.68629 1 1 3.68629 1 7C1 10.3137 3.68629 13 7 13Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M7 3.5V7L9.5 8.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                    ' . $servico['duracao'] . ' min
                                    </span>
                                </div>
                                <div class="service-icon">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                                    <path d="M12 2L15 8L22 9L17 14L18 21L12 18L6 21L7 14L2 9L9 8L12 2Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </div>
                            </div>';
                    }
                    ?>
                    <!-- <div class="service-card featured">
                        <div class="card-actions">
                            <button class="btn-icon btn-edit" onclick="openEditServiceModal(1)" aria-label="Editar serviço">
                            <svg width="16" height="16" viewBox="0 0 16 16" fill="none">
                                <path d="M11.333 2.00004C11.5081 1.82494 11.716 1.68605 11.9447 1.59129C12.1735 1.49653 12.419 1.44775 12.6663 1.44775C12.9137 1.44775 13.1592 1.49653 13.3879 1.59129C13.6167 1.68605 13.8246 1.82494 13.9997 2.00004C14.1748 2.17513 14.3137 2.383 14.4084 2.61178C14.5032 2.84055 14.552 3.08605 14.552 3.33337C14.552 3.58069 14.5032 3.82619 14.4084 4.05497C14.3137 4.28374 14.1748 4.49161 13.9997 4.66671L5.33301 13.3334L1.33301 14.6667L2.66634 10.6667L11.333 2.00004Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            </button>
                            <button class="btn-icon btn-delete" onclick="openDeleteServiceModal(1)" aria-label="Excluir serviço">
                            <svg width="16" height="16" viewBox="0 0 16 16" fill="none">
                                <path d="M2 4H3.33333H14" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M5.33301 3.99992V2.66659C5.33301 2.31296 5.47348 1.97382 5.72353 1.72378C5.97358 1.47373 6.31272 1.33325 6.66634 1.33325H9.33301C9.68663 1.33325 10.0258 1.47373 10.2758 1.72378C10.5259 1.97382 10.6663 2.31296 10.6663 2.66659V3.99992M12.6663 3.99992V13.3333C12.6663 13.6869 12.5259 14.026 12.2758 14.2761C12.0258 14.5261 11.6866 14.6666 11.333 14.6666H4.66634C4.31272 14.6666 3.97358 14.5261 3.72353 14.2761C3.47348 14.026 3.33301 13.6869 3.33301 13.3333V3.99992H12.6663Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            </button>
                        </div>

                        <h3 class="service-title">Corte de Cabelo</h3>
                        <p class="service-description">
                            Corte moderno e personalizado de acordo com seu estilo e formato de rosto
                        </p>
                        <div class="service-info">
                            <span class="service-price">R$ 50,00</span>
                            <span class="service-duration">
                            <svg width="14" height="14" viewBox="0 0 14 14" fill="none">
                                <path d="M7 13C10.3137 13 13 10.3137 13 7C13 3.68629 10.3137 1 7 1C3.68629 1 1 3.68629 1 7C1 10.3137 3.68629 13 7 13Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M7 3.5V7L9.5 8.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            45 min
                            </span>
                        </div>
                        <div class="service-icon">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                            <path d="M12 2L15 8L22 9L17 14L18 21L12 18L6 21L7 14L2 9L9 8L12 2Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </div>
                    </div> -->
                </div>
            </section>
        </div>
    </main>

    <!-- Service Modal -->
    <div class="modal" id="serviceModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 id="serviceModalTitle">Novo Serviço</h3>
                <button class="modal-close" id="closeServiceModal" aria-label="Fechar">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <line x1="18" y1="6" x2="6" y2="18"/>
                        <line x1="6" y1="6" x2="18" y2="18"/>
                    </svg>
                </button>
            </div>
            <form id="serviceForm">
                <input type="hidden" id="serviceId">
                <div class="form-group">
                    <label for="serviceName">Nome do Serviço</label>
                    <input type="text" id="serviceName" required placeholder="Ex: Corte de Cabelo">
                </div>
                <div class="form-group">
                    <label for="serviceDescription">Descrição</label>
                    <textarea id="serviceDescription" rows="3" required placeholder="Descreva o serviço..."></textarea>
                </div>
                <div class="form-group">
                    <label for="servicePrice">Preço (R$)</label>
                    <input type="number" id="servicePrice" required step="0.01" min="0" placeholder="0,00">
                </div>
                <div class="form-group">
                    <label for="serviceDuration">Duração (minutos)</label>
                    <input type="number" id="serviceDuration" required min="15" step="15" placeholder="30">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-secondary" id="cancelServiceBtn">Cancelar</button>
                    <button type="submit" class="btn-primary">Salvar Serviço</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Delete Service Modal -->
    <div class="modal" id="deleteServiceModal">
        <div class="modal-content modal-small">
            <div class="modal-header">
                <h3>Excluir Serviço</h3>
                <button class="modal-close" id="closeDeleteServiceModal" aria-label="Fechar">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <line x1="18" y1="6" x2="6" y2="18"/>
                        <line x1="6" y1="6" x2="18" y2="18"/>
                    </svg>
                </button>
            </div>
            <div class="modal-body">
                <p>Tem certeza que deseja excluir o serviço <strong id="deleteServiceName"></strong>?</p>
                <p class="warning-text">Esta ação não pode ser desfeita.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-secondary" id="cancelDeleteServiceBtn">Cancelar</button>
                <button type="button" class="btn-danger" id="confirmDeleteServiceBtn">Excluir Serviço</button>
            </div>
        </div>
    </div>

    <script src="../../assets/js/servicos.js"></script>
</body>
</html>
