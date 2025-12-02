# BarberPro - Sistema Completo de Gerenciamento de Barbearia

Sistema web profissional desenvolvido para gerenciar todos os aspectos de uma barbearia moderna, incluindo agendamentos, clientes, barbeiros, serviços e relatórios completos.

## Características Principais

### 3 Áreas Distintas

**Área do Cliente**
- Cadastro e autenticação segura
- Agendamento de serviços com escolha de barbeiro e horário
- Histórico completo de agendamentos
- Cancelamento e reagendamento
- Perfil editável
- Sistema de avaliações pós-atendimento
- Notificações em tempo real

**Área do Barbeiro**
- Dashboard com métricas diárias
- Agenda visual (calendário)
- Gerenciamento de atendimentos
- Visualização de avaliações recebidas
- Histórico de atendimentos
- Perfil profissional editável
- Notificações de novos agendamentos

**Área do Administrador**
- Dashboard executivo com gráficos
- CRUD completo de clientes
- CRUD completo de barbeiros
- CRUD completo de serviços
- Gerenciamento de agendamentos
- Sistema de logs de atividade
- Central de notificações em massa
- Exportação de relatórios em PDF
- Estatísticas e métricas avançadas

## Tecnologias Utilizadas

### Backend
- **PHP 7.4+** com PDO
- **MySQL 5.7+** para persistência
- **JWT** para autenticação
- **bcrypt** para segurança de senhas
- **Arquitetura MVC** modificada

### Frontend
- **Next.js 16** (React 19)
- **Tailwind CSS v4** para estilização
- **shadcn/ui** componentes UI
- **Recharts** para gráficos
- **TypeScript** para type safety

## Diferenciais do Sistema

1. **Design Profissional Premium**
   - Tema escuro elegante com detalhes dourados
   - Interface moderna estilo SaaS
   - Totalmente responsivo
   - Modo claro/escuro

2. **Sistema de Notificações**
   - Notificações em tempo real
   - Centro de notificações
   - Envio em massa (admin)

3. **Avaliações e Reviews**
   - Sistema de 5 estrelas
   - Comentários dos clientes
   - Média de avaliações por barbeiro

4. **Calendário Profissional**
   - Visualização por dia/semana/mês
   - Indicadores visuais de disponibilidade
   - Gestão intuitiva de horários

5. **Relatórios e Analytics**
   - Dashboard com métricas em tempo real
   - Gráficos de receita mensal
   - Top serviços e barbeiros
   - Exportação de relatórios PDF

6. **Segurança Robusta**
   - Autenticação JWT
   - Senhas criptografadas com bcrypt
   - Proteção contra SQL Injection
   - Validação de dados completa
   - Sistema de logs de auditoria

7. **Logs de Atividade**
   - Rastreamento de todas as ações
   - Auditoria completa do sistema
   - Conformidade com LGPD

## Instalação Rápida

1. Clone o repositório
2. Configure o banco de dados MySQL
3. Importe o schema: `mysql -u user -p database < database/schema.sql`
4. Configure as credenciais em `backend/config/database.php`
5. Configure o frontend: `npm install`
6. Inicie o sistema: `npm run dev`

**Veja o guia completo de instalação em [INSTALL.md](INSTALL.md)**

## Estrutura do Projeto

\`\`\`
barber-system/
├── backend/              # API PHP
│   ├── api/             # Endpoints REST
│   ├── config/          # Configurações
│   ├── middleware/      # Auth & Validation
│   └── models/          # Modelos de dados
├── database/            # Schema SQL
├── app/                 # Páginas Next.js
├── components/          # Componentes React
├── contexts/            # Estado global
└── docs/                # Documentação
\`\`\`

## Credenciais Padrão

Após instalação inicial:

**Administrador**
- Email: admin@barber.com
- Senha: password

**IMPORTANTE:** Altere todas as senhas após a primeira instalação!

## Capturas de Tela

### Landing Page
Design moderno e profissional com call-to-action claro.

### Dashboard do Cliente
Interface limpa com estatísticas, agendamentos recentes e ações rápidas.

### Dashboard do Barbeiro
Métricas diárias, lista de atendimentos e gestão de agenda.

### Dashboard do Administrador
Visão executiva completa com gráficos de receita, estatísticas e gestão total.

## Arquitetura

Sistema desenvolvido com arquitetura em camadas:

- **Camada de Apresentação:** Next.js + React
- **Camada de Aplicação:** API REST em PHP
- **Camada de Domínio:** Models e Business Logic
- **Camada de Infraestrutura:** MySQL + PDO

**Veja detalhes completos em [ARCHITECTURE.md](ARCHITECTURE.md)**

## API Endpoints

### Autenticação
- `POST /api/auth/register` - Registro de usuário
- `POST /api/auth/login` - Login

### Serviços
- `GET /api/services` - Listar serviços
- `POST /api/services` - Criar serviço (admin)
- `PUT /api/services/:id` - Atualizar serviço (admin)
- `DELETE /api/services/:id` - Deletar serviço (admin)

### Agendamentos
- `GET /api/appointments` - Listar agendamentos
- `POST /api/appointments` - Criar agendamento
- `PUT /api/appointments/:id` - Atualizar agendamento
- `DELETE /api/appointments/:id` - Cancelar agendamento

### Reviews
- `GET /api/reviews` - Listar avaliações
- `POST /api/reviews` - Criar avaliação

### Notificações
- `GET /api/notifications` - Listar notificações
- `PUT /api/notifications/:id` - Marcar como lida

### Admin
- `GET /api/admin/stats` - Estatísticas gerais
- `GET /api/admin/revenue` - Dados de receita
- `GET /api/admin/logs` - Logs do sistema
- `POST /api/admin/notifications/send` - Enviar notificação em massa

## Contribuindo

Este é um projeto de competição e demonstração. Para melhorias:

1. Fork o projeto
2. Crie uma branch para sua feature
3. Commit suas mudanças
4. Push para a branch
5. Abra um Pull Request

## Segurança

- Todas as senhas são hasheadas com bcrypt
- JWT para autenticação stateless
- Prepared statements para prevenir SQL Injection
- Validação de dados em todas as entradas
- CORS configurado corretamente
- Sistema de logs para auditoria

## Performance

- Queries otimizadas com índices
- Conexão singleton com banco
- Lazy loading de componentes
- Server Components quando possível
- Code splitting automático

## Licença

Este projeto foi desenvolvido para fins educacionais e de competição.

## Suporte

Para dúvidas ou problemas:
1. Consulte a documentação em [INSTALL.md](INSTALL.md)
2. Revise a arquitetura em [ARCHITECTURE.md](ARCHITECTURE.md)
3. Verifique os logs do sistema

## Desenvolvido Com

- ❤️ Paixão por código limpo
- ☕ Muito café
- 🎯 Foco em qualidade
- 🏆 Objetivo de impressionar jurados

---

**Versão:** 1.0.0  
**Status:** Pronto para produção  
**Desenvolvido para:** Competição de Desenvolvimento Web
