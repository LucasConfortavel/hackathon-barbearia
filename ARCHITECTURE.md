# Arquitetura do Sistema - BarberPro

## Visão Geral

O BarberPro é um sistema web completo de gerenciamento de barbearia construído com arquitetura moderna separando frontend e backend, seguindo padrões de design e boas práticas de desenvolvimento.

## Stack Tecnológico

### Backend
- **Linguagem:** PHP 7.4+
- **Banco de Dados:** MySQL 5.7+
- **Autenticação:** JWT (JSON Web Tokens)
- **Segurança:** bcrypt para hashing de senhas, PDO prepared statements
- **Arquitetura:** MVC modificado com API RESTful

### Frontend
- **Framework:** Next.js 16 (React 19)
- **Estilização:** Tailwind CSS v4
- **Componentes:** shadcn/ui
- **State Management:** React Context API
- **Gráficos:** Recharts
- **Gerenciamento de Tema:** next-themes

## Arquitetura Backend (PHP)

### Estrutura de Pastas

\`\`\`
backend/
├── api/                    # Endpoints da API RESTful
│   ├── auth.php           # Autenticação (login/register)
│   ├── services.php       # CRUD de serviços
│   ├── barbers.php        # CRUD de barbeiros
│   ├── appointments.php   # CRUD de agendamentos
│   ├── reviews.php        # CRUD de avaliações
│   ├── notifications.php  # CRUD de notificações
│   ├── users.php          # CRUD de usuários
│   ├── logs.php           # Logs de atividade
│   └── admin/             # Endpoints exclusivos do admin
│       ├── stats.php      # Estatísticas do dashboard
│       ├── revenue.php    # Dados de receita
│       ├── barber-stats.php
│       ├── service-stats.php
│       └── notifications/
│           └── send.php   # Envio de notificações em massa
├── config/
│   ├── database.php       # Conexão com banco (Singleton)
│   └── config.php         # Configurações gerais
├── middleware/
│   ├── Auth.php           # Middleware de autenticação JWT
│   └── Validator.php      # Validação de dados
├── models/
│   ├── User.php           # Modelo de usuários
│   ├── Service.php        # Modelo de serviços
│   ├── Appointment.php    # Modelo de agendamentos
│   ├── Review.php         # Modelo de avaliações
│   ├── Notification.php   # Modelo de notificações
│   ├── ActivityLog.php    # Modelo de logs
│   └── Barber.php         # Modelo de barbeiros
└── .htaccess              # Configuração Apache (URL rewriting)
\`\`\`

### Padrões de Design Utilizados

#### 1. Singleton Pattern
Usado na conexão com o banco de dados para garantir uma única instância:

\`\`\`php
class Database {
    private static $instance = null;
    
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new Database();
        }
        return self::$instance;
    }
}
\`\`\`

#### 2. Model Pattern
Cada entidade possui seu próprio modelo com métodos específicos:

\`\`\`php
class Appointment {
    private $db;
    
    public function create($data) { }
    public function update($id, $data) { }
    public function delete($id) { }
    public function getByUser($userId) { }
}
\`\`\`

#### 3. Middleware Pattern
Autenticação e validação como camadas intermediárias:

\`\`\`php
class Auth {
    public static function authenticate() {
        // Valida JWT token
        // Retorna dados do usuário
    }
}
\`\`\`

### Segurança

#### Autenticação JWT
- Tokens gerados com HS256
- Expiração configurável (24h padrão)
- Refresh automático no frontend

#### Proteção contra SQL Injection
\`\`\`php
$stmt = $db->prepare("SELECT * FROM users WHERE email = :email");
$stmt->bindValue(':email', $email, PDO::PARAM_STR);
\`\`\`

#### Hashing de Senhas
\`\`\`php
password_hash($password, PASSWORD_BCRYPT);
password_verify($input, $hash);
\`\`\`

#### CORS Configurado
\`\`\`php
header("Access-Control-Allow-Origin: " . FRONTEND_URL);
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
\`\`\`

### API RESTful

Todas as rotas seguem padrão REST:

| Método | Endpoint | Descrição |
|--------|----------|-----------|
| POST | /api/auth/register | Registro de usuário |
| POST | /api/auth/login | Login de usuário |
| GET | /api/services | Listar serviços |
| POST | /api/appointments | Criar agendamento |
| PUT | /api/appointments/:id | Atualizar agendamento |
| DELETE | /api/appointments/:id | Cancelar agendamento |
| GET | /api/barbers | Listar barbeiros |
| POST | /api/reviews | Criar avaliação |

## Arquitetura Frontend (Next.js)

### Estrutura de Pastas

\`\`\`
frontend/
├── app/                      # App Router do Next.js 16
│   ├── layout.tsx           # Layout raiz com providers
│   ├── page.tsx             # Landing page
│   ├── login/               # Página de login
│   ├── register/            # Página de registro
│   ├── client/              # Área do cliente
│   │   ├── page.tsx         # Dashboard do cliente
│   │   ├── appointments/    # Gerenciar agendamentos
│   │   ├── notifications/   # Notificações
│   │   └── profile/         # Perfil do cliente
│   ├── barber/              # Área do barbeiro
│   │   ├── page.tsx         # Dashboard do barbeiro
│   │   ├── schedule/        # Agenda
│   │   ├── reviews/         # Avaliações
│   │   ├── notifications/   # Notificações
│   │   └── profile/         # Perfil do barbeiro
│   └── admin/               # Área do administrador
│       ├── page.tsx         # Dashboard com gráficos
│       ├── clients/         # CRUD de clientes
│       ├── barbers/         # CRUD de barbeiros
│       ├── services/        # CRUD de serviços
│       ├── appointments/    # Gerenciar agendamentos
│       ├── logs/            # Logs do sistema
│       └── notifications/   # Enviar notificações
├── components/
│   ├── ui/                  # Componentes shadcn/ui
│   ├── client-layout.tsx    # Layout da área do cliente
│   ├── barber-layout.tsx    # Layout da área do barbeiro
│   ├── admin-layout.tsx     # Layout da área do admin
│   └── theme-provider.tsx   # Provider de tema
├── contexts/
│   └── auth-context.tsx     # Contexto de autenticação
├── hooks/
│   ├── use-toast.ts         # Hook para notificações toast
│   └── use-mobile.tsx       # Hook para detectar mobile
├── lib/
│   └── utils.ts             # Funções utilitárias
└── app/globals.css          # Estilos globais + tema
\`\`\`

### Padrões de Design Frontend

#### 1. Context Pattern
Gerenciamento de estado global com React Context:

\`\`\`tsx
const AuthContext = createContext<AuthContextType | null>(null)

export function AuthProvider({ children }: { children: ReactNode }) {
  const [user, setUser] = useState<User | null>(null)
  
  return (
    <AuthContext.Provider value={{ user, login, logout, register }}>
      {children}
    </AuthContext.Provider>
  )
}
\`\`\`

#### 2. Layout Pattern
Layouts específicos para cada área:

\`\`\`tsx
export default function ClientLayout({ children }: { children: ReactNode }) {
  return (
    <div>
      <Sidebar />
      <main>{children}</main>
    </div>
  )
}
\`\`\`

#### 3. Custom Hooks
Lógica reutilizável encapsulada:

\`\`\`tsx
export function useAuth() {
  const context = useContext(AuthContext)
  if (!context) throw new Error('useAuth must be used within AuthProvider')
  return context
}
\`\`\`

### Roteamento

Next.js App Router com rotas protegidas:

\`\`\`
/ (pública)
/login (pública)
/register (pública)
/client/* (protegida - role: client)
/barber/* (protegida - role: barber)
/admin/* (protegida - role: admin)
\`\`\`

### Design System

#### Cores (Tema Escuro Elegante)
\`\`\`css
--background: 240 10% 3.9%
--foreground: 0 0% 98%
--primary: 47 96% 53%      /* Dourado */
--accent: 240 4% 16%
--muted: 240 4% 46%
\`\`\`

#### Tipografia
- Fonte Principal: Geist Sans
- Fonte Mono: Geist Mono
- Line-height: 1.5 (relaxed)

#### Componentes UI
Todos baseados em shadcn/ui:
- Button, Card, Dialog, Input, Table
- Select, Badge, Avatar
- Chart components (Recharts)

### Gerenciamento de Estado

#### Estado Local
- useState para estados de componente
- useEffect para side effects

#### Estado Global
- AuthContext para autenticação
- ThemeContext para tema escuro/claro

#### Estado do Servidor
- fetch API nativo do Next.js
- Revalidação automática de dados

## Banco de Dados

### Schema

\`\`\`sql
users (id, name, email, phone, password, role, specialty, created_at, updated_at)
services (id, name, description, price, duration, created_at, updated_at)
appointments (id, client_id, barber_id, service_id, appointment_date, appointment_time, status, created_at, updated_at)
reviews (id, appointment_id, client_id, barber_id, rating, comment, created_at)
notifications (id, user_id, type, title, message, is_read, created_at)
activity_logs (id, user_id, action, table_name, record_id, created_at)
\`\`\`

### Relacionamentos

- users (client) 1:N appointments
- users (barber) 1:N appointments
- services 1:N appointments
- appointments 1:1 reviews
- users 1:N notifications
- users 1:N activity_logs

### Índices

\`\`\`sql
INDEX idx_email ON users(email)
INDEX idx_role ON users(role)
INDEX idx_appointment_date ON appointments(appointment_date)
INDEX idx_status ON appointments(status)
INDEX idx_user_id ON notifications(user_id)
INDEX idx_is_read ON notifications(is_read)
\`\`\`

## Fluxo de Dados

### Autenticação

1. Cliente envia credenciais para `/api/auth/login`
2. Backend valida e gera JWT
3. Frontend armazena token no localStorage
4. Token enviado em todas as requisições no header Authorization
5. Middleware valida token em cada endpoint protegido

### Criação de Agendamento

1. Cliente seleciona serviço, barbeiro, data e hora
2. Frontend envia POST para `/api/appointments`
3. Backend valida disponibilidade
4. Cria agendamento no banco
5. Cria notificação para barbeiro
6. Registra log de atividade
7. Retorna confirmação para cliente

### Dashboard do Admin

1. Frontend solicita dados de múltiplos endpoints
2. Backend agrega estatísticas do banco
3. Retorna dados formatados (JSON)
4. Frontend renderiza gráficos com Recharts
5. Atualização automática a cada 30 segundos

## Performance

### Backend
- Conexão persistente com banco (Singleton)
- Prepared statements para queries
- Índices otimizados
- Lazy loading de relacionamentos

### Frontend
- Server Components onde possível
- Lazy loading de rotas
- Image optimization automática (Next.js)
- Code splitting automático
- Caching de requisições API

## Escalabilidade

### Horizontal
- Backend stateless (JWT)
- Possibilidade de load balancing
- Database replication ready

### Vertical
- Queries otimizadas
- Connection pooling
- Cache layer (Redis - futuro)

## Monitoramento

### Logs de Atividade
Todos os CRUDs são registrados:
- Usuário que executou
- Ação (CREATE, UPDATE, DELETE)
- Tabela afetada
- ID do registro
- Timestamp

### Auditoria
- Histórico completo de alterações
- Rastreabilidade de ações
- Conformidade com LGPD

## Testes

### Backend
- Testes unitários para models
- Testes de integração para API
- Testes de segurança (SQL injection, XSS)

### Frontend
- Testes de componentes (Jest)
- Testes end-to-end (Playwright - futuro)
- Testes de acessibilidade

## Manutenibilidade

### Código Limpo
- Nomes descritivos
- Funções pequenas e focadas
- Comentários em pontos críticos
- Padrões consistentes

### Documentação
- README completo
- Guia de instalação detalhado
- Documentação de arquitetura
- Comentários inline quando necessário

## Roadmap Futuro

### Melhorias Planejadas
- [ ] Integração com WhatsApp para notificações
- [ ] Sistema de fidelidade/pontos
- [ ] Pagamento online (Stripe/PagSeguro)
- [ ] Relatórios avançados com BI
- [ ] App mobile (React Native)
- [ ] Integração com Google Calendar
- [ ] Sistema de filas de espera
- [ ] Multi-tenancy (múltiplas barbearias)

---

**Versão:** 1.0.0  
**Arquitetura:** Microservices-ready  
**Padrão:** Clean Architecture + REST API
