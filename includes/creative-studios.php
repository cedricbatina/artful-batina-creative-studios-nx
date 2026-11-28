<?php
declare(strict_types=1);

/**
 * P6 SC-0011 — pôles Creative Studios (pluriel volontaire).
 */
require_once __DIR__ . '/nx-shell.php';

function artful_creative_studios_copy(): array
{
    $locale = artful_locale();
    return [
        'fr' => [
            'eyebrow' => '@rtful Batina Creative Studios',
            'title' => 'Neuf disciplines, une ambition commune',
            'intro' => 'Les Studios réunissent des compétences complémentaires de création, d’ingénierie, de production et de transmission, au service des entreprises, des institutions et des projets culturels.',
            'poles' => [
                ['Ingénierie numérique', 'Architecture, données et systèmes d’information'],
                ['Développement logiciel', 'Applications, plateformes et logiciels métiers'],
                ['Arts graphiques & design', 'Identité visuelle, UX/UI et communication'],
                ['Édition & publication', 'Livres, composition, impression et papeterie'],
                ['Automatisation & IA', 'Agents, moteurs et processus intelligents'],
                ['Audiovisuel & création multimédia', 'Vidéo, animation, motion, son et perspectives cinématographiques'],
                ['Formation & pédagogie', 'Enseignement, ingénierie pédagogique et jeux éducatifs'],
                ['Ingénierie des savoirs', 'Linguistique computationnelle, patrimoine et connaissances'],
                ['Recherche & innovation', 'R&D, expérimentation et nouvelles technologies'],
            ],
        ],
        'en' => [
            'eyebrow' => '@rtful Batina Creative Studios',
            'title' => 'Nine disciplines, one shared ambition',
            'intro' => 'The Studios bring together complementary expertise in creation, engineering, production and knowledge sharing, serving businesses, institutions and cultural projects.',
            'poles' => [
                ['Digital engineering', 'Architecture, data and information systems'],
                ['Software development', 'Applications, platforms and business software'],
                ['Graphic arts & design', 'Visual identity, UX/UI and communication'],
                ['Publishing & editorial production', 'Books, typesetting, printing and stationery'],
                ['Automation & AI', 'Agents, engines and intelligent processes'],
                ['Audiovisual & multimedia creation', 'Video, animation, motion, sound and film development ambitions'],
                ['Education & pedagogy', 'Teaching, learning design and educational games'],
                ['Knowledge engineering', 'Computational linguistics, heritage and knowledge'],
                ['Research & innovation', 'R&D, experimentation and emerging technologies'],
            ],
        ],
        'pt' => [
            'eyebrow' => '@rtful Batina Creative Studios',
            'title' => 'Nove disciplinas, uma ambição comum',
            'intro' => 'Os Estúdios reúnem competências complementares de criação, engenharia, produção e transmissão de conhecimentos, ao serviço de empresas, instituições e projetos culturais.',
            'poles' => [
                ['Engenharia digital', 'Arquitetura, dados e sistemas de informação'],
                ['Desenvolvimento de software', 'Aplicações, plataformas e software empresarial'],
                ['Artes gráficas & design', 'Identidade visual, UX/UI e comunicação'],
                ['Edição & publicação', 'Livros, composição, impressão e papelaria'],
                ['Automação & IA', 'Agentes, motores e processos inteligentes'],
                ['Audiovisual & criação multimédia', 'Vídeo, animação, motion, som e perspetivas cinematográficas'],
                ['Formação & pedagogia', 'Ensino, engenharia pedagógica e jogos educativos'],
                ['Engenharia do conhecimento', 'Linguística computacional, património e conhecimento'],
                ['Investigação & inovação', 'I&D, experimentação e novas tecnologias'],
            ],
        ],
    ][$locale];
}

function artful_creative_studios_section(bool $compact = false): string
{
    $copy = artful_creative_studios_copy();
    if ($compact) {
        $html = '<div class="creative-poles creative-poles--compact"><div class="creative-poles__grid">';
        $icons = ['network','code','pen','edition','automation','film','education','book','research'];
        foreach ($copy['poles'] as $index => [$name, $desc]) {
            $html .= '<article class="creative-pole"><span class="nx-content-mark">' . nx_icon($icons[$index]) . '</span><span class="nx-pole-index" aria-hidden="true">' . sprintf('%02d', $index + 1) . '</span><h3>' . artful_e($name) . '</h3><p>' . artful_e($desc) . '</p></article>';
        }
        return $html . '</div></div>';
    }

    $html = '<section class="section section--surface"><div class="site-shell"><div class="section-heading"><div>';
    $html .= '<p class="eyebrow">' . artful_e($copy['eyebrow']) . '</p>';
    $html .= '<h2>' . artful_e($copy['title']) . '</h2></div>';
    $html .= '<p>' . artful_e($copy['intro']) . '</p></div>';
    $html .= artful_creative_studios_section(true);
    return $html . '</div></section>';
}
