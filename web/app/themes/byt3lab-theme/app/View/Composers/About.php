<?php

namespace App\View\Composers;

use Roots\Acorn\View\Composer;

class About extends Composer
{
    protected static $views = ['sections.about'];

    public function with()
    {
        return [
            'subtitle' => 'Qui sommes-nous',
            'title'    => 'Nous façonnons des écosystèmes numériques sur mesure',
            'text'     => "Chez Byt3lab, nous concevons des architectures logicielles et des solutions numériques à fort impact à partir de zéro. Vous n'avez plus à vous soucier des défis techniques ou de la complexité du déploiement : nous propulsons votre transition vers le futur de la tech.",
            'features' => [
                'Applications Responsives & Robustes',
                'Écosystème Scolaire SUKU',
                'Ingénierie & Design Moderne',
                'Incubation de Projets Tech',
                'Formations Pratiques Élite',
                'Compatibilité Multi-plateforme',
            ],
            'image'    => 'https://images.unsplash.com/photo-1522071820081-009f0129c71c?q=80&w=1200',
            'imageAlt' => "Équipe de développeurs à l'œuvre chez Byt3lab",
        ];
    }
}
