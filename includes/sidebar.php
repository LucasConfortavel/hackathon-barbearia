<?php
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<aside class="sidebar">
    <div class="sidebar-header">
        <div class="logo">
            <i class="fas fa-cut"></i>
            <span>Premium Barber</span>
        </div>
    </div>
    
    <nav class="sidebar-nav">
        <div class="nav-section">
            <div class="nav-section-title">Menu Principal</div>
            <a href="dashboard.php" class="nav-link <?php echo $currentPage === 'dashboard.php' ? 'active' : ''; ?>">
                <i class="fas fa-home"></i>
                <span>Dashboard</span>
            </a>
            <a href="agendamentos.php" class="nav-link <?php echo $currentPage === 'agendamentos.php' ? 'active' : ''; ?>">
                <i class="fas fa-calendar-alt"></i>
                <span>Agendamentos</span>
            </a>
            
            <?php if (isAdmin()): ?>
            <a href="clientes.php" class="nav-link <?php echo $currentPage === 'clientes.php' ? 'active' : ''; ?>">
                <i class="fas fa-users"></i>
                <span>Clientes</span>
            </a>
            <a href="barbeiros.php" class="nav-link <?php echo $currentPage === 'barbeiros.php' ? 'active' : ''; ?>">
                <i class="fas fa-user-tie"></i>
                <span>Barbeiros</span>
            </a>
            <a href="servicos.php" class="nav-link <?php echo $currentPage === 'servicos.php' ? 'active' : ''; ?>">
                <i class="fas fa-cut"></i>
                <span>Serviços</span>
            </a>
            <?php endif; ?>
        </div>
        
        <?php if (isAdmin()): ?>
        <div class="nav-section">
            <div class="nav-section-title">Administração</div>
            <a href="relatorios.php" class="nav-link <?php echo $currentPage === 'relatorios.php' ? 'active' : ''; ?>">
                <i class="fas fa-chart-bar"></i>
                <span>Relatórios</span>
            </a>
            <a href="financeiro.php" class="nav-link <?php echo $currentPage === 'financeiro.php' ? 'active' : ''; ?>">
                <i class="fas fa-dollar-sign"></i>
                <span>Financeiro</span>
            </a>
            <a href="configuracoes.php" class="nav-link <?php echo $currentPage === 'configuracoes.php' ? 'active' : ''; ?>">
                <i class="fas fa-cog"></i>
                <span>Configurações</span>
            </a>
        </div>
        <?php endif; ?>
    </nav>
    
    <div class="sidebar-footer">
        <div class="user-profile">
            <div class="user-avatar">
                <?php echo strtoupper(substr($user['nome'], 0, 2)); ?>
            </div>
            <div class="user-info">
                <span class="user-name"><?php echo htmlspecialchars($user['nome']); ?></span>
                <span class="user-role"><?php echo ucfirst($user['tipo']); ?></span>
            </div>
            <i class="fas fa-chevron-down"></i>
        </div>
    </div>
</aside>
