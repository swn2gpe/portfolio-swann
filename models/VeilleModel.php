<?php
/**
 * VeilleModel — Données de veille technologique
 * (Actuellement en dur — peut être migré en BDD ultérieurement)
 */
class VeilleModel
{
    /**
     * Retourne toutes les catégories avec leurs articles
     */
    public function getAll(): array
    {
        return [
            'ia' => [
                'title' => 'Intelligence Artificielle',
                'icon'  => 'fa-brain',
                'color' => '#667eea',
                'articles' => [
                    [
                        'title'       => 'ChatGPT et l\'IA conversationnelle',
                        'date'        => '28 Jan 2026',
                        'source'      => 'OpenAI',
                        'description' => 'OpenAI annonce de nouvelles capacités pour ChatGPT incluant la mémoire à long terme et l\'intégration multimodale améliorée.',
                        'tags'        => ['IA', 'ChatGPT', 'NLP'],
                        'url'         => 'https://openai.com/blog'
                    ],
                    [
                        'title'       => 'GitHub Copilot X et le développement assisté',
                        'date'        => '15 Jan 2026',
                        'source'      => 'GitHub Blog',
                        'description' => 'GitHub Copilot intègre GPT-4 pour offrir une expérience de codage conversationnelle avec compréhension contextuelle du projet.',
                        'tags'        => ['IA', 'Dev', 'Copilot'],
                        'url'         => 'https://github.blog/category/ai-and-ml/'
                    ],
                    [
                        'title'       => 'L\'IA dans l\'éducation : Opportunités et défis',
                        'date'        => '10 Jan 2026',
                        'source'      => 'UNESCO',
                        'description' => 'Rapport sur l\'intégration de l\'IA dans l\'éducation et les compétences nécessaires pour les étudiants du 21e siècle.',
                        'tags'        => ['IA', 'Éducation', 'Société'],
                        'url'         => 'https://www.unesco.org/en/digital-education/artificial-intelligence'
                    ]
                ]
            ],
            'cybersecurity' => [
                'title' => 'Cybersécurité',
                'icon'  => 'fa-shield-halved',
                'color' => '#f093fb',
                'articles' => [
                    [
                        'title'       => 'Zero Trust : Le nouveau standard de sécurité',
                        'date'        => '25 Jan 2026',
                        'source'      => 'ANSSI',
                        'description' => 'L\'ANSSI publie un guide complet sur l\'implémentation de l\'architecture Zero Trust dans les organisations françaises.',
                        'tags'        => ['Sécurité', 'Zero Trust', 'Architecture'],
                        'url'         => 'https://www.ssi.gouv.fr/'
                    ],
                    [
                        'title'       => 'Sécurité des données personnelles : RGPD 2.0',
                        'date'        => '20 Jan 2026',
                        'source'      => 'CNIL',
                        'description' => 'Nouvelles directives de la CNIL concernant la protection des données à l\'ère de l\'IA et du cloud computing.',
                        'tags'        => ['RGPD', 'Données', 'Privacy'],
                        'url'         => 'https://www.cnil.fr/'
                    ],
                    [
                        'title'       => 'Cybersécurité : Les menaces en 2026',
                        'date'        => '05 Jan 2026',
                        'source'      => 'Cybermalveillance.gouv.fr',
                        'description' => 'Rapport annuel sur les cybermenaces en France : ransomwares, phishing et attaques par déni de service.',
                        'tags'        => ['Menaces', 'Ransomware', 'Protection'],
                        'url'         => 'https://www.cybermalveillance.gouv.fr/'
                    ]
                ]
            ],
            'web_dev' => [
                'title' => 'Développement Web',
                'icon'  => 'fa-code',
                'color' => '#4facfe',
                'articles' => [
                    [
                        'title'       => 'React 19 : Server Components et nouvelles API',
                        'date'        => '22 Jan 2026',
                        'source'      => 'React.dev',
                        'description' => 'React 19 introduit les Server Components stables, le nouveau compilateur React et des améliorations de performance majeures.',
                        'tags'        => ['React', 'Frontend', 'JavaScript'],
                        'url'         => 'https://react.dev/blog'
                    ],
                    [
                        'title'       => 'CSS moderne : Container Queries et :has()',
                        'date'        => '18 Jan 2026',
                        'source'      => 'web.dev',
                        'description' => 'Les Container Queries et le sélecteur :has() changent la façon dont nous créons des layouts responsives.',
                        'tags'        => ['CSS', 'Responsive', 'Design'],
                        'url'         => 'https://web.dev/blog/'
                    ],
                    [
                        'title'       => 'Accessibilité web : Guide WCAG 2.2',
                        'date'        => '12 Jan 2026',
                        'source'      => 'W3C',
                        'description' => 'Nouveau guide sur les Web Content Accessibility Guidelines 2.2 avec exemples pratiques et checklist.',
                        'tags'        => ['Accessibilité', 'WCAG', 'Standards'],
                        'url'         => 'https://www.w3.org/WAI/standards-guidelines/wcag/'
                    ]
                ]
            ],
            'cloud' => [
                'title' => 'Cloud & DevOps',
                'icon'  => 'fa-cloud',
                'color' => '#43e97b',
                'articles' => [
                    [
                        'title'       => 'Docker et containerisation : Best Practices 2026',
                        'date'        => '30 Jan 2026',
                        'source'      => 'Docker Blog',
                        'description' => 'Guide complet des meilleures pratiques Docker : sécurité, optimisation des images et orchestration.',
                        'tags'        => ['Docker', 'Containers', 'DevOps'],
                        'url'         => 'https://www.docker.com/blog/'
                    ],
                    [
                        'title'       => 'CI/CD avec GitHub Actions : Guide complet',
                        'date'        => '16 Jan 2026',
                        'source'      => 'GitHub Blog',
                        'description' => 'Automatiser le déploiement de vos applications avec GitHub Actions : workflows, secrets et bonnes pratiques.',
                        'tags'        => ['CI/CD', 'GitHub', 'Automation'],
                        'url'         => 'https://github.blog/category/engineering/'
                    ],
                    [
                        'title'       => 'Kubernetes : Scaling et High Availability',
                        'date'        => '08 Jan 2026',
                        'source'      => 'Kubernetes Blog',
                        'description' => 'Stratégies pour scaler vos applications Kubernetes et assurer la haute disponibilité en production.',
                        'tags'        => ['Kubernetes', 'Scaling', 'HA'],
                        'url'         => 'https://kubernetes.io/blog/'
                    ]
                ]
            ]
        ];
    }
}
