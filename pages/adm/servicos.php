<?php

require_once '../../config/database.php';
require_once '../../config/auth.php';

requireLogin();

$user = getUser();
$db = getDB();

?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Serviços - Premium Barber</title>
    <link rel="stylesheet" href="../../assets/css/agendamentos.css">
    <link rel="stylesheet" href="../../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    
    
    <!-- Main Content -->
    <?php include '../../includes/sidebar_adm.php'; ?>
    
    <main class="main-content">
        <?php include '../../includes/topbar.php'; ?>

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
                    <div class="stat-value" id="totalServices">0</div>
                    <div class="stat-trend positive">4 ativos</div>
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
                    <div class="stat-value" style="font-size: 20px;">Corte + Barba</div>
                    <div class="stat-trend positive">45% dos agendamentos</div>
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
                    <div class="stat-value" style="font-size: 24px;">R$ 75,00</div>
                    <div class="stat-trend positive">+18% este mês</div>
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

            <div class="services-grid" id="servicesGrid">
                <!-- Services will be generated here -->
            </div>
        </section>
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
