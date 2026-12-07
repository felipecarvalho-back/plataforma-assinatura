# DevStream — Plataforma de Assinatura de Cursos de TI

Base SaaS para uma plataforma de assinatura de cursos de tecnologia, construída com **Laravel 13**, **Livewire 4** e **Tailwind CSS v4** em estilo editorial claro.

## Stack

- **PHP** `^8.3` (testado em PHP 8.5)
- **Laravel Framework** `^13.17`
- **Livewire** `^4.1` (componentes full-page baseados em classe)
- **Tailwind CSS** `^4.0.7` (configuração CSS-first via `@theme` em `resources/css/app.css`)
- **Pest** `^5.3` (testes de feature)
- **Larastan / PHPStan** `^3.9` (nível 7)
- **Laravel Pint** `^1.27`

## Funcionalidades

### Área Pública e Catálogo
- **Landing Page (`/`)**: apresentação da plataforma, métricas, trilhas de especialização, cursos em destaque e planos ativos.
- **Catálogo de Cursos (`/cursos`)**: busca reativa em tempo real (`wire:model.live.debounce.300ms`), filtro por trilha/categoria e por nível (`Iniciante`, `Intermediário`, `Avançado`), sincronizados com a URL.
- **Detalhes do Curso (`/cursos/{course:slug}`)**: ementa completa dividida em módulos e aulas, indicando prévias gratuitas e progresso do aluno autenticado.
- **Planos (`/planos`)**: listagem dos planos ativos com ciclo mensal ou anual.

### Autenticação e Área do Aluno
- **Cadastro e Login (`/cadastro`, `/entrar`)**: fluxo completo com rate limiting no login, redirecionamento direto para o checkout quando um plano é selecionado na URL (`?plan=slug`) e logout via `POST /sair`.
- **Painel do Aluno (`/painel`)**: resumo de aulas concluídas, status da assinatura, últimas aulas acessadas e progresso por curso.
- **Player de Aulas (`/cursos/{course:slug}/aulas/{lesson:slug}`)**:
  - Aulas marcadas como prévia gratuita (`is_free_preview`) são liberadas inclusive para visitantes.
  - Aulas exclusivas bloqueiam vídeo e conteúdo no servidor via `LessonPolicy`, exibindo paywall para não assinantes.
  - Assinantes podem marcar/desmarcar aulas como concluídas e navegar entre aulas anteriores e próximas.
- **Checkout e Assinatura (`/assinatura/checkout/{plan:slug}`, `/minha-assinatura`)**:
  - Arquitetura desacoplada via contrato `App\Contracts\SubscriptionGateway` com implementação local `SimulatedSubscriptionGateway`, pronta para integrar gateways reais (Asaas, Mercado Pago, Stripe).
  - Cancelamento de renovação mantendo o acesso até o fim do período vigente (`ends_at`).

### Painel Administrativo (`/admin`)
Protegido por middleware `admin` (`EnsureUserIsAdmin`):
- **Visão Geral (`/admin`)**: KPIs de alunos, assinaturas válidas, MRR estimado, cursos publicados, total de aulas e últimas assinaturas.
- **Planos (`/admin/planos`)**: criação, edição e ativação/desativação de planos.
- **Trilhas / Categorias (`/admin/categorias`)**: CRUD de trilhas com proteção contra exclusão quando há cursos vinculados.
- **Cursos e Conteúdo (`/admin/cursos`, `/admin/cursos/{course}/conteudo`)**: CRUD de cursos, publicação/rascunho e gerenciamento de módulos e aulas (incluindo flag de prévia gratuita).

## Estrutura Principal

```text
app/
├── Contracts/          # Contrato SubscriptionGateway
├── Enums/              # BillingCycle, CourseLevel, SubscriptionStatus, UserRole
├── Http/
│   ├── Controllers/    # LogoutController
│   └── Middleware/     # EnsureUserIsAdmin
├── Livewire/
│   ├── Admin/          # DashboardPage, PlanManager, CategoryManager, CourseManager, CourseCurriculumManager
│   ├── Auth/           # LoginPage, RegisterPage
│   ├── Pages/          # HomePage, CourseCatalog, CourseShow, PricingPage
│   └── Student/        # DashboardPage, CheckoutPage, SubscriptionPage, LessonPlayerPage
├── Models/             # User, Plan, Subscription, Category, Course, CourseModule, Lesson, LessonProgress
├── Policies/           # LessonPolicy
└── Services/           # SubscriptionService, SimulatedSubscriptionGateway, SubscriptionData
```

## Instalação e Execução Local

1. **Instale as dependências:**
   ```bash
   composer install
   npm install
   ```

2. **Configure o ambiente (`.env`):**
   Copie `.env.example` para `.env`, gere a chave da aplicação e configure o banco de dados (MySQL ou SQLite):
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

3. **Execute as migrations e o seeder:**
   ```bash
   php artisan migrate:fresh --seed
   ```

4. **Compile os assets ou suba o ambiente de desenvolvimento:**
   ```bash
   npm run build
   composer run dev
   ```
   Acesse `http://localhost:8000`.

## Contas Demo (Seeder)

O `DatabaseSeeder` cria 3 planos, 4 trilhas, 4 cursos publicados (24 aulas no total) e os seguintes usuários (senha padrão: `password`):

| Perfil | E-mail | Senha |
| --- | --- | --- |
| Administrador | `admin@devstream.test` | `password` |
| Aluno com assinatura ativa | `aluno@devstream.test` | `password` |
| Aluno sem assinatura | `visitante@devstream.test` | `password` |

## Testes e Qualidade

- **Rodar toda a verificação (Pint + PHPStan + Pest):**
  ```bash
  composer test
  ```
- **Rodar apenas os testes automatizados:**
  ```bash
  php artisan test --compact
  ```
- **Análise estática (nível 7):**
  ```bash
  vendor/bin/phpstan analyse
  ```
- **Formatação de código:**
  ```bash
  vendor/bin/pint
  ```
