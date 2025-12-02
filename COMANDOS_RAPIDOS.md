# ⚡ Comandos Rápidos - Referência

## 🚀 Iniciar o Sistema

### 1. Iniciar XAMPP
1. Abra o **XAMPP Control Panel**
2. Clique em **Start** no Apache
3. Clique em **Start** no MySQL

### 2. Iniciar Next.js
No terminal do VS Code:
\`\`\`bash
npm run dev
\`\`\`

### 3. Acessar o Sistema
Abra o navegador: **http://localhost:3000**

---

## 🛑 Parar o Sistema

### Parar Next.js
No terminal onde está rodando, pressione: **Ctrl + C**

### Parar XAMPP
No XAMPP Control Panel:
- Clique em **Stop** no Apache
- Clique em **Stop** no MySQL

---

## 👥 Usuários de Teste

**Cliente:**
- Email: `cliente@barber.com`
- Senha: `123456`
- URL: http://localhost:3000/client

**Barbeiro:**
- Email: `barbeiro@barber.com`
- Senha: `123456`
- URL: http://localhost:3000/barber

**Administrador:**
- Email: `admin@barber.com`
- Senha: `123456`
- URL: http://localhost:3000/admin

---

## 🔗 URLs Importantes

| Serviço | URL |
|---------|-----|
| Sistema Principal | http://localhost:3000 |
| phpMyAdmin | http://localhost/phpmyadmin |
| Backend API PHP | http://localhost/backend/api |
| Login | http://localhost:3000/login |
| Registro | http://localhost:3000/register |

---

## 🐛 Erros Comuns - Soluções Rápidas

### Apache não inicia
\`\`\`
Solução: Mude a porta no httpd.conf de 80 para 8080
\`\`\`

### MySQL não inicia
\`\`\`
Solução: Mate processos mysqld.exe no Gerenciador de Tarefas
\`\`\`

### Porta 3000 ocupada
\`\`\`bash
npm run dev -- -p 3001
# Acesse: http://localhost:3001
\`\`\`

### Erro ao instalar dependências
\`\`\`bash
npm cache clean --force
npm install --legacy-peer-deps
\`\`\`

### Página em branco
\`\`\`
Solução: 
1. Abra F12 (Console do navegador)
2. Veja o erro específico
3. Verifique o terminal do npm run dev
\`\`\`

---

## 📦 Reinstalar Dependências

\`\`\`bash
# 1. Deletar node_modules e cache
rm -rf node_modules package-lock.json

# 2. Reinstalar
npm install

# 3. Rodar novamente
npm run dev
\`\`\`

---

## 🗄️ Resetar Banco de Dados

1. Acesse: http://localhost/phpmyadmin
2. Clique no banco `barber_system`
3. Clique em **"Operações"**
4. Role até **"Remover banco de dados"**
5. Clique em **"Eliminar"**
6. Crie novamente e importe o `schema.sql`

---

## 📊 Ver Logs

### Logs do Next.js
\`\`\`
Aparece no terminal onde você rodou npm run dev
\`\`\`

### Logs do Apache
\`\`\`
C:\xampp\apache\logs\error.log
\`\`\`

### Logs do MySQL
\`\`\`
C:\xampp\mysql\data\mysql_error.log
\`\`\`

### Console do Navegador
\`\`\`
Pressione F12 > Aba "Console"
\`\`\`

---

## 🎨 Customizar o Sistema

### Mudar cores do tema
Edite: `app/globals.css`

### Adicionar novos serviços
Acesse: http://localhost:3000/admin > Serviços

### Adicionar novos barbeiros
Acesse: http://localhost:3000/admin > Barbeiros

---

## 💾 Backup do Banco

1. Acesse phpMyAdmin: http://localhost/phpmyadmin
2. Clique no banco `barber_system`
3. Clique em **"Exportar"**
4. Escolha **"Rápido"** e formato **SQL**
5. Clique em **"Executar"**
6. Arquivo será baixado automaticamente

---

## 🔄 Atualizar o Projeto

Se baixar uma nova versão:

\`\`\`bash
# 1. Parar o servidor (Ctrl+C)

# 2. Fazer backup do banco de dados (ver acima)

# 3. Atualizar dependências
npm install

# 4. Rodar novamente
npm run dev
\`\`\`

---

## ⌨️ Atalhos Úteis no VS Code

| Atalho | Função |
|--------|--------|
| Ctrl + ` | Abrir/Fechar Terminal |
| Ctrl + P | Buscar arquivo |
| Ctrl + Shift + P | Paleta de comandos |
| Ctrl + B | Mostrar/Ocultar sidebar |
| F5 | Iniciar debug |
| Ctrl + / | Comentar linha |

---

## 🎯 Fluxo Completo de Teste

1. **Login como Admin** (admin@barber.com)
2. **Criar um novo serviço** (ex: Corte + Barba - R$ 50,00)
3. **Criar um novo barbeiro** (nome, email, horários)
4. **Logout**
5. **Login como Cliente** (cliente@barber.com)
6. **Fazer um agendamento** (escolher serviço, barbeiro, data/hora)
7. **Logout**
8. **Login como Barbeiro** (barbeiro@barber.com)
9. **Ver agendamento na agenda**
10. **Marcar como concluído**
11. **Logout**
12. **Login como Cliente novamente**
13. **Avaliar o atendimento** (dar nota e comentário)
14. **Ver histórico de agendamentos**

---

## 📞 Checklist Antes de Apresentar

- [ ] XAMPP está rodando (Apache e MySQL verdes)
- [ ] Banco de dados importado corretamente
- [ ] `npm run dev` rodando sem erros
- [ ] Site abre no navegador
- [ ] Login funciona para todos os tipos de usuário
- [ ] Agendamentos são criados e aparecem no dashboard
- [ ] Gráficos e estatísticas carregam
- [ ] Tema escuro/claro funciona
- [ ] Notificações aparecem
- [ ] Sistema está responsivo (teste no mobile com F12 > Toggle device toolbar)

---

**💡 Dica:** Salve este arquivo e mantenha aberto para consulta rápida!
