<?php
declare(strict_types=1);

/**
 * Page Technologies SC-0011 — domaines, expertise principale/complémentaire, chaîne données.
 */
require_once __DIR__ . '/nx-shell.php';

function artful_technologies_page(): string
{
    $locale = artful_locale();
    $copy = [
        'fr' => [
            'value_lead' => 'Nous mobilisons ces technologies pour concevoir des plateformes web, des applications métier, des outils d’automatisation, des systèmes documentaires, des produits éducatifs et des écosystèmes numériques.',
            'expertise_heading' => 'Niveaux de maîtrise',
            'primary_label' => 'Expertise principale (quotidien & production)',
            'primary' => 'PHP · Java · JavaScript · Node.js · Nuxt · MySQL · SQL · HTML5 · CSS3',
            'primary_note' => 'Java : pipeline de génération de jeux éducatifs (Longoka Games) — packs mots mêlés, grilles, dominos, etc.',
            'complementary_label' => 'Expertise complémentaire (parcours & projets ciblés)',
            'complementary' => 'C++ · APIs REST · Adobe InDesign JSX · OAuth · Unicode / UTF-8',
            'complementary_note' => 'C++ : systèmes, performances et outils bas niveau quand le projet l’exige.',
            'pipeline_heading' => 'Ce que le studio construit réellement',
            'pipeline_intro' => 'Au-delà du code : collecter, qualifier, structurer, traiter et valoriser les données jusqu’au produit numérique.',
            'domains_heading' => 'Technologies par domaine',
            'pipeline_details' => ['Identifier les sources, les besoins et la qualité des contenus.', 'Définir les objets métier, les relations et les règles de gestion.', 'Organiser les référentiels, les index et les données multilingues.', 'Transformer, enrichir et contrôler les données par des traitements reproductibles.', 'Automatiser les opérations répétitives et intégrer une assistance IA adaptée.', 'Relier les applications, services externes et flux de données.', 'Concevoir les interfaces, plateformes et outils métier.', 'Publier, maintenir et faire évoluer les produits numériques.'],
            'pipeline' => [
                'Collecte & qualification',
                'Structuration & modélisation',
                'Base de données',
                'Traitements & pipelines',
                'Automatisation & IA',
                'APIs & interopérabilité',
                'Interfaces & produits',
                'Diffusion & maintenance',
            ],
            'domains' => [
                ['Développement web & plateformes', ['PHP', 'JavaScript', 'Node.js', 'Nuxt', 'HTML5', 'CSS3', 'SQL']],
                ['Jeux, moteurs & génération', ['Java', 'Longoka Games', 'Packs éducatifs', 'Pipelines batch', 'C++']],
                ['Frameworks & runtimes', ['Nuxt', 'Express.js', 'JVM / Java', 'Bootstrap']],
                ['Bases de données', ['MySQL', 'MariaDB']],
                ['IA & automatisation', ['OpenAI', 'Cursor AI', 'GitHub Copilot', 'Workflows', 'Agents IA']],
                ['Paiement & e-commerce', ['Stripe', 'Mollie', 'PayPal', 'Google Merchant Center']],
                ['Édition numérique', ['Adobe InDesign', 'JSX (ExtendScript)', 'Livres automatisés', 'PDF automatisés']],
                ['APIs & intégrations', ['REST APIs', 'YouTube', 'Google APIs', 'Brevo', 'OAuth']],
                ['Internationalisation', ['i18n', 'SEO multilingue', 'UTF-8', 'Unicode']],
            ],
        ],
        'en' => [
            'value_lead' => 'We use these technologies to design web platforms, business applications, automation tools, document systems, educational products and digital ecosystems.',
            'expertise_heading' => 'Proficiency levels',
            'primary_label' => 'Primary expertise (day-to-day & production)',
            'primary' => 'PHP · Java · JavaScript · Node.js · Nuxt · MySQL · SQL · HTML5 · CSS3',
            'primary_note' => 'Java: educational game-generation pipeline (Longoka Games) — wordsearch, grids, domino packs, and more.',
            'complementary_label' => 'Complementary expertise (background & targeted projects)',
            'complementary' => 'C++ · REST APIs · Adobe InDesign JSX · OAuth · Unicode / UTF-8',
            'complementary_note' => 'C++: systems, performance and low-level tools when the project requires it.',
            'pipeline_heading' => 'What the studio actually builds',
            'pipeline_intro' => 'Beyond code: collect, qualify, structure, process and valorise data into digital products.',
            'domains_heading' => 'Technologies by domain',
            'pipeline_details' => ['Identify sources, requirements and content quality.', 'Define business objects, relationships and business rules.', 'Organise repositories, indexes and multilingual data.', 'Transform, enrich and validate data through reproducible processing.', 'Automate repetitive operations and integrate appropriate AI assistance.', 'Connect applications, external services and data flows.', 'Design interfaces, platforms and business tools.', 'Publish, maintain and evolve digital products.'],
            'pipeline' => [
                'Collection & qualification',
                'Structuring & modelling',
                'Database',
                'Processing & pipelines',
                'Automation & AI',
                'APIs & interoperability',
                'Interfaces & products',
                'Distribution & maintenance',
            ],
            'domains' => [
                ['Web & platform development', ['PHP', 'JavaScript', 'Node.js', 'Nuxt', 'HTML5', 'CSS3', 'SQL']],
                ['Games, engines & generation', ['Java', 'Longoka Games', 'Educational packs', 'Batch pipelines', 'C++']],
                ['Frameworks & runtimes', ['Nuxt', 'Express.js', 'JVM / Java', 'Bootstrap']],
                ['Databases', ['MySQL', 'MariaDB']],
                ['AI & automation', ['OpenAI', 'Cursor AI', 'GitHub Copilot', 'Workflows', 'AI agents']],
                ['Payment & e-commerce', ['Stripe', 'Mollie', 'PayPal', 'Google Merchant Center']],
                ['Digital publishing', ['Adobe InDesign', 'JSX (ExtendScript)', 'Automated books', 'Automated PDFs']],
                ['APIs & integrations', ['REST APIs', 'YouTube', 'Google APIs', 'Brevo', 'OAuth']],
                ['Internationalisation', ['i18n', 'Multilingual SEO', 'UTF-8', 'Unicode']],
            ],
        ],
        'pt' => [
            'value_lead' => 'Mobilizamos estas tecnologias para conceber plataformas web, aplicações de negócio, ferramentas de automação, sistemas documentais, produtos educativos e ecossistemas digitais.',
            'expertise_heading' => 'Níveis de domínio',
            'primary_label' => 'Expertise principal (quotidiano & produção)',
            'primary' => 'PHP · Java · JavaScript · Node.js · Nuxt · MySQL · SQL · HTML5 · CSS3',
            'primary_note' => 'Java: pipeline de geração de jogos educativos (Longoka Games) — palavras cruzadas, grelhas, dominós, etc.',
            'complementary_label' => 'Expertise complementar (percurso & projetos pontuais)',
            'complementary' => 'C++ · APIs REST · Adobe InDesign JSX · OAuth · Unicode / UTF-8',
            'complementary_note' => 'C++: sistemas, desempenho e ferramentas de baixo nível quando o projeto exige.',
            'pipeline_heading' => 'O que o estúdio constrói',
            'pipeline_intro' => 'Para além do código: recolher, qualificar, estruturar, tratar e valorizar dados até ao produto digital.',
            'domains_heading' => 'Tecnologias por domínio',
            'pipeline_details' => ['Identificar fontes, necessidades e qualidade dos conteúdos.', 'Definir objetos de negócio, relações e regras de gestão.', 'Organizar repositórios, índices e dados multilingues.', 'Transformar, enriquecer e validar dados com tratamentos reproduzíveis.', 'Automatizar operações repetitivas e integrar assistência de IA adequada.', 'Ligar aplicações, serviços externos e fluxos de dados.', 'Conceber interfaces, plataformas e ferramentas de negócio.', 'Publicar, manter e evoluir os produtos digitais.'],
            'pipeline' => [
                'Recolha & qualificação',
                'Estruturação & modelação',
                'Base de dados',
                'Tratamentos & pipelines',
                'Automação & IA',
                'APIs & interoperabilidade',
                'Interfaces & produtos',
                'Difusão & manutenção',
            ],
            'domains' => [
                ['Desenvolvimento web & plataformas', ['PHP', 'JavaScript', 'Node.js', 'Nuxt', 'HTML5', 'CSS3', 'SQL']],
                ['Jogos, motores & geração', ['Java', 'Longoka Games', 'Packs educativos', 'Pipelines batch', 'C++']],
                ['Frameworks & runtimes', ['Nuxt', 'Express.js', 'JVM / Java', 'Bootstrap']],
                ['Bases de dados', ['MySQL', 'MariaDB']],
                ['IA & automação', ['OpenAI', 'Cursor AI', 'GitHub Copilot', 'Workflows', 'Agentes IA']],
                ['Pagamento & e-commerce', ['Stripe', 'Mollie', 'PayPal', 'Google Merchant Center']],
                ['Edição digital', ['Adobe InDesign', 'JSX (ExtendScript)', 'Livros automatizados', 'PDFs automatizados']],
                ['APIs & integrações', ['REST APIs', 'YouTube', 'Google APIs', 'Brevo', 'OAuth']],
                ['Internacionalização', ['i18n', 'SEO multilingue', 'UTF-8', 'Unicode']],
            ],
        ],
    ][$locale];

    $html = '<section class="section section--surface"><div class="site-shell prose"><p class="tech-value-lead">' . artful_e($copy['value_lead']) . '</p></div></section>';

    $html .= '<section class="section section--surface"><div class="site-shell"><h2 class="tech-section-title">' . artful_e($copy['pipeline_heading']) . '</h2>';
    $html .= '<p class="tech-pipeline-intro">' . artful_e($copy['pipeline_intro']) . '</p><ol class="tech-pipeline nx-tech-flow">';
    $pipelineIcons = ['research','layers','database','code','automation','network','grid','globe'];
    foreach ($copy['pipeline'] as $i => $step) {
        $html .= '<li class="nx-tech-stage"><div class="nx-tech-stage-head"><span class="nx-content-mark" aria-hidden="true">' . nx_icon($pipelineIcons[$i]) . '</span><span class="nx-tech-stage-number" aria-hidden="true">' . sprintf('%02d', $i + 1) . '</span></div><h3>' . artful_e($step) . '</h3><p>' . artful_e($copy['pipeline_details'][$i]) . '</p></li>';
    }
    $html .= '</ol></div></section>';

    $html .= '<section class="section"><div class="site-shell"><h2 class="tech-section-title">' . artful_e($copy['domains_heading']) . '</h2><div class="tech-domains">';
    $domainIcons = ['code','game','layers','database','automation','payment','edition','network','globe'];
    foreach ($copy['domains'] as $i => [$domain, $items]) {
        $html .= '<article class="tech-domain"><span class="nx-content-mark">' . nx_icon($domainIcons[$i]) . '</span><h3>' . artful_e($domain) . '</h3><ul class="tech-domain-list">';
        foreach ($items as $item) {
            $html .= '<li>' . artful_e($item) . '</li>';
        }
        $html .= '</ul></article>';
    }
    return $html . '</div></div></section>';
}
