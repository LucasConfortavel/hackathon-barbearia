# Backend - Sistema de Barbearia

## Configuração

### 1. Banco de Dados

Importe o arquivo `database/schema.sql` no MySQL:

\`\`\`bash
mysql -u root -p < database/schema.sql
\`\`\`

Ou pelo phpMyAdmin:
1. Acesse phpMyAdmin
2. Crie um novo banco chamado `barber_system`
3. Importe o arquivo `schema.sql`

### 2. Configuração do PHP

Edite o arquivo `backend/config/database.php` com suas credenciais:

\`\`\`php
private $host = 'localhost';
private $db_name = 'barber_system';
private $username = 'seu_usuario';
private $password = 'sua_senha';
\`\`\`

### 3. Permissões

Certifique-se de que a pasta `backend/uploads/` tem permissão de escrita:

\`\`\`bash
chmod 755 backend/uploads/
\`\`\`

### 4. Servidor PHP

Execute o servidor PHP na pasta backend:

\`\`\`bash
cd backend
php -S localhost:8000
\`\`\`

## Endpoints Disponíveis

### Autenticação

- **POST** `/api/auth.php?action=login` - Login
- **POST** `/api/auth.php?action=register` - Registro
- **POST** `/api/auth.php?action=logout` - Logout
- **GET** `/api/auth.php?action=me` - Usuário atual
- **PUT** `/api/auth.php?action=update-profile` - Atualizar perfil
- **PUT** `/api/auth.php?action=change-password` - Alterar senha

## Credenciais Padrão

### Admin
- Email: admin@barber.com
- Senha: admin123

### Barbeiro 1
- Email: carlos@barber.com
- Senha: admin123

### Barbeiro 2
- Email: pedro@barber.com
- Senha: admin123

### Cliente
- Email: cliente@teste.com
- Senha: cliente123

## Segurança

- Senhas criptografadas com bcrypt
- Proteção contra SQL Injection usando PDO prepared statements
- Validação de dados de entrada
- Headers de segurança configurados
- Sessões seguras
- Logs de auditoria

## Estrutura de Pastas

\`\`\`
backend/
├── config/           # Configurações
│   ├── database.php  # Conexão com BD
│   └── config.php    # Configurações gerais
├── controllers/      # Controllers (API)
│   └── AuthController.php
├── models/           # Models (Database)
│   ├── User.php
│   ├── Barber.php
│   ├── Service.php
│   ├── Appointment.php
│   ├── Review.php
│   ├── Notification.php
│   └── ActivityLog.php
├── middleware/       # Middleware
│   ├── Auth.php
│   └── Validator.php
└── uploads/          # Arquivos enviados
