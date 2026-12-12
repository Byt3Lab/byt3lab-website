<?php

namespace App\View\Composers;

use Roots\Acorn\View\Composer;

class Pricing extends Composer
{
    protected static $views = ['sections.pricing'];

    public function with()
    {
        return [
            'background' => 'https://images.unsplash.com/photo-1518770660439-4636190af475?q=80&w=1600',
            'title'      => 'Nos Meilleurs Forfaits',
            'subtitle'   => 'Choisissez l\'accompagnement ou la licence logicielle qui correspond à l\'envergure de votre structure. Des solutions transparentes, sans frais cachés.',
            'plans'      => $this->plans(),
        ];
    }

    private function plans(): array
    {
        return [
            [
                'plan'        => 'Idée / Start-up',
                'currency'    => 'XAF',
                'price'       => '19',
                'period'      => '/mois',
                'description' => 'Idéal pour les entrepreneurs solos ou les projets en phase de lancement.',
                'features'    => [
                    ['text' => '10 GB Stockage Cloud', 'enabled' => true],
                    ['text' => '2 Comptes Administrateurs', 'enabled' => true],
                    ['text' => 'Scripts de Base Inclus', 'enabled' => true],
                    ['text' => 'Support Technique 24/7', 'enabled' => false],
                    ['text' => 'Sauvegardes Automatisées', 'enabled' => false],
                ],
                'cta'         => ['text' => 'Choisir cette offre', 'url' => '#contact', 'variant' => 'outline-primary'],
                'featured'    => false,
                'badge'       => null,
            ],
            [
                'plan'        => 'Établissement / PME',
                'currency'    => 'XAF',
                'price'       => '39',
                'period'      => '/mois',
                'description' => 'Parfait pour les écoles en croissance utilisant notre écosystème SUKU.',
                'features'    => [
                    ['text' => '100 GB Stockage Sécurisé', 'enabled' => true],
                    ['text' => 'Comptes Utilisateurs Illimités', 'enabled' => true],
                    ['text' => 'Installateur de Modules SUKU', 'enabled' => true],
                    ['text' => 'Support Technique Prioritaire', 'enabled' => true],
                    ['text' => 'Backups Hebdomadaires', 'enabled' => true],
                ],
                'cta'         => ['text' => 'Démarrer maintenant', 'url' => '#contact', 'variant' => 'primary'],
                'featured'    => true,
                'badge'       => 'Populaire',
            ],
            [
                'plan'        => 'Grand Compte',
                'currency'    => 'XAF',
                'price'       => '59',
                'period'      => '/mois',
                'description' => 'Pour les infrastructures complexes exigeant du sur-mesure total.',
                'features'    => [
                    ['text' => 'Espace Disque Dédié (1 TB+)', 'enabled' => true],
                    ['text' => 'Architecture Multi-Écoles', 'enabled' => true],
                    ['text' => 'Intégration d\'API Personnalisées', 'enabled' => true],
                    ['text' => 'Support Dédié 24/7 par Ticket', 'enabled' => true],
                    ['text' => 'Backups Temps Réel Miroir', 'enabled' => true],
                ],
                'cta'         => ['text' => 'Contacter l\'équipe', 'url' => '#contact', 'variant' => 'outline-primary'],
                'featured'    => false,
                'badge'       => null,
            ],
        ];
    }
}
