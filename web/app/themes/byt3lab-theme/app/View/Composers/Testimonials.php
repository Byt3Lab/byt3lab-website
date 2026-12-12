<?php

namespace App\View\Composers;

use Roots\Acorn\View\Composer;

class Testimonials extends Composer
{
    protected static $views = ['sections.testimonials'];

    public function with()
    {
        return [
            'background'   => 'https://images.unsplash.com/photo-1531403009284-440f080d1e12?q=80&w=1600',
            'testimonials' => $this->testimonials(),
        ];
    }

    private function testimonials(): array
    {
        return [
            [
                'quote'  => 'Le déploiement de notre écosystème applicatif a totalement transformé notre gestion quotidienne.',
                'author' => 'Sarah Arevik',
                'role'   => 'Directrice Exécutive',
                'avatar' => 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?q=80&w=150',
                'alt'    => 'Photo de Sarah Arevik',
            ],
            [
                'quote'  => 'La création de notre plateforme e-commerce a révolutionné notre travail et notre rendement.',
                'author' => 'Spaker Tech',
                'role'   => 'CEO',
                'avatar' => 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?q=80&w=150',
                'alt'    => 'Photo de Spaker Tech',
            ],
            [
                'quote'  => "Une expertise technique rare. L'application de gestion scolaire SUKU est devenue notre référence.",
                'author' => 'Jean Dupont',
                'role'   => 'Proviseur',
                'avatar' => 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?q=80&w=150',
                'alt'    => 'Photo de Jean Dupont',
            ],
        ];
    }
}
