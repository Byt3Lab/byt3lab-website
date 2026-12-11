<?php

namespace App\View\Composers;

use Roots\Acorn\View\Composer;

class Services extends Composer
{
    protected static $views = ['sections.services'];

    public function with()
    {
        return [
            'title'    => 'Une solution globale en un seul endroit',
            'subtitle' => "Nous mettons à votre disposition une large gamme de services technologiques et innovants pour propulser l'écosystème numérique de vos projets.",
            'services' => $this->services(),
        ];
    }

    private function services(): array
    {
        $defaultText = "Une agence numérique n'est pas là pour remplacer vos équipes internes, nous sommes là pour collaborer et co-créer.";

        return [
            [
                'icon'   => '<svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="3" width="20" height="14" rx="2" ry="2"></rect><line x1="8" y1="21" x2="16" y2="21"></line><line x1="12" y1="17" x2="12" y2="21"></line></svg>',
                'title'  => 'Développement Web',
                'text'   => $defaultText,
                'active' => false,
            ],
            [
                'icon'   => '<svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg>',
                'title'  => "Design d'Interface",
                'text'   => $defaultText,
                'active' => false,
            ],
            [
                'icon'   => '<svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="20" x2="18" y2="10"></line><line x1="12" y1="20" x2="12" y2="4"></line><line x1="6" y1="20" x2="6" y2="14"></line></svg>',
                'title'  => 'Conseil en Stratégie',
                'text'   => $defaultText,
                'active' => true,
            ],
            [
                'icon'   => '<svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M4.5 16.5c-1.5 1.26-2.5 3.19-2.5 5.5h20c0-2.31-1-4.24-2.5-5.5"></path><path d="M12 2C6.5 2 4 6.5 4 11c0 3.5 2.5 5.5 8 5.5s8-2 8-5.5c0-4.5-2.5-9-8-9z"></path></svg>',
                'title'  => 'Identité de Marque',
                'text'   => $defaultText,
                'active' => false,
            ],
            [
                'icon'   => '<svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect x="5" y="2" width="14" height="20" rx="2" ry="2"></rect><line x1="12" y1="18" x2="12.01" y2="18"></line></svg>',
                'title'  => 'Applications Mobiles',
                'text'   => $defaultText,
                'active' => false,
            ],
            [
                'icon'   => '<svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg>',
                'title'  => 'Création de Contenu',
                'text'   => $defaultText,
                'active' => false,
            ],
        ];
    }
}
