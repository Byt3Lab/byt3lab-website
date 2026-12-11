<?php

namespace App\View\Composers;

use Roots\Acorn\View\Composer;

class FeaturesCta extends Composer
{
    protected static $views = ['sections.features-cta'];

    public function with()
    {
        return [
            'features' => $this->features(),
            'cta'      => $this->cta(),
        ];
    }

    private function features(): array
    {
        return [
            [
                'icon'  => '<svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 9V5a3 3 0 0 0-3-3l-4 9v11h11.28a2 2 0 0 0 2-1.7l1.38-9a2 2 0 0 0-2-2.3zM7 22H4a2 2 0 0 1-2-2v-7a2 2 0 0 1 2-2h3"></path></svg>',
                'title' => 'Le bon accompagnement',
                'text'  => "Nos ingénieurs et formateurs s'alignent sur vos objectifs réels pour propulser vos projets.",
            ],
            [
                'icon'  => '<svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"></path></svg>',
                'title' => "Reconnu pour l'excellence",
                'text'  => 'Des architectures logicielles robustes et des programmes de formation salués pour leur impact.',
            ],
            [
                'icon'  => '<svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="4" width="20" height="16" rx="2" ry="2"></rect><line x1="12" y1="18" x2="12.01" y2="18"></line></svg>',
                'title' => 'Rentabilité Maximale',
                'text'  => 'Nous optimisons vos ressources pour concevoir des outils performants sans budgets superflus.',
            ],
            [
                'icon'  => '<svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>',
                'title' => 'Services Premium',
                'text'  => 'Un support technique continu, des déploiements sécurisés et un suivi rigoureux de vos solutions.',
            ],
        ];
    }

    private function cta(): array
    {
        return [
            'image'    => 'https://images.unsplash.com/photo-1607799279861-4dd421887fb3?q=80&w=800',
            'imageAlt' => 'Code informatique Byt3lab',
            'title'    => "Passez à la vitesse supérieure et rentabilisez votre infrastructure dès aujourd'hui",
            'text'     => "Nous analysons vos flux de travail et vos besoins métiers pour déployer des plateformes sur mesure (comme l'écosystème scolaire SUKU) ou former vos équipes aux technologies de pointe.",
            'services' => [
                [
                    'icon'  => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><line x1="2" y1="12" x2="22" y2="12"></line><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path></svg>',
                    'title' => 'DÉVELOPPEMENT WEB & APPS',
                    'text'  => 'Des outils métiers fluides, responsives et scalables.',
                ],
                [
                    'icon'  => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><ellipse cx="12" cy="5" rx="9" ry="3"></ellipse><path d="M3 5v14c0 1.66 4 3 9 3s9-1.34 9-3V5"></path><path d="M3 12c0 1.66 4 3 9 3s9-1.34 9-3"></path></svg>',
                    'title' => 'INFRASTRUCTURE CLOUD',
                    'text'  => "Solutions de stockage, d'archivage et de backup sécurisées.",
                ],
            ],
            'footerText' => 'Vous voulez en savoir plus ?',
            'footerLink' => ['text' => 'Contactez-nous', 'url' => '#contact'],
        ];
    }
}
