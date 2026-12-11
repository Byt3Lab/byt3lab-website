<?php

namespace App\View\Composers;

use Roots\Acorn\View\Composer;

class Counter extends Composer
{
    protected static $views = ['sections.counter'];

    public function with()
    {
        return [
            'background' => 'https://images.unsplash.com/photo-1517694712202-14dd9538aa97?q=80&w=1200&auto=format&fit=crop',
            'imageAlt'   => 'BYT3LAB Matrix Background',
            'counters'   => $this->counters(),
        ];
    }

    private function counters(): array
    {
        return [
            [
                'icon'   => '<svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" fill="currentColor" viewBox="0 0 16 16"><path fill-rule="evenodd" d="M7.646 5.146a.5.5 0 0 1 .708 0l2 2a.5.5 0 0 1-.708.708L8.5 6.707V10.5a.5.5 0 0 1-1 0V6.707L6.354 7.854a.5.5 0 1 1-.708-.708z"/><path d="M4.406 3.342A5.53 5.53 0 0 1 8 2c2.69 0 4.923 2 5.166 4.579C14.758 6.804 16 8.137 16 9.773 16 11.556 14.54 13 12.727 13H3.727C1.668 13 0 11.318 0 9.25c0-1.92 1.457-3.485 3.375-3.615a5.53 5.53 0 0 1 1.031-2.293z"/></svg>',
                'target' => 991,
                'label'  => 'Applications Déployées',
            ],
            [
                'icon'   => '<svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" fill="currentColor" viewBox="0 0 16 16"><path d="M12.736 3.97a.733.733 0 0 1 1.047 0c.286.289.29.756.01 1.05L7.88 12.01a.733.733 0 0 1-1.065.02L3.217 8.384a.757.757 0 0 1 0-1.06.733.733 0 0 1 1.047 0l3.052 3.093 5.4-6.425z"/></svg>',
                'target' => 7394,
                'label'  => 'Projets Terminés',
            ],
            [
                'icon'   => '<svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" fill="currentColor" viewBox="0 0 16 16"><path d="M10.478 1.647a.5.5 0 1 0-.956-.294l-4 13a.5.5 0 0 0 .956.294zM4.854 4.146a.5.5 0 0 1 0 .708L1.707 8l3.147 3.146a.5.5 0 0 1-.708.708l-3.5-3.5a.5.5 0 0 1 0-.708l3.5-3.5a.5.5 0 0 1 .708 0m6.292 0a.5.5 0 0 0 0 .708L14.293 8l-3.147 3.146a.5.5 0 0 0 .708.708l3.5-3.5a.5.5 0 0 0 0-.708l-3.5-3.5a.5.5 0 0 0-.708 0"/></svg>',
                'target' => 18745,
                'label'  => 'Lignes de Code',
            ],
            [
                'icon'   => '<svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" fill="currentColor" viewBox="0 0 16 16"><path d="M3 14s-1 0-1-1 1-4 6-4 6 3 6 4-1 1-1 1zm5-6a3 3 0 1 0 0-6 3 3 0 0 0 0 6"/></svg>',
                'target' => 8423,
                'label'  => 'Étudiants & Clients Satisfaits',
            ],
        ];
    }
}
