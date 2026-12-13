<?php

namespace Database\Seeders;

use App\Enums\BillingCycle;
use App\Enums\CourseLevel;
use App\Enums\SubscriptionStatus;
use App\Enums\UserRole;
use App\Models\Category;
use App\Models\Course;
use App\Models\CourseModule;
use App\Models\Lesson;
use App\Models\LessonComment;
use App\Models\LessonProgress;
use App\Models\Plan;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $admin = User::create([
            'name' => 'Felipe Admin',
            'email' => 'admin@devstream.test',
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
            'role' => UserRole::Admin,
        ]);

        $subscriber = User::create([
            'name' => 'Marina Dev',
            'email' => 'aluno@devstream.test',
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
            'role' => UserRole::Student,
        ]);

        User::create([
            'name' => 'Lucas Iniciante',
            'email' => 'visitante@devstream.test',
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
            'role' => UserRole::Student,
        ]);

        $starterPlan = Plan::create([
            'name' => 'Starter Mensal',
            'slug' => 'starter-mensal',
            'description' => 'Ideal para começar sua jornada com flexibilidade mês a mês.',
            'price_cents' => 5990,
            'billing_cycle' => BillingCycle::Monthly,
            'features' => [
                'Acesso completo a todos os cursos publicados',
                'Trilhas guiadas de Back-end, Front-end e Cloud',
                'Acompanhamento de progresso por módulo',
                'Atualizações semanais de catálogo',
            ],
            'is_featured' => false,
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $proPlan = Plan::create([
            'name' => 'Pro Anual',
            'slug' => 'pro-anual',
            'description' => 'Nosso plano mais popular para acelerar sua carreira com economia de 30%.',
            'price_cents' => 49900,
            'billing_cycle' => BillingCycle::Yearly,
            'features' => [
                'Tudo do plano Starter com 30% de desconto anual',
                'Acesso antecipado a novos lançamentos',
                'Projetos práticos de arquitetura em produção',
                'Suporte prioritário na comunidade DevStream',
            ],
            'is_featured' => true,
            'is_active' => true,
            'sort_order' => 2,
        ]);

        Plan::create([
            'name' => 'Tech Lead Anual',
            'slug' => 'tech-lead-anual',
            'description' => 'Foco em arquitetura distribuída, liderança técnica e escalabilidade.',
            'price_cents' => 69900,
            'billing_cycle' => BillingCycle::Yearly,
            'features' => [
                'Todo o catálogo DevStream liberado por 12 meses',
                'Formações avançadas de System Design e SRE',
                'Estudos de caso reais de alta disponibilidade',
                'Revisão de arquitetura e checklists de produção',
            ],
            'is_featured' => false,
            'is_active' => true,
            'sort_order' => 3,
        ]);

        Subscription::create([
            'user_id' => $subscriber->id,
            'plan_id' => $proPlan->id,
            'status' => SubscriptionStatus::Active,
            'gateway' => 'simulated',
            'gateway_reference' => 'sim_SEEDPRO2026',
            'starts_at' => now()->subDays(12),
            'ends_at' => now()->addDays(353),
            'canceled_at' => null,
        ]);

        $backend = Category::create([
            'name' => 'Back-end & Arquitetura',
            'slug' => 'backend-arquitetura',
            'description' => 'APIs resilientes, bancos relacionais, filas, cache e padrões de projeto.',
            'icon' => 'dns',
            'color' => 'indigo',
            'sort_order' => 1,
        ]);

        $frontend = Category::create([
            'name' => 'Front-end Moderno',
            'slug' => 'frontend-moderno',
            'description' => 'Interfaces reativas, design systems, acessibilidade e performance web.',
            'icon' => 'bolt',
            'color' => 'violet',
            'sort_order' => 2,
        ]);

        $devops = Category::create([
            'name' => 'DevOps, Cloud & Containers',
            'slug' => 'devops-cloud-containers',
            'description' => 'Docker, CI/CD, observabilidade, Linux e infraestrutura como código.',
            'icon' => 'deployed_code',
            'color' => 'emerald',
            'sort_order' => 3,
        ]);

        $dataAi = Category::create([
            'name' => 'Dados & Inteligência Artificial',
            'slug' => 'dados-ia',
            'description' => 'Engenharia de dados, SQL analítico, RAG e automações com LLMs.',
            'icon' => 'storage',
            'color' => 'cyan',
            'sort_order' => 4,
        ]);

        $coursesData = [
            [
                'category' => $backend,
                'title' => 'Laravel 13 & Arquitetura Limpa na Prática',
                'slug' => 'laravel-13-arquitetura-limpa',
                'summary' => 'Construa APIs e sistemas SaaS escaláveis com Actions, Services, Policies e testes automatizados.',
                'description' => 'Aprenda a estruturar aplicações Laravel modernas prontas para crescer, separando regras de negócio, integrações externas e camada de apresentação com Livewire e Pest.',
                'instructor_name' => $admin->name,
                'level' => CourseLevel::Intermediate,
                'thumbnail_url' => '/images/course_laravel.jpg',
                'estimated_hours' => 14,
                'is_featured' => true,
                'modules' => [
                    [
                        'title' => 'Fundações e Modelagem de Domínio',
                        'description' => 'Estrutura de pastas, Enums tipados e modelagem relacional.',
                        'lessons' => [
                            [
                                'title' => 'Visão geral da arquitetura SaaS',
                                'slug' => 'visao-geral-arquitetura-saas',
                                'summary' => 'Como organizar módulos, serviços e contratos desde o primeiro commit.',
                                'content' => "Nesta aula inaugural exploramos como separar domínio, infraestrutura e interface.\n\nPontos-chave:\n- Contratos para gateways de pagamento\n- Enums nativos para estados de assinatura\n- Índices compostos para consultas frequentes",
                                'duration_minutes' => 16,
                                'is_free_preview' => true,
                            ],
                            [
                                'title' => 'Modelagem de planos e assinaturas',
                                'slug' => 'modelagem-planos-assinaturas',
                                'summary' => 'Regras de vigência, cancelamento sem perda de acesso e histórico.',
                                'content' => "Entenda como modelar períodos de cobrança com segurança.\n\nAo cancelar a renovação, mantemos o acesso ativo até ends_at usando escopos locais explícitos no Eloquent.",
                                'duration_minutes' => 22,
                                'is_free_preview' => false,
                            ],
                            [
                                'title' => 'Policies, Middlewares e Autorização',
                                'slug' => 'policies-middlewares-autorizacao',
                                'summary' => 'Protegendo rotas administrativas e conteúdos exclusivos.',
                                'content' => 'Aprenda a aplicar Policies no servidor antes de renderizar qualquer dado sensível em componentes Livewire.',
                                'duration_minutes' => 19,
                                'is_free_preview' => false,
                            ],
                        ],
                    ],
                    [
                        'title' => 'Qualidade, Filas e Testes com Pest',
                        'description' => 'Testes de integração, análise estática e processamento assíncrono.',
                        'lessons' => [
                            [
                                'title' => 'Testando fluxos de assinatura com Pest',
                                'slug' => 'testando-fluxos-assinatura-pest',
                                'summary' => 'Escreva testes de feature que garantem regras de acesso e renovação.',
                                'content' => 'Vamos cobrir criação de assinaturas, troca de plano e expiração temporal usando TravelTo.',
                                'duration_minutes' => 24,
                                'is_free_preview' => false,
                            ],
                            [
                                'title' => 'Análise estática com Larastan Nível 7',
                                'slug' => 'analise-estatica-larastan',
                                'summary' => 'Como eliminar bugs silenciosos com tipagem rigorosa.',
                                'content' => 'Configurando generics em relacionamentos Eloquent e DTOs readonly para passar no PHPStan sem ignorar erros.',
                                'duration_minutes' => 18,
                                'is_free_preview' => false,
                            ],
                            [
                                'title' => 'Webhooks idempotentes e filas',
                                'slug' => 'webhooks-idempotentes-filas',
                                'summary' => 'Preparando a aplicação para receber notificações de gateways reais.',
                                'content' => 'Uso de atomic locks e transações de banco para evitar cobranças duplicadas ou estados inconsistentes.',
                                'duration_minutes' => 25,
                                'is_free_preview' => false,
                            ],
                        ],
                    ],
                ],
            ],
            [
                'category' => $frontend,
                'title' => 'Livewire 4 & Tailwind CSS v4: Interfaces Reativas',
                'slug' => 'livewire-4-tailwind-v4-interfaces',
                'summary' => 'Crie dashboards e players de vídeo responsivos sem complexidade desnecessária de SPA.',
                'description' => 'Domine componentes reativos no servidor com Livewire 4, URL query binding, paginação instantânea e design systems em Tailwind CSS v4 com CSS-first configuration.',
                'instructor_name' => 'Camila Front',
                'level' => CourseLevel::Beginner,
                'thumbnail_url' => '/images/course_livewire.jpg',
                'estimated_hours' => 10,
                'is_featured' => true,
                'modules' => [
                    [
                        'title' => 'Fundamentos do Tailwind CSS v4',
                        'description' => 'Tokens com @theme, dark mode nativo e layout grids.',
                        'lessons' => [
                            [
                                'title' => 'Configuração CSS-first com @theme',
                                'slug' => 'configuracao-css-first-theme',
                                'summary' => 'Abandone o tailwind.config.js e defina sua paleta direto no CSS.',
                                'content' => 'No Tailwind v4 todas as variáveis de cor, fonte e espaçamento nascem no bloco @theme dentro de app.css.',
                                'duration_minutes' => 14,
                                'is_free_preview' => true,
                            ],
                            [
                                'title' => 'Design de cards e grades responsivas',
                                'slug' => 'design-cards-grades-responsivas',
                                'summary' => 'Construindo catálogos escaneáveis com foco em contraste dark mode.',
                                'content' => 'Aplicando hierarquia visual com zinc-900, bordas sutis e gradientes radiais sem poluir a leitura.',
                                'duration_minutes' => 20,
                                'is_free_preview' => false,
                            ],
                            [
                                'title' => 'Tipografia e espaçamento consistente',
                                'slug' => 'tipografia-espacamento-consistente',
                                'summary' => 'Usando gap e escalas tipográficas para interfaces de estudo.',
                                'content' => 'Boas práticas para manter conforto visual em sessões longas de estudo.',
                                'duration_minutes' => 15,
                                'is_free_preview' => false,
                            ],
                        ],
                    ],
                    [
                        'title' => 'Reatividade e UX com Livewire 4',
                        'description' => 'Filtros em tempo real, estados de loading e roteamento full-page.',
                        'lessons' => [
                            [
                                'title' => 'Filtros reativos sincronizados com a URL',
                                'slug' => 'filtros-reativos-url',
                                'summary' => 'Use o atributo #[Url] para buscas compartilháveis.',
                                'content' => 'Combinando wire:model.live.debounce.300ms e resetPage() para evitar páginas vazias ao filtrar.',
                                'duration_minutes' => 21,
                                'is_free_preview' => false,
                            ],
                            [
                                'title' => 'Feedback visual e estados de carregamento',
                                'slug' => 'feedback-visual-loading',
                                'summary' => 'Melhore a percepção de velocidade com wire:loading.',
                                'content' => 'Indicadores sutis durante submissões de checkout e atualização de progresso.',
                                'duration_minutes' => 17,
                                'is_free_preview' => false,
                            ],
                            [
                                'title' => 'Player de aulas e sidebar de módulos',
                                'slug' => 'player-aulas-sidebar-modulos',
                                'summary' => 'Organizando navegação anterior/próxima e marcação de conclusão.',
                                'content' => 'Sincronizando progresso do aluno em tempo real sem recarregar a página inteira.',
                                'duration_minutes' => 23,
                                'is_free_preview' => false,
                            ],
                        ],
                    ],
                ],
            ],
            [
                'category' => $devops,
                'title' => 'Docker, Containers & Deploy Zero-Downtime',
                'slug' => 'docker-containers-deploy-zero-downtime',
                'summary' => 'Padronize ambientes de desenvolvimento e leve aplicações PHP/Node para produção com confiança.',
                'description' => 'Aprenda a criar imagens enxutas multi-stage, orquestrar bancos de dados e Redis com Docker Compose e automatizar pipelines de deploy.',
                'instructor_name' => 'Rafael Infra',
                'level' => CourseLevel::Intermediate,
                'thumbnail_url' => '/images/course_devops.jpg',
                'estimated_hours' => 12,
                'is_featured' => true,
                'modules' => [
                    [
                        'title' => 'Containers na Prática',
                        'description' => 'Dockerfiles otimizados e redes isoladas.',
                        'lessons' => [
                            [
                                'title' => 'Por que containers resolvem o "na minha máquina funciona"',
                                'slug' => 'porque-containers-resolvem',
                                'summary' => 'Entenda camadas, imagens e isolamento de processos no Linux.',
                                'content' => 'Introdução prática ao ciclo de vida de containers, volumes persistentes e bind mounts.',
                                'duration_minutes' => 15,
                                'is_free_preview' => true,
                            ],
                            [
                                'title' => 'Multi-stage builds para produção',
                                'slug' => 'multi-stage-builds-producao',
                                'summary' => 'Reduza suas imagens finais em até 80% removendo dependências de build.',
                                'content' => 'Separando compilação de assets Vite e instalação de dependências Composer em estágios distintos.',
                                'duration_minutes' => 24,
                                'is_free_preview' => false,
                            ],
                            [
                                'title' => 'Docker Compose para stacks completas',
                                'slug' => 'docker-compose-stacks-completas',
                                'summary' => 'Conectando app, MySQL, Redis e worker de filas.',
                                'content' => 'Configurando healthchecks para garantir que a aplicação aguarde o banco ficar pronto.',
                                'duration_minutes' => 22,
                                'is_free_preview' => false,
                            ],
                        ],
                    ],
                    [
                        'title' => 'CI/CD e Observabilidade',
                        'description' => 'Pipelines automatizados, logs estruturados e métricas.',
                        'lessons' => [
                            [
                                'title' => 'Pipeline no GitHub Actions com testes e Pint',
                                'slug' => 'pipeline-github-actions',
                                'summary' => 'Bloqueie merges com falhas de lint, tipos ou testes.',
                                'content' => 'Automatizando Pint, PHPStan e Pest a cada pull request.',
                                'duration_minutes' => 20,
                                'is_free_preview' => false,
                            ],
                            [
                                'title' => 'Estratégias de deploy sem downtime',
                                'slug' => 'estrategias-deploy-sem-downtime',
                                'summary' => 'Blue-green, rolling updates e migrations seguras.',
                                'content' => 'Como rodar alterações de schema sem quebrar requisições em andamento.',
                                'duration_minutes' => 26,
                                'is_free_preview' => false,
                            ],
                            [
                                'title' => 'Monitoramento, logs e alertas',
                                'slug' => 'monitoramento-logs-alertas',
                                'summary' => 'Identificando gargalos antes do usuário reclamar.',
                                'content' => 'Estruturando healthchecks e métricas essenciais de latência e filas.',
                                'duration_minutes' => 18,
                                'is_free_preview' => false,
                            ],
                        ],
                    ],
                ],
            ],
            [
                'category' => $dataAi,
                'title' => 'SQL Analítico & Fundamentos de IA Aplicada',
                'slug' => 'sql-analitico-fundamentos-ia',
                'summary' => 'Extraia métricas de negócio com SQL avançado e integre modelos de linguagem com segurança.',
                'description' => 'Combine o poder de consultas analíticas com Window Functions e CTEs junto a padrões modernos de integração com IA, embeddings e avaliação de respostas.',
                'instructor_name' => 'Beatriz Data',
                'level' => CourseLevel::Advanced,
                'thumbnail_url' => '/images/course_postgres.jpg',
                'estimated_hours' => 16,
                'is_featured' => false,
                'modules' => [
                    [
                        'title' => 'SQL para Métricas de SaaS',
                        'description' => 'Cohort, retenção, MRR e Window Functions.',
                        'lessons' => [
                            [
                                'title' => 'Calculando MRR e Churn direto no banco',
                                'slug' => 'calculando-mrr-churn-banco',
                                'summary' => 'Queries precisas para acompanhar a saúde da sua plataforma de assinatura.',
                                'content' => 'Nesta aula gratuita analisamos como transformar tabelas de assinaturas em indicadores executivos confiáveis.',
                                'duration_minutes' => 18,
                                'is_free_preview' => true,
                            ],
                            [
                                'title' => 'CTEs e Window Functions no dia a dia',
                                'slug' => 'ctes-window-functions',
                                'summary' => 'Rankings, médias móveis e comparação entre períodos.',
                                'content' => 'Dominando OVER (PARTITION BY ... ORDER BY ...) sem precisar carregar milhares de linhas em memória.',
                                'duration_minutes' => 27,
                                'is_free_preview' => false,
                            ],
                            [
                                'title' => 'Indexação e leitura de Query Plans',
                                'slug' => 'indexacao-leitura-query-plans',
                                'summary' => 'Eliminando full table scans em tabelas com milhões de registros.',
                                'content' => 'Interpretando EXPLAIN ANALYZE e escolhendo a ordem certa em índices compostos.',
                                'duration_minutes' => 23,
                                'is_free_preview' => false,
                            ],
                        ],
                    ],
                    [
                        'title' => 'Arquitetura de Busca Semântica e RAG',
                        'description' => 'Embeddings, chunking e validação de respostas.',
                        'lessons' => [
                            [
                                'title' => 'Como funcionam Embeddings na prática',
                                'slug' => 'como-funcionam-embeddings',
                                'summary' => 'Representando aulas e documentações em vetores semânticos.',
                                'content' => 'Entendendo similaridade de cosseno e busca híbrida combinando texto e vetor.',
                                'duration_minutes' => 20,
                                'is_free_preview' => false,
                            ],
                            [
                                'title' => 'Pipeline de RAG para dúvidas de alunos',
                                'slug' => 'pipeline-rag-duvidas-alunos',
                                'summary' => 'Conectando transcrições de aulas a respostas contextualizadas.',
                                'content' => 'Boas práticas de chunking, citação de fontes e controle de custo de tokens.',
                                'duration_minutes' => 29,
                                'is_free_preview' => false,
                            ],
                            [
                                'title' => 'Avaliação e guardrails em produção',
                                'slug' => 'avaliacao-guardrails-producao',
                                'summary' => 'Garantindo respostas confiáveis e proteção contra prompt injection.',
                                'content' => 'Definindo métricas de qualidade e limites claros na camada de serviço.',
                                'duration_minutes' => 21,
                                'is_free_preview' => false,
                            ],
                        ],
                    ],
                ],
            ],
        ];

        $seededLessons = [];

        foreach ($coursesData as $courseData) {
            /** @var Category $category */
            $category = $courseData['category'];

            $course = Course::create([
                'category_id' => $category->id,
                'title' => $courseData['title'],
                'slug' => $courseData['slug'],
                'summary' => $courseData['summary'],
                'description' => $courseData['description'],
                'instructor_name' => $courseData['instructor_name'],
                'level' => $courseData['level'],
                'thumbnail_url' => $courseData['thumbnail_url'],
                'estimated_hours' => $courseData['estimated_hours'],
                'is_published' => true,
                'is_featured' => $courseData['is_featured'],
                'published_at' => now()->subDays(5),
            ]);

            foreach ($courseData['modules'] as $moduleIndex => $moduleData) {
                $module = CourseModule::create([
                    'course_id' => $course->id,
                    'title' => $moduleData['title'],
                    'description' => $moduleData['description'],
                    'sort_order' => $moduleIndex + 1,
                ]);

                foreach ($moduleData['lessons'] as $lessonIndex => $lessonData) {
                    $lesson = Lesson::create([
                        'course_module_id' => $module->id,
                        'title' => $lessonData['title'],
                        'slug' => $lessonData['slug'],
                        'summary' => $lessonData['summary'],
                        'content' => $lessonData['content'],
                        'video_url' => 'https://cdn.devstream.test/videos/'.$course->slug.'/'.$lessonData['slug'].'.mp4',
                        'duration_minutes' => $lessonData['duration_minutes'],
                        'is_free_preview' => $lessonData['is_free_preview'],
                        'sort_order' => $lessonIndex + 1,
                    ]);

                    $seededLessons[] = $lesson;
                }
            }
        }

        // Marca as 2 primeiras aulas como concluídas para a aluna assinante de demonstração
        foreach (array_slice($seededLessons, 0, 2) as $completedLesson) {
            LessonProgress::create([
                'user_id' => $subscriber->id,
                'lesson_id' => $completedLesson->id,
                'completed_at' => now()->subDays(2),
                'last_watched_at' => now()->subDays(2),
            ]);
        }

        $firstSeededLesson = $seededLessons[0];

        $question = LessonComment::create([
            'lesson_id' => $firstSeededLesson->id,
            'user_id' => $subscriber->id,
            'parent_id' => null,
            'body' => 'Excelente introdução! Quando formos plugar um gateway real, basta trocar o binding no AppServiceProvider?',
        ]);

        LessonComment::create([
            'lesson_id' => $firstSeededLesson->id,
            'user_id' => $admin->id,
            'parent_id' => $question->id,
            'body' => 'Exatamente, Marina! O SubscriptionService depende apenas do contrato SubscriptionGateway.',
        ]);

        // Mantém referência para evitar aviso de variável não utilizada
        unset($starterPlan);
    }
}
