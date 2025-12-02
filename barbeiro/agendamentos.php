
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agendamentos - Premium Barber</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/agendamento.css">
</head>
<body>
    <div class="dashboard">
        <?php include 'includes/sidebar.php'; ?>
        
        <div class="main-content">
            <?php include 'includes/topbar.php'; ?>


            <!-- CONTEÚDO -->
            <div class="content">
                <!-- FILTROS E AÇÕES -->
                <div class="actions-bar">
                    <button class="btn-novo-agendamento" id="btnNovoAgendamento">
                        <span class="btn-icon">+</span>
                        Novo Agendamento
                    </button>
                    <div class="filtros">
                        <input type="date" id="filterDate" class="filter-input" placeholder="Filtrar por data">
                        <select id="filterStatus" class="filter-input">
                            <option value="">Todos os status</option>
                            <option value="confirmado">Confirmado</option>
                            <option value="pendente">Pendente</option>
                            <option value="cancelado">Cancelado</option>
                            <option value="concluido">Concluído</option>
                        </select>
                    </div>
                </div>

                <!-- TABELA DE AGENDAMENTOS -->
                <div class="table-container">
                    <table class="schedules-table">
                        <thead>
                            <tr>
                                <th>Cliente</th>
                                <th>Data</th>
                                <th>Horário</th>
                                <th>Serviço</th>
                                <th>Valor</th>
                                <th>Status</th>
                                <th>Ações</th>
                            </tr>
                        </thead>
                        <tbody id="scheduleTableBody">
                            <!-- Dados serão carregados aqui via JavaScript -->
                        </tbody>
                    </table>
                    <div id="emptyState" class="empty-state">
                        <div class="empty-icon">📅</div>
                        <p class="empty-title">Nenhum agendamento</p>
                        <p class="empty-text">Quando houver agendamentos, eles aparecerão aqui.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL NOVO AGENDAMENTO -->
    <div id="modalNovoAgendamento" class="modal hidden">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Novo Agendamento</h2>
                <button class="modal-close" id="closeModal">&times;</button>
            </div>
            <form id="formAgendamento" class="modal-form">
                <div class="form-group">
                    <label for="cliente">Cliente</label>
                    <input type="text" id="cliente" name="cliente" required>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="data">Data</label>
                        <input type="date" id="data" name="data" required>
                    </div>
                    <div class="form-group">
                        <label for="horario">Horário</label>
                        <input type="time" id="horario" name="horario" required>
                    </div>
                </div>
                <div class="form-group">
                    <label for="servico">Serviço</label>
                    <select id="servico" name="servico" required>
                        <option value="">Selecione um serviço</option>
                        <option value="Corte">Corte</option>
                        <option value="Barba">Barba</option>
                        <option value="Corte + Barba">Corte + Barba</option>
                        <option value="Pigmentação">Pigmentação</option>
                        <option value="Limpeza">Limpeza</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="valor">Valor</label>
                    <input type="number" id="valor" name="valor" step="0.01" required>
                </div>
                <div class="form-group">
                    <label for="status">Status</label>
                    <select id="status" name="status" required>
                        <option value="pendente">Pendente</option>
                        <option value="confirmado">Confirmado</option>
                        <option value="concluido">Concluído</option>
                    </select>
                </div>
                <div class="form-actions">
                    <button type="button" class="btn-cancel" id="cancelBtn">Cancelar</button>
                    <button type="submit" class="btn-submit">Salvar Agendamento</button>
                </div>
            </form>
        </div>
    </div>

    <script src="js/agendamento.js"></script>
</body>
</html>
