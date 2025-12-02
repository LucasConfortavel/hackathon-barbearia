# ❓ Perguntas Frequentes (FAQ)

## Instalação e Configuração

### 1. Preciso instalar o Git?
Não é obrigatório. Você pode baixar o projeto direto pelo v0 usando "Download ZIP".

### 2. Qual versão do Node.js devo usar?
Recomendamos a versão LTS mais recente (18.x ou 20.x). Versões anteriores podem não funcionar.

### 3. Posso usar outro servidor além do XAMPP?
Sim! Você pode usar WAMP, Laragon ou qualquer outro servidor que tenha Apache, PHP 7.4+ e MySQL 5.7+.

### 4. Preciso configurar senha no MySQL?
Por padrão, o XAMPP não tem senha no MySQL. Se você configurar uma, lembre-se de atualizar o arquivo `backend/config/database.php`.

---

## Banco de Dados

### 5. O que fazer se a importação do SQL falhar?
1. Verifique se o banco `barber_system` foi criado
2. Tente importar em partes (copie e cole queries no SQL do phpMyAdmin)
3. Verifique se não há caracteres especiais causando erro

### 6. Como adicionar mais usuários de teste?
Você pode:
- Usar a página de registro (http://localhost:3000/register)
- Inserir diretamente pelo phpMyAdmin na tabela `users`
- Usar o painel admin para criar barbeiros

### 7. Como resetar o banco de dados?
1. Acesse phpMyAdmin
2. Clique no banco `barber_system`
3. Selecione todas as tabelas
4. Clique em "Eliminar"
5. Importe o `schema.sql` novamente

---

## Funcionalidades

### 8. Por que não consigo fazer agendamentos?
Verifique:
- Existe pelo menos um barbeiro cadastrado
- Existe pelo menos um serviço cadastrado
- O barbeiro tem horários de disponibilidade configurados

### 9. Como adicionar mais serviços?
1. Faça login como admin (admin@barber.com)
2. Acesse http://localhost:3000/admin/services
3. Clique em "Adicionar Serviço"

### 10. Como mudar os horários de atendimento?
Atualmente, os horários são das 8h às 18h. Para mudar:
1. Edite o arquivo `app/client/appointments/new/page.tsx`
2. Procure por `generateTimeSlots(8, 18)`
3. Altere os números para o horário desejado

---

## Erros e Problemas

### 11. "Cannot connect to MySQL server"
**Soluções:**
1. Verifique se o MySQL está rodando no XAMPP (botão verde)
2. Teste a conexão no phpMyAdmin
3. Verifique as credenciais em `backend/config/database.php`

### 12. "Error: listen EADDRINUSE"
**Causa:** Porta 3000 já está em uso

**Solução:**
\`\`\`bash
# Encontre o processo na porta 3000
netstat -ano | findstr :3000

# Mate o processo (substitua PID pelo número encontrado)
taskkill /PID [número] /F

# Ou use outra porta
npm run dev -- -p 3001
\`\`\`

### 13. Página fica carregando infinitamente
**Possíveis causas:**
1. Backend não está respondendo
2. API retorna erro
3. Problema de CORS

**Soluções:**
1. Abra o Console do navegador (F12)
2. Veja o erro específico
3. Verifique se o backend PHP responde: http://localhost/backend/api/services.php

### 14. "Module not found" ou erro de importação
**Solução:**
\`\`\`bash
# Limpe o cache e reinstale
npm cache clean --force
rm -rf node_modules package-lock.json .next
npm install
npm run dev
\`\`\`

### 15. Estilização quebrada ou sem CSS
**Soluções:**
1. Limpe o cache do Next.js: `rm -rf .next`
2. Reinicie o servidor: `npm run dev`
3. Force refresh no navegador: `Ctrl + Shift + R`

---

## Performance e Otimização

### 16. O sistema está lento
**Dicas:**
1. Feche programas pesados enquanto desenvolve
2. Use `npm run build` e depois `npm start` para rodar em modo produção
3. Limpe o cache do navegador
4. Verifique se o antivírus não está escaneando as pastas do projeto

### 17. MySQL está consumindo muita memória
**Solução:**
Edite o arquivo `C:\xampp\mysql\bin\my.ini`:
\`\`\`ini
innodb_buffer_pool_size = 256M
max_connections = 50
\`\`\`
Reinicie o MySQL no XAMPP.

---

## Customização

### 18. Como mudar as cores do sistema?
Edite o arquivo `app/globals.css` e altere as variáveis CSS:
\`\`\`css
--primary: 45 100% 50%; /* Mude para sua cor preferida */
--background: 222 47% 11%; /* Cor de fundo */
\`\`\`

### 19. Como adicionar um novo campo no cadastro?
1. Adicione a coluna no banco (phpMyAdmin)
2. Atualize o arquivo `app/register/page.tsx`
3. Atualize a API correspondente em `app/api/auth/route.ts`

### 20. Como mudar o logo ou nome da barbearia?
1. Para o nome: Edite `app/page.tsx` e procure por "BarberShop Pro"
2. Para o logo: Adicione sua imagem em `public/` e use em `app/page.tsx`

---

## Deploy e Produção

### 21. Como colocar online (deploy)?
**Frontend (Next.js):**
- Recomendado: Vercel (gratuito) - https://vercel.com
- Alternativas: Netlify, Railway

**Backend (PHP):**
- Hostinger, HostGator, ou qualquer hosting PHP
- Importe o banco MySQL no servidor
- Atualize as credenciais em `backend/config/database.php`

### 22. Preciso de HTTPS em produção?
Sim! Para segurança, sempre use HTTPS em produção. A maioria dos hostings oferece SSL gratuito (Let's Encrypt).

### 23. Como proteger as rotas de admin?
O sistema já tem proteção básica. Para produção:
1. Use senhas fortes
2. Implemente autenticação de dois fatores (2FA)
3. Limite tentativas de login
4. Use rate limiting nas APIs

---

## Desenvolvimento

### 24. Como adicionar uma nova página?
1. Crie um arquivo em `app/[nome-da-pagina]/page.tsx`
2. Siga a estrutura dos componentes existentes
3. Adicione o link no layout apropriado

### 25. Como adicionar um novo tipo de usuário?
1. Adicione uma coluna `type` na tabela `users`
2. Atualize o contexto de autenticação
3. Crie o layout e páginas específicas
4. Adicione as rotas protegidas

### 26. Posso usar TypeScript?
O projeto já usa TypeScript! Todos os arquivos `.tsx` e `.ts` são TypeScript.

---

## Problemas Específicos do Windows

### 27. "npm not recognized" ou "node not recognized"
**Solução:**
1. Feche e abra o terminal novamente
2. Reinicie o VS Code
3. Verifique se o Node foi instalado corretamente:
   - Procure "Node.js" no menu iniciar
   - Reinstale se necessário

### 28. Erro de permissão ao instalar dependências
**Solução:**
Abra o PowerShell ou CMD como Administrador:
1. Clique com botão direito no menu iniciar
2. Escolha "Windows PowerShell (Admin)"
3. Navegue até a pasta do projeto
4. Execute `npm install`

### 29. Caracteres especiais não aparecem corretamente
**Solução:**
1. Verifique se o banco está com charset UTF-8
2. No phpMyAdmin, ao criar o banco, use `utf8mb4_general_ci`
3. Nos arquivos PHP, certifique-se de ter:
\`\`\`php
header('Content-Type: application/json; charset=utf-8');
\`\`\`

---

## Backup e Segurança

### 30. Como fazer backup do sistema?
**Banco de Dados:**
1. phpMyAdmin > Exportar > SQL

**Código:**
1. Copie toda a pasta do projeto
2. Ou use Git: `git add .` e `git commit -m "backup"`

**Recomendação:**
Faça backups diários durante o desenvolvimento!

---

## Dúvidas Não Respondidas?

Se sua dúvida não está aqui:

1. **Verifique os logs:**
   - Console do navegador (F12)
   - Terminal do Next.js
   - Logs do Apache/MySQL

2. **Google é seu amigo:**
   - Pesquise a mensagem de erro exata
   - Adicione "Windows 10" na busca

3. **Comunidades:**
   - Stack Overflow
   - Reddit (r/nextjs, r/php)
   - Discord de desenvolvedores

4. **Documentação oficial:**
   - Next.js: https://nextjs.org/docs
   - React: https://react.dev
   - PHP: https://www.php.net/docs.php

---

**💡 Dica:** Mantenha este FAQ salvo para consultas rápidas!
