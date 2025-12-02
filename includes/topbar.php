<div class="topbar">
    <div class="topbar-left">
        <button class="mobile-menu-toggle" id="sidebarToggle">
            <i class="fas fa-bars"></i>
        </button>
        <h1 class="page-title">
            <?php
            $titles = [
                'dashboard.php' => 'Dashboard',
                'agendamentos.php' => 'Agendamentos',
                'clientes.php' => 'Clientes',
                'barbeiros.php' => 'Barbeiros',
                'servicos.php' => 'Serviços',
                'relatorios.php' => 'Relatórios',
                'financeiro.php' => 'Financeiro',
                'configuracoes.php' => 'Configurações'
            ];
            echo $titles[$currentPage] ?? 'Premium Barber';
            ?>
        </h1>
    </div>
    
    <div class="topbar-right">
        <button class="theme-toggle" id="themeToggle" title="Alternar tema">
            <i class="fas fa-moon"></i>
        </button>
        
        <button class="notification-btn" title="Notificações">
            <i class="fas fa-bell"></i>
            <span class="notification-badge"></span>
        </button>
        
        <a href="logout.php" class="btn btn-outline btn-sm">
            <i class="fas fa-sign-out-alt"></i>
            <span>Sair</span>
        </a>
    </div>
</div>
