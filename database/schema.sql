-- Criação do banco de dados
CREATE DATABASE IF NOT EXISTS premium_barber CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE premium_barber;

-- Tabela de usuários
CREATE TABLE IF NOT EXISTS usuarios (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    senha VARCHAR(255) NOT NULL,
    telefone VARCHAR(20),
    tipo ENUM('admin', 'barbeiro', 'cliente') DEFAULT 'cliente',
    ativo BOOLEAN DEFAULT TRUE,
    foto VARCHAR(255),
    data_cadastro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    ultima_atualizacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_tipo (tipo)
) ENGINE=InnoDB;

-- Tabela de barbeiros
CREATE TABLE IF NOT EXISTS barbeiros (
    id INT PRIMARY KEY AUTO_INCREMENT,
    usuario_id INT NOT NULL,
    especialidade VARCHAR(200),
    comissao DECIMAL(5,2) DEFAULT 50.00,
    horario_inicio TIME DEFAULT '09:00:00',
    horario_fim TIME DEFAULT '18:00:00',
    dias_trabalho SET('seg','ter','qua','qui','sex','sab','dom') DEFAULT 'seg,ter,qua,qui,sex,sab',
    avaliacao DECIMAL(3,2) DEFAULT 0.00,
    total_atendimentos INT DEFAULT 0,
    ativo BOOLEAN DEFAULT TRUE,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE,
    INDEX idx_ativo (ativo)
) ENGINE=InnoDB;

-- Tabela de serviços
CREATE TABLE IF NOT EXISTS servicos (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nome VARCHAR(100) NOT NULL,
    descricao TEXT,
    preco DECIMAL(10,2) NOT NULL,
    duracao INT NOT NULL COMMENT 'Duração em minutos',
    imagem VARCHAR(255),
    ativo BOOLEAN DEFAULT TRUE,
    data_cadastro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_ativo (ativo)
) ENGINE=InnoDB;

-- Tabela de agendamentos
CREATE TABLE IF NOT EXISTS agendamentos (
    id INT PRIMARY KEY AUTO_INCREMENT,
    cliente_id INT NOT NULL,
    barbeiro_id INT NOT NULL,
    servico_id INT NOT NULL,
    data_agendamento DATE NOT NULL,
    hora_inicio TIME NOT NULL,
    hora_fim TIME NOT NULL,
    status ENUM('pendente', 'confirmado', 'em_andamento', 'concluido', 'cancelado') DEFAULT 'pendente',
    valor DECIMAL(10,2) NOT NULL,
    observacoes TEXT,
    avaliacao INT CHECK (avaliacao BETWEEN 1 AND 5),
    comentario TEXT,
    data_cadastro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    data_atualizacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (cliente_id) REFERENCES usuarios(id) ON DELETE CASCADE,
    FOREIGN KEY (barbeiro_id) REFERENCES barbeiros(id) ON DELETE CASCADE,
    FOREIGN KEY (servico_id) REFERENCES servicos(id) ON DELETE CASCADE,
    INDEX idx_data (data_agendamento),
    INDEX idx_status (status),
    INDEX idx_barbeiro_data (barbeiro_id, data_agendamento)
) ENGINE=InnoDB;

-- Tabela de pagamentos
CREATE TABLE IF NOT EXISTS pagamentos (
    id INT PRIMARY KEY AUTO_INCREMENT,
    agendamento_id INT NOT NULL,
    valor DECIMAL(10,2) NOT NULL,
    metodo_pagamento ENUM('dinheiro', 'cartao_credito', 'cartao_debito', 'pix', 'outro') NOT NULL,
    status ENUM('pendente', 'pago', 'cancelado') DEFAULT 'pendente',
    data_pagamento TIMESTAMP NULL,
    data_cadastro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (agendamento_id) REFERENCES agendamentos(id) ON DELETE CASCADE,
    INDEX idx_status (status)
) ENGINE=InnoDB;

-- Inserir usuário admin padrão (senha: admin123)
INSERT INTO usuarios (nome, email, senha, telefone, tipo) VALUES 
('Administrador', 'admin@premiumbarber.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '(67) 99999-9999', 'admin');

-- Inserir serviços padrão
INSERT INTO servicos (nome, descricao, preco, duracao) VALUES
('Corte Masculino', 'Corte de cabelo masculino tradicional', 35.00, 30),
('Barba', 'Aparar e modelar barba', 25.00, 20),
('Corte + Barba', 'Combo completo de corte e barba', 55.00, 50),
('Sobrancelha', 'Design e limpeza de sobrancelhas', 15.00, 15),
('Hidratação Capilar', 'Tratamento de hidratação profunda', 45.00, 40),
('Platinado', 'Descoloração completa', 120.00, 120);
