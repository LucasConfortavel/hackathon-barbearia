# Guia de Instalação - Sistema de Gerenciamento de Barbearia

## Requisitos do Sistema

### Backend (PHP)
- PHP 7.4 ou superior
- MySQL 5.7 ou superior
- Extensões PHP necessárias:
  - PDO
  - pdo_mysql
  - json
  - session
- Apache/Nginx com mod_rewrite habilitado

### Frontend (Next.js)
- Node.js 18.x ou superior
- npm ou yarn

## Passo 1: Configuração do Banco de Dados

1. Crie um banco de dados MySQL:
\`\`\`sql
CREATE DATABASE barber_system CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
\`\`\`

2. Importe o schema do banco de dados:
\`\`\`bash
mysql -u seu_usuario -p barber_system < database/schema.sql
\`\`\`

3. Verifique se todas as tabelas foram criadas:
\`\`\`sql
USE barber_system;
SHOW TABLES;
\`\`\`

Você deve ver as seguintes tabelas:
- users
- services
- appointments
- reviews
- notifications
- activity_logs

## Passo 2: Configuração do Backend PHP

1. Navegue até a pasta do backend:
\`\`\`bash
cd backend
\`\`\`

2. Configure o arquivo de conexão com o banco de dados:
Edite `config/database.php` e ajuste as credenciais:
\`\`\`php
private $host = 'localhost';
private $db_name = 'barber_system';
private $username = 'seu_usuario';
private $password = 'sua_senha';
\`\`\`

3. Configure as variáveis de ambiente:
Edite `config/config.php` e ajuste:
\`\`\`php
define('JWT_SECRET', 'sua_chave_secreta_super_segura_aqui');
define('FRONTEND_URL', 'http://localhost:3000');
\`\`\`

4. Configure o servidor web:

**Para Apache:**
- O arquivo `.htaccess` já está configurado
- Certifique-se de que mod_rewrite está habilitado:
\`\`\`bash
sudo a2enmod rewrite
sudo systemctl restart apache2
\`\`\`

**Para Nginx:**
Adicione ao seu arquivo de configuração:
\`\`\`nginx
location /api {
    try_files $uri $uri/ /index.php?$query_string;
}

location ~ \.php$ {
    fastcgi_pass unix:/var/run/php/php7.4-fpm.sock;
    fastcgi_index index.php;
    fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
    include fastcgi_params;
}
\`\`\`

5. Configure as permissões:
\`\`\`bash
chmod -R 755 backend/
chmod -R 777 backend/logs/ # Se você criar uma pasta de logs
\`\`\`

## Passo 3: Configuração do Frontend Next.js

1. Navegue até a raiz do projeto:
\`\`\`bash
cd ..
\`\`\`

2. Instale as dependências:
\`\`\`bash
npm install
# ou
yarn install
\`\`\`

3. Configure as variáveis de ambiente:
Crie um arquivo `.env.local` na raiz do projeto:
\`\`\`env
NEXT_PUBLIC_API_URL=http://localhost/backend/api
\`\`\`

Se o seu backend PHP estiver em uma porta diferente ou caminho diferente, ajuste a URL acima.

## Passo 4: Executar o Sistema

### Iniciar o Backend

1. Certifique-se de que o Apache/Nginx está rodando:
\`\`\`bash
# Apache
sudo systemctl start apache2
sudo systemctl status apache2

# Nginx
sudo systemctl start nginx
sudo systemctl status nginx
\`\`\`

2. Teste o backend acessando:
\`\`\`
http://localhost/backend/api/health.php
\`\`\`

Você deve ver uma resposta JSON confirmando que o backend está funcionando.

### Iniciar o Frontend

1. Execute o servidor de desenvolvimento Next.js:
\`\`\`bash
npm run dev
# ou
yarn dev
\`\`\`

2. Acesse o sistema em:
\`\`\`
http://localhost:3000
\`\`\`

## Passo 5: Criar Usuário Administrador Inicial

Execute este SQL no banco de dados para criar o primeiro admin:

\`\`\`sql
INSERT INTO users (name, email, phone, password, role, created_at) 
VALUES (
    'Administrador', 
    'admin@barber.com', 
    '(11) 99999-9999', 
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', -- senha: password
    'admin', 
    NOW()
);
\`\`\`

**Credenciais de acesso:**
- Email: admin@barber.com
- Senha: password

**IMPORTANTE:** Altere esta senha após o primeiro login!

## Passo 6: Popular o Banco com Dados de Teste (Opcional)

Execute este SQL para criar dados de exemplo:

\`\`\`sql
-- Inserir serviços
INSERT INTO services (name, description, price, duration) VALUES
('Corte Tradicional', 'Corte de cabelo masculino tradicional', 40.00, 30),
('Barba', 'Modelagem e acabamento de barba', 30.00, 20),
('Corte + Barba', 'Combo completo de corte e barba', 60.00, 45),
('Corte Degradê', 'Corte degradê moderno', 50.00, 35),
('Platinado', 'Coloração platinada completa', 150.00, 120);

-- Inserir barbeiros de teste
INSERT INTO users (name, email, phone, password, role, specialty, created_at) VALUES
('Carlos Silva', 'carlos@barber.com', '(11) 98888-8888', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'barber', 'Especialista em cortes modernos e degradê', NOW()),
('João Santos', 'joao@barber.com', '(11) 97777-7777', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'barber', 'Expert em barbas e acabamentos', NOW());

-- Inserir clientes de teste
INSERT INTO users (name, email, phone, password, role, created_at) VALUES
('Pedro Oliveira', 'pedro@email.com', '(11) 96666-6666', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'client', NOW()),
('Lucas Costa', 'lucas@email.com', '(11) 95555-5555', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'client', NOW());
\`\`\`

Todos os usuários de teste têm a senha: **password**

## Passo 7: Testar Funcionalidades

### Teste como Cliente:
1. Faça login com: pedro@email.com / password
2. Crie um novo agendamento
3. Visualize o histórico
4. Edite o perfil

### Teste como Barbeiro:
1. Faça login com: carlos@barber.com / password
2. Visualize a agenda do dia
3. Marque atendimentos como concluídos
4. Veja as avaliações recebidas

### Teste como Admin:
1. Faça login com: admin@barber.com / password
2. Acesse o dashboard com estatísticas
3. Gerencie clientes, barbeiros e serviços
4. Visualize os logs do sistema
5. Envie notificações

## Solução de Problemas Comuns

### Erro: "Cannot connect to database"
- Verifique as credenciais em `backend/config/database.php`
- Certifique-se de que o MySQL está rodando
- Verifique se o banco de dados foi criado

### Erro: "404 Not Found" no backend
- Verifique se mod_rewrite está habilitado (Apache)
- Verifique a configuração do .htaccess
- Confira o caminho da API no frontend (.env.local)

### Erro: "CORS Policy" no navegador
- Verifique se `FRONTEND_URL` está correto em `backend/config/config.php`
- Limpe o cache do navegador
- Verifique os headers CORS no PHP

### Frontend não conecta com o Backend
- Confirme que `NEXT_PUBLIC_API_URL` está correto no `.env.local`
- Teste a URL do backend diretamente no navegador
- Verifique o console do navegador para erros de rede

## Estrutura de Diretórios

\`\`\`
barber-system/
├── backend/
│   ├── api/              # Endpoints da API
│   ├── config/           # Configurações e conexão DB
│   ├── middleware/       # Autenticação e validação
│   ├── models/           # Modelos de dados
│   └── .htaccess         # Configuração Apache
├── database/
│   └── schema.sql        # Schema do banco de dados
├── app/                  # Páginas Next.js
├── components/           # Componentes React
├── contexts/             # Contextos React (Auth, etc)
├── hooks/                # Custom hooks
├── lib/                  # Utilitários
└── public/               # Arquivos estáticos
\`\`\`

## Segurança

### Após a Instalação:

1. **Altere todas as senhas padrão**
2. **Mude a JWT_SECRET** em `config/config.php`
3. **Configure HTTPS** em produção
4. **Restrinja permissões de arquivos**:
\`\`\`bash
chmod 644 backend/config/*.php
chmod 600 backend/.htaccess
\`\`\`
5. **Desabilite exibição de erros** em produção (php.ini):
\`\`\`ini
display_errors = Off
log_errors = On
\`\`\`

## Deploy em Produção

### Backend (PHP):
1. Faça upload dos arquivos para o servidor
2. Configure o domínio/subdomínio
3. Instale certificado SSL
4. Ajuste permissões de arquivos
5. Atualize config.php com URLs de produção

### Frontend (Next.js):
1. Build da aplicação:
\`\`\`bash
npm run build
\`\`\`

2. Deploy na Vercel (recomendado):
\`\`\`bash
vercel --prod
\`\`\`

Ou configure em outro servidor Node.js:
\`\`\`bash
npm start
\`\`\`

## Suporte

Para dúvidas ou problemas:
1. Verifique os logs do PHP (geralmente em `/var/log/apache2/error.log`)
2. Verifique o console do navegador
3. Revise este guia de instalação
4. Verifique a documentação do Next.js: https://nextjs.org/docs

## Atualizações Futuras

Para atualizar o sistema:
1. Faça backup do banco de dados
2. Faça backup dos arquivos
3. Substitua os arquivos novos
4. Execute migrações SQL se necessário
5. Limpe o cache

---

**Versão:** 1.0.0  
**Data:** 2024  
**Sistema desenvolvido para competição**
