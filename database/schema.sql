-- ====================================
-- SCHEMA COMPLETO - SISTEMA BARBEARIA
-- ====================================

-- Database
CREATE DATABASE IF NOT EXISTS barber_system CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE barber_system;

-- Tabela de Usuários (Base para todos os tipos)
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    role ENUM('client', 'barber', 'admin') NOT NULL DEFAULT 'client',
    avatar VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    is_active BOOLEAN DEFAULT TRUE,
    INDEX idx_email (email),
    INDEX idx_role (role)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabela de Barbeiros (Informações específicas)
CREATE TABLE barbers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    specialties TEXT,
    bio TEXT,
    experience_years INT,
    average_rating DECIMAL(3,2) DEFAULT 0.00,
    total_ratings INT DEFAULT 0,
    working_hours JSON,
    is_available BOOLEAN DEFAULT TRUE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_id (user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabela de Serviços
CREATE TABLE services (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    duration INT NOT NULL COMMENT 'Duração em minutos',
    price DECIMAL(10,2) NOT NULL,
    image VARCHAR(255),
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_active (is_active)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabela de Agendamentos
CREATE TABLE appointments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    client_id INT NOT NULL,
    barber_id INT NOT NULL,
    service_id INT NOT NULL,
    appointment_date DATE NOT NULL,
    appointment_time TIME NOT NULL,
    status ENUM('pending', 'confirmed', 'completed', 'cancelled') DEFAULT 'pending',
    cancellation_reason TEXT,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (client_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (barber_id) REFERENCES barbers(id) ON DELETE CASCADE,
    FOREIGN KEY (service_id) REFERENCES services(id) ON DELETE CASCADE,
    INDEX idx_client (client_id),
    INDEX idx_barber (barber_id),
    INDEX idx_date (appointment_date),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabela de Avaliações
CREATE TABLE reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    appointment_id INT NOT NULL,
    client_id INT NOT NULL,
    barber_id INT NOT NULL,
    rating INT NOT NULL CHECK (rating >= 1 AND rating <= 5),
    comment TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (appointment_id) REFERENCES appointments(id) ON DELETE CASCADE,
    FOREIGN KEY (client_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (barber_id) REFERENCES barbers(id) ON DELETE CASCADE,
    UNIQUE KEY unique_appointment_review (appointment_id),
    INDEX idx_barber (barber_id),
    INDEX idx_rating (rating)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabela de Notificações
CREATE TABLE notifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    type ENUM('appointment_confirmed', 'appointment_cancelled', 'appointment_reminder', 'new_review', 'profile_updated') NOT NULL,
    title VARCHAR(255) NOT NULL,
    message TEXT NOT NULL,
    is_read BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user (user_id),
    INDEX idx_read (is_read)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabela de Horários Disponíveis
CREATE TABLE available_schedules (
    id INT AUTO_INCREMENT PRIMARY KEY,
    barber_id INT NOT NULL,
    day_of_week ENUM('monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday') NOT NULL,
    start_time TIME NOT NULL,
    end_time TIME NOT NULL,
    is_active BOOLEAN DEFAULT TRUE,
    FOREIGN KEY (barber_id) REFERENCES barbers(id) ON DELETE CASCADE,
    INDEX idx_barber (barber_id),
    INDEX idx_day (day_of_week)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabela de Logs de Ações (Auditoria)
CREATE TABLE activity_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    action VARCHAR(100) NOT NULL,
    entity_type VARCHAR(50),
    entity_id INT,
    description TEXT,
    ip_address VARCHAR(45),
    user_agent TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_user (user_id),
    INDEX idx_action (action),
    INDEX idx_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabela de Configurações do Sistema
CREATE TABLE system_settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(100) UNIQUE NOT NULL,
    setting_value TEXT,
    setting_type VARCHAR(50),
    description TEXT,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_key (setting_key)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ====================================
-- DADOS INICIAIS (SEED)
-- ====================================

-- Inserir Admin Padrão (senha: admin123)
INSERT INTO users (name, email, password, role, phone) VALUES 
('Administrador', 'admin@barber.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', '11999999999');

-- Inserir Serviços Padrão
INSERT INTO services (name, description, duration, price, is_active) VALUES 
('Corte de Cabelo', 'Corte masculino tradicional ou moderno', 30, 35.00, TRUE),
('Barba', 'Aparar e modelar a barba', 20, 25.00, TRUE),
('Corte + Barba', 'Combo completo de corte e barba', 45, 50.00, TRUE),
('Corte Infantil', 'Corte especial para crianças', 25, 30.00, TRUE),
('Platinado', 'Descoloração completa dos cabelos', 120, 150.00, TRUE),
('Luzes', 'Mechas e luzes personalizadas', 90, 120.00, TRUE),
('Hidratação', 'Tratamento capilar profundo', 40, 45.00, TRUE),
('Sobrancelha', 'Design de sobrancelhas', 15, 20.00, TRUE);

-- Inserir Barbeiros Exemplo
INSERT INTO users (name, email, password, role, phone) VALUES 
('Carlos Silva', 'carlos@barber.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'barber', '11988888888'),
('Pedro Santos', 'pedro@barber.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'barber', '11977777777'),
('João Costa', 'joao@barber.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'barber', '11966666666');

INSERT INTO barbers (user_id, specialties, bio, experience_years, average_rating, is_available) VALUES 
(2, 'Cortes modernos, Degradê, Desenhos', 'Especialista em cortes modernos e desenhos artísticos. 8 anos de experiência.', 8, 4.8, TRUE),
(3, 'Barba, Cortes clássicos, Navalhado', 'Mestre em barbas e cortes tradicionais. Técnica refinada.', 12, 4.9, TRUE),
(4, 'Coloração, Luzes, Platinado', 'Especialista em colorimetria e transformações capilares.', 6, 4.7, TRUE);

-- Inserir Horários Disponíveis (Segunda a Sábado, 9h-18h)
INSERT INTO available_schedules (barber_id, day_of_week, start_time, end_time) VALUES 
-- Carlos Silva
(1, 'monday', '09:00:00', '18:00:00'),
(1, 'tuesday', '09:00:00', '18:00:00'),
(1, 'wednesday', '09:00:00', '18:00:00'),
(1, 'thursday', '09:00:00', '18:00:00'),
(1, 'friday', '09:00:00', '18:00:00'),
(1, 'saturday', '09:00:00', '16:00:00'),
-- Pedro Santos
(2, 'monday', '09:00:00', '18:00:00'),
(2, 'tuesday', '09:00:00', '18:00:00'),
(2, 'wednesday', '09:00:00', '18:00:00'),
(2, 'thursday', '09:00:00', '18:00:00'),
(2, 'friday', '09:00:00', '18:00:00'),
(2, 'saturday', '09:00:00', '16:00:00'),
-- João Costa
(3, 'tuesday', '10:00:00', '19:00:00'),
(3, 'wednesday', '10:00:00', '19:00:00'),
(3, 'thursday', '10:00:00', '19:00:00'),
(3, 'friday', '10:00:00', '19:00:00'),
(3, 'saturday', '09:00:00', '16:00:00');

-- Inserir Cliente Exemplo (senha: cliente123)
INSERT INTO users (name, email, password, role, phone) VALUES 
('Cliente Teste', 'cliente@teste.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'client', '11955555555');

-- Configurações do Sistema
INSERT INTO system_settings (setting_key, setting_value, setting_type, description) VALUES 
('business_name', 'Elite Barber Shop', 'string', 'Nome da barbearia'),
('business_email', 'contato@elitebarber.com', 'string', 'Email de contato'),
('business_phone', '(11) 3000-0000', 'string', 'Telefone de contato'),
('business_address', 'Rua das Flores, 123 - Centro', 'string', 'Endereço da barbearia'),
('slot_duration', '30', 'integer', 'Duração do slot de agendamento em minutos'),
('cancel_hours_limit', '24', 'integer', 'Horas mínimas para cancelamento'),
('enable_notifications', 'true', 'boolean', 'Habilitar notificações'),
('theme_mode', 'dark', 'string', 'Tema padrão do sistema');

-- ====================================
-- VIEWS ÚTEIS
-- ====================================

-- View de Estatísticas de Barbeiros
CREATE OR REPLACE VIEW barber_stats AS
SELECT 
    b.id,
    u.name,
    b.average_rating,
    b.total_ratings,
    COUNT(DISTINCT a.id) as total_appointments,
    SUM(CASE WHEN a.status = 'completed' THEN 1 ELSE 0 END) as completed_appointments,
    SUM(CASE WHEN a.status = 'cancelled' THEN 1 ELSE 0 END) as cancelled_appointments
FROM barbers b
JOIN users u ON b.user_id = u.id
LEFT JOIN appointments a ON b.id = a.barber_id
GROUP BY b.id;

-- View de Próximos Agendamentos
CREATE OR REPLACE VIEW upcoming_appointments AS
SELECT 
    a.id,
    a.appointment_date,
    a.appointment_time,
    a.status,
    c.name as client_name,
    c.email as client_email,
    c.phone as client_phone,
    u.name as barber_name,
    s.name as service_name,
    s.duration,
    s.price
FROM appointments a
JOIN users c ON a.client_id = c.id
JOIN barbers b ON a.barber_id = b.id
JOIN users u ON b.user_id = u.id
JOIN services s ON a.service_id = s.id
WHERE a.appointment_date >= CURDATE()
ORDER BY a.appointment_date, a.appointment_time;
