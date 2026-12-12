<?php

namespace App\View\Composers;

use Roots\Acorn\View\Composer;

class Team extends Composer
{
    protected static $views = ['sections.team'];

    public function with()
    {
        return [
            'subtitle' => 'Notre Équipe',
            'title'    => 'Une équipe dynamique pour propulser<br>votre transformation digitale',
            'members'  => $this->members(),
        ];
    }

    private function members(): array
    {
        return [
            [
                'name'  => 'Monica Helleona',
                'role'  => 'UX/UI Designer',
                'image' => 'https://images.unsplash.com/photo-1531123897727-8f129e1688ce?q=80&w=600&auto=format&fit=crop',
                'alt'   => 'Monica Helleona',
                'socials' => [
                    'facebook' => '#',
                    'twitter'  => '#',
                    'linkedin' => '#',
                ],
            ],
            [
                'name'  => 'Alex Monatinmo',
                'role'  => 'Chef de Projet',
                'image' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?q=80&w=600&auto=format&fit=crop',
                'alt'   => 'Alex Monatinmo',
                'socials' => [
                    'facebook' => '#',
                    'twitter'  => '#',
                    'linkedin' => '#',
                ],
            ],
            [
                'name'  => 'Jennifer Garner',
                'role'  => 'Développeuse Fullstack',
                'image' => 'https://images.unsplash.com/photo-1567532939604-b6b5b0db2604?q=80&w=600&auto=format&fit=crop',
                'alt'   => 'Jennifer Garner',
                'socials' => [
                    'facebook' => '#',
                    'twitter'  => '#',
                    'linkedin' => '#',
                ],
            ],
        ];
    }
}
