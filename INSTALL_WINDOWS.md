# 📦 Guia de Instalação Completo - Windows 10

## ✅ Pré-requisitos

Antes de começar, você precisa ter instalado:

1. **XAMPP** (Apache + MySQL + PHP)
2. **Node.js** (versão 18 ou superior)
3. **Visual Studio Code**
4. **Git** (opcional, mas recomendado)

---

## 📥 PASSO 1: Instalar XAMPP

### 1.1 Download do XAMPP

1. Acesse: https://www.apachefriends.org/download.html
2. Baixe a versão mais recente para Windows (8.2.x ou superior)
3. Execute o instalador `xampp-windows-x64-installer.exe`

### 1.2 Instalação

1. Clique em **Next**
2. Mantenha todos os componentes selecionados (Apache, MySQL, PHP, phpMyAdmin)
3. Escolha o diretório de instalação (recomendado: `C:\xampp`)
4. Clique em **Next** até finalizar
5. Desmarque "Learn more about Bitnami" e clique em **Finish**

### 1.3 Iniciar os Serviços

1. Abra o **XAMPP Control Panel** (busque no menu iniciar)
2. Clique em **Start** no Apache
3. Clique em **Start** no MySQL
4. Os botões devem ficar verdes quando iniciados

**⚠️ IMPORTANTE:** Se der erro de porta ocupada:
- Apache usa porta 80 (pode conflitar com Skype ou IIS)
- MySQL usa porta 3306
- Para mudar as portas, clique em **Config** ao lado de cada serviço

---

## 📥 PASSO 2: Baixar o Projeto

### Opção 1: Baixar ZIP do v0
1. Clique nos três pontos no canto superior direito da interface do v0
2. Selecione **"Download ZIP"**
3. Extraia o arquivo ZIP em uma pasta de sua escolha (ex: `C:\projetos\barber-system`)

### Opção 2: Via Git (se tiver)
\`\`\`bash
cd C:\projetos
git clone [URL_DO_REPOSITORIO]
cd barber-system
\`\`\`

---

## 📥 PASSO 3: Configurar o Backend PHP

### 3.1 Copiar Backend para XAMPP

1. Abra a pasta onde extraiu o projeto
2. Copie a pasta **`backend`** para `C:\xampp\htdocs\`
3. O caminho final deve ser: `C:\xampp\htdocs\backend\`

### 3.2 Criar o Banco de Dados

1. Abra seu navegador
2. Acesse: http://localhost/phpmyadmin
3. Clique em **"Novo"** na barra lateral esquerda
4. Nome do banco: `barber_system`
5. Collation: `utf8mb4_general_ci`
6. Clique em **"Criar"**

### 3.3 Importar o Schema SQL

1. No phpMyAdmin, clique no banco `barber_system` que você criou
2. Clique na aba **"Importar"**
3. Clique em **"Escolher arquivo"**
4. Navegue até a pasta do projeto e selecione: `database\schema.sql`
5. Clique em **"Executar"** no final da página
6. Você verá a mensagem: "Importação finalizada com sucesso"

### 3.4 Verificar Tabelas Criadas

No phpMyAdmin, você deve ver estas tabelas:
- users
- services
- appointments
- reviews
- notifications
- activity_logs
- barbers
- availability

### 3.5 Configurar a Conexão com Banco

1. No VS Code, abra o arquivo: `backend\config\database.php`
2. Verifique se as configurações estão assim:

\`\`\`php
private $host = 'localhost';
private $db_name = 'barber_system';
private $username = 'root';
private $password = ''; // deixe vazio se não configurou senha no MySQL
\`\`\`

**⚠️ Se você configurou senha no MySQL do XAMPP:**
- Altere a linha `private $password = 'SUA_SENHA';`

### 3.6 Testar o Backend

1. Abra o navegador
2. Acesse: http://localhost/backend/api/services.php
3. Você deve ver uma resposta JSON (mesmo que vazia): `{"success":true,"data":[]}`

Se aparecer erro, verifique:
- Apache está rodando no XAMPP Control Panel
- MySQL está rodando no XAMPP Control Panel
- O caminho está correto: `C:\xampp\htdocs\backend\`

---

## 📥 PASSO 4: Configurar o Frontend Next.js

### 4.1 Instalar Node.js

1. Acesse: https://nodejs.org/
2. Baixe a versão **LTS** (recomendada)
3. Execute o instalador e siga o wizard
4. Marque a opção "Automatically install necessary tools"

### 4.2 Verificar Instalação do Node

Abra o **Prompt de Comando** ou **PowerShell** e digite:

\`\`\`bash
node --version
npm --version
\`\`\`

Deve aparecer a versão instalada (ex: v18.17.0 ou superior)

### 4.3 Abrir Projeto no VS Code

1. Abra o **Visual Studio Code**
2. Clique em **File > Open Folder**
3. Navegue até a pasta do projeto e selecione-a
4. Clique em **"Selecionar pasta"**

### 4.4 Abrir Terminal Integrado

No VS Code:
1. Pressione `` Ctrl + ` `` (tecla acento grave) ou
2. Menu **Terminal > New Terminal**

### 4.5 Instalar Dependências

No terminal do VS Code, execute:

\`\`\`bash
npm install
\`\`\`

**⏱️ Isso vai demorar alguns minutos.** Aguarde até aparecer a mensagem de conclusão.

Se der erro, tente:
\`\`\`bash
npm install --legacy-peer-deps
\`\`\`

### 4.6 Configurar Variáveis de Ambiente

O sistema já está configurado para usar as APIs do Next.js, mas se você quiser usar o backend PHP:

1. Na raiz do projeto, crie um arquivo chamado `.env.local`
2. Adicione estas linhas:

\`\`\`env
NEXT_PUBLIC_API_URL=http://localhost/backend/api
\`\`\`

### 4.7 Rodar o Projeto

No terminal do VS Code, execute:

\`\`\`bash
npm run dev
\`\`\`

Aguarde até aparecer:
\`\`\`
✓ Ready in 3.2s
○ Local:   http://localhost:3000
\`\`\`

---

## 🚀 PASSO 5: Acessar o Sistema

### 5.1 Abrir no Navegador

Abra seu navegador e acesse: **http://localhost:3000**

Você verá a página inicial do sistema de barbearia!

### 5.2 Fazer Login com Usuários de Teste

O sistema já vem com usuários de demonstração:

**👤 Cliente:**
- Email: `cliente@barber.com`
- Senha: `123456`

**💈 Barbeiro:**
- Email: `barbeiro@barber.com`
- Senha: `123456`

**🔧 Administrador:**
- Email: `admin@barber.com`
- Senha: `123456`

---

## 🎯 PASSO 6: Usar o Sistema

### Como Cliente:
1. Faça login com o email de cliente
2. Acesse: http://localhost:3000/client
3. Crie um novo agendamento
4. Visualize seu histórico
5. Avalie o atendimento

### Como Barbeiro:
1. Faça login com o email de barbeiro
2. Acesse: http://localhost:3000/barber
3. Veja seus agendamentos do dia
4. Marque como concluído
5. Veja suas avaliações

### Como Administrador:
1. Faça login com o email de admin
2. Acesse: http://localhost:3000/admin
3. Gerencie clientes, barbeiros e serviços
4. Veja estatísticas e relatórios
5. Envie notificações

---

## 🔧 Troubleshooting (Solução de Problemas)

### Problema: Apache não inicia no XAMPP

**Causa:** Porta 80 ocupada (geralmente pelo Skype ou IIS)

**Solução:**
1. No XAMPP Control Panel, clique em **Config** do Apache
2. Selecione **httpd.conf**
3. Procure por `Listen 80` e mude para `Listen 8080`
4. Salve o arquivo
5. Reinicie o Apache
6. Acesse pelo navegador: http://localhost:8080/backend/api/services.php

### Problema: MySQL não inicia no XAMPP

**Solução:**
1. Verifique se já não existe outro MySQL rodando
2. Abra o Gerenciador de Tarefas (Ctrl + Shift + Esc)
3. Procure por `mysqld.exe` e finalize o processo
4. Tente iniciar novamente no XAMPP

### Problema: "Cannot find module" no Next.js

**Solução:**
\`\`\`bash
# Delete a pasta node_modules e o package-lock.json
rm -rf node_modules package-lock.json

# Reinstale as dependências
npm install
\`\`\`

### Problema: "Error: listen EADDRINUSE: address already in use :::3000"

**Causa:** Porta 3000 já está sendo usada

**Solução:**
\`\`\`bash
# Use outra porta
npm run dev -- -p 3001
\`\`\`

Acesse: http://localhost:3001

### Problema: Página em branco ou erro 500

**Solução:**
1. Abra o Console do navegador (F12)
2. Veja o erro específico na aba "Console"
3. No VS Code, veja o terminal onde o `npm run dev` está rodando
4. Procure por erros em vermelho

### Problema: CORS Error ao chamar API PHP

Se você optar por usar o backend PHP, pode ter erro de CORS.

**Solução:** Adicione no arquivo `backend/config/config.php`:

\`\`\`php
header('Access-Control-Allow-Origin: http://localhost:3000');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');
header('Access-Control-Allow-Credentials: true');

if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    http_response_code(200);
    exit();
}
\`\`\`

---

## 📝 Comandos Úteis

### Frontend (Next.js)

\`\`\`bash
# Instalar dependências
npm install

# Rodar em modo desenvolvimento
npm run dev

# Criar build de produção
npm run build

# Rodar em produção
npm start

# Limpar cache
npm cache clean --force
\`\`\`

### Backend (PHP)

\`\`\`bash
# Verificar versão do PHP
php --version

# Testar um arquivo PHP
php -f backend/api/services.php
\`\`\`

### XAMPP

\`\`\`bash
# Iniciar Apache
xampp_start

# Parar Apache
xampp_stop

# Logs do Apache
C:\xampp\apache\logs\error.log

# Logs do MySQL
C:\xampp\mysql\data\mysql_error.log
\`\`\`

---

## 🎨 Recursos Adicionais

### Acessar phpMyAdmin
http://localhost/phpmyadmin

### Ver logs do Apache
`C:\xampp\apache\logs\error.log`

### Ver logs do MySQL
`C:\xampp\mysql\data\mysql_error.log`

### Parar o servidor Next.js
No terminal onde está rodando, pressione: `Ctrl + C`

---

## 📞 Precisa de Ajuda?

Se algo não funcionar:

1. **Verifique os serviços:**
   - Apache e MySQL devem estar verdes no XAMPP Control Panel
   - `npm run dev` deve estar rodando sem erros

2. **Verifique os logs:**
   - Console do navegador (F12)
   - Terminal do VS Code onde o Next.js está rodando
   - Logs do Apache no XAMPP

3. **Teste as APIs:**
   - Backend PHP: http://localhost/backend/api/services.php
   - Frontend: http://localhost:3000

4. **Reinicie tudo:**
   - Pare o Apache e MySQL no XAMPP
   - Pressione Ctrl+C no terminal do Next.js
   - Inicie novamente

---

## ✅ Checklist Final

Antes de considerar a instalação completa, verifique:

- [ ] XAMPP Control Panel mostra Apache e MySQL em verde
- [ ] Acesso ao phpMyAdmin funciona (http://localhost/phpmyadmin)
- [ ] Banco `barber_system` existe e tem todas as tabelas
- [ ] Backend PHP responde (http://localhost/backend/api/services.php)
- [ ] `npm run dev` está rodando sem erros
- [ ] Site abre no navegador (http://localhost:3000)
- [ ] Consegue fazer login com usuários de teste
- [ ] Dashboards carregam corretamente

---

## 🎉 Pronto!

Se tudo estiver funcionando, você agora tem um sistema completo de gerenciamento de barbearia rodando na sua máquina!

**Próximos passos sugeridos:**
1. Explore todas as áreas (Cliente, Barbeiro, Admin)
2. Crie seus próprios serviços e barbeiros
3. Teste o fluxo completo de agendamento
4. Personalize as cores no `app/globals.css`
5. Adicione suas próprias funcionalidades

**Divirta-se! 🚀✂️**
